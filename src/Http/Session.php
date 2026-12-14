<?php

declare(strict_types=1);

namespace App\Http;

/**
 * Thin wrapper around the PHP session. Created with new Session() it keeps data
 * in memory only, which is what the unit tests use.
 */
final class Session
{
    private const FLASH_PREFIX = '_flash.';

    /** @var array<string, mixed> */
    private array $data = [];

    public static function start(): self
    {
        session_name('evidence_knih');
        session_start();

        $session = new self();
        $session->data = &$_SESSION;

        return $session;
    }

    public function get(string $key): mixed
    {
        return $this->data[$key] ?? null;
    }

    public function set(string $key, mixed $value): void
    {
        $this->data[$key] = $value;
    }

    public function remove(string $key): void
    {
        unset($this->data[$key]);
    }

    /**
     * Stores a message shown on the next page load (e.g. after a redirect).
     */
    public function flash(string $key, string $message): void
    {
        $this->set(self::FLASH_PREFIX . $key, $message);
    }

    public function pullFlash(string $key): ?string
    {
        $message = $this->get(self::FLASH_PREFIX . $key);
        $this->remove(self::FLASH_PREFIX . $key);

        return $message;
    }

    /**
     * Issues a new session ID to prevent session fixation (call after login).
     */
    public function regenerate(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }
}
