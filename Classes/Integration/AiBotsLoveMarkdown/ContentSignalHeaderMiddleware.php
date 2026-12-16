<?php

declare(strict_types=1);

namespace Dkd\DkdContentSignals\Integration\AiBotsLoveMarkdown;

use B13\AiBotsLoveMarkdown\Middleware\MarkdownRequestMiddleware;
use Dkd\DkdContentSignals\ContentSignal\ContentSignalExtractor;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * Sends the page's content signal as "Content-Signal" HTTP header when
 * EXT:ai_bots_love_markdown (b13) answers with the Markdown version of a page.
 *
 * Runs inside the b13 response middleware: it still sees the rendered HTML
 * with the meta tag, and b13 keeps the header when it swaps the body for
 * Markdown.
 *
 * Registered in Configuration/RequestMiddlewares.php, only when the b13
 * extension is installed.
 */
final class ContentSignalHeaderMiddleware implements MiddlewareInterface
{
    public const HEADER_NAME = 'Content-Signal';

    public function __construct(
        private readonly ContentSignalExtractor $contentSignalExtractor,
    ) {}

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $response = $handler->handle($request);

        if (!$request->getAttribute(MarkdownRequestMiddleware::MARKDOWN_REQUESTED_ATTRIBUTE)
            || !str_contains($response->getHeaderLine('Content-Type'), 'text/html')
        ) {
            return $response;
        }

        $signal = $this->contentSignalExtractor->fromHtml((string)$response->getBody());
        if ($signal === null) {
            return $response;
        }

        return $response->withHeader(self::HEADER_NAME, $signal);
    }
}
