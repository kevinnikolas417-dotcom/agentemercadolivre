<?php
/**
 * Classe para gerenciamento de dados
 * Suporta JSON e SQLite
 */

class Database {
    private $tipo;
    private $arquivo;
    private $dados = [];

    public function __construct($tipo = 'json', $arquivo = null) {
        $this->tipo = $tipo;
        $this->arquivo = $arquivo ?: DATA_PATH . '/monitor.json';

        if ($this->tipo === 'json') {
            $this->carregar_json();
        }
    }

    /**
     * Carrega dados do arquivo JSON
     */
    private function carregar_json() {
        if (file_exists($this->arquivo)) {
            $conteudo = file_get_contents($this->arquivo);
            $this->dados = json_decode($conteudo, true) ?: [];
        } else {
            $this->dados = [
                'promocoes' => [],
                'estoque_baixo' => [],
                'vendedores' => [],
                'atualizado_em' => null,
                'historico_coletas' => []
            ];
            $this->salvar();
        }
    }

    /**
     * Salva dados no arquivo JSON
     */
    public function salvar() {
        if ($this->tipo === 'json') {
            $this->dados['atualizado_em'] = date('Y-m-d H:i:s');
            file_put_contents($this->arquivo, json_encode($this->dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            log_message("Dados salvos em {$this->arquivo}");
        }
    }

    /**
     * Obtém todos os dados
     */
    public function obter_todos() {
        return $this->dados;
    }

    /**
     * Obtém promoções
     */
    public function obter_promocoes() {
        return $this->dados['promocoes'] ?? [];
    }

    /**
     * Salva promoções
     */
    public function salvar_promocoes($promocoes) {
        $this->dados['promocoes'] = $promocoes;
        $this->salvar();
    }

    /**
     * Obtém itens com estoque baixo
     */
    public function obter_estoque_baixo() {
        return $this->dados['estoque_baixo'] ?? [];
    }

    /**
     * Salva itens com estoque baixo
     */
    public function salvar_estoque_baixo($itens) {
        $this->dados['estoque_baixo'] = $itens;
        $this->salvar();
    }

    /**
     * Obtém resumo por vendedor
     */
    public function obter_vendedores() {
        return $this->dados['vendedores'] ?? [];
    }

    /**
     * Salva resumo por vendedor
     */
    public function salvar_vendedores($vendedores) {
        $this->dados['vendedores'] = $vendedores;
        $this->salvar();
    }

    /**
     * Adiciona à histórico de coletas
     */
    public function adicionar_historico($tipo, $quantidade, $status = 'sucesso') {
        if (!isset($this->dados['historico_coletas'])) {
            $this->dados['historico_coletas'] = [];
        }

        $this->dados['historico_coletas'][] = [
            'tipo' => $tipo,
            'quantidade' => $quantidade,
            'status' => $status,
            'timestamp' => date('Y-m-d H:i:s')
        ];

        // Manter apenas últimas 100 coletas
        if (count($this->dados['historico_coletas']) > 100) {
            $this->dados['historico_coletas'] = array_slice($this->dados['historico_coletas'], -100);
        }

        $this->salvar();
    }

    /**
     * Obtém histórico de coletas
     */
    public function obter_historico($limite = 20) {
        $historico = $this->dados['historico_coletas'] ?? [];
        return array_slice($historico, -$limite);
    }

    /**
     * Obtém última atualização
     */
    public function obter_ultima_atualizacao() {
        return $this->dados['atualizado_em'];
    }

    /**
     * Adiciona alerta
     */
    public function adicionar_alerta($tipo, $descricao, $dados = []) {
        if (!isset($this->dados['alertas'])) {
            $this->dados['alertas'] = [];
        }

        $this->dados['alertas'][] = [
            'id' => uniqid(),
            'tipo' => $tipo,
            'descricao' => $descricao,
            'dados' => $dados,
            'timestamp' => date('Y-m-d H:i:s'),
            'lido' => false
        ];

        // Manter apenas últimos 1000 alertas
        if (count($this->dados['alertas']) > 1000) {
            $this->dados['alertas'] = array_slice($this->dados['alertas'], -1000);
        }

        $this->salvar();
    }

    /**
     * Obtém alertas não lidos
     */
    public function obter_alertas_nao_lidos() {
        $alertas = $this->dados['alertas'] ?? [];
        return array_filter($alertas, function($alerta) {
            return !$alerta['lido'];
        });
    }

    /**
     * Marca alerta como lido
     */
    public function marcar_alerta_lido($alerta_id) {
        foreach ($this->dados['alertas'] as &$alerta) {
            if ($alerta['id'] === $alerta_id) {
                $alerta['lido'] = true;
                $this->salvar();
                return true;
            }
        }
        return false;
    }

    /**
     * Exporta dados para Excel
     */
    public function exportar_excel($nome_arquivo = null) {
        if (!$nome_arquivo) {
            $nome_arquivo = 'relatorio_ml_' . date('Y-m-d_H-i-s') . '.csv';
        }

        $caminho = get_config('exportacao.pasta_relatorios') . '/' . $nome_arquivo;

        // Criar CSV
        $handle = fopen($caminho, 'w');
        fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM UTF-8

        // Cabeçalhos
        fputcsv($handle, ['Tipo', 'Vendedor', 'Produto', 'Estoque/Info', 'Preço', 'Link', 'Data'], ';');

        // Estoque Baixo
        foreach ($this->obter_estoque_baixo() as $item) {
            fputcsv($handle, [
                'Estoque Baixo',
                $item['vendedor'] ?? 'N/A',
                $item['titulo'] ?? '',
                $item['estoque'] ?? '',
                $item['preco'] ?? '',
                $item['url'] ?? '',
                $item['atualizado_em'] ?? ''
            ], ';');
        }

        // Promoções
        foreach ($this->obter_promocoes() as $promo) {
            fputcsv($handle, [
                'Promoção',
                $promo['vendedor'] ?? 'N/A',
                $promo['nome'] ?? '',
                $promo['status'] ?? '',
                '',
                '',
                $promo['coleta_em'] ?? ''
            ], ';');
        }

        fclose($handle);

        log_message("Excel exportado: {$caminho}");
        return $caminho;
    }

    /**
     * Limpa dados antigos
     */
    public function limpar_dados_antigos($dias = 30) {
        $data_limite = strtotime("-{$dias} days");

        // Limpar alertas
        if (isset($this->dados['alertas'])) {
            $this->dados['alertas'] = array_filter($this->dados['alertas'], function($alerta) use ($data_limite) {
                return strtotime($alerta['timestamp']) > $data_limite;
            });
        }

        // Limpar histórico
        if (isset($this->dados['historico_coletas'])) {
            $this->dados['historico_coletas'] = array_filter($this->dados['historico_coletas'], function($coleta) use ($data_limite) {
                return strtotime($coleta['timestamp']) > $data_limite;
            });
        }

        $this->salvar();
    }
}
?>
