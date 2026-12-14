<?php

declare(strict_types=1);

namespace App\Import;

use App\Repository\BookStore;
use App\Validation\BookValidator;
use JsonException;

/**
 * Imports books from JSON: a list of objects with title, author, year, annotation and rating
 * (optionally wrapped as {"books": [...]}). Every record goes through the same validator
 * as the admin form; invalid records and duplicates are reported, the rest is imported.
 */
final class BookImporter
{
    private const UTF8_BOM = "\xEF\xBB\xBF";

    public function __construct(
        private readonly BookStore $store,
        private readonly BookValidator $validator,
    ) {
    }

    /**
     * @throws ImportException When the file is not a usable list of books
     */
    public function import(string $json): ImportResult
    {
        $records = $this->decode($json);

        // One transaction: a database error leaves the catalog unchanged
        return $this->store->transaction(function () use ($records): ImportResult {
            $added = 0;
            $skipped = [];
            $invalid = [];

            foreach ($records as $index => $record) {
                $position = $index + 1;

                if (!is_array($record)) {
                    $invalid[] = new ImportIssue($position, '', 'Záznam neobsahuje údaje o knize.');
                    continue;
                }

                $result = $this->validator->validate($record);

                if (!$result->isValid()) {
                    $invalid[] = new ImportIssue($position, $result->values['title'], implode(' ', $result->errors));
                } elseif ($this->store->add($result->book) === null) {
                    $skipped[] = new ImportIssue($position, $result->book->title, 'Kniha už v katalogu je.');
                } else {
                    $added++;
                }
            }

            return new ImportResult($added, $skipped, $invalid);
        });
    }

    /**
     * @return list<mixed>
     */
    private function decode(string $json): array
    {
        if (str_starts_with($json, self::UTF8_BOM)) {
            $json = substr($json, strlen(self::UTF8_BOM));
        }

        try {
            $data = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            throw new ImportException('Soubor neobsahuje platný JSON.');
        }

        $records = is_array($data) && isset($data['books']) ? $data['books'] : $data;

        if (!is_array($records) || !array_is_list($records)) {
            throw new ImportException('Soubor musí obsahovat seznam knih.');
        }

        if ($records === []) {
            throw new ImportException('Soubor neobsahuje žádné knihy.');
        }

        return $records;
    }
}
