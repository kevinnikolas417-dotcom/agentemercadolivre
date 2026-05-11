<?php
/**
 * Arquivo de Configuração Local - RENOMEAR PARA config.local.php
 * Este arquivo sobrescreve as configurações padrão
 */

$config = [
    'sellers' => [
        [
            'name' => 'Minha Loja 1',
            'seller_id' => '123456789',
            'access_token' => 'SEU_ACCESS_TOKEN_AQUI',
            'refresh_token' => 'SEU_REFRESH_TOKEN_AQUI',
            'estoque_minimo' => 10,
            'alertar_email' => 'seu_email@example.com'
        ]
        // Adicione mais vendedores conforme necessário
    ],
    'monitor' => [
        'intervalo_minutos' => 15,
        'timeout_api' => 30,
        'max_retries' => 3
    ],
    'dashboard' => [
        'porta' => 8000,
        'host' => 'localhost',
        'timezone' => 'America/Sao_Paulo'
    ],
    'alertas' => [
        'enviar_email' => false,
        'smtp_server' => 'smtp.gmail.com',
        'smtp_port' => 587,
        'email_usuario' => 'seu_email@gmail.com',
        'email_senha' => 'sua_senha_aqui',
        'email_de' => 'noreply@monitor-ml.local'
    ],
    'exportacao' => [
        'pasta_relatorios' => BASE_PATH . '/relatorios',
        'gerar_diaria' => true
    ],
    'database' => [
        'tipo' => 'json',
        'arquivo' => DATA_PATH . '/monitor.json'
    ]
];
?>
