<?php

namespace App\Support;

/**
 * Asks the image host for a bigger / better-quality version of a picture, so it stays sharp on wide cards and hero areas.
 * Works for Unsplash and Cloudinary links (the two hosts used for service and product pictures).
 * Any other address (own uploads, other sites) is returned unchanged.
 */
class ImageUrl
{
    /** One URL at the requested width, e.g. ImageUrl::sharp($url, 1600). */
    public static function sharp(?string $url, int $width = 1600): string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return '';
        }
        $parts = parse_url($url);
        $host  = strtolower($parts['host'] ?? '');

        if (str_ends_with($host, 'unsplash.com')) {
            parse_str($parts['query'] ?? '', $q);
            unset($q['h'], $q['ar']);
            $q['w'] = $width;
            $q['q'] = 85;
            $q['auto'] = 'format';
            $q['fit'] = $q['fit'] ?? 'max';
            return self::build($parts, http_build_query($q));
        }

        if ($host === 'res.cloudinary.com' && str_contains($url, '/image/upload/')) {
            [$before, $after] = explode('/image/upload/', $url, 2);
            // Only add resizing when the link has no transformation of its own (the next part is a version like v123 or the file name).
            $first = explode('/', $after, 2)[0];
            if (preg_match('/^v\d+$/', $first) || !str_contains($first, '_')) {
                return $before . '/image/upload/f_auto,q_auto:best,w_' . $width . ',c_limit/' . $after;
            }
        }

        return $url;
    }

    /** srcset string for responsive loading, or '' when the host cannot resize the picture. */
    public static function srcset(?string $url, array $widths = [800, 1200, 1800]): string
    {
        $url = trim((string) $url);
        if ($url === '' || self::sharp($url, 100) === $url) {
            return '';
        }
        return implode(', ', array_map(fn ($w) => self::sharp($url, $w) . ' ' . $w . 'w', $widths));
    }

    private static function build(array $parts, string $query): string
    {
        return ($parts['scheme'] ?? 'https') . '://' . $parts['host'] . ($parts['path'] ?? '') . '?' . $query;
    }
}
