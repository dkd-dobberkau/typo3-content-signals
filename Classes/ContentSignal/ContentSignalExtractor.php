<?php

declare(strict_types=1);

namespace Dkd\DkdContentSignals\ContentSignal;

/**
 * Reads the content signal that this extension rendered into the page <head>.
 *
 * The rendered meta tag is the single source of truth: it already reflects
 * the per-page fields and the TypoScript fallbacks. Other output channels
 * (Markdown front matter, HTTP header) reuse it instead of resolving the
 * configuration a second time.
 *
 * Only known signals with the values "yes" or "no" are returned. The result
 * is therefore safe to use in an HTTP header or in YAML.
 */
final class ContentSignalExtractor
{
    public const ALLOWED_SIGNALS = ['ai-train', 'search', 'ai-input'];
    public const ALLOWED_VALUES = ['yes', 'no'];

    private const META_TAG_PATTERN = '/<meta\s[^>]*>/i';
    private const ATTRIBUTE_PATTERN = '/([a-z][a-z0-9-]*)\s*=\s*(?:"([^"]*)"|\'([^\']*)\')/i';

    /**
     * Returns the normalized signal, e.g. "ai-train=no, search=yes, ai-input=yes",
     * or null when the HTML has no valid content-signal meta tag.
     */
    public function fromHtml(string $html): ?string
    {
        if (!preg_match_all(self::META_TAG_PATTERN, $html, $metaTags)) {
            return null;
        }

        foreach ($metaTags[0] as $metaTag) {
            $attributes = $this->parseAttributes($metaTag);
            if (strtolower($attributes['name'] ?? '') !== 'content-signal') {
                continue;
            }
            return $this->normalize($attributes['content'] ?? '');
        }

        return null;
    }

    /**
     * Keeps only allowed "signal=value" pairs, in the order they appear.
     */
    public function normalize(string $signal): ?string
    {
        $pairs = [];
        foreach (explode(',', $signal) as $entry) {
            [$name, $value] = array_map('trim', explode('=', $entry, 2)) + [1 => ''];
            $name = strtolower($name);
            $value = strtolower($value);
            if (in_array($name, self::ALLOWED_SIGNALS, true)
                && in_array($value, self::ALLOWED_VALUES, true)
                && !isset($pairs[$name])
            ) {
                $pairs[$name] = $name . '=' . $value;
            }
        }

        return $pairs === [] ? null : implode(', ', $pairs);
    }

    /**
     * @return array<string, string> attribute names in lower case, values HTML-decoded
     */
    private function parseAttributes(string $tag): array
    {
        preg_match_all(self::ATTRIBUTE_PATTERN, $tag, $matches, PREG_SET_ORDER);

        $attributes = [];
        foreach ($matches as $match) {
            $value = ($match[3] ?? '') !== '' ? $match[3] : $match[2];
            $attributes[strtolower($match[1])] = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }
        return $attributes;
    }
}
