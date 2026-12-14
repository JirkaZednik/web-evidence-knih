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
}
