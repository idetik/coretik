<?php

namespace Coretik\Tests\Unit\Composer;

use Coretik\Composer\Assets;
use Coretik\Services\Forms\Scripts;
use PHPUnit\Framework\TestCase;

/**
 * Composer script publishing the prebuilt forms scripts (extra.coretik.assets-dir), without Composer:
 * the event is a stub exposing getIO() and getComposer()->getPackage()->getExtra().
 */
class AssetsTest extends TestCase
{
    protected string $root;
    protected string $cwd;

    protected function setUp(): void
    {
        $this->cwd = (string)\getcwd();
        $this->root = \sys_get_temp_dir() . '/coretik-assets-' . \uniqid();
        \mkdir($this->root);
        $this->root = (string)\realpath($this->root); // macOS: /var is a link to /private/var, as getcwd() answers
        \chdir($this->root);
    }

    protected function tearDown(): void
    {
        \chdir($this->cwd);
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($this->root, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($files as $file) {
            $file->isDir() ? \rmdir($file->getPathname()) : \unlink($file->getPathname());
        }
        \rmdir($this->root);
    }

    protected function event(array $extra): object
    {
        $io = new class {
            public array $written = [];
            public array $errors = [];
            public function write($message): void
            {
                $this->written[] = $message;
            }
            public function writeError($message): void
            {
                $this->errors[] = $message;
            }
        };
        $package = new class ($extra) {
            public function __construct(private array $extra)
            {
            }
            public function getExtra(): array
            {
                return $this->extra;
            }
        };
        $composer = new class ($package) {
            public function __construct(private object $package)
            {
            }
            public function getPackage(): object
            {
                return $this->package;
            }
        };

        return new class ($io, $composer) {
            public function __construct(private object $io, private object $composer)
            {
            }
            public function getIO(): object
            {
                return $this->io;
            }
            public function getComposer(): object
            {
                return $this->composer;
            }
        };
    }

    public function testPublishesTheFormsBundleIntoTheAssetsDirRelativeToTheProjectRoot(): void
    {
        $event = $this->event(['coretik' => ['assets-dir' => 'web/app/themes/theme/dist/coretik/']]);

        Assets::publish($event);

        $target = $this->root . '/web/app/themes/theme/dist/coretik/' . Scripts::FILENAME;
        $this->assertFileEquals(Scripts::BUNDLE, $target);
        $this->assertCount(1, $event->getIO()->written);
        $this->assertStringContainsString($target, $event->getIO()->written[0]);
    }

    public function testPublishingAgainReplacesAnOlderBundle(): void
    {
        $dir = $this->root . '/public/coretik';
        \mkdir($dir, 0755, true);
        \file_put_contents($dir . '/' . Scripts::FILENAME, '/* older */');

        Assets::publish($this->event(['coretik' => ['assets-dir' => $dir]]));

        $this->assertFileEquals(Scripts::BUNDLE, $dir . '/' . Scripts::FILENAME, 'Absolute path kept');
    }

    public function testWarnsWithoutAssetsDir(): void
    {
        $event = $this->event([]);

        Assets::publish($event);

        $this->assertSame([], $event->getIO()->written);
        $this->assertStringContainsString('extra.coretik.assets-dir', $event->getIO()->errors[0]);
        $this->assertSame([], \array_diff(\scandir($this->root), ['.', '..']), 'Nothing written');
    }

    public function testUnwritableDirectoryFails(): void
    {
        \file_put_contents($this->root . '/file', '');

        $this->expectException(\RuntimeException::class);
        @Assets::publishTo($this->root . '/file/coretik');
    }
}
