<?php

declare(strict_types=1);

namespace Dkd\DkdContentSignals\DataHandling;

/**
 * DataHandler filter for static select fields.
 *
 * TYPO3's DataHandler does not check submitted values of static select fields
 * against their TCA "items"; the item list only restricts the FormEngine UI.
 * Registered as TCA "filter", this drops every value that is not a configured
 * item, so DataHandler stores the field default instead.
 */
final class AllowedItemsFilter
{
    /**
     * @param array{values: array<int|string, mixed>, tcaFieldConfig: array<string, mixed>} $parameters
     * @return list<string>
     */
    public function filterValues(array $parameters): array
    {
        $allowedValues = array_map(
            static fn(array $item): string => (string)($item['value'] ?? ''),
            $parameters['tcaFieldConfig']['items'] ?? []
        );

        return array_values(array_filter(
            array_map('strval', $parameters['values'] ?? []),
            static fn(string $value): bool => in_array($value, $allowedValues, true)
        ));
    }
}
