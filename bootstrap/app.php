<?php

if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

require_once BASE_PATH . '/lib/Env.php';

Env::load(BASE_PATH . '/.env');

require_once BASE_PATH . '/lib/Session.php';
require_once BASE_PATH . '/lib/Db.php';
require_once BASE_PATH . '/lib/UserRepository.php';
require_once BASE_PATH . '/lib/Auth.php';

if (!headers_sent()) {
    Session::start();
}
