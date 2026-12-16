..  include:: /Includes.rst.txt

..  _markdown:

====================
Markdown for AI bots
====================

`b13/ai-bots-love-markdown <https://github.com/b13/ai-bots-love-markdown>`__
serves every page as Markdown when a bot sends the header
:http:`Accept: text/markdown` or requests the :code:`/ai-bots-love.md`
suffix. The Markdown has no HTML :html:`<head>`, so the meta tag of this
extension is not part of it.

When both extensions are installed, Content Signals passes the signal on to
the Markdown version.

..  _markdown-channels:

Channels
========

..  t3-field-list-table::
    :header-rows: 1

    -   :Channel: Channel
        :Mechanism: Mechanism
        :Audience: Audience

    -   :Channel: HTML
        :Mechanism: :html:`<meta name="content-signal">` tag
        :Audience: Crawlers and bots that read HTML

    -   :Channel: Markdown front matter
        :Mechanism: :yaml:`content-signal:` entry in the YAML front matter
        :Audience: AI agents that read the Markdown

    -   :Channel: HTTP header
        :Mechanism: :http:`Content-Signal` header on the Markdown response
        :Audience: AI agents and proxies that check headers

All three channels use the same value.

..  _markdown-example:

Example
=======

..  code-block:: http
    :caption: Response headers

    HTTP/1.1 200 OK
    Content-Type: text/markdown; charset=utf-8
    Content-Signal: ai-train=no, search=yes, ai-input=yes

..  code-block:: markdown
    :caption: Response body

    ---
    title: My page
    url: "https://example.com/my-page/"
    content-signal: ai-train=no, search=yes, ai-input=yes
    ---

    # My page

The HTML response of the same page does not get the header. It already
contains the meta tag.

..  _markdown-setup:

Setup
=====

The integration needs no configuration of its own.

#.  Install b13/ai-bots-love-markdown:

    ..  code-block:: bash

        composer require b13/ai-bots-love-markdown

#.  Add its site set to your site configuration:

    ..  code-block:: yaml
        :caption: config/sites/<your-site>/config.yaml

        dependencies:
          - b13/ai-bots-love-markdown

#.  Flush all caches.

#.  Check the result:

    ..  code-block:: bash

        curl -sD - -H "Accept: text/markdown" https://example.com/my-page/

    The output must contain the :http:`Content-Signal` header and the
    :yaml:`content-signal:` entry.

..  attention::
    If your site still uses a TypoScript record on the root page, the
    TypoScript of the b13 site set may not be loaded. The Markdown is then
    not generated at all. Make sure the b13 TypoScript is active, for
    example by including
    :file:`EXT:ai_bots_love_markdown/Configuration/Sets/ai_bots_love_markdown/setup.typoscript`.

..  _markdown-validation:

Which values are passed on
==========================

The integration reads the signal back from the rendered meta tag, so it
always matches the HTML. Only the signals :code:`ai-train`, :code:`search`
and :code:`ai-input` with the value :code:`yes` or :code:`no` are passed on.
If the meta tag contains anything else, for example a value stored before
version 1.0.1, the invalid part is left out. If no valid signal is left, the
front matter entry and the header are omitted.

..  _markdown-without:

Without b13/ai-bots-love-markdown
=================================

The integration is optional. Without b13/ai-bots-love-markdown, the event
listener and the middleware are not registered, and the extension only
renders the meta tag.
