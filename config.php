<?php
/**
 * Arquivo de Configuração - Monitor Mercado Livre
 */

// Configurações gerais
define('APP_NAME', 'Monitor Mercado Livre');
define('APP_VERSION', '1.0.0');
define('APP_ENV', 'development'); // production, development

// Timezone
date_default_timezone_set('America/Sao_Paulo');

// Paths
define('BASE_PATH', __DIR__);
define('DATA_PATH', BASE_PATH . '/data');
define('LOGS_PATH', BASE_PATH . '/logs');

// Criar diretórios se não existirem
@mkdir(DATA_PATH, 0755, true);
@mkdir(LOGS_PATH, 0755, true);

// API Mercado Livre
define('ML_API_BASE_URL', 'https://api.mercadolibre.com');
define('ML_AUTH_URL', 'https://auth.mercadolibre.com.ar');

// Configurações padrão (sobreescrever em config.local.php)
$config = [
    'sellers' => [],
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
        'email_usuario' => '',
        'email_senha' => '',
        'email_de' => 'noreply@monitor-ml.local'
    ],
    'exportacao' => [
        'pasta_relatorios' => BASE_PATH . '/relatorios',
        'gerar_diaria' => true
    ],
    'database' => [
        'tipo' => 'json', // json ou sqlite
        'arquivo' => DATA_PATH . '/monitor.json'
    ]
];

// Carregar configurações locais se existirem
if (file_exists(BASE_PATH . '/config.local.php')) {
    $local_config = require BASE_PATH . '/config.local.php';
    $config = array_replace_recursive($config, $local_config);
}

// Criar pasta de relatórios
@mkdir($config['exportacao']['pasta_relatorios'], 0755, true);

// Funções úteis
function log_message($message, $level = 'INFO') {
    $log_file = LOGS_PATH . '/monitor_' . date('Y-m-d') . '.log';
    $timestamp = date('Y-m-d H:i:s');
    $log_line = "[{$timestamp}] [{$level}] {$message}\n";

    if (APP_ENV === 'development' || $level === 'ERROR') {
        echo $log_line;
    }

    file_put_contents($log_file, $log_line, FILE_APPEND);
}

function get_config($key, $default = null) {
    global $config;
    $keys = explode('.', $key);
    $value = $config;

    foreach ($keys as $k) {
        if (isset($value[$k])) {
            $value = $value[$k];
        } else {
            return $default;
        }
    }

    return $value;
}

function set_config($key, $value) {
    global $config;
    $keys = explode('.', $key);
    $current = &$config;

    foreach ($keys as $k) {
        if (!isset($current[$k])) {
            $current[$k] = [];
        }
        $current = &$current[$k];
    }

    $current = $value;
}

// CORS headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Error handling
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 0);
}

set_error_handler(function($errno, $errstr, $errfile, $errline) {
    log_message("PHP Error: $errstr in $errfile:$errline", 'ERROR');
    return false;
});

set_exception_handler(function($e) {
    log_message("Exception: " . $e->getMessage(), 'ERROR');
    http_response_code(500);
    echo json_encode(['error' => 'Erro interno do servidor']);
});
?>
