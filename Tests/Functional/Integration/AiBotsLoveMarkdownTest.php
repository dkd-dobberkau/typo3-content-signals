<?php

declare(strict_types=1);

namespace Dkd\DkdContentSignals\Tests\Functional\Integration;

use Dkd\DkdContentSignals\Tests\Functional\AbstractFrontendTestCase;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;

/**
 * Requests pages as Markdown via EXT:ai_bots_love_markdown (b13) and checks
 * that the content signal reaches the front matter and the HTTP header.
 */
#[CoversNothing]
final class AiBotsLoveMarkdownTest extends AbstractFrontendTestCase
{
    private const MARKDOWN = ['Accept' => 'text/markdown'];
    // A sys_template record replaces the site set TypoScript, so the b13 setup is included explicitly.
    private const B13_SETUP = 'EXT:ai_bots_love_markdown/Configuration/Sets/ai_bots_love_markdown/setup.typoscript';

    protected array $testExtensionsToLoad = [
        __DIR__ . '/../../../',
        __DIR__ . '/../../../vendor/b13/ai-bots-love-markdown',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpSite(['b13/ai-bots-love-markdown']);
    }

    #[Test]
    public function markdownFrontMatterContainsContentSignal(): void
    {
        $this->setUpRootPage([self::EXTENSION_CONSTANTS, self::FIXTURES . 'TypoScript/opt-out-constants.typoscript'], [self::B13_SETUP]);

        $response = $this->requestPage('/override', self::MARKDOWN);

        self::assertStringStartsWith('text/markdown', $response->getHeaderLine('Content-Type'));
        self::assertStringContainsString(
            'content-signal: ai-train=no, search=yes, ai-input=yes' . LF,
            (string)$response->getBody()
        );
    }

    #[Test]
    public function markdownResponseSendsContentSignalHeader(): void
    {
        $this->setUpRootPage([self::EXTENSION_CONSTANTS], [self::B13_SETUP]);

        $response = $this->requestPage('/', self::MARKDOWN);

        self::assertStringStartsWith('text/markdown', $response->getHeaderLine('Content-Type'));
        self::assertSame('ai-train=yes, search=yes, ai-input=yes', $response->getHeaderLine('Content-Signal'));
    }

    #[Test]
    public function htmlResponseHasNoContentSignalHeader(): void
    {
        $this->setUpRootPage([self::EXTENSION_CONSTANTS], [self::B13_SETUP]);

        $response = $this->requestPage('/');

        self::assertStringStartsWith('text/html', $response->getHeaderLine('Content-Type'));
        self::assertFalse($response->hasHeader('Content-Signal'));
    }

    #[Test]
    public function injectedLegacyValuesNeverReachMarkdownOrHeader(): void
    {
        $this->setUpRootPage([self::EXTENSION_CONSTANTS], [self::B13_SETUP]);

        $response = $this->requestPage('/legacy', self::MARKDOWN);

        self::assertFalse($response->hasHeader('Content-Signal'));
        self::assertStringNotContainsString('content-signal:', (string)$response->getBody());
    }
}
