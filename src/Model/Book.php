<?php

declare(strict_types=1);

namespace App\Model;

final readonly class Book
{
    public function __construct(
        public string $title,
        public string $author,
        public int $year,
        public ?string $annotation = null,
        public ?float $rating = null,
        public ?int $id = null,
    ) {
    }

    /**
     * @param array<string, mixed> $row Row from the `books` table
     */
    public static function fromRow(array $row): self
    {
        return new self(
            title: (string) $row['title'],
            author: (string) $row['author'],
            year: (int) $row['year'],
            annotation: $row['annotation'] ?? null,
            rating: isset($row['rating']) ? (float) $row['rating'] : null,
            id: (int) $row['id'],
        );
    }
}
