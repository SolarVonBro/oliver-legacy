<?php

namespace App\Support;

class TipTapSanitizer
{
    public static function sanitize(array $doc): array
    {
        return self::walk($doc);
    }

    private static function walk(array $node): array
    {
        if (($node['type'] ?? null) === 'image' && isset($node['attrs']['src'])) {
            $node['attrs']['src'] = self::sanitizeUrl($node['attrs']['src']);
        }

        if (! empty($node['marks']) && is_array($node['marks'])) {
            $node['marks'] = array_map(function (array $mark) {
                if (($mark['type'] ?? null) === 'link' && isset($mark['attrs']['href'])) {
                    $mark['attrs']['href'] = self::sanitizeUrl($mark['attrs']['href']);
                }

                return $mark;
            }, $node['marks']);
        }

        if (! empty($node['content']) && is_array($node['content'])) {
            $node['content'] = array_map(fn (array $child) => self::walk($child), $node['content']);
        }

        return $node;
    }

    private static function sanitizeUrl(?string $url): ?string
    {
        if ($url === null || trim($url) === '') {
            return null;
        }

        $url = trim($url);

        if (str_starts_with($url, '/')) {
            return $url;
        }

        return in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true) ? $url : null;
    }
}
