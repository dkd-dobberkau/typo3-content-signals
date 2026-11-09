<?php

declare(strict_types=1);

use Dkd\DkdContentSignals\DataHandling\AllowedItemsFilter;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

$languageFile = 'LLL:EXT:dkd_content_signals/Resources/Private/Language/locallang.xlf:';

$signalSelectConfig = [
    'type' => 'select',
    'renderType' => 'selectSingle',
    'items' => [
        ['label' => $languageFile . 'signal.default', 'value' => ''],
        ['label' => $languageFile . 'signal.yes', 'value' => 'yes'],
        ['label' => $languageFile . 'signal.no', 'value' => 'no'],
    ],
    'default' => '',
    // Enforce the item list server-side; DataHandler does not do this for static selects.
    'filter' => [
        ['userFunc' => AllowedItemsFilter::class . '->filterValues'],
    ],
];

$signalFields = [];
foreach (['ai_train', 'search', 'ai_input'] as $signal) {
    $signalFields['tx_dkdcontentsignals_' . $signal] = [
        'exclude' => true,
        'label' => $languageFile . 'pages.tx_dkdcontentsignals_' . $signal,
        'config' => $signalSelectConfig,
    ];
}

ExtensionManagementUtility::addTCAcolumns('pages', $signalFields);

ExtensionManagementUtility::addFieldsToPalette(
    'pages',
    'tx_dkdcontentsignals',
    'tx_dkdcontentsignals_ai_train, tx_dkdcontentsignals_search, tx_dkdcontentsignals_ai_input'
);

ExtensionManagementUtility::addToAllTCAtypes(
    'pages',
    '--palette--;LLL:EXT:dkd_content_signals/Resources/Private/Language/locallang.xlf:palette.dkd_content_signals;tx_dkdcontentsignals',
    '',
    'after:abstract'
);
