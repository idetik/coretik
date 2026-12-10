<?php

namespace Coretik\Tests\Integration;

use Coretik\Services\Forms\Scripts;
use Coretik\Tests\Integration\Fixtures\Forms\ContactJsonForm;
use Coretik\Tests\Integration\Fixtures\Forms\SignupTunnel;

/**
 * Prebuilt forms scripts (Coretik\Services\Forms\Scripts): published bundle or inline fallback, settings,
 * enqueued by the JSON forms when the forms.scripts service is declared.
 */
class FormsScriptsTest extends IntegrationTestCase
{
    protected string $dir;

    public function set_up(): void
    {
        parent::set_up();
        $GLOBALS['wp_scripts'] = null;
        $this->dir = \sys_get_temp_dir() . '/coretik-forms-scripts-' . \uniqid();
    }

    public function tear_down(): void
    {
        $this->container()->offsetUnset('forms.scripts');
        @\unlink($this->dir . '/' . Scripts::FILENAME);
        @\rmdir($this->dir);
        $GLOBALS['wp_scripts'] = null;
        parent::tear_down();
    }

    protected function container(): \ArrayAccess
    {
        $property = new \ReflectionProperty(\Coretik\App::class, 'container');
        $property->setAccessible(true);
        return $property->getValue(\coretik());
    }

    protected function scripts(): Scripts
    {
        return new Scripts($this->dir, 'https://example.test/app/themes/theme/dist/coretik/');
    }

    /**
     * Inline scripts printed after the handle (WordPress starts the list with false)
     *
     * @return string[]
     */
    protected function afterList(): array
    {
        return \array_values(\array_filter((array)\wp_scripts()->get_data(Scripts::HANDLE, 'after')));
    }

    protected function after(): string
    {
        return \implode("\n", $this->afterList());
    }

    public function testPublishedBundleIsEnqueuedByUrl(): void
    {
        Scripts::publish($this->dir);
        $this->scripts()->enqueue();

        $this->assertTrue(\wp_script_is(Scripts::HANDLE, 'enqueued'));
        $script = \wp_scripts()->registered[Scripts::HANDLE];
        $this->assertSame('https://example.test/app/themes/theme/dist/coretik/forms.min.js', $script->src);
        $this->assertSame(\md5_file(Scripts::BUNDLE), $script->ver, 'Versioned by the bundle content');
        $this->assertSame(1, $script->extra['group'] ?? null, 'In the footer');
        $this->assertStringNotContainsString('CoretikForms=', $this->after(), 'Bundle not inline');
        $this->assertStringContainsString('window.CoretikForms.configure({"ajaxUrl":"' . \admin_url('admin-ajax.php') . '"});', $this->after());
        $this->assertStringContainsString('window.CoretikForms.init(document);', $this->after());
    }

    public function testUnpublishedBundleIsPrintedInline(): void
    {
        $this->setExpectedIncorrectUsage(Scripts::class . '::enqueue');
        $this->scripts()->enqueue();

        $this->assertTrue(\wp_script_is(Scripts::HANDLE, 'enqueued'));
        $this->assertFalse(\wp_scripts()->registered[Scripts::HANDLE]->src);
        $after = $this->afterList();
        $this->assertSame(\trim((string)\file_get_contents(Scripts::BUNDLE)), \trim($after[0]), 'Bundle first');
        $this->assertStringStartsWith('window.CoretikForms.configure(', $after[1], 'Settings after the bundle');

        \ob_start();
        \wp_scripts()->do_items(Scripts::HANDLE);
        $printed = (string)\ob_get_clean();
        $this->assertStringContainsString('window.CoretikForms', $printed);
        $this->assertStringContainsString('<script', $printed);
    }

    public function testStalePublishedBundleIsPrintedInline(): void
    {
        Scripts::publish($this->dir);
        \file_put_contents($this->dir . '/' . Scripts::FILENAME, '/* older Coretik version */');

        $this->assertFalse($this->scripts()->isPublished());
        $this->setExpectedIncorrectUsage(Scripts::class . '::enqueue');
        $this->scripts()->enqueue();
        $this->assertFalse(\wp_scripts()->registered[Scripts::HANDLE]->src);
    }

    public function testEnqueueIsIdempotent(): void
    {
        Scripts::publish($this->dir);
        $this->scripts()->enqueue();
        $this->scripts()->enqueue();

        $this->assertCount(1, $this->afterList());
    }

    public function testSettingsAreMergedAndFiltered(): void
    {
        $filter = function (array $settings) {
            $settings['messages']['submit'] = 'Go';
            return $settings;
        };
        \add_filter('coretik/forms/scripts/settings', $filter);

        $js = $this->scripts()
            ->configure(['messages' => ['next' => 'Suivant', 'networkError' => '<b>"x"</b>']])
            ->configure(['ajaxUrl' => '/custom-ajax'])
            ->autoInit(false)
            ->inlineSettings();
        \remove_filter('coretik/forms/scripts/settings', $filter);

        $this->assertStringNotContainsString('init(document)', $js);
        $this->assertMatchesRegularExpression('/^window\.CoretikForms\.configure\((.*)\);$/', $js);
        \preg_match('/^window\.CoretikForms\.configure\((.*)\);$/', $js, $matches);
        $this->assertSame([
            'ajaxUrl' => '/custom-ajax',
            'messages' => ['next' => 'Suivant', 'networkError' => '<b>"x"</b>', 'submit' => 'Go'],
        ], \json_decode($matches[1], true));
        $this->assertStringNotContainsString('</b>', $js, 'Escaped for an inline <script>');
    }

    public function testDefaultsToTheThemeDistDirectory(): void
    {
        $scripts = new Scripts();
        $this->assertSame(\get_stylesheet_directory() . '/dist/coretik', $scripts->dir());
        $this->assertSame(\get_stylesheet_directory_uri() . '/dist/coretik', $scripts->url());
    }

    public function testJsonFormsEnqueueTheScriptsOnlyWhenTheServiceIsDeclared(): void
    {
        // Built directly: loading them in the forms handler would change the state checked by JsonFormsTest
        (new ContactJsonForm())->view([], true);
        $this->assertFalse(\wp_script_is(Scripts::HANDLE, 'registered'), 'Opt-in');

        Scripts::publish($this->dir);
        $this->container()->offsetSet('forms.scripts', fn () => $this->scripts());

        (new ContactJsonForm())->view([], true);
        $this->assertTrue(\wp_script_is(Scripts::HANDLE, 'enqueued'), 'JSON form');

        $GLOBALS['wp_scripts'] = null;
        (new SignupTunnel())->view([], true);
        $this->assertTrue(\wp_script_is(Scripts::HANDLE, 'enqueued'), 'Tunnel');
    }
}
