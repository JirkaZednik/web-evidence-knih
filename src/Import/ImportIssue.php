<?php

declare(strict_types=1);

namespace App\Import;

/**
 * A record that was not imported.
 */
final readonly class ImportIssue
{
    /**
     * @param int    $position 1-based position of the record in the file
     * @param string $title    Book title if the record has one, otherwise empty
     */
    public function __construct(
        public int $position,
        public string $title,
        public string $reason,
    ) {
    }
}
