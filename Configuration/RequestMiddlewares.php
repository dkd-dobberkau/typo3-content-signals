<?php

declare(strict_types=1);

use B13\AiBotsLoveMarkdown\Middleware\MarkdownResponseMiddleware;
use Dkd\DkdContentSignals\Integration\AiBotsLoveMarkdown\ContentSignalHeaderMiddleware;

// Integration with EXT:ai_bots_love_markdown (b13), active only when it is installed.
if (!class_exists(MarkdownResponseMiddleware::class)) {
    return [];
}

return [
    'frontend' => [
        // Must sit between the b13 response middleware and the controller, so it
        // sees the rendered HTML before b13 converts the body to Markdown.
        'dkd/content-signals/markdown-header' => [
            'target' => ContentSignalHeaderMiddleware::class,
            'after' => [
                'b13/ai-bots-love-markdown/response',
            ],
            'before' => [
                'typo3/cms-frontend/content-length-headers',
            ],
        ],
    ],
];
