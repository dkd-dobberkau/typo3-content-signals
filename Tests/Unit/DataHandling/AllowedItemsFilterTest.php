<?php

declare(strict_types=1);

namespace Dkd\DkdContentSignals\Tests\Unit\DataHandling;

use Dkd\DkdContentSignals\DataHandling\AllowedItemsFilter;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

#[CoversClass(AllowedItemsFilter::class)]
final class AllowedItemsFilterTest extends UnitTestCase
{
    private const SIGNAL_FIELD_CONFIG = [
        'type' => 'select',
        'items' => [
            ['label' => 'Default', 'value' => ''],
            ['label' => 'Yes', 'value' => 'yes'],
            ['label' => 'No', 'value' => 'no'],
        ],
    ];

    /**
     * @return array<string, array{list<mixed>, list<string>}>
     */
    public static function valuesDataProvider(): array
    {
        return [
            'yes is kept' => [['yes'], ['yes']],
            'no is kept' => [['no'], ['no']],
            'empty default is kept' => [[''], ['']],
            'attribute breakout is dropped' => [['"><svg/x=\''], []],
            'event handler fragment is dropped' => [['\'onload="/'], []],
            'script fragment is dropped' => [['/;alert(1)'], []],
            'different case is dropped' => [['YES'], []],
            'unknown word is dropped' => [['maybe'], []],
            'integer zero is dropped' => [[0], []],
            'only allowed values survive a mixed list' => [['yes', 'evil', 'no'], ['yes', 'no']],
        ];
    }

    /**
     * @param list<mixed> $values
     * @param list<string> $expected
     */
    #[Test]
    #[DataProvider('valuesDataProvider')]
    public function filterValuesKeepsOnlyConfiguredItems(array $values, array $expected): void
    {
        $result = (new AllowedItemsFilter())->filterValues([
            'values' => $values,
            'tcaFieldConfig' => self::SIGNAL_FIELD_CONFIG,
        ]);

        self::assertSame($expected, $result);
    }

    #[Test]
    public function filterValuesDropsEverythingWhenNoItemsAreConfigured(): void
    {
        $result = (new AllowedItemsFilter())->filterValues([
            'values' => ['yes'],
            'tcaFieldConfig' => ['type' => 'select'],
        ]);

        self::assertSame([], $result);
    }
}
