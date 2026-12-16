<?php

declare(strict_types=1);

namespace Dkd\DkdContentSignals\Tests\Unit\Integration\AiBotsLoveMarkdown;

use B13\AiBotsLoveMarkdown\Middleware\MarkdownRequestMiddleware;
use Dkd\DkdContentSignals\ContentSignal\ContentSignalExtractor;
use Dkd\DkdContentSignals\Integration\AiBotsLoveMarkdown\ContentSignalHeaderMiddleware;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use TYPO3\CMS\Core\Http\HtmlResponse;
use TYPO3\CMS\Core\Http\JsonResponse;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

#[CoversClass(ContentSignalHeaderMiddleware::class)]
final class ContentSignalHeaderMiddlewareTest extends UnitTestCase
{
    private const HTML = '<html><head><meta name="content-signal" content="ai-train=no, search=yes"></head></html>';

    #[Test]
    public function addsHeaderForMarkdownRequests(): void
    {
        $response = $this->process($this->markdownRequest(), new HtmlResponse(self::HTML));

        self::assertSame('ai-train=no, search=yes', $response->getHeaderLine('Content-Signal'));
    }

    #[Test]
    public function ignoresRegularRequests(): void
    {
        $response = $this->process(new ServerRequest('https://example.com/'), new HtmlResponse(self::HTML));

        self::assertFalse($response->hasHeader('Content-Signal'));
    }

    #[Test]
    public function ignoresNonHtmlResponses(): void
    {
        $response = $this->process($this->markdownRequest(), new JsonResponse(['html' => self::HTML]));

        self::assertFalse($response->hasHeader('Content-Signal'));
    }

    #[Test]
    public function ignoresPagesWithoutValidSignal(): void
    {
        $response = $this->process($this->markdownRequest(), new HtmlResponse('<html><head></head></html>'));

        self::assertFalse($response->hasHeader('Content-Signal'));
    }

    private function markdownRequest(): ServerRequestInterface
    {
        return (new ServerRequest('https://example.com/'))
            ->withAttribute(MarkdownRequestMiddleware::MARKDOWN_REQUESTED_ATTRIBUTE, true);
    }

    private function process(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $handler = new class ($response) implements RequestHandlerInterface {
            public function __construct(private readonly ResponseInterface $response) {}

            public function handle(ServerRequestInterface $request): ResponseInterface
            {
                return $this->response;
            }
        };

        return (new ContentSignalHeaderMiddleware(new ContentSignalExtractor()))->process($request, $handler);
    }
}
