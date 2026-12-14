<?php

declare(strict_types=1);

namespace App\View;

/**
 * Typographic book covers: picks a color pair from a fixed palette based on the title,
 * so the same book always looks the same without storing any images.
 */
final class Cover
{
    /** Background / text color pairs from the UI design */
    private const PALETTE = [
        ['#2F4858', '#F3E9D2'],
        ['#E9C46A', '#2B2B2B'],
        ['#9DB4C9', '#141A33'],
        ['#1F1F24', '#F08A74'],
        ['#D9A5A0', '#3A1F1C'],
        ['#6B8F71', '#F3F6FF'],
        ['#C8412B', '#FFF4EC'],
        ['#3D405B', '#F2CC8F'],
    ];

    /**
     * @return array{background: string, text: string}
     */
    public static function colors(string $title): array
    {
        [$background, $text] = self::PALETTE[crc32($title) % count(self::PALETTE)];

        return ['background' => $background, 'text' => $text];
    }
}
