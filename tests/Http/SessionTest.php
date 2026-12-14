<?php

declare(strict_types=1);

namespace Tests\Http;

use App\Http\Session;
use PHPUnit\Framework\TestCase;

final class SessionTest extends TestCase
{
    public function testStoresAndRemovesValues(): void
    {
        $session = new Session();

        $session->set('user', 'admin');
        self::assertSame('admin', $session->get('user'));

        $session->remove('user');
        self::assertNull($session->get('user'));
    }

    public function testFlashMessageIsReturnedOnlyOnce(): void
    {
        $session = new Session();

        $session->flash('success', 'Kniha byla přidána.');

        self::assertSame('Kniha byla přidána.', $session->pullFlash('success'));
        self::assertNull($session->pullFlash('success'));
    }
}
