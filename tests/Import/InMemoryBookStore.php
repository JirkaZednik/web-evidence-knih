<?php

declare(strict_types=1);

namespace Tests\Import;

use App\Model\Book;
use App\Repository\BookStore;
use Throwable;

/**
 * Test double behaving like BookRepository: rejects duplicates and rolls back failed transactions.
 */
final class InMemoryBookStore implements BookStore
{
    /** @var array<string, Book> */
    public array $books = [];

    public function add(Book $book): ?int
    {
        $key = "{$book->title}|{$book->author}|{$book->year}";

        if (isset($this->books[$key])) {
            return null;
        }

        $this->books[$key] = $book;

        return count($this->books);
    }

    public function transaction(callable $callback): mixed
    {
        $snapshot = $this->books;

        try {
            return $callback();
        } catch (Throwable $exception) {
            $this->books = $snapshot;

            throw $exception;
        }
    }
}
