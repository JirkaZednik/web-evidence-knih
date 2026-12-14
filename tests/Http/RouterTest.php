<?php

declare(strict_types=1);

namespace Tests\Http;

use App\Http\NotFoundException;
use App\Http\Router;
use PHPUnit\Framework\TestCase;

final class RouterTest extends TestCase
{
    private Router $router;

    protected function setUp(): void
    {
        $this->router = new Router();
        $this->router->get('/', fn (): string => 'home');
        $this->router->get('/kniha/{id}', fn (string $id): string => "book {$id}");
        $this->router->post('/admin/import', fn (): string => 'import');
    }

    public function testDispatchesStaticRoute(): void
    {
        self::assertSame('home', $this->router->dispatch('GET', '/'));
    }

    public function testPassesPlaceholderValueToHandler(): void
    {
        self::assertSame('book 42', $this->router->dispatch('GET', '/kniha/42'));
    }

    public function testIgnoresQueryStringAndTrailingSlash(): void
    {
        self::assertSame('book 42', $this->router->dispatch('GET', '/kniha/42/?utm=x'));
    }

    public function testTreatsHeadAsGet(): void
    {
        self::assertSame('home', $this->router->dispatch('HEAD', '/'));
    }

    public function testDispatchesPostRoute(): void
    {
        self::assertSame('import', $this->router->dispatch('POST', '/admin/import'));
    }

    public function testPlaceholderMatchesOnlyDigits(): void
    {
        $this->expectException(NotFoundException::class);
        $this->router->dispatch('GET', '/kniha/abc');
    }

    public function testUnknownPathThrowsNotFound(): void
    {
        $this->expectException(NotFoundException::class);
        $this->router->dispatch('GET', '/neexistuje');
    }

    public function testWrongMethodThrowsNotFound(): void
    {
        $this->expectException(NotFoundException::class);
        $this->router->dispatch('GET', '/admin/import');
    }
}
