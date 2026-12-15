<?php

declare(strict_types=1);

// Global helpers available in every template (autoloaded via composer.json "files")

/**
 * Escapes a value for safe output in HTML text and attributes.
 */
function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Formats a rating the Czech way, e.g. 4.4 → "4,4".
 */
function format_rating(float $rating): string
{
    return number_format($rating, 1, ',', '');
}

/**
 * Picks the Czech plural form: 1 titul, 2–4 tituly, 0 and 5+ titulů.
 */
function czech_plural(int $count, string $one, string $few, string $many): string
{
    return match (true) {
        $count === 1 => $one,
        $count >= 2 && $count <= 4 => $few,
        default => $many,
    };
}

/**
 * URL of a file in public/ with its modification time appended, so browsers
 * download a new version after every change instead of using a stale cached one.
 */
function asset(string $path): string
{
    $file = dirname(__DIR__) . '/public' . $path;

    return is_file($file) ? $path . '?v=' . filemtime($file) : $path;
}
