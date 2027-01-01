<?php
declare(strict_types=1);

namespace App;

use PDO;
use RuntimeException;

final class Database
{
    public static function connect(array $config): PDO
    {
        $db = $config['database'] ?? [];
        foreach (['host', 'name', 'username', 'password'] as $key) {
            if (!array_key_exists($key, $db)) {
                throw new RuntimeException("Missing database configuration: {$key}");
            }
        }
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $db['host'], (int)($db['port'] ?? 3306), $db['name'], $db['charset'] ?? 'utf8mb4');
        return new PDO($dsn, $db['username'], $db['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
