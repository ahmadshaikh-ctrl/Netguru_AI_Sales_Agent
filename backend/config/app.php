
<?php

$projectRoot = dirname(__DIR__, 2);

$autoload = $projectRoot . '/vendor/autoload.php';

if (is_file($autoload)) {
    require_once $autoload;
}

if (class_exists(\Dotenv\Dotenv::class)) {
    $dotenv = Dotenv\Dotenv::createImmutable($projectRoot);
    $dotenv->safeLoad();
}

const APP_NAME = 'Netguru AI Sales Agent';
const DEMO_REP_ID = 1;

if (!defined('API_DEBUG')) {
    $debugValue = $_ENV['APP_DEBUG'] ?? 'false';

    define(
        'API_DEBUG',
        filter_var($debugValue, FILTER_VALIDATE_BOOLEAN)
    );
}
