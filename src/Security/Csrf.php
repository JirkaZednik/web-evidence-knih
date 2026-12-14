<?php

declare(strict_types=1);

namespace App\Security;

use App\Http\Session;

/**
 * Per-session token that every POST form must send back, so other sites cannot
 * submit forms on behalf of a logged-in administrator.
 */
final class Csrf
{
    public const FIELD = '_csrf';
    private const SESSION_KEY = 'csrf.token';

    public function __construct(private readonly Session $session)
    {
    }

    public function token(): string
    {
        $token = $this->session->get(self::SESSION_KEY);

        if ($token === null) {
            $token = bin2hex(random_bytes(32));
            $this->session->set(self::SESSION_KEY, $token);
        }

        return $token;
    }

    public function isValid(?string $token): bool
    {
        $expected = $this->session->get(self::SESSION_KEY);

        return $expected !== null && $token !== null && hash_equals($expected, $token);
    }
}
