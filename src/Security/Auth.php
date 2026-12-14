<?php

declare(strict_types=1);

namespace App\Security;

use App\Http\Session;

/**
 * Single administrator account; credentials come from the environment (see docker-compose.yml).
 */
final class Auth
{
    private const SESSION_KEY = 'auth.username';

    public function __construct(
        private readonly Session $session,
        private readonly string $username,
        private readonly string $passwordHash,
    ) {
    }

    public function login(string $username, string $password): bool
    {
        // Both checks always run, so the response time does not reveal which one failed
        $usernameMatches = hash_equals($this->username, $username);
        $passwordMatches = password_verify($password, $this->passwordHash);

        if (!$usernameMatches || !$passwordMatches) {
            return false;
        }

        $this->session->regenerate();
        $this->session->set(self::SESSION_KEY, $username);

        return true;
    }

    public function logout(): void
    {
        $this->session->remove(self::SESSION_KEY);
        $this->session->regenerate();
    }

    public function isLoggedIn(): bool
    {
        return $this->username() !== null;
    }

    public function username(): ?string
    {
        return $this->session->get(self::SESSION_KEY);
    }
}
