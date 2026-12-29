<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMText;

class AboutHtml
{
    private const ALLOWED_TAGS = [
        'p', 'div', 'h2', 'h3', 'br', 'strong', 'b', 'em', 'i', 'u', 'ul', 'ol', 'li',
    ];

    public static function sanitize(?string $html): string
    {
        $html = trim((string) $html);

        if ($html === '') {
            return '';
        }

        if (! class_exists(DOMDocument::class)) {
            return self::sanitizeWithoutDom($html);
        }

        $document = new DOMDocument('1.0', 'UTF-8');
        $previousSetting = libxml_use_internal_errors(true);

        try {
            $document->loadHTML(
                '<?xml encoding="UTF-8"><div>'.self::escapeBareAmpersands($html).'</div>',
                LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
            );
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousSetting);
        }

        $root = $document->getElementsByTagName('div')->item(0);

        if (! $root) {
            return e(strip_tags($html));
        }

        self::cleanChildren($root);
        $safeHtml = '';

        foreach ($root->childNodes as $child) {
            $safeHtml .= $document->saveHTML($child);
        }

        return trim($safeHtml);
    }

    public static function display(?string $content): string
    {
        $content = (string) $content;

        if (! preg_match('/<\/?(?:p|div|h2|h3|br|strong|b|em|i|u|ul|ol|li)\b/i', $content)) {
            $escaped = e($content);
            $formatted = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $escaped) ?? $escaped;

            return '<p>'.nl2br($formatted, false).'</p>';
        }

        return self::sanitize($content);
    }

    private static function cleanChildren(DOMNode $parent): void
    {
        foreach (iterator_to_array($parent->childNodes) as $child) {
            if ($child instanceof DOMElement) {
                if (in_array(strtolower($child->tagName), ['script', 'style', 'iframe', 'object', 'svg', 'math'], true)) {
                    $child->parentNode?->removeChild($child);

                    continue;
                }

                self::cleanChildren($child);

                if (! in_array(strtolower($child->tagName), self::ALLOWED_TAGS, true)) {
                    self::replaceElementWithChildren($child);

                    continue;
                }

                foreach (iterator_to_array($child->attributes) as $attribute) {
                    $child->removeAttributeNode($attribute);
                }

                continue;
            }

            if (! $child instanceof DOMText && $child->parentNode) {
                $child->parentNode->removeChild($child);
            }
        }
    }

    private static function replaceElementWithChildren(DOMElement $element): void
    {
        $parent = $element->parentNode;

        if (! $parent) {
            return;
        }

        while ($element->firstChild) {
            $parent->insertBefore($element->firstChild, $element);
        }

        $parent->removeChild($element);
    }

    private static function escapeBareAmpersands(string $html): string
    {
        return preg_replace('/&(?!#?[a-z0-9]+;)/i', '&amp;', $html) ?? $html;
    }

    public static function sanitizeWithoutDom(string $html): string
    {
        $withoutDangerousBlocks = preg_replace(
            '/<(script|style|iframe|object|svg|math)\b[^>]*>.*?<\/\1>/is',
            '',
            $html
        ) ?? $html;

        $allowed = '<'.implode('><', self::ALLOWED_TAGS).'>';
        $stripped = strip_tags($withoutDangerousBlocks, $allowed);

        $cleaned = preg_replace_callback(
            '/<(\/?)([a-z0-9]+)\b[^>]*>/i',
            static fn (array $matches): string => '<'.$matches[1].strtolower($matches[2]).'>',
            $stripped
        ) ?? $stripped;

        return trim($cleaned);
    }
}
