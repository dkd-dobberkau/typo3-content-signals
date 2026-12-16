# Changelog

All notable changes to this extension are documented in this file.
The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the project uses [Semantic Versioning](https://semver.org/).

## [2.0.0] – unreleased

### Breaking

- Requires TYPO3 13.4 or 14.3 and PHP 8.2. TYPO3 12.4 and PHP 8.1 are no longer supported; use 1.0.x for TYPO3 12.4.

### Added

- Support for TYPO3 14.3.
- Optional integration with [b13/ai-bots-love-markdown](https://github.com/b13/ai-bots-love-markdown): the content signal is added to the YAML front matter of the Markdown version, and Markdown responses get a `Content-Signal` HTTP header.
- `extra.typo3/cms.version` and `providesPackages` in `composer.json`, as required by TYPO3 14.
- Documentation for docs.typo3.org in `Documentation/`.

### Changed

- The README is now in English.

### Removed

- The README no longer refers to the Markdown for Agents sidecar; the b13 integration replaces it.

## [1.0.1] – 2026-12-16

### Security

- Fixed stored cross-site scripting through the content-signal page fields ([GHSA-823p-4r2f-xw6m](https://github.com/dkd-dobberkau/typo3-content-signals/security/advisories/GHSA-823p-4r2f-xw6m)). The values are now HTML-encoded, and the DataHandler only accepts the configured items.

## [1.0.0] – 2026-02-16

- First release.
