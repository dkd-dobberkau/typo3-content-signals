..  include:: /Includes.rst.txt

..  _introduction:

============
Introduction
============

..  _what-it-does:

What does it do?
================

`Content signals <https://contentsignals.org/>`__ are a simple way to state
how machines may use the content of a website. The extension renders them as a
meta tag into the HTML :html:`<head>` of every page:

..  code-block:: html

    <meta name="content-signal" content="ai-train=yes, search=yes, ai-input=yes">

..  _signals:

Signals
=======

..  t3-field-list-table::
    :header-rows: 1

    -   :Signal: Signal
        :Meaning: Meaning

    -   :Signal: :code:`ai-train`
        :Meaning: May the content be used to train AI models?

    -   :Signal: :code:`search`
        :Meaning: May the content be indexed by search engines?

    -   :Signal: :code:`ai-input`
        :Meaning: May AI agents use the content as input, for example to
            answer a question?

Each signal has the value :code:`yes` or :code:`no`.

..  _features:

Features
========

*   Site-wide defaults via TypoScript constants.
*   Per-page overrides in the page properties.
*   Only the values Default, Yes and No can be saved, also through the
    DataHandler.
*   The meta tag is rendered with plain TypoScript. No PHP code of the
    extension runs in the frontend unless the Markdown integration is
    active.
*   Optional: the signal is added to the Markdown version served by
    b13/ai-bots-love-markdown, as front matter entry and HTTP header. See
    :ref:`markdown`.

..  note::
    Content signals state your preferences. They do not technically block
    any crawler or AI agent.

..  _requirements:

Requirements
============

*   TYPO3 13.4 or 14.3
*   PHP 8.2 or later

For TYPO3 12.4, use version 1.0.x.
