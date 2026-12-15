<?php

declare(strict_types=1);

namespace Tests\View;

use PHPUnit\Framework\TestCase;

final class HelpersTest extends TestCase
{
    public function testEscapesHtml(): void
    {
        self::assertSame(
            '&lt;script&gt;alert(&quot;x&quot;)&lt;/script&gt; &amp; &#039;',
            e('<script>alert("x")</script> & \''),
        );
    }

    public function testEscapesNumbersAndNull(): void
    {
        self::assertSame('1924', e(1924));
        self::assertSame('', e(null));
    }

    public function testFormatsRatingWithCzechDecimalComma(): void
    {
        self::assertSame('4,4', format_rating(4.4));
        self::assertSame('5,0', format_rating(5.0));
    }

    public function testPicksCzechPluralForm(): void
    {
        $forms = ['titul', 'tituly', 'titulů'];

        self::assertSame('titulů', czech_plural(0, ...$forms));
        self::assertSame('titul', czech_plural(1, ...$forms));
        self::assertSame('tituly', czech_plural(2, ...$forms));
        self::assertSame('tituly', czech_plural(4, ...$forms));
        self::assertSame('titulů', czech_plural(5, ...$forms));
        self::assertSame('titulů', czech_plural(22, ...$forms));
    }

    public function testAppendsFileVersionToAssetUrl(): void
    {
        self::assertMatchesRegularExpression('#^/favicon\.svg\?v=\d+$#', asset('/favicon.svg'));
        self::assertSame('/missing.css', asset('/missing.css'));
    }
}
