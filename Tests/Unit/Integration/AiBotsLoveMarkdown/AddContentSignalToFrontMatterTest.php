<?php

declare(strict_types=1);

namespace Dkd\DkdContentSignals\Tests\Unit\Integration\AiBotsLoveMarkdown;

use B13\AiBotsLoveMarkdown\Event\AfterFrontMatterForPageIsCreatedEvent;
use Dkd\DkdContentSignals\ContentSignal\ContentSignalExtractor;
use Dkd\DkdContentSignals\Integration\AiBotsLoveMarkdown\AddContentSignalToFrontMatter;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

#[CoversClass(AddContentSignalToFrontMatter::class)]
final class AddContentSignalToFrontMatterTest extends UnitTestCase
{
    #[Test]
    public function appendsSignalToFrontMatter(): void
    {
        $event = $this->createEvent('<meta name="content-signal" content="ai-train=no, search=yes, ai-input=yes">');

        (new AddContentSignalToFrontMatter(new ContentSignalExtractor()))($event);

        self::assertSame(
            ['title' => 'Page', 'content-signal' => 'ai-train=no, search=yes, ai-input=yes'],
            $event->frontMatter
        );
    }

    #[Test]
    public function leavesFrontMatterUntouchedWithoutSignal(): void
    {
        $event = $this->createEvent('<meta name="description" content="x">');

        (new AddContentSignalToFrontMatter(new ContentSignalExtractor()))($event);

        self::assertSame(['title' => 'Page'], $event->frontMatter);
    }

    private function createEvent(string $head): AfterFrontMatterForPageIsCreatedEvent
    {
        return new AfterFrontMatterForPageIsCreatedEvent(
            frontMatter: ['title' => 'Page'],
            pageRecord: [],
            html: '<html><head>' . $head . '</head><body></body></html>',
            pageInformation: null,
            request: null,
        );
    }
}
