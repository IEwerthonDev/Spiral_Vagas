<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMXPath;

final class HtmlSanitizer
{
    private const ALLOWED_TAGS = '<p><br><strong><b><em><i><u><ul><ol><li><h2><h3><h4><a><blockquote>';

    public static function clean(string $html): string
    {
        $stripped = strip_tags($html, self::ALLOWED_TAGS);
        if (trim($stripped) === '') {
            return '';
        }

        $dom = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8"?><sanitize-root>' . $stripped . '</sanitize-root>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        foreach ((new DOMXPath($dom))->query('//*[@*]') as $element) {
            /** @var DOMElement $element */
            $href = $element->tagName === 'a' ? $element->getAttribute('href') : '';
            while ($element->attributes->length > 0) {
                $element->removeAttribute($element->attributes->item(0)->nodeName);
            }
            if ($href !== '' && preg_match('#^(https?:|mailto:)#i', $href)) {
                $element->setAttribute('href', $href);
                $element->setAttribute('rel', 'noopener noreferrer nofollow');
                $element->setAttribute('target', '_blank');
            }
        }

        $root = $dom->getElementsByTagName('sanitize-root')->item(0);
        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $dom->saveHTML($child);
        }

        return $out;
    }
}
