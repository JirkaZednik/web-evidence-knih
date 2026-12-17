<?php

declare(strict_types=1);

namespace App\Controller;

use App\Http\NotFoundException;
use App\Http\Response;
use App\Http\Session;
use App\Model\Book;
use App\Repository\BookRepository;
use App\Validation\BookValidator;
use App\View\View;

/**
 * Administration: list of books, adding, editing and deleting a book.
 */
final class BookController
{
    private const DUPLICATE_ERROR = 'Tato kniha už v katalogu je (stejný název, autor i rok vydání).';

    public function __construct(
        private readonly BookRepository $books,
        private readonly BookValidator $validator,
        private readonly Session $session,
        private readonly View $view,
    ) {
    }

    public function index(): string
    {
        return $this->view->render('admin/books', [
            'title' => 'Správa knih',
            'activeNav' => '/admin/knihy',
            'books' => $this->books->findAll(),
            'success' => $this->session->pullFlash('success'),
            'successLink' => $this->session->pullFlash('successLink'),
        ], 'admin/layout');
    }

    public function create(): string
    {
        return $this->renderForm(
            success: $this->session->pullFlash('success'),
            successLink: $this->session->pullFlash('successLink'),
        );
    }

    public function store(): string
    {
        $result = $this->validator->validate($_POST);

        if ($result->isValid()) {
            $id = $this->books->add($result->book);

            if ($id !== null) {
                // Post/Redirect/Get: refreshing the page will not add the book twice
                $this->session->flash('success', "Kniha „{$result->book->title}“ byla přidána do katalogu.");
                $this->session->flash('successLink', "/kniha/{$id}");
                Response::redirect('/admin/kniha/nova');
            }

            $errors = ['form' => self::DUPLICATE_ERROR];
        }

        http_response_code(422);

        return $this->renderForm(values: $result->values, errors: $errors ?? $result->errors);
    }

    public function edit(string $id): string
    {
        $book = $this->findOrFail($id);

        return $this->renderForm(book: $book, values: [
            'title' => $book->title,
            'author' => $book->author,
            'year' => (string) $book->year,
            // Imported ratings can be decimal (4.6); the form keeps them as an extra option
            'rating' => $book->rating !== null ? (string) $book->rating : '',
            'annotation' => $book->annotation ?? '',
        ]);
    }

    public function update(string $id): string
    {
        $book = $this->findOrFail($id);
        $result = $this->validator->validate($_POST);

        if ($result->isValid()) {
            if ($this->books->update($book->id, $result->book)) {
                $this->session->flash('success', "Změny knihy „{$result->book->title}“ byly uloženy.");
                $this->session->flash('successLink', "/kniha/{$book->id}");
                Response::redirect('/admin/knihy');
            }

            $errors = ['form' => self::DUPLICATE_ERROR];
        }

        http_response_code(422);

        return $this->renderForm(book: $book, values: $result->values, errors: $errors ?? $result->errors);
    }

    public function delete(string $id): never
    {
        $book = $this->findOrFail($id);
        $this->books->delete($book->id);

        $this->session->flash('success', "Kniha „{$book->title}“ byla smazána.");
        Response::redirect('/admin/knihy');
    }

    private function findOrFail(string $id): Book
    {
        return $this->books->find((int) $id) ?? throw new NotFoundException();
    }

    /**
     * One form for adding ($book null) and editing a book.
     *
     * @param array<string, string> $values
     * @param array<string, string> $errors
     */
    private function renderForm(
        ?Book $book = null,
        array $values = [],
        array $errors = [],
        ?string $success = null,
        ?string $successLink = null,
    ): string {
        return $this->view->render('admin/book-form', [
            'title' => $book === null ? 'Přidat knihu' : 'Upravit knihu',
            'activeNav' => $book === null ? '/admin/kniha/nova' : '/admin/knihy',
            'book' => $book,
            'values' => $values + ['title' => '', 'author' => '', 'year' => '', 'rating' => '', 'annotation' => ''],
            'errors' => $errors,
            'success' => $success,
            'successLink' => $successLink,
            'maxYear' => (int) date('Y'),
        ], 'admin/layout');
    }
}
