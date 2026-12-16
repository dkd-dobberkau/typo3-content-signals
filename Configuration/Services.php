<?php

declare(strict_types=1);

use B13\AiBotsLoveMarkdown\Event\AfterFrontMatterForPageIsCreatedEvent;
use Dkd\DkdContentSignals\Integration\AiBotsLoveMarkdown\AddContentSignalToFrontMatter;
use Dkd\DkdContentSignals\Integration\AiBotsLoveMarkdown\ContentSignalHeaderMiddleware;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $containerConfigurator): void {
    // Integration with EXT:ai_bots_love_markdown (b13), active only when it is installed.
    if (!class_exists(AfterFrontMatterForPageIsCreatedEvent::class)) {
        return;
    }

    $services = $containerConfigurator->services();
    $services->defaults()->autowire()->autoconfigure()->private();

    $services->set(AddContentSignalToFrontMatter::class)
        ->tag('event.listener', [
            'identifier' => 'dkd-content-signals/markdown-front-matter',
            'event' => AfterFrontMatterForPageIsCreatedEvent::class,
        ]);

    $services->set(ContentSignalHeaderMiddleware::class)->public();
};
