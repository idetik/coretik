<?php

namespace Coretik\Services\Forms;

/**
 * Enqueues the prebuilt forms scripts (dist/forms.min.js: the window.CoretikForms global) for the themes that do not
 * import the sources (scripts/index.js) in their own build. Opt-in: declaring the service is enough, the JSON forms
 * and tunnels enqueue the scripts when they are rendered.
 *
 *   $container['forms.scripts'] = fn () => new Scripts();
 *   // or: (new Scripts())->configure(['messages' => ['next' => __('Next', 'theme')]])->autoInit(false)
 *
 * vendor/ being out of the web root (Bedrock), the bundle is published into the theme by Composer
 * (Coretik\Composer\Assets::publish, see the README). Until it is, the bundle is printed inline.
 */
class Scripts
{
    public const HANDLE = 'coretik-forms';
    public const BUNDLE = __DIR__ . '/dist/forms.min.js';
    public const FILENAME = 'forms.min.js';

    protected array $settings = [];
    protected bool $autoInit = true;

    /**
     * @param string|null $dir Directory of the published bundle, {stylesheet directory}/dist/coretik by default
     * @param string|null $url URL of this directory, {stylesheet directory URI}/dist/coretik by default
     */
    public function __construct(protected ?string $dir = null, protected ?string $url = null)
    {
    }

    /**
     * Settings given to CoretikForms.configure(): ajaxUrl (admin-ajax.php by default), messages.
     */
    public function configure(array $settings): self
    {
        $this->settings = \array_replace_recursive($this->settings, $settings);
        return $this;
    }

    /**
     * CoretikForms.init(document) once loaded (default). Without it, the theme calls it itself.
     */
    public function autoInit(bool $autoInit = true): self
    {
        $this->autoInit = $autoInit;
        return $this;
    }

    public function dir(): string
    {
        return \untrailingslashit($this->dir ?? \get_stylesheet_directory() . '/dist/coretik');
    }

    public function url(): string
    {
        return \untrailingslashit($this->url ?? \get_stylesheet_directory_uri() . '/dist/coretik');
    }

    public function publishedPath(): string
    {
        return $this->dir() . '/' . static::FILENAME;
    }

    /**
     * The published bundle exists and is the one of the installed Coretik version.
     */
    public function isPublished(): bool
    {
        $published = $this->publishedPath();
        return \is_file($published) && \md5_file($published) === \md5_file(static::BUNDLE);
    }

    /**
     * Enqueues the bundle (in the footer) and its settings. Idempotent, called by the JSON forms when they are rendered.
     */
    public function enqueue(): void
    {
        if (\wp_script_is(static::HANDLE, 'enqueued') || \wp_script_is(static::HANDLE, 'done')) {
            return;
        }

        if ($this->isPublished()) {
            \wp_enqueue_script(static::HANDLE, $this->url() . '/' . static::FILENAME, [], \md5_file(static::BUNDLE), true);
        } else {
            \_doing_it_wrong(
                __METHOD__,
                \sprintf('The forms scripts are not published in %s, they are printed inline: publish them with Coretik\Composer\Assets::publish (see the README).', \esc_html($this->dir())),
                '2.5.0'
            );
            \wp_register_script(static::HANDLE, false, [], null, true);
            \wp_enqueue_script(static::HANDLE);
            \wp_add_inline_script(static::HANDLE, (string)\file_get_contents(static::BUNDLE));
        }

        \wp_add_inline_script(static::HANDLE, $this->inlineSettings());
    }

    /**
     * JS run after the bundle: CoretikForms.configure(settings), then CoretikForms.init(document) when autoInit.
     */
    public function inlineSettings(): string
    {
        $settings = \apply_filters('coretik/forms/scripts/settings', \array_replace_recursive(
            ['ajaxUrl' => \admin_url('admin-ajax.php')],
            $this->settings
        ), $this);

        // JSON_HEX_TAG: no "</script>" can close the inline script
        $json = \wp_json_encode($settings, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $js = \sprintf('window.CoretikForms.configure(%s);', $json);
        if ($this->autoInit) {
            $js .= 'window.CoretikForms.init(document);';
        }
        return $js;
    }

    /**
     * Copies the bundle into $dir (created when missing). Returns the path of the copy.
     */
    public static function publish(string $dir): string
    {
        $dir = \rtrim($dir, '/\\');
        if (!\is_dir($dir) && !\mkdir($dir, 0755, true) && !\is_dir($dir)) {
            throw new \RuntimeException(\sprintf('Coretik forms scripts: cannot create the directory %s.', $dir));
        }

        $target = $dir . '/' . static::FILENAME;
        if (!\copy(static::BUNDLE, $target)) {
            throw new \RuntimeException(\sprintf('Coretik forms scripts: cannot copy the bundle to %s.', $target));
        }
        return $target;
    }
}
