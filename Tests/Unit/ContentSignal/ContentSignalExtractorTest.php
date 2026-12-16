<?php

declare(strict_types=1);

namespace Dkd\DkdContentSignals\Tests\Unit\ContentSignal;

use Dkd\DkdContentSignals\ContentSignal\ContentSignalExtractor;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

#[CoversClass(ContentSignalExtractor::class)]
final class ContentSignalExtractorTest extends UnitTestCase
{
    /**
     * @return array<string, array{string, ?string}>
     */
    public static function htmlDataProvider(): array
    {
        return [
            'rendered tag' => [
                '<head><meta name="content-signal" content="ai-train=no, search=yes, ai-input=yes"></head>',
                'ai-train=no, search=yes, ai-input=yes',
            ],
            'attribute order, quotes and case do not matter' => [
                "<META content='AI-Train=No,search=yes' NAME='Content-Signal' />",
                'ai-train=no, search=yes',
            ],
            'other meta tags are ignored' => [
                '<meta name="description" content="ai-train=no"><meta name="content-signal" content="search=yes">',
                'search=yes',
            ],
            'unknown signals and values are dropped' => [
                '<meta name="content-signal" content="ai-train=maybe, foo=yes, search=no">',
                'search=no',
            ],
            'duplicates keep the first value' => [
                '<meta name="content-signal" content="search=no, search=yes">',
                'search=no',
            ],
            'encoded markup is not valid' => [
                '<meta name="content-signal" content="ai-train=&quot;&gt;&lt;svg/x=&#039;, search=&#039;onload=&quot;/, ai-input=/;alert(1)">',
                null,
            ],
            'header injection is not valid' => [
                "<meta name=\"content-signal\" content=\"ai-train=yes\r\nSet-Cookie: x=1\">",
                null,
            ],
            'empty values from TypoScript are not valid' => [
                '<meta name="content-signal" content="ai-train=, search=, ai-input=">',
                null,
            ],
            'no tag' => [
                '<head><title>x</title></head>',
                null,
            ],
        ];
    }

    #[Test]
    #[DataProvider('htmlDataProvider')]
    public function fromHtmlReturnsOnlyValidSignals(string $html, ?string $expected): void
    {
        self::assertSame($expected, (new ContentSignalExtractor())->fromHtml($html));
    }
}
