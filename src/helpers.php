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
