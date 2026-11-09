<?php

declare(strict_types=1);

namespace Dkd\DkdContentSignals\Tests\Functional\Frontend;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\TestingFramework\Core\Functional\Framework\Frontend\InternalRequest;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Renders frontend pages with the extension's static TypoScript and checks the content-signal meta tag.
 */
#[CoversNothing]
final class ContentSignalMetaTagTest extends FunctionalTestCase
{
    private const EXTENSION_CONSTANTS = 'EXT:dkd_content_signals/Configuration/TypoScript/constants.typoscript';
    private const EXTENSION_SETUP = 'EXT:dkd_content_signals/Configuration/TypoScript/setup.typoscript';
    private const FIXTURES = 'EXT:dkd_content_signals/Tests/Functional/Fixtures/';

    protected array $testExtensionsToLoad = [
        __DIR__ . '/../../../',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/pages.csv');
        $this->writeSiteConfiguration();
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

    /**
     * @param list<string> $constantFiles
     */
    private function setUpRootPage(array $constantFiles): void
    {
        $this->setUpFrontendRootPage(1, [
            'constants' => $constantFiles,
            'setup' => [self::FIXTURES . 'TypoScript/page.typoscript', self::EXTENSION_SETUP],
        ]);
    }

    private function renderPage(string $path): string
    {
        $response = $this->executeFrontendSubRequest(new InternalRequest('https://website.local' . $path));
        self::assertSame(200, $response->getStatusCode());

        return (string)$response->getBody();
    }

    private function writeSiteConfiguration(): void
    {
        $siteDirectory = $this->instancePath . '/typo3conf/sites/main';
        GeneralUtility::mkdir_deep($siteDirectory);
        GeneralUtility::writeFile($siteDirectory . '/config.yaml', implode(LF, [
            'rootPageId: 1',
            "base: 'https://website.local/'",
            'languages:',
            '  - languageId: 0',
            '    title: English',
            '    enabled: true',
            "    base: '/'",
            '    locale: en_US.UTF-8',
            '',
        ]));
    }
}
