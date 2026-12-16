<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'Content Signals',
    'description' => 'Adds Content-Signal meta tags to pages per contentsignals.org spec. Configurable globally via TypoScript constants and per page via TCA fields.',
    'category' => 'fe',
    'author' => 'dkd Internet Service GmbH',
    'author_email' => 'info@dkd.de',
    'state' => 'stable',
    'version' => '2.0.0',
    'constraints' => [
        'depends' => [
            'typo3' => '13.4.0-14.99.99',
            'php' => '8.2.0-8.99.99',
        ],
        'conflicts' => [],
        'suggests' => [
            'ai_bots_love_markdown' => '',
        ],
    ],
];
