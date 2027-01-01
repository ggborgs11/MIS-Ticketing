<?php
declare(strict_types=1);

$configPath = __DIR__ . '/config.php';
if (!is_file($configPath)) {
    http_response_code(503);
    exit('Application is not configured. Copy config/config.example.php to config/config.php.');
}
$config = require $configPath;
date_default_timezone_set($config['app']['timezone'] ?? 'Asia/Manila');

require dirname(__DIR__) . '/vendor/autoload.php';

\App\Security::startSession($config['app']['session_name'] ?? 'YUMEX_MIS_SESSION');
$pdo = \App\Database::connect($config);
