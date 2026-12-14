<?php

declare(strict_types=1);

namespace App\Controller;

use App\Http\NotFoundException;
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
        return $this->view->render('catalog/index', [
            'title' => 'Katalog',
            'books' => $this->books->findAll(),
            'printable' => true,
        ]);
    }

    public function show(int $id): string
    {
        $book = $this->books->find($id) ?? throw new NotFoundException("Book {$id} not found");

        return $this->view->render('catalog/show', [
            'title' => $book->title,
            'book' => $book,
        ]);
    }
}
