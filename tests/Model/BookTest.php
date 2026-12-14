<?php

declare(strict_types=1);

namespace Tests\Model;

use App\Model\Book;
use PHPUnit\Framework\TestCase;

final class BookTest extends TestCase
{
    public function testFromRowConvertsDatabaseStringsToTypedValues(): void
    {
        // PDO returns numeric columns as strings
        $book = Book::fromRow([
            'id' => '7',
            'title' => 'Krakatit',
            'author' => 'Karel Čapek',
            'year' => '1924',
            'annotation' => 'Román o odpovědnosti vědce.',
            'rating' => '4.4',
        ]);

        self::assertSame(7, $book->id);
        self::assertSame('Krakatit', $book->title);
        self::assertSame('Karel Čapek', $book->author);
        self::assertSame(1924, $book->year);
        self::assertSame('Román o odpovědnosti vědce.', $book->annotation);
        self::assertSame(4.4, $book->rating);
    }

    public function testFromRowKeepsMissingOptionalValuesAsNull(): void
    {
        $book = Book::fromRow([
            'id' => '1',
            'title' => 'R.U.R.',
            'author' => 'Karel Čapek',
            'year' => '1920',
            'annotation' => null,
            'rating' => null,
        ]);

        self::assertNull($book->annotation);
        self::assertNull($book->rating);
    }
}
