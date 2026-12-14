<?php

declare(strict_types=1);

namespace App\Validation;

use App\Model\Book;

final readonly class ValidationResult
{
    /**
     * @param array<string, string> $errors Field name => error message
     * @param array<string, string> $values Submitted values as text, for refilling the form
     * @param Book|null             $book   The validated book, null when there are errors
     */
    public function __construct(
        public array $errors,
        public array $values,
        public ?Book $book,
    ) {
    }

    public function isValid(): bool
    {
        return $this->errors === [];
    }
}
