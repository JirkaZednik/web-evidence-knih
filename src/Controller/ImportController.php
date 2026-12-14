<?php

declare(strict_types=1);

namespace App\Controller;

use App\Http\Response;
use App\Http\Session;
use App\Import\BookImporter;
use App\Import\ImportException;
use App\View\View;

/**
 * Administration: importing books from the bundled data/books.json or an uploaded file.
 */
final class ImportController
{
    public const MAX_UPLOAD_BYTES = 2 * 1024 * 1024;
    private const RESULT_KEY = 'import.result';

    public function __construct(
        private readonly BookImporter $importer,
        private readonly Session $session,
        private readonly View $view,
        private readonly string $bundledFile,
    ) {
    }

    public function show(): string
    {
        $result = $this->session->get(self::RESULT_KEY);
        $this->session->remove(self::RESULT_KEY);

        return $this->view->render('admin/import', [
            'title' => 'Import knih',
            'activeNav' => '/admin/import',
            'result' => $result,
            'error' => $this->session->pullFlash('error'),
            'bundledName' => basename($this->bundledFile),
        ], 'admin/layout');
    }

    public function importBundled(): never
    {
        $this->run((string) file_get_contents($this->bundledFile));
    }

    public function importUpload(): never
    {
        $file = $_FILES['file'] ?? null;
        $error = $this->uploadError($file);

        if ($error !== null) {
            $this->session->flash('error', $error);
            Response::redirect('/admin/import');
        }

        $this->run((string) file_get_contents($file['tmp_name']));
    }

    /**
     * Imports and redirects back, so refreshing the result page does not import again.
     */
    private function run(string $json): never
    {
        try {
            $this->session->set(self::RESULT_KEY, $this->importer->import($json));
        } catch (ImportException $exception) {
            $this->session->flash('error', $exception->getMessage());
        }

        Response::redirect('/admin/import');
    }

    /**
     * @param array<string, mixed>|null $file Entry from $_FILES
     */
    private function uploadError(?array $file): ?string
    {
        return match (true) {
            $file === null || $file['error'] === UPLOAD_ERR_NO_FILE
                => 'Vyberte soubor, který chcete nahrát.',
            in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
                || $file['size'] > self::MAX_UPLOAD_BYTES
                => 'Soubor je větší než 2 MB.',
            $file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])
                => 'Soubor se nepodařilo nahrát. Zkuste to prosím znovu.',
            strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'json'
                => 'Nahrajte soubor ve formátu JSON (přípona .json).',
            default => null,
        };
    }
}
