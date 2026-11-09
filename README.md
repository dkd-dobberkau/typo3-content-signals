# Content Signals – TYPO3 Extension

Rendert `<meta name="content-signal">` Tags im HTML `<head>` gemäß der [contentsignals.org](https://contentsignals.org/) Spezifikation.

Damit sind AI-Nutzungsrechte direkt im HTML sichtbar – für Crawler, AI-Agents und den [Markdown for Agents](https://blog.cloudflare.com/markdown-for-agents/) Sidecar.

## Output

```html
<meta name="content-signal" content="ai-train=yes, search=yes, ai-input=yes">
```

## Signale

| Signal | Bedeutung |
|--------|-----------|
| `ai-train` | Darf der Inhalt zum Training von AI-Modellen verwendet werden? |
| `search` | Darf der Inhalt in Suchmaschinen indexiert werden? |
| `ai-input` | Darf der Inhalt als Input für AI-Agents verwendet werden? |

## Installation

```bash
composer require dkd/content-signals
```

Danach:

```bash
vendor/bin/typo3 extension:setup dkd_content_signals
vendor/bin/typo3 database:updateschema
vendor/bin/typo3 cache:flush
```

## Konfiguration

### 1. Statisches TypoScript einbinden

Im TYPO3 Backend unter **Template > Info/Modify > Includes** das statische Template **"Content Signals"** hinzufügen.

### 2. Globale Defaults (TypoScript Constants)

```typoscript
plugin.tx_dkdcontentsignals.settings.aiTrain = yes
plugin.tx_dkdcontentsignals.settings.search = yes
plugin.tx_dkdcontentsignals.settings.aiInput = yes
```

Diese Werte gelten für alle Seiten, sofern nicht pro Seite überschrieben.

### 3. Pro-Seite überschreiben

Im Seiteneigenschaften-Dialog erscheint die Palette **"Content Signals (contentsignals.org)"** mit drei Dropdowns:

| Feld | Optionen | Beschreibung |
|------|----------|-------------|
| **AI Training** | Default / Yes / No | Erlaubt AI-Training mit dem Seiteninhalt |
| **Search Indexing** | Default / Yes / No | Erlaubt Suchmaschinen-Indexierung |
| **AI Input** | Default / Yes / No | Erlaubt AI-Agents den Inhalt als Input zu nutzen |

"Default" übernimmt den Wert aus den TypoScript Constants.

### Beispiel: Seite vom AI-Training ausschließen

Globale Defaults bleiben auf `yes`, aber auf einer bestimmten Seite wird AI-Training deaktiviert:

1. Seiteneigenschaften der Seite öffnen
2. **AI Training** auf **No** setzen
3. Speichern

Ergebnis auf dieser Seite:

```html
<meta name="content-signal" content="ai-train=no, search=yes, ai-input=yes">
```

## Projektstruktur

```
dkd_content_signals/
├── Build/Test/                    ← PHPUnit-Konfiguration (Unit/Functional)
├── Classes/
│   └── DataHandling/
│       └── AllowedItemsFilter.php ← Lässt beim Speichern nur Default/Yes/No zu
├── Configuration/
│   ├── TCA/Overrides/
│   │   ├── pages.php              ← TCA-Felder auf pages (3 Dropdowns)
│   │   └── sys_template.php       ← Statisches TypoScript registrieren
│   ├── TypoScript/
│   │   ├── constants.typoscript   ← Globale Defaults (yes/yes/yes)
│   │   └── setup.typoscript       ← Meta-Tag Rendering via page.headerData
│   └── Services.yaml
├── Resources/
│   ├── Private/Language/
│   │   └── locallang.xlf          ← Labels für Backend-Felder
│   └── Public/Icons/
│       └── Extension.svg
├── Tests/
│   ├── Functional/                ← DataHandler- und Frontend-Rendering-Tests
│   └── Unit/                      ← Tests für AllowedItemsFilter
├── composer.json
├── ext_emconf.php
├── ext_tables.sql                 ← 3 Felder auf pages-Tabelle
├── LICENSE
└── README.md
```

## Funktionsweise

Der Meta-Tag wird mit reinem TypoScript (`page.headerData`) gerendert:

1. Pro Signal wird das zugehörige Seiten-Feld (`tx_dkdcontentsignals_*`) gelesen
2. Ist das Feld leer ("Default"), wird der Wert aus den TypoScript Constants verwendet
3. Der Wert wird HTML-codiert (`htmlSpecialChars`) und alle drei Signale werden zu einem `<meta>` Tag zusammengebaut

Im Frontend läuft dafür kein PHP-Code der Extension.

Beim Speichern im Backend prüft ein TCA-`filter` (`AllowedItemsFilter`) die drei Felder: Der DataHandler übernimmt nur die konfigurierten Werte (Default, Yes, No). Alles andere – etwa über manipulierte Requests oder Importe – wird als "Default" gespeichert. TYPO3 selbst prüft statische Select-Werte nicht gegen die Item-Liste.

## Zusammenspiel mit Markdown for Agents

Diese Extension und der [Markdown for Agents Sidecar](https://github.com/dkd-dobberkau/md-for-varnish) ergänzen sich:

| Kanal | Mechanismus | Zielgruppe |
|-------|------------|-----------|
| **HTML** | `<meta name="content-signal">` Tag (diese Extension) | Crawler, Bots, die HTML lesen |
| **Markdown** | `Content-Signal` HTTP-Header (Sidecar) | AI-Agents mit `Accept: text/markdown` |

Beide verwenden das gleiche Signal-Format von [contentsignals.org](https://contentsignals.org/).

## Entwicklung & Tests

```bash
composer install
composer tests:unit
composer tests:functional
```

Die Functional-Tests nutzen standardmäßig SQLite – es ist keine Datenbank nötig. Für ein anderes DBMS die Umgebungsvariablen `typo3DatabaseDriver`, `typo3DatabaseHost`, `typo3DatabaseName`, `typo3DatabaseUsername` und `typo3DatabasePassword` setzen.

Getestet wird:

- **DataHandler:** Ungültige Werte werden beim Speichern verworfen
- **Frontend-Rendering:** Defaults, siteweites Opt-out per Constants, Überschreiben pro Seite und HTML-Codierung bereits gespeicherter Werte

## Anforderungen

- TYPO3 12.4, 13.4 oder 14.3
- PHP 8.1+

## Lizenz

[GPL-2.0-or-later](LICENSE)
