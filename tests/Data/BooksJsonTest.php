<?php

declare(strict_types=1);

namespace Tests\Data;

use PHPUnit\Framework\TestCase;

/**
 * Guards the bundled data/books.json against typos that would break the import.
 */
final class BooksJsonTest extends TestCase
{
    /** @var list<array<string, mixed>> */
    private array $books;

    protected function setUp(): void
    {
        $json = file_get_contents(dirname(__DIR__, 2) . '/data/books.json');
        $this->books = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
    }

    public function testContainsListOfBooks(): void
    {
        self::assertTrue(array_is_list($this->books));
        self::assertGreaterThanOrEqual(20, count($this->books));
    }

    public function testEveryBookHasValidFields(): void
    {
        foreach ($this->books as $index => $book) {
            $label = "Book #{$index}";

            self::assertIsString($book['title'] ?? null, $label);
            self::assertNotSame('', trim($book['title']), $label);
            self::assertIsString($book['author'] ?? null, $label);
            self::assertNotSame('', trim($book['author']), $label);
            self::assertIsInt($book['year'] ?? null, $label);
            self::assertIsString($book['annotation'] ?? null, $label);
            self::assertIsNumeric($book['rating'] ?? null, $label);
            self::assertGreaterThanOrEqual(0, $book['rating'], $label);
            self::assertLessThanOrEqual(5, $book['rating'], $label);
        }
    }

    public function testHasNoDuplicates(): void
    {
        $keys = array_map(
            static fn (array $book): string => "{$book['title']}|{$book['author']}|{$book['year']}",
            $this->books,
        );

        self::assertSame($keys, array_unique($keys));
    }
}
