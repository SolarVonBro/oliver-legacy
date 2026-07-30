<?php

namespace App\Support;

class TipTapText
{
    private const INLINE_PARENTS = ['paragraph', 'heading', 'codeBlock'];

    public static function extract(?array $doc): string
    {
        if (empty($doc)) {
            return '';
        }

        return trim(self::blockText($doc));
    }

    private static function blockText(array $node): string
    {
        $type = $node['type'] ?? null;

        if ($type === 'text') {
            return $node['text'] ?? '';
        }

        if (empty($node['content']) || ! is_array($node['content'])) {
            return '';
        }

        $parts = array_filter(
            array_map(fn (array $child) => self::blockText($child), $node['content']),
            fn (string $part) => $part !== ''
        );

        $glue = in_array($type, self::INLINE_PARENTS, true) ? '' : "\n";

        return implode($glue, $parts);
    }
}
