<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Book;
use PDO;
use Throwable;

final class BookRepository implements BookStore
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /**
     * @return list<Book> Sorted by title using Czech collation
     */
    public function findAll(): array
    {
        $rows = $this->pdo->query('SELECT * FROM books ORDER BY title, author')->fetchAll();

        return array_map(Book::fromRow(...), $rows);
    }

    public function find(int $id): ?Book
    {
        $statement = $this->pdo->prepare('SELECT * FROM books WHERE id = ?');
        $statement->execute([$id]);
        $row = $statement->fetch();

        return $row === false ? null : Book::fromRow($row);
    }

    /**
     * Inserts the book unless the same title, author and year already exist.
     *
     * @return int|null ID of the new book, or null for a duplicate
     */
    public function add(Book $book): ?int
    {
        // "id = id" turns a unique key collision into a no-op, so rowCount() is 0 for duplicates
        $statement = $this->pdo->prepare(
            'INSERT INTO books (title, author, year, annotation, rating)
             VALUES (?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE id = id'
        );
        $statement->execute([$book->title, $book->author, $book->year, $book->annotation, $book->rating]);

        return $statement->rowCount() === 1 ? (int) $this->pdo->lastInsertId() : null;
    }

    /**
     * Runs the callback in a transaction; rolls back and rethrows on any error.
     *
     * @template T
     * @param callable(): T $callback
     * @return T
     */
    public function transaction(callable $callback): mixed
    {
        $this->pdo->beginTransaction();

        try {
            $result = $callback();
            $this->pdo->commit();

            return $result;
        } catch (Throwable $exception) {
            $this->pdo->rollBack();

            throw $exception;
        }
    }
}
