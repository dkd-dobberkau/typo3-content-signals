<?php

declare(strict_types=1);

namespace Dkd\DkdContentSignals\Tests\Functional;

use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\TestingFramework\Core\Functional\Framework\Frontend\InternalRequest;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Shared setup for tests that render frontend pages with the extension's static TypoScript.
 */
abstract class AbstractFrontendTestCase extends FunctionalTestCase
{
    protected const EXTENSION_CONSTANTS = 'EXT:dkd_content_signals/Configuration/TypoScript/constants.typoscript';
    protected const EXTENSION_SETUP = 'EXT:dkd_content_signals/Configuration/TypoScript/setup.typoscript';
    protected const FIXTURES = 'EXT:dkd_content_signals/Tests/Functional/Fixtures/';
    protected const BASE_URL = 'https://website.local';

    protected array $testExtensionsToLoad = [
        __DIR__ . '/../../',
    ];

    /**
     * @param list<string> $siteSets site sets the test site depends on
     */
    protected function setUpSite(array $siteSets = []): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/pages.csv');

        $lines = [
            'rootPageId: 1',
            "base: '" . self::BASE_URL . "/'",
            'languages:',
            '  - languageId: 0',
            '    title: English',
            '    enabled: true',
            "    base: '/'",
            '    locale: en_US.UTF-8',
        ];
        if ($siteSets !== []) {
            $lines[] = 'dependencies:';
            foreach ($siteSets as $siteSet) {
                $lines[] = '  - ' . $siteSet;
            }
        }

        $siteDirectory = $this->instancePath . '/typo3conf/sites/main';
        GeneralUtility::mkdir_deep($siteDirectory);
        GeneralUtility::writeFile($siteDirectory . '/config.yaml', implode(LF, $lines) . LF);
    }

    /**
     * @param list<string> $constantFiles
     * @param list<string> $additionalSetupFiles
     */
    protected function setUpRootPage(array $constantFiles, array $additionalSetupFiles = []): void
    {
        $this->setUpFrontendRootPage(1, [
            'constants' => $constantFiles,
            'setup' => [self::FIXTURES . 'TypoScript/page.typoscript', self::EXTENSION_SETUP, ...$additionalSetupFiles],
        ]);
    }

    protected function requestPage(string $path, array $headers = []): ResponseInterface
    {
        $request = new InternalRequest(self::BASE_URL . $path);
        foreach ($headers as $name => $value) {
            $request = $request->withAddedHeader($name, $value);
        }
        $response = $this->executeFrontendSubRequest($request);
        self::assertSame(200, $response->getStatusCode());

        return $response;
    }

    protected function renderPage(string $path): string
    {
        return (string)$this->requestPage($path)->getBody();
    }
}
