<?php

declare(strict_types=1);

namespace Tests\Security;

use App\Http\Session;
use App\Security\Auth;
use PHPUnit\Framework\TestCase;

final class AuthTest extends TestCase
{
    private Session $session;
    private Auth $auth;

    protected function setUp(): void
    {
        $this->session = new Session();
        // Low cost keeps the test fast; production hashes use the default cost
        $hash = password_hash('tajne-heslo', PASSWORD_BCRYPT, ['cost' => 4]);
        $this->auth = new Auth($this->session, 'admin', $hash);
    }

    public function testIsLoggedOutByDefault(): void
    {
        self::assertFalse($this->auth->isLoggedIn());
    }

    public function testLogsInWithCorrectCredentials(): void
    {
        self::assertTrue($this->auth->login('admin', 'tajne-heslo'));
        self::assertTrue($this->auth->isLoggedIn());
        self::assertSame('admin', $this->auth->username());
    }

    public function testRejectsWrongPassword(): void
    {
        self::assertFalse($this->auth->login('admin', 'spatne-heslo'));
        self::assertFalse($this->auth->isLoggedIn());
    }

    public function testRejectsWrongUsername(): void
    {
        self::assertFalse($this->auth->login('root', 'tajne-heslo'));
        self::assertFalse($this->auth->isLoggedIn());
    }

    public function testLogoutEndsTheSession(): void
    {
        $this->auth->login('admin', 'tajne-heslo');
        $this->auth->logout();

        self::assertFalse($this->auth->isLoggedIn());
        self::assertNull($this->auth->username());
    }
}
