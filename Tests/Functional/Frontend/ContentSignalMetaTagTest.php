<?php

declare(strict_types=1);

namespace Dkd\DkdContentSignals\Tests\Functional\Frontend;

use Dkd\DkdContentSignals\Tests\Functional\AbstractFrontendTestCase;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;

/**
 * Renders frontend pages with the extension's static TypoScript and checks the content-signal meta tag.
 */
#[CoversNothing]
final class ContentSignalMetaTagTest extends AbstractFrontendTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpSite();
    }

    #[Test]
    public function defaultPageRendersExtensionDefaults(): void
    {
        $this->setUpRootPage([self::EXTENSION_CONSTANTS]);

        self::assertStringContainsString(
            '<meta name="content-signal" content="ai-train=yes, search=yes, ai-input=yes">',
            $this->renderPage('/')
        );
    }

    #[Test]
    public function defaultPageRendersSiteWideOptOutFromConstants(): void
    {
        $this->setUpRootPage([self::EXTENSION_CONSTANTS, self::FIXTURES . 'TypoScript/opt-out-constants.typoscript']);

        self::assertStringContainsString(
            '<meta name="content-signal" content="ai-train=no, search=yes, ai-input=no">',
            $this->renderPage('/')
        );
    }

    #[Test]
    public function pageOverridesTakePrecedenceOverConstants(): void
    {
        $this->setUpRootPage([self::EXTENSION_CONSTANTS, self::FIXTURES . 'TypoScript/opt-out-constants.typoscript']);

        self::assertStringContainsString(
            '<meta name="content-signal" content="ai-train=no, search=yes, ai-input=yes">',
            $this->renderPage('/override')
        );
    }

    #[Test]
    public function storedMarkupIsEncodedInsideTheAttribute(): void
    {
        $this->setUpRootPage([self::EXTENSION_CONSTANTS]);

        $html = $this->renderPage('/legacy');

        self::assertStringContainsString(
            '<meta name="content-signal" content="ai-train=&quot;&gt;&lt;svg/x=&#039;, search=&#039;onload=&quot;/, ai-input=/;alert(1)">',
            $html
        );
        self::assertStringNotContainsString('<svg', $html);
    }
}
