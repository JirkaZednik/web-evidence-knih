<?php

declare(strict_types=1);

namespace Tests\Security;

use App\Http\Session;
use App\Security\Csrf;
use PHPUnit\Framework\TestCase;

final class CsrfTest extends TestCase
{
    private Csrf $csrf;

    protected function setUp(): void
    {
        $this->csrf = new Csrf(new Session());
    }

    public function testTokenIsStableWithinSession(): void
    {
        self::assertSame($this->csrf->token(), $this->csrf->token());
    }

    public function testTokenIsLongRandomHex(): void
    {
        self::assertMatchesRegularExpression('/^[0-9a-f]{64}$/', $this->csrf->token());
    }

    public function testAcceptsMatchingToken(): void
    {
        self::assertTrue($this->csrf->isValid($this->csrf->token()));
    }

    public function testRejectsMissingOrDifferentToken(): void
    {
        $this->csrf->token();

        self::assertFalse($this->csrf->isValid(null));
        self::assertFalse($this->csrf->isValid(''));
        self::assertFalse($this->csrf->isValid(str_repeat('a', 64)));
    }

    public function testRejectsTokenWhenSessionHasNone(): void
    {
        // e.g. the session expired between loading and submitting the form
        self::assertFalse($this->csrf->isValid(str_repeat('a', 64)));
    }
}
