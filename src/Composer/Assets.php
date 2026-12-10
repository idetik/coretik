<?php

namespace Coretik\Composer;

use Coretik\Services\Forms\Scripts;

/**
 * Composer script publishing the public assets of Coretik (the prebuilt forms scripts) into a directory served
 * by the web server: vendor/ is out of the web root with Bedrock. In the composer.json of the project:
 *
 *   "scripts": {
 *       "post-install-cmd": ["Coretik\\Composer\\Assets::publish"],
 *       "post-update-cmd": ["Coretik\\Composer\\Assets::publish"]
 *   },
 *   "extra": { "coretik": { "assets-dir": "web/app/themes/my-theme/dist/coretik" } }
 *
 * assets-dir is relative to the project root. Ignore it in git: it is published again on each install.
 */
class Assets
{
    public const EXTRA_KEY = 'assets-dir';

    /**
     * @param object $event A Composer\Script\Event (composer/composer is not a dependency)
     */
    public static function publish($event): void
    {
        $io = $event->getIO();
        $extra = $event->getComposer()->getPackage()->getExtra();
        $dir = $extra['coretik'][static::EXTRA_KEY] ?? null;

        if (empty($dir) || !\is_string($dir)) {
            $io->writeError('<warning>Coretik assets: no extra.coretik.assets-dir in composer.json, nothing published.</warning>');
            return;
        }

        foreach (static::publishTo(static::absolute($dir, \getcwd() ?: '.')) as $path) {
            $io->write(\sprintf('Coretik assets: <info>%s</info> published.', $path));
        }
    }

    /**
     * Publishes the assets into $dir: the paths of the copies.
     *
     * @return string[]
     */
    public static function publishTo(string $dir): array
    {
        return [Scripts::publish($dir)];
    }

    protected static function absolute(string $dir, string $root): string
    {
        if (\str_starts_with($dir, '/') || \preg_match('#^[A-Za-z]:[\\\\/]#', $dir)) {
            return $dir;
        }
        return \rtrim($root, '/\\') . '/' . $dir;
    }
}
