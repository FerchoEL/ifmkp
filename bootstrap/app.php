<?php

if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

require_once BASE_PATH . '/lib/Env.php';

Env::load(BASE_PATH . '/.env');

$appConfig = require BASE_PATH . '/config/app.php';

error_reporting(E_ALL);
ini_set('log_errors', '1');

$logDir = BASE_PATH . '/storage/logs';
if (!is_dir($logDir)) {
    @mkdir($logDir, 0775, true);
}

$logFile = $logDir . '/php-error.log';
if (is_dir($logDir)) {
    ini_set('error_log', $logFile);
}

if (!empty($appConfig['debug'])) {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
} else {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
}

require_once BASE_PATH . '/lib/Session.php';
require_once BASE_PATH . '/lib/Db.php';
require_once BASE_PATH . '/lib/UserRepository.php';
require_once BASE_PATH . '/lib/Auth.php';

if (!headers_sent()) {
    Session::start();
}
