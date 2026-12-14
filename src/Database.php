<?php

declare(strict_types=1);

namespace App;

use PDO;

final class Database
{
    /**
     * Creates a PDO connection from the DB_* environment variables (set in docker-compose.yml).
     */
    public static function connectFromEnvironment(): PDO
    {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=utf8mb4',
            Env::get('DB_HOST'),
            Env::get('DB_NAME'),
        );

        return new PDO($dsn, Env::get('DB_USER'), Env::get('DB_PASSWORD'), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            // Real prepared statements instead of emulated ones
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
