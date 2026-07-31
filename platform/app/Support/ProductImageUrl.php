<?php

namespace App\Support;

final class ProductImageUrl
{
    /**
     * Higher-quality delivery for product detail (Cloudinary); passthrough for local/static URLs.
     */
    public static function forDetail(string $url): string
    {
        $url = trim($url);
        if ($url === '') {
            return $url;
        }

        if (! str_contains($url, 'res.cloudinary.com') || ! str_contains($url, '/image/upload/')) {
            return $url;
        }

        if (preg_match('#/image/upload/[^v/][^/]*/#', $url)) {
            return $url;
        }

        if (preg_match('#/image/upload/(v\d+/)#', $url)) {
            return (string) preg_replace(
                '#/image/upload/(v\d+/)#',
                '/image/upload/c_limit,w_1600,q_auto:best,f_auto/$1',
                $url,
                1
            );
        }

        return (string) preg_replace(
            '#/image/upload/#',
            '/image/upload/c_limit,w_1600,q_auto:best,f_auto/',
            $url,
            1
        );
    }

    /**
     * @param  list<string>  $urls
     * @return list<string>
     */
    public static function mapForDetail(array $urls): array
    {
        return array_values(array_map(
            static fn (string $url) => self::forDetail($url),
            $urls
        ));
    }
}
