<?php

declare(strict_types=1);

namespace Tests\View;

use App\View\Cover;
use PHPUnit\Framework\TestCase;

final class CoverTest extends TestCase
{
    public function testSameTitleAlwaysGetsSameColors(): void
    {
        self::assertSame(Cover::colors('Krakatit'), Cover::colors('Krakatit'));
    }

    public function testReturnsHexColorPair(): void
    {
        $colors = Cover::colors('Válka s mloky');

        self::assertMatchesRegularExpression('/^#[0-9A-F]{6}$/', $colors['background']);
        self::assertMatchesRegularExpression('/^#[0-9A-F]{6}$/', $colors['text']);
    }

    public function testDifferentTitlesUseMoreThanOneColor(): void
    {
        $backgrounds = array_map(
            static fn (string $title): string => Cover::colors($title)['background'],
            ['Krakatit', 'Babička', 'Saturnin', 'Proces', 'Hobit', '1984', 'Žert', 'R.U.R.'],
        );

        self::assertGreaterThan(1, count(array_unique($backgrounds)));
    }
}
