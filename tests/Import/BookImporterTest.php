<?php

declare(strict_types=1);

namespace Tests\Import;

use App\Import\BookImporter;
use App\Import\ImportException;
use App\Model\Book;
use App\Validation\BookValidator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class BookImporterTest extends TestCase
{
    private InMemoryBookStore $store;
    private BookImporter $importer;

    protected function setUp(): void
    {
        $this->store = new InMemoryBookStore();
        $this->importer = new BookImporter($this->store, new BookValidator(currentYear: 2026));
    }

    private static function json(mixed $data): string
    {
        return json_encode($data, JSON_UNESCAPED_UNICODE);
    }

    public function testImportsValidBooks(): void
    {
        $result = $this->importer->import(self::json([
            ['title' => 'Krakatit', 'author' => 'Karel Čapek', 'year' => 1924, 'annotation' => 'Román.', 'rating' => 4.4],
            ['title' => 'Babička', 'author' => 'Božena Němcová', 'year' => 1855],
        ]));

        self::assertSame(2, $result->added);
        self::assertSame([], $result->skipped);
        self::assertSame([], $result->invalid);
        self::assertCount(2, $this->store->books);
    }

    public function testImportsTheBundledFile(): void
    {
        $result = $this->importer->import(file_get_contents(dirname(__DIR__, 2) . '/data/books.json'));

        self::assertSame(22, $result->added);
        self::assertSame([], $result->invalid);
    }

    public function testSkipsBooksAlreadyInCatalog(): void
    {
        $this->store->add(new Book('Krakatit', 'Karel Čapek', 1924));

        $result = $this->importer->import(self::json([
            ['title' => 'Krakatit', 'author' => 'Karel Čapek', 'year' => 1924],
        ]));

        self::assertSame(0, $result->added);
        self::assertCount(1, $result->skipped);
        self::assertSame(1, $result->skipped[0]->position);
        self::assertSame('Krakatit', $result->skipped[0]->title);
        self::assertSame('Kniha už v katalogu je.', $result->skipped[0]->reason);
    }

    public function testSkipsDuplicatesWithinTheSameFile(): void
    {
        $result = $this->importer->import(self::json([
            ['title' => 'Krakatit', 'author' => 'Karel Čapek', 'year' => 1924],
            ['title' => 'KRAKATIT', 'author' => 'karel čapek', 'year' => 1924],
        ]));

        self::assertSame(1, $result->added);
        self::assertSame(2, $result->skipped[0]->position);
        self::assertSame('Záznam je v souboru vícekrát.', $result->skipped[0]->reason);
    }

    public function testReportsInvalidRecordsAndImportsTheRest(): void
    {
        $result = $this->importer->import(self::json([
            ['title' => 'Krakatit', 'author' => 'Karel Čapek', 'year' => 1924],
            ['title' => 'Bez autora', 'year' => 2000],
            ['title' => 'Budoucnost', 'author' => 'Někdo', 'year' => 3000, 'rating' => 9],
            'není objekt',
        ]));

        self::assertSame(1, $result->added);
        self::assertCount(3, $result->invalid);

        self::assertSame(2, $result->invalid[0]->position);
        self::assertSame('Bez autora', $result->invalid[0]->title);
        self::assertSame('Zadejte autora.', $result->invalid[0]->reason);

        // All errors of one record are listed together
        self::assertSame('Zadejte rok mezi 1450 a 2026. Hodnocení musí být číslo od 0 do 5.', $result->invalid[1]->reason);

        self::assertSame(4, $result->invalid[2]->position);
        self::assertSame('', $result->invalid[2]->title);
        self::assertSame('Záznam neobsahuje údaje o knize.', $result->invalid[2]->reason);
    }

    public function testListsAllIssuesInFileOrder(): void
    {
        $this->store->add(new Book('Krakatit', 'Karel Čapek', 1924));

        $result = $this->importer->import(self::json([
            ['title' => 'Bez autora', 'year' => 2000],
            ['title' => 'Krakatit', 'author' => 'Karel Čapek', 'year' => 1924],
            ['title' => 'Bez roku', 'author' => 'X'],
        ]));

        self::assertSame([1, 2, 3], array_map(static fn ($issue): int => $issue->position, $result->issues()));
    }

    public function testAcceptsListWrappedInBooksKey(): void
    {
        $result = $this->importer->import(self::json([
            'books' => [['title' => 'R.U.R.', 'author' => 'Karel Čapek', 'year' => 1920]],
        ]));

        self::assertSame(1, $result->added);
    }

    public function testIgnoresUtf8ByteOrderMark(): void
    {
        $result = $this->importer->import("\xEF\xBB\xBF" . self::json([
            ['title' => 'R.U.R.', 'author' => 'Karel Čapek', 'year' => 1920],
        ]));

        self::assertSame(1, $result->added);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function unusableFiles(): iterable
    {
        yield 'broken JSON' => ['[{"title": "Krakatit",', 'Soubor neobsahuje platný JSON.'];
        yield 'empty file' => ['', 'Soubor neobsahuje platný JSON.'];
        yield 'single object' => ['{"title": "Krakatit"}', 'Soubor musí obsahovat seznam knih.'];
        yield 'scalar' => ['42', 'Soubor musí obsahovat seznam knih.'];
        yield 'empty list' => ['[]', 'Soubor neobsahuje žádné knihy.'];
    }

    #[DataProvider('unusableFiles')]
    public function testRejectsUnusableFile(string $json, string $message): void
    {
        $this->expectException(ImportException::class);
        $this->expectExceptionMessage($message);

        $this->importer->import($json);
    }
}
