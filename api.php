<?php
/**
 * API REST do Monitor Mercado Livre
 */

require_once 'config.php';
require_once 'MercadoLivreAPI.php';
require_once 'Database.php';

header('Content-Type: application/json; charset=utf-8');

$database = new Database(
    get_config('database.tipo'),
    get_config('database.arquivo')
);

$metodo = $_SERVER['REQUEST_METHOD'];
$rota = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$rota = str_replace('/api.php', '', $rota);

// Rotas disponíveis
$rotas = [
    'GET' => [
        '/dados' => 'obter_dados',
        '/estoque-baixo' => 'obter_estoque_baixo',
        '/promocoes' => 'obter_promocoes',
        '/resumo' => 'obter_resumo',
        '/alertas' => 'obter_alertas',
        '/historico' => 'obter_historico',
    ],
    'POST' => [
        '/coletar' => 'coletar_dados',
        '/alertas/lido' => 'marcar_alerta_lido',
        '/exportar' => 'exportar_dados'
    ]
];

// Processar rota
if (isset($rotas[$metodo][$rota])) {
    $funcao = $rotas[$metodo][$rota];
    echo json_encode($funcao());
} else {
    http_response_code(404);
    echo json_encode(['erro' => 'Rota não encontrada']);
}

// ============= FUNÇÕES =============

/**
 * Obtém todos os dados
 */
function obter_dados() {
    global $database;
    return $database->obter_todos();
}

/**
 * Obtém apenas itens com estoque baixo
 */
function obter_estoque_baixo() {
    global $database;
    return [
        'itens' => $database->obter_estoque_baixo(),
        'total' => count($database->obter_estoque_baixo()),
        'atualizado_em' => $database->obter_ultima_atualizacao()
    ];
}

/**
 * Obtém apenas promoções
 */
function obter_promocoes() {
    global $database;
    return [
        'promocoes' => $database->obter_promocoes(),
        'total' => count($database->obter_promocoes()),
        'atualizado_em' => $database->obter_ultima_atualizacao()
    ];
}

/**
 * Obtém resumo geral
 */
function obter_resumo() {
    global $database;
    $dados = $database->obter_todos();

    return [
        'total_vendedores' => count($dados['vendedores'] ?? []),
        'total_promocoes' => count($dados['promocoes'] ?? []),
        'total_estoque_baixo' => count($dados['estoque_baixo'] ?? []),
        'vendedores' => $dados['vendedores'] ?? [],
        'atualizado_em' => $dados['atualizado_em']
    ];
}

/**
 * Coleta dados dos vendedores
 */
function coletar_dados() {
    global $database;

    $sellers = get_config('sellers', []);

    if (empty($sellers)) {
        return ['erro' => 'Nenhum vendedor configurado'];
    }

    $dados_compilados = [
        'promocoes' => [],
        'estoque_baixo' => [],
        'vendedores' => [],
        'atualizado_em' => date('Y-m-d H:i:s')
    ];

    foreach ($sellers as $seller) {
        log_message("Coletando dados de {$seller['name']}...");

        $api = new MercadoLivreAPI(
            $seller['access_token'],
            $seller['seller_id'],
            get_config('monitor.timeout_api', 30),
            get_config('monitor.max_retries', 3)
        );

        // Coletar promoções
        try {
            $promocoes = $api->obter_promocoes_ativas();

            foreach ($promocoes as $promo) {
                $promo['vendedor'] = $seller['name'];
                $promo['seller_id'] = $seller['seller_id'];
                $promo['coleta_em'] = date('Y-m-d H:i:s');
                $dados_compilados['promocoes'][] = $promo;
            }

            log_message("{$seller['name']}: {$promo_count} promoções encontradas");
            $database->adicionar_alerta('promocoes', "{$seller['name']}: " . count($promocoes) . " promoções", ['vendedor' => $seller['name']]);
        } catch (Exception $e) {
            log_message("Erro ao coletar promoções de {$seller['name']}: " . $e->getMessage(), 'ERROR');
        }

        // Coletar estoque baixo
        try {
            $estoque_minimo = $seller['estoque_minimo'] ?? 10;
            $itens_baixo = $api->obter_anuncios_full_estoque_baixo($estoque_minimo);

            foreach ($itens_baixo as $item) {
                $item['vendedor'] = $seller['name'];
                $item['seller_id'] = $seller['seller_id'];
                $item['alerta_email'] = $seller['alertar_email'] ?? '';
                $dados_compilados['estoque_baixo'][] = $item;
            }

            log_message("{$seller['name']}: {$estoque_count} itens com estoque baixo");
            $database->adicionar_alerta('estoque_baixo', "{$seller['name']}: " . count($itens_baixo) . " itens com estoque baixo", ['vendedor' => $seller['name'], 'quantidade' => count($itens_baixo)]);
        } catch (Exception $e) {
            log_message("Erro ao coletar estoque baixo de {$seller['name']}: " . $e->getMessage(), 'ERROR');
        }

        // Resumo do vendedor
        $dados_compilados['vendedores'][] = [
            'nome' => $seller['name'],
            'seller_id' => $seller['seller_id'],
            'total_promocoes' => count($promocoes ?? []),
            'total_estoque_baixo' => count($itens_baixo ?? [])
        ];
    }

    // Salvar no banco de dados
    $database->salvar_promocoes($dados_compilados['promocoes']);
    $database->salvar_estoque_baixo($dados_compilados['estoque_baixo']);
    $database->salvar_vendedores($dados_compilados['vendedores']);

    // Adicionar ao histórico
    $database->adicionar_historico('coleta_completa', count($dados_compilados['estoque_baixo']), 'sucesso');

    log_message("Coleta de dados concluída com sucesso");

    return [
        'sucesso' => true,
        'dados' => $dados_compilados,
        'mensagem' => 'Dados coletados com sucesso'
    ];
}

/**
 * Obtém alertas não lidos
 */
function obter_alertas() {
    global $database;
    return [
        'nao_lidos' => array_values($database->obter_alertas_nao_lidos()),
        'total' => count($database->obter_alertas_nao_lidos())
    ];
}

/**
 * Marca alerta como lido
 */
function marcar_alerta_lido() {
    global $database;
    $dados = json_decode(file_get_contents('php://input'), true);

    if (!isset($dados['alerta_id'])) {
        http_response_code(400);
        return ['erro' => 'alerta_id não fornecido'];
    }

    $sucesso = $database->marcar_alerta_lido($dados['alerta_id']);

    return [
        'sucesso' => $sucesso,
        'mensagem' => $sucesso ? 'Alerta marcado como lido' : 'Alerta não encontrado'
    ];
}

/**
 * Obtém histórico de coletas
 */
function obter_historico() {
    global $database;
    return [
        'historico' => array_reverse($database->obter_historico(50)),
        'total' => count($database->obter_historico(50))
    ];
}

/**
 * Exporta dados para Excel/CSV
 */
function exportar_dados() {
    global $database;

    try {
        $arquivo = $database->exportar_excel();

        return [
            'sucesso' => true,
            'arquivo' => basename($arquivo),
            'caminho' => 'relatorios/' . basename($arquivo),
            'mensagem' => 'Relatório exportado com sucesso'
        ];
    } catch (Exception $e) {
        http_response_code(500);
        return [
            'sucesso' => false,
            'erro' => $e->getMessage()
        ];
    }
}
?>
