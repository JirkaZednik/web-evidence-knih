<?php

declare(strict_types=1);

namespace Tests\View;

use App\Http\Session;
use App\Model\Book;
use App\Security\Csrf;
use App\View\View;
use PHPUnit\Framework\TestCase;

/**
 * Administration templates for adding, editing and listing books.
 */
final class BookTemplatesTest extends TestCase
{
    private View $view;

    protected function setUp(): void
    {
        $this->view = new View(dirname(__DIR__, 2) . '/templates');
        $this->view->share(['csrf' => new Csrf(new Session())]);
    }

    public function testNewBookFormPostsToAddRoute(): void
    {
        $html = $this->renderForm(null, ['rating' => '4']);

        self::assertStringContainsString('action="/admin/kniha/nova"', $html);
        self::assertStringContainsString('Uložit knihu', $html);
        self::assertStringNotContainsString('Ponechat', $html);
    }

    public function testEditFormPostsToBookAndKeepsDecimalRating(): void
    {
        $book = new Book('Válka s mloky', 'Karel Čapek', 1936, rating: 4.6, id: 7);
        $html = $this->renderForm($book, ['title' => 'Válka s mloky', 'rating' => '4.6']);

        self::assertStringContainsString('action="/admin/kniha/7/upravit"', $html);
        self::assertStringContainsString('Uložit změny', $html);
        // Without this option the imported 4.6 would be lost on save
        self::assertMatchesRegularExpression('/value="4\.6" checked/', $html);
        self::assertStringContainsString('Ponechat 4,6', $html);
    }

    public function testBookListHasEditLinkAndProtectedDeleteForm(): void
    {
        $html = $this->view->partial('admin/books', [
            'books' => [new Book('Krakatit', 'Karel Čapek', 1924, id: 3)],
            'success' => null,
            'successLink' => null,
        ]);

        self::assertStringContainsString('href="/admin/kniha/3/upravit"', $html);
        self::assertStringContainsString('action="/admin/kniha/3/smazat"', $html);
        self::assertStringContainsString('name="' . Csrf::FIELD . '"', $html);
        self::assertStringContainsString('data-confirm="Opravdu smazat knihu „Krakatit“?', $html);
    }

    /**
     * @param array<string, string> $values
     */
    private function renderForm(?Book $book, array $values): string
    {
        return $this->view->partial('admin/book-form', [
            'book' => $book,
            'values' => $values + ['title' => '', 'author' => '', 'year' => '', 'rating' => '', 'annotation' => ''],
            'errors' => [],
            'success' => null,
            'successLink' => null,
            'maxYear' => 2026,
        ]);
    }
}
