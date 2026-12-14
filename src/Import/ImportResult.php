<?php

declare(strict_types=1);

namespace App\Import;

final readonly class ImportResult
{
    /**
     * @param list<ImportIssue> $skipped Books already in the catalog
     * @param list<ImportIssue> $invalid Records that failed validation
     */
    public function __construct(
        public int $added,
        public array $skipped,
        public array $invalid,
    ) {
    }

    /**
     * Skipped and invalid records together, in the order they appear in the file.
     *
     * @return list<ImportIssue>
     */
    public function issues(): array
    {
        $issues = [...$this->invalid, ...$this->skipped];
        usort($issues, static fn (ImportIssue $a, ImportIssue $b): int => $a->position <=> $b->position);

        return $issues;
    }
}
