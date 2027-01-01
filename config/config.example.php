<?php
declare(strict_types=1);

return [
    'app' => [
        'name' => 'YUMEX MIS Ticketing',
        'environment' => 'local',
        'base_url' => 'http://localhost',
        'timezone' => 'Asia/Manila',
        'session_name' => 'YUMEX_MIS_SESSION',
    ],
    'database' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'yumex_mis_ticketing',
        'username' => 'mis_app',
        'password' => '',
        'charset' => 'utf8mb4',
    ],
];
