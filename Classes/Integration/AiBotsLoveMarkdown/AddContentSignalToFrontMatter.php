<?php

declare(strict_types=1);

namespace Dkd\DkdContentSignals\Integration\AiBotsLoveMarkdown;

use B13\AiBotsLoveMarkdown\Event\AfterFrontMatterForPageIsCreatedEvent;
use Dkd\DkdContentSignals\ContentSignal\ContentSignalExtractor;

/**
 * Adds the page's content signal to the YAML front matter of the Markdown
 * version that EXT:ai_bots_love_markdown (b13) serves to AI bots.
 *
 * The Markdown output has no HTML <head>, so without this listener a bot that
 * only fetches the Markdown never sees the content signal.
 *
 * Registered in Configuration/Services.php, only when the b13 extension is installed.
 */
final class AddContentSignalToFrontMatter
{
    public const FRONT_MATTER_KEY = 'content-signal';

    public function __construct(
        private readonly ContentSignalExtractor $contentSignalExtractor,
    ) {}

    public function __invoke(AfterFrontMatterForPageIsCreatedEvent $event): void
    {
        $signal = $this->contentSignalExtractor->fromHtml($event->html);
        if ($signal !== null) {
            $event->frontMatter[self::FRONT_MATTER_KEY] = $signal;
        }
    }
}
