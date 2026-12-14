<?php

declare(strict_types=1);

namespace App;

use RuntimeException;

final class Env
{
    /**
     * Returns a required environment variable (set in docker-compose.yml).
     */
    public static function get(string $name): string
    {
        $value = getenv($name);

        if ($value === false || $value === '') {
            throw new RuntimeException("Environment variable {$name} is not set.");
        }

        return $value;
    }
}
