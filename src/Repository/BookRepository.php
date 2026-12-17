<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Book;
use PDO;
use PDOException;
use Throwable;

final class BookRepository implements BookStore
{
    // MariaDB error for a duplicate entry in the unique key (title, author, year)
    private const DUPLICATE_KEY_ERROR = 1062;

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
     * Saves new values of an existing book.
     *
     * @return bool False when another book already has the same title, author and year
     */
    public function update(int $id, Book $book): bool
    {
        $statement = $this->pdo->prepare(
            'UPDATE books SET title = ?, author = ?, year = ?, annotation = ?, rating = ? WHERE id = ?'
        );

        try {
            $statement->execute([$book->title, $book->author, $book->year, $book->annotation, $book->rating, $id]);
        } catch (PDOException $exception) {
            if (($exception->errorInfo[1] ?? null) === self::DUPLICATE_KEY_ERROR) {
                return false;
            }

            throw $exception;
        }

        return true;
    }

    public function delete(int $id): void
    {
        $this->pdo->prepare('DELETE FROM books WHERE id = ?')->execute([$id]);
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
