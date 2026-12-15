<?php

declare(strict_types=1);

namespace App\Controller;

use App\Http\NotFoundException;
use App\Model\Book;
use App\Repository\BookRepository;
use App\View\View;

/**
 * Public part: book list and book detail.
 */
final class CatalogController
{
    public function __construct(
        private readonly BookRepository $books,
        private readonly View $view,
    ) {
    }

    public function index(): string
    {
        $books = $this->books->findAll();

        return $this->view->render('catalog/index', [
            'title' => 'Katalog',
            'books' => $books,
            'topRated' => self::topRated($books),
            'printable' => $books !== [],
        ]);
    }

    public function show(int $id): string
    {
        $book = $this->books->find($id) ?? throw new NotFoundException("Book {$id} not found");

        return $this->view->render('catalog/show', [
            'title' => $book->title,
            'description' => mb_strimwidth($book->annotation ?? "{$book->title} – {$book->author}, {$book->year}", 0, 160, '…'),
            'book' => $book,
        ]);
    }

    /**
     * Highest-rated books for the featured section. Ties keep the alphabetical order of the list
     * (usort is stable); a small catalog gets none, the section would only repeat it.
     *
     * @param list<Book> $books
     * @return list<Book>
     */
    private static function topRated(array $books, int $limit = 3): array
    {
        if (count($books) <= 2 * $limit) {
            return [];
        }

        $rated = array_filter($books, static fn (Book $book): bool => $book->rating !== null);
        usort($rated, static fn (Book $a, Book $b): int => $b->rating <=> $a->rating);

        return array_slice($rated, 0, $limit);
    }
}
