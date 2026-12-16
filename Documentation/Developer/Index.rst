..  include:: /Includes.rst.txt

..  _developer:

==========
Developers
==========

..  _developer-rendering:

How the meta tag is rendered
============================

The meta tag is rendered with plain TypoScript in
:typoscript:`page.headerData.1700`:

#.  For each signal, the matching page field is read.
#.  If the field is empty, the value of the TypoScript constant is used.
#.  The value is HTML-encoded, and the three signals are combined into one
    :html:`<meta>` tag.

To change the output, override :typoscript:`page.headerData.1700` in your
site package.

..  _developer-extractor:

Reading the signal in PHP
=========================

:php:`\Dkd\DkdContentSignals\ContentSignal\ContentSignalExtractor` reads the
signal from rendered HTML. It returns the normalized signal or :php:`null`
and only accepts known signals with :code:`yes` or :code:`no`. The result
is safe to use in HTTP headers or YAML.

..  code-block:: php

    use Dkd\DkdContentSignals\ContentSignal\ContentSignalExtractor;

    public function __construct(
        private readonly ContentSignalExtractor $contentSignalExtractor,
    ) {}

    // "ai-train=no, search=yes, ai-input=yes" or null
    $signal = $this->contentSignalExtractor->fromHtml($html);

..  _developer-integration:

Markdown integration
====================

Both parts are registered only when b13/ai-bots-love-markdown is installed:

:php:`\Dkd\DkdContentSignals\Integration\AiBotsLoveMarkdown\AddContentSignalToFrontMatter`
    Event listener for
    :php:`\B13\AiBotsLoveMarkdown\Event\AfterFrontMatterForPageIsCreatedEvent`.
    Registered in :file:`Configuration/Services.php`.

:php:`\Dkd\DkdContentSignals\Integration\AiBotsLoveMarkdown\ContentSignalHeaderMiddleware`
    Frontend middleware :code:`dkd/content-signals/markdown-header`, placed
    after :code:`b13/ai-bots-love-markdown/response`. It sees the rendered
    HTML before b13 converts it to Markdown. Registered in
    :file:`Configuration/RequestMiddlewares.php`.

..  _developer-tests:

Running the tests
=================

..  code-block:: bash

    composer install
    composer tests:unit
    composer tests:functional

The functional tests use SQLite by default. To use another database, set
the environment variables :code:`typo3DatabaseDriver`,
:code:`typo3DatabaseHost`, :code:`typo3DatabaseName`,
:code:`typo3DatabaseUsername` and :code:`typo3DatabasePassword`.

..  _developer-security:

Reporting security issues
=========================

Please report security issues privately by email to info@dkd.de, not in
public issues.
