<?php
/**
 * Konfigurasi Aplikasi
 * Auto-detect environment (lokal vs produksi)
 */

use App\Config\Env;

// Deteksi environment
$appEnv = Env::get('APP_ENV', 'production');

// Auto-detect base URL
if (Env::get('APP_URL')) {
    $baseUrl = rtrim(Env::get('APP_URL'), '/');
} else {
    // Auto-detect dari server variables
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    $baseUrl = $protocol . '://' . $host . $scriptDir;
}

// Definisikan konstanta aplikasi
define('APP_ENV', $appEnv);
define('APP_URL', $baseUrl);
define('APP_NAME', 'Parfum Store');
define('APP_VERSION', '1.0.0');

// Path helpers
define('APP_PATH', BASE_PATH . '/app');
define('VIEW_PATH', APP_PATH . '/views');
define('CONTROLLER_PATH', APP_PATH . '/controllers');
define('MODEL_PATH', APP_PATH . '/models');
define('SERVICE_PATH', APP_PATH . '/services');

// Asset URL helper
define('ASSET_URL', APP_URL . '/assets');

// Error reporting berdasarkan environment
if (APP_ENV === 'local') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}

// Timezone
date_default_timezone_set('Asia/Jakarta');
