<?php

declare(strict_types=1);

namespace App\Http;

final class Response
{
    /**
     * Redirects with 303 See Other, so a refresh after a POST does not resubmit the form.
     */
    public static function redirect(string $url): never
    {
        header("Location: {$url}", true, 303);
        exit;
    }
}
