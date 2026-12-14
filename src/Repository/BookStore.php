<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Book;

/**
 * Write access to the catalog needed by the import (lets tests use an in-memory store).
 */
interface BookStore
{
    /**
     * @return int|null ID of the new book, or null when the book already exists
     */
    public function add(Book $book): ?int;

    /**
     * @template T
     * @param callable(): T $callback
     * @return T
     */
    public function transaction(callable $callback): mixed;
}
