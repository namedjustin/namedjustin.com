<?php

declare(strict_types=1);

namespace App\Formatters;

use App\Core\Format;
use RuntimeException;

final readonly class BlogContentFormatter
{
    public static function formatContent(string $content): string
    {
        $escapedContent = Format::escapeHtml($content);

        $pattern = '~https?://[^\s<]+~i';

        $result = preg_replace_callback(
            $pattern,
            self::linkify(...),
            $escapedContent,
        );

        if (!is_string($result)) {
            throw new RuntimeException('Failed to format blog post content.');
        }

        return $result;
    }

    private static function linkify(array $matches): string
    {
        /** @var string $url */
        $url = $matches[0];

        // Remove common punctuation from the end of a URL.
        $trailing = '';

        while ($url !== '' && preg_match('/[.,!?;:)\]]$/', $url)) {
            $trailing = substr($url, -1) . $trailing;
            $url = substr($url, 0, -1);
        }

        $host = parse_url($url, PHP_URL_HOST);
        $isInternal = is_string($host)
            && in_array(
                strtolower($host),
                ['namedjustin.com', 'www.namedjustin.com'],
                true,
            );

        $attributes = $isInternal
            ? ''
            : ' target="_blank" rel="noopener noreferrer"';

        return '<a href="' . $url . '"'
            . $attributes . '>'
            . $url
            . '</a>' . $trailing;
    }
}
