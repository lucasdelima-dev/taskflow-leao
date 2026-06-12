<?php

declare(strict_types=1);

namespace TaskFlow\Infrastructure\Persistence;

use PDO;
use PDOException;
use RuntimeException;
use TaskFlow\Infrastructure\Support\Env;

final class PdoConnection
{
    public static function createFromEnv(): PDO
    {
        $host = Env::get('DB_HOST', '127.0.0.1');
        $port = Env::get('DB_PORT', '5432');
        $db = Env::get('DB_DATABASE', 'taskflow');
        $username = Env::get('DB_USERNAME', 'taskflow');
        $password = Env::get('DB_PASSWORD', 'taskflow');

        $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s', $host, $port, $db);

        try {
            return new PDO($dsn, $username, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            throw new RuntimeException('Failed to connect to PostgreSQL: ' . $e->getMessage(), 0, $e);
        }
    }
}
