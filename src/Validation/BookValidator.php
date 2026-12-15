<?php

declare(strict_types=1);

namespace App\Validation;

use App\Model\Book;

/**
 * Validates book data from the admin form and from the JSON import (same rules for both).
 */
final class BookValidator
{
    public const MIN_YEAR = 1450;
    public const MAX_TEXT_LENGTH = 255;
    public const MAX_ANNOTATION_LENGTH = 2000;
    public const MAX_RATING = 5;

    public function __construct(private readonly int $currentYear)
    {
    }

    /**
     * @param array<string, mixed> $input Raw values (form strings or decoded JSON)
     */
    public function validate(array $input): ValidationResult
    {
        $values = array_map(
            self::toText(...),
            array_intersect_key($input, array_flip(['title', 'author', 'year', 'rating', 'annotation'])),
        );
        $values += ['title' => '', 'author' => '', 'year' => '', 'rating' => '', 'annotation' => ''];

        $errors = array_filter([
            'title' => $this->requiredText($values['title'], 'Zadejte název knihy.', 'Název'),
            'author' => $this->requiredText($values['author'], 'Zadejte autora.', 'Jméno autora'),
            'year' => $this->yearError($values['year']),
            'rating' => $this->ratingError($values['rating']),
            'annotation' => mb_strlen($values['annotation']) > self::MAX_ANNOTATION_LENGTH
                ? 'Anotace může mít nejvýše ' . self::MAX_ANNOTATION_LENGTH . ' znaků.'
                : null,
        ]);

        $book = $errors === [] ? new Book(
            title: $values['title'],
            author: $values['author'],
            year: (int) $values['year'],
            annotation: $values['annotation'] !== '' ? $values['annotation'] : null,
            rating: $values['rating'] !== '' ? round(self::toNumber($values['rating']), 1) : null,
        ) : null;

        return new ValidationResult($errors, $values, $book);
    }

    private function requiredText(string $value, string $missingMessage, string $label): ?string
    {
        return match (true) {
            $value === '' => $missingMessage,
            mb_strlen($value) > self::MAX_TEXT_LENGTH => "{$label} může mít nejvýše " . self::MAX_TEXT_LENGTH . ' znaků.',
            default => null,
        };
    }

    private function yearError(string $year): ?string
    {
        return match (true) {
            $year === '' => 'Zadejte rok vydání.',
            !ctype_digit($year) => 'Rok vydání musí být celé číslo.',
            (int) $year < self::MIN_YEAR || (int) $year > $this->currentYear
                => 'Zadejte rok mezi ' . self::MIN_YEAR . " a {$this->currentYear}.",
            default => null,
        };
    }

    private function ratingError(string $rating): ?string
    {
        if ($rating === '') {
            return null;
        }

        $number = self::toNumber($rating);

        return is_nan($number) || $number < 0 || $number > self::MAX_RATING
            ? 'Hodnocení musí být číslo od 0 do ' . self::MAX_RATING . '.'
            : null;
    }

    /**
     * Converts a raw value to trimmed text with "\n" line breaks (browsers submit "\r\n").
     * Anything other than a string or number (arrays, booleans from JSON) becomes empty.
     */
    private static function toText(mixed $value): string
    {
        if (!is_string($value) && !is_int($value) && !is_float($value)) {
            return '';
        }

        return trim(str_replace(["\r\n", "\r"], "\n", (string) $value));
    }

    /**
     * Parses a number written with a decimal point or a Czech decimal comma; NAN when invalid.
     */
    private static function toNumber(string $value): float
    {
        $normalized = str_replace(',', '.', $value);

        return is_numeric($normalized) ? (float) $normalized : NAN;
    }
}
