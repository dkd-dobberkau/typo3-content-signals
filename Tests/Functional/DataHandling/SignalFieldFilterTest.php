<?php

declare(strict_types=1);

namespace Dkd\DkdContentSignals\Tests\Functional\DataHandling;

use Dkd\DkdContentSignals\DataHandling\AllowedItemsFilter;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\CMS\Core\Localization\LanguageServiceFactory;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Saves page records through the real DataHandler and checks what ends up in the database.
 */
#[CoversClass(AllowedItemsFilter::class)]
final class SignalFieldFilterTest extends FunctionalTestCase
{
    private const SIGNAL_FIELDS = [
        'tx_dkdcontentsignals_ai_train',
        'tx_dkdcontentsignals_search',
        'tx_dkdcontentsignals_ai_input',
    ];

    protected array $testExtensionsToLoad = [
        __DIR__ . '/../../../',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/pages.csv');
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/be_users.csv');
        $backendUser = $this->setUpBackendUser(1);
        $GLOBALS['LANG'] = $this->get(LanguageServiceFactory::class)->createFromUserPreferences($backendUser);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function submittedValueDataProvider(): array
    {
        return [
            'yes is stored' => ['yes', 'yes'],
            'no is stored' => ['no', 'no'],
            'default is stored' => ['', ''],
            'attribute breakout falls back to default' => ['"><svg/x=\'', ''],
            'event handler fragment falls back to default' => ['\'onload="/', ''],
            'script fragment falls back to default' => ['/;alert(1)', ''],
            'unknown value falls back to default' => ['maybe', ''],
        ];
    }

    #[Test]
    #[DataProvider('submittedValueDataProvider')]
    public function dataHandlerStoresOnlyConfiguredSignalValues(string $submitted, string $expected): void
    {
        $this->savePage(2, array_fill_keys(self::SIGNAL_FIELDS, $submitted));

        $row = $this->getConnectionPool()->getConnectionForTable('pages')
            ->select(self::SIGNAL_FIELDS, 'pages', ['uid' => 2])
            ->fetchAssociative();

        self::assertSame(array_fill_keys(self::SIGNAL_FIELDS, $expected), $row);
    }

    #[Test]
    public function invalidValueReplacesPreviouslyStoredValueWithDefault(): void
    {
        $this->savePage(2, ['tx_dkdcontentsignals_ai_train' => 'yes']);
        $this->savePage(2, ['tx_dkdcontentsignals_ai_train' => '/;alert(1)']);

        $value = $this->getConnectionPool()->getConnectionForTable('pages')
            ->select(['tx_dkdcontentsignals_ai_train'], 'pages', ['uid' => 2])
            ->fetchOne();

        self::assertSame('', $value);
    }

    /**
     * @param array<string, string> $fields
     */
    private function savePage(int $uid, array $fields): void
    {
        $dataHandler = GeneralUtility::makeInstance(DataHandler::class);
        $dataHandler->start(['pages' => [$uid => $fields]], []);
        $dataHandler->process_datamap();
        self::assertSame([], $dataHandler->errorLog);
    }
}
