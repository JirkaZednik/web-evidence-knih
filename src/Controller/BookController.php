<?php

declare(strict_types=1);

namespace App\Controller;

use App\Http\Response;
use App\Http\Session;
use App\Repository\BookRepository;
use App\Validation\BookValidator;
use App\View\View;

/**
 * Administration: adding a new book.
 */
final class BookController
{
    public function __construct(
        private readonly BookRepository $books,
        private readonly BookValidator $validator,
        private readonly Session $session,
        private readonly View $view,
    ) {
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

            $errors = ['form' => 'Tato kniha už v katalogu je (stejný název, autor i rok vydání).'];
        }

        http_response_code(422);

        return $this->renderForm(values: $result->values, errors: $errors ?? $result->errors);
    }

    /**
     * @param array<string, string> $values
     * @param array<string, string> $errors
     */
    private function renderForm(
        array $values = [],
        array $errors = [],
        ?string $success = null,
        ?string $successLink = null,
    ): string {
        return $this->view->render('admin/book-form', [
            'title' => 'Přidat knihu',
            'activeNav' => '/admin/kniha/nova',
            'values' => $values + ['title' => '', 'author' => '', 'year' => '', 'rating' => '', 'annotation' => ''],
            'errors' => $errors,
            'success' => $success,
            'successLink' => $successLink,
            'maxYear' => (int) date('Y'),
        ], 'admin/layout');
    }
}
