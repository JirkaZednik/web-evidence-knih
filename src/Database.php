<?php

declare(strict_types=1);

namespace App;

use PDO;
use RuntimeException;

final class Database
{
    /**
     * Creates a PDO connection from the DB_* environment variables (set in docker-compose.yml).
     */
    public static function connectFromEnvironment(): PDO
    {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=utf8mb4',
            self::env('DB_HOST'),
            self::env('DB_NAME'),
        );

        return new PDO($dsn, self::env('DB_USER'), self::env('DB_PASSWORD'), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            // Real prepared statements instead of emulated ones
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    private static function env(string $name): string
    {
        $value = getenv($name);

        if ($value === false || $value === '') {
            throw new RuntimeException("Environment variable {$name} is not set.");
        }

        return $value;
    }
}
