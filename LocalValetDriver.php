<?php

use Valet\Drivers\LaravelValetDriver;

/**
 * Local development only (Laravel Valet).
 *
 * Serves the Jigsaw landing page (site/build_local) on hamoda-dev.test and
 * falls back to the Laravel app for any path the static site doesn't have.
 * Rebuild the static site with `npm run dev` or `vendor/bin/jigsaw build` in site/.
 */
class LocalValetDriver extends LaravelValetDriver
{
    private const STATIC_ROOT = '/site/build_local';

    public function serves(string $sitePath, string $siteName, string $uri): bool
    {
        return parent::serves($sitePath, $siteName, $uri)
            && is_dir($sitePath . self::STATIC_ROOT);
    }

    /** @return string|false */
    public function isStaticFile(string $sitePath, string $siteName, string $uri)
    {
        return $this->siteFile($sitePath, $uri) ?? parent::isStaticFile($sitePath, $siteName, $uri);
    }

    // Valet never treats "/" as a static file, so the home page is routed here.
    public function frontControllerPath(string $sitePath, string $siteName, string $uri): ?string
    {
        return $this->siteFile($sitePath, $uri) ?? parent::frontControllerPath($sitePath, $siteName, $uri);
    }

    /** Resolve a URI to a file in the Jigsaw build (/ → /index.html, /ar → /ar/index.html). */
    private function siteFile(string $sitePath, string $uri): ?string
    {
        $root = realpath($sitePath . self::STATIC_ROOT);
        if ($root === false) {
            return null;
        }

        $path = parse_url($uri, PHP_URL_PATH) ?: '/';

        foreach ([$path, rtrim($path, '/') . '/index.html'] as $candidate) {
            $file = realpath($root . $candidate);

            if ($file !== false && is_file($file) && str_starts_with($file, $root . DIRECTORY_SEPARATOR)) {
                return $file;
            }
        }

        return null;
    }
}
