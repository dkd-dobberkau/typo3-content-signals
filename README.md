# Content Signals – TYPO3 Extension

Renders a `<meta name="content-signal">` tag into the HTML `<head>` of every page, following the [contentsignals.org](https://contentsignals.org/) specification.

This makes your AI usage preferences visible in the page itself – for crawlers, search engines and AI agents. Together with [b13/ai-bots-love-markdown](https://github.com/b13/ai-bots-love-markdown), the signal also reaches bots that only read the Markdown version of a page.

Full documentation: [docs.typo3.org/p/dkd/content-signals](https://docs.typo3.org/p/dkd/content-signals/main/en-us/) (source in [`Documentation/`](Documentation/)).

## Output

```html
<meta name="content-signal" content="ai-train=yes, search=yes, ai-input=yes">
```

## Signals

| Signal | Meaning |
|--------|---------|
| `ai-train` | May the content be used to train AI models? |
| `search` | May the content be indexed by search engines? |
| `ai-input` | May AI agents use the content as input, e.g. to answer a question? |

## Requirements

- TYPO3 13.4 or 14.3
- PHP 8.2+

For TYPO3 12.4, use version 1.0.x.

## Installation

```bash
composer require dkd/content-signals
```

Then:

```bash
vendor/bin/typo3 extension:setup dkd_content_signals
vendor/bin/typo3 database:updateschema
vendor/bin/typo3 cache:flush
```

## Configuration

### 1. Include the static TypoScript

In the TypoScript module, edit the template record of your root page and add the static template **"Content Signals"** under **Includes**.

### 2. Site-wide defaults (TypoScript constants)

```typoscript
plugin.tx_dkdcontentsignals.settings.aiTrain = yes
plugin.tx_dkdcontentsignals.settings.search = yes
plugin.tx_dkdcontentsignals.settings.aiInput = yes
```

These values apply to every page that does not override them.

### 3. Override per page

The page properties contain the palette **"Content Signals (contentsignals.org)"** with three select fields:

| Field | Options | Description |
|-------|---------|-------------|
| **AI Training** | Default / Yes / No | Allows AI training on the page content |
| **Search Indexing** | Default / Yes / No | Allows search engine indexing |
| **AI Input** | Default / Yes / No | Allows AI agents to use the content as input |

"Default" uses the value from the TypoScript constants.

The three fields are exclude fields. Grant them to the backend user groups that should decide about AI usage.

### Example: exclude one page from AI training

The site-wide defaults stay at `yes`, but one page opts out of AI training:

1. Open the page properties.
2. Set **AI Training** to **No**.
3. Save.

Result on this page:

```html
<meta name="content-signal" content="ai-train=no, search=yes, ai-input=yes">
```

## Markdown for AI bots (b13/ai-bots-love-markdown)

[b13/ai-bots-love-markdown](https://github.com/b13/ai-bots-love-markdown) serves every page as Markdown when a bot sends `Accept: text/markdown` or requests the `/ai-bots-love.md` suffix. The Markdown has no HTML `<head>`, so the meta tag of this extension is not part of it.

When both extensions are installed, this extension passes the signal on to the Markdown version:

| Channel | Mechanism | Audience |
|---------|-----------|----------|
| **HTML** | `<meta name="content-signal">` tag | Crawlers and bots that read HTML |
| **Markdown front matter** | `content-signal:` entry in the YAML front matter | AI agents that read the Markdown |
| **HTTP header** | `Content-Signal` header on the Markdown response | AI agents and proxies that check headers |

Example Markdown response:

```http
HTTP/1.1 200 OK
Content-Type: text/markdown; charset=utf-8
Content-Signal: ai-train=no, search=yes, ai-input=yes
```

```markdown
---
title: My page
url: "https://example.com/my-page/"
content-signal: ai-train=no, search=yes, ai-input=yes
---

# My page
…
```

No configuration is needed. Install b13/ai-bots-love-markdown, add its site set to your site configuration and make sure its TypoScript is active. If your site still uses a TypoScript template record, the site set TypoScript may not be loaded automatically. All three channels use the same signal format.

The integration is optional: without b13/ai-bots-love-markdown, the extension only renders the meta tag.

## How it works

The meta tag is rendered with plain TypoScript (`page.headerData`):

1. For each signal, the matching page field (`tx_dkdcontentsignals_*`) is read.
2. If the field is empty ("Default"), the value from the TypoScript constants is used.
3. The value is HTML-encoded (`htmlSpecialChars`), and the three signals are combined into one `<meta>` tag.

When the backend saves a page, a TCA `filter` (`AllowedItemsFilter`) checks the three fields. The DataHandler only stores the configured values (Default, Yes, No). Anything else, for example from manipulated requests or imports, is stored as "Default". TYPO3 itself does not check static select values against the item list.

For the Markdown integration, `ContentSignalExtractor` reads the signal back from the rendered meta tag. It only passes on known signals with the values `yes` or `no`. An event listener adds the signal to the front matter, and a middleware adds the HTTP header. Both are registered only when b13/ai-bots-love-markdown is installed.

## Project structure

```
dkd_content_signals/
├── Build/Test/                        ← PHPUnit configuration (unit/functional)
├── Classes/
│   ├── ContentSignal/
│   │   └── ContentSignalExtractor.php ← Reads and validates the rendered signal
│   ├── DataHandling/
│   │   └── AllowedItemsFilter.php     ← Accepts only Default/Yes/No on save
│   └── Integration/AiBotsLoveMarkdown/
│       ├── AddContentSignalToFrontMatter.php ← Front matter entry
│       └── ContentSignalHeaderMiddleware.php ← Content-Signal HTTP header
├── Configuration/
│   ├── TCA/Overrides/
│   │   ├── pages.php                  ← Page fields (3 select fields)
│   │   └── sys_template.php           ← Registers the static TypoScript
│   ├── TypoScript/
│   │   ├── constants.typoscript       ← Site-wide defaults (yes/yes/yes)
│   │   └── setup.typoscript           ← Meta tag rendering via page.headerData
│   ├── RequestMiddlewares.php         ← Header middleware (only with b13)
│   ├── Services.php                   ← Front matter listener (only with b13)
│   └── Services.yaml
├── Resources/
│   ├── Private/Language/
│   │   └── locallang.xlf              ← Backend labels
│   └── Public/Icons/
│       └── Extension.svg
├── Tests/
│   ├── Functional/                    ← DataHandler, frontend and Markdown tests
│   └── Unit/                          ← Filter, extractor, listener and middleware tests
├── Documentation/                     ← Documentation for docs.typo3.org
├── CHANGELOG.md
├── composer.json
├── ext_emconf.php
├── ext_tables.sql                     ← 3 fields on the pages table
├── LICENSE
└── README.md
```

## Development and tests

```bash
composer install
composer tests:unit
composer tests:functional
```

The functional tests use SQLite by default, so no database server is needed. To use another DBMS, set the environment variables `typo3DatabaseDriver`, `typo3DatabaseHost`, `typo3DatabaseName`, `typo3DatabaseUsername` and `typo3DatabasePassword`.

The tests cover:

- **DataHandler:** invalid values are discarded on save.
- **Frontend rendering:** defaults, site-wide opt-out via constants, per-page overrides and HTML encoding of values that were stored before the fix.
- **Markdown integration:** front matter entry, `Content-Signal` header only on Markdown responses, and no output for invalid stored values.

## Security

Please report security issues privately by email to info@dkd.de, not in public issues. Published advisories are listed under [Security](https://github.com/dkd-dobberkau/typo3-content-signals/security/advisories).

## License

[GPL-2.0-or-later](LICENSE)
