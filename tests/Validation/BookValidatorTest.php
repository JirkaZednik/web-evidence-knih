<?php

declare(strict_types=1);

namespace Tests\Validation;

use App\Validation\BookValidator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class BookValidatorTest extends TestCase
{
    private BookValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new BookValidator(currentYear: 2026);
    }

    /**
     * @return array<string, mixed>
     */
    private static function validInput(array $overrides = []): array
    {
        return [
            'title' => 'Krakatit',
            'author' => 'Karel Čapek',
            'year' => '1924',
            'rating' => '4.4',
            'annotation' => 'Román o odpovědnosti vědce.',
            ...$overrides,
        ];
    }

    public function testValidInputProducesBook(): void
    {
        $result = $this->validator->validate(self::validInput());

        self::assertTrue($result->isValid());
        self::assertSame([], $result->errors);
        self::assertSame('Krakatit', $result->book->title);
        self::assertSame('Karel Čapek', $result->book->author);
        self::assertSame(1924, $result->book->year);
        self::assertSame(4.4, $result->book->rating);
        self::assertSame('Román o odpovědnosti vědce.', $result->book->annotation);
    }

    public function testTrimsWhitespace(): void
    {
        $result = $this->validator->validate(self::validInput(['title' => '  Krakatit  ', 'author' => "\tKarel Čapek\n"]));

        self::assertSame('Krakatit', $result->book->title);
        self::assertSame('Karel Čapek', $result->book->author);
    }

    public function testNormalizesLineBreaksSoBrowserAndServerCountTheSame(): void
    {
        // Browsers submit textarea line breaks as \r\n but count them as one character
        $annotation = str_repeat('a', 999) . "\r\n" . str_repeat('b', 1000);

        $result = $this->validator->validate(self::validInput(['annotation' => $annotation]));

        self::assertTrue($result->isValid());
        self::assertSame(str_repeat('a', 999) . "\n" . str_repeat('b', 1000), $result->book->annotation);
    }

    public function testTreatsBooleanValuesAsMissing(): void
    {
        // JSON true must not turn into the text "1"
        self::assertSame(
            ['title' => 'Zadejte název knihy.'],
            $this->validator->validate(self::validInput(['title' => true]))->errors,
        );
        self::assertNull($this->validator->validate(self::validInput(['rating' => true]))->book->rating);
    }

    public function testOptionalFieldsMayBeEmpty(): void
    {
        $result = $this->validator->validate(self::validInput(['rating' => '', 'annotation' => '   ']));

        self::assertTrue($result->isValid());
        self::assertNull($result->book->rating);
        self::assertNull($result->book->annotation);
    }

    public function testOptionalFieldsMayBeMissing(): void
    {
        $result = $this->validator->validate(['title' => 'R.U.R.', 'author' => 'Karel Čapek', 'year' => 1920]);

        self::assertTrue($result->isValid());
        self::assertNull($result->book->rating);
        self::assertNull($result->book->annotation);
    }

    public function testAcceptsNativeJsonTypes(): void
    {
        $result = $this->validator->validate(self::validInput(['year' => 1924, 'rating' => 4]));

        self::assertTrue($result->isValid());
        self::assertSame(1924, $result->book->year);
        self::assertSame(4.0, $result->book->rating);
    }

    public function testAcceptsCzechDecimalComma(): void
    {
        $result = $this->validator->validate(self::validInput(['rating' => '4,5']));

        self::assertSame(4.5, $result->book->rating);
    }

    public function testRoundsRatingToOneDecimal(): void
    {
        $result = $this->validator->validate(self::validInput(['rating' => '4.46']));

        self::assertSame(4.5, $result->book->rating);
    }

    /**
     * @return iterable<string, array{string, mixed, string}>
     */
    public static function invalidInputs(): iterable
    {
        yield 'missing title' => ['title', '', 'Zadejte název knihy.'];
        yield 'whitespace title' => ['title', '   ', 'Zadejte název knihy.'];
        yield 'title not text' => ['title', ['x'], 'Zadejte název knihy.'];
        yield 'long title' => ['title', str_repeat('a', 256), 'Název může mít nejvýše 255 znaků.'];
        yield 'missing author' => ['author', '', 'Zadejte autora.'];
        yield 'long author' => ['author', str_repeat('á', 256), 'Jméno autora může mít nejvýše 255 znaků.'];
        yield 'missing year' => ['year', '', 'Zadejte rok vydání.'];
        yield 'year with text' => ['year', '19x4', 'Rok vydání musí být celé číslo.'];
        yield 'decimal year' => ['year', '1924.5', 'Rok vydání musí být celé číslo.'];
        yield 'year too old' => ['year', '1449', 'Zadejte rok mezi 1450 a 2026.'];
        yield 'year in future' => ['year', '2027', 'Zadejte rok mezi 1450 a 2026.'];
        yield 'rating text' => ['rating', 'výborná', 'Hodnocení musí být číslo od 0 do 5.'];
        yield 'rating too high' => ['rating', '5.5', 'Hodnocení musí být číslo od 0 do 5.'];
        yield 'negative rating' => ['rating', '-1', 'Hodnocení musí být číslo od 0 do 5.'];
        yield 'long annotation' => ['annotation', str_repeat('ž', 2001), 'Anotace může mít nejvýše 2000 znaků.'];
    }

    #[DataProvider('invalidInputs')]
    public function testRejectsInvalidField(string $field, mixed $value, string $message): void
    {
        $result = $this->validator->validate(self::validInput([$field => $value]));

        self::assertFalse($result->isValid());
        self::assertNull($result->book);
        self::assertSame([$field => $message], $result->errors);
    }

    public function testBoundaryValuesAreValid(): void
    {
        $result = $this->validator->validate(self::validInput([
            'title' => str_repeat('á', 255),
            'year' => '2026',
            'rating' => '0',
            'annotation' => str_repeat('ž', 2000),
        ]));

        self::assertTrue($result->isValid());
    }

    public function testReportsAllErrorsAtOnce(): void
    {
        $result = $this->validator->validate([]);

        self::assertSame(['title', 'author', 'year'], array_keys($result->errors));
    }

    public function testKeepsSubmittedValuesForRefillingTheForm(): void
    {
        $result = $this->validator->validate(self::validInput(['year' => '2936']));

        self::assertSame('2936', $result->values['year']);
        self::assertSame('Krakatit', $result->values['title']);
    }
}
