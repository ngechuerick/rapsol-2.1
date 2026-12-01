<?php

namespace App\Support;

class Site
{
    /**
     * The one official address of the site, for anything search engines
     * read: canonical links, the sitemap, robots.txt and structured data.
     *
     * On the live site this is APP_URL from .env, whatever address the
     * visitor typed. That matters because the site answers on more than one
     * (with and without "www", for a start), and search engines treat each
     * as a separate copy unless every page names the same official one.
     *
     * Everywhere else (your computer, tests) it follows the address in use,
     * so nothing has to be configured to work locally.
     */
    public static function url(string $path = ''): string
    {
        $base = app()->environment('production')
            ? rtrim((string) config('app.url'), '/')
            : rtrim(url('/'), '/');

        $path = trim($path, '/');

        return $path === '' ? $base : $base . '/' . $path;
    }

    /**
     * Social profiles that are real, for structured data. The placeholder
     * addresses in config/site.php point at each network's own home page;
     * those are left out, since telling Google that facebook.com is "us"
     * would be wrong.
     */
    public static function socialProfiles(): array
    {
        return collect((array) config('site.socials'))
            ->map(fn ($url) => trim((string) $url))
            ->filter(fn (string $url) => $url !== '' && trim((string) parse_url($url, PHP_URL_PATH), '/') !== '')
            ->values()
            ->all();
    }
}
