<?php

namespace Coretik\Services\Email\Viewer;

use Coretik\Services\Email\Mail;
use Coretik\Services\Email\Mailer;

/**
 * Catalog of the viewer built from the mails of the application: each entry has a sample builder, which makes the
 * mail from the context (sample data). Previews and test sendings go through the Mailer, without side effects.
 *
 * $catalog = (new MailCatalog($mailer))
 *     ->group('Compte')
 *     ->add('account.password_reset', 'Mot de passe oublié', fn (array $context) => new PasswordReset($context['user'], '#'),
 *         'Lien de réinitialisation du mot de passe.', 'Automatique : mot de passe oublié')
 *     ->group('Commandes')
 *     ->add('order.confirmation', 'Confirmation', fn (array $context) => $context['order'] ? new OrderConfirmation($context['order']) : null)
 *     ->withContext(fn (array $query) => ['user' => wp_get_current_user(), 'order' => latest_order()]);
 *
 * Or extend it: register() declares the entries (called once, lazily), context() / contextFields() choose the samples.
 * Default context: ['user' => the current user]. A builder returning null: preview unavailable for this context.
 *
 * Without sample builders: the mail classes with a #[CatalogEntry] attribute, found in a directory or added one by one.
 * Their sample is SampleMail::sample(), or the constructor arguments taken from the context (autowire()).
 *
 * $catalog->discover(get_theme_file_path('src/Mails'), 'App\Mails');     // Scanned on first use (viewer page only)
 * $catalog->group('Commandes')->addMail(OrderConfirmation::class);
 */
class MailCatalog implements Catalog
{
    /** @var array<string, array{entry: Entry, mail: callable(array): ?Mail}> */
    protected array $definitions = [];

    protected string $group = '';
    protected bool $registered = false;

    /** @var array<array{directory: string, namespace: string, group: string}> directories to scan, on first use */
    protected array $discoveries = [];

    /** @var (callable(array<string, string>): array)|null */
    protected $context = null;

    /** @var (callable(array): string)|null */
    protected $fields = null;

    public function __construct(protected Mailer $mailer)
    {
    }

    /**
     * Entries of the subclasses, declared once before the first use
     */
    protected function register(): void
    {
    }

    protected function boot(): void
    {
        if (!$this->registered) {
            $this->registered = true;
            $this->register();
        }

        while ($discovery = array_shift($this->discoveries)) {
            $this->scan($discovery['directory'], $discovery['namespace'], $discovery['group']);
        }
    }

    /**
     * Group of the next entries; with $define, only for the entries it adds
     *
     * @param (callable(static): mixed)|null $define
     */
    public function group(string $group, ?callable $define = null): static
    {
        if (!$define) {
            $this->group = $group;
            return $this;
        }

        $previous = $this->group;
        $this->group = $group;
        try {
            $define($this);
        } finally {
            $this->group = $previous;
        }

        return $this;
    }

    /**
     * An entry and its sample builder, in the current group. Same key: the entry is replaced (kept in place).
     *
     * @param callable(array): ?Mail $mail
     */
    public function add(string $key, string $label, callable $mail, string $description = '', string $trigger = ''): static
    {
        return $this->entry(new Entry($key, $label, $this->group, $description, $trigger), $mail);
    }

    /**
     * @param callable(array): ?Mail $mail
     */
    public function entry(Entry $entry, callable $mail): static
    {
        $this->definitions[$entry->key] = ['entry' => $entry, 'mail' => $mail];
        return $this;
    }

    /**
     * A mail class with its #[CatalogEntry] (label from the class name without it), in the current group
     *
     * @param class-string<Mail> $class
     */
    public function addMail(string $class, ?string $key = null): static
    {
        if (!is_subclass_of($class, Mail::class) || (new \ReflectionClass($class))->isAbstract()) {
            throw new \InvalidArgumentException(sprintf('%s is not a concrete %s.', $class, Mail::class));
        }

        $attribute = static::attribute($class);

        return $this->entry(
            new Entry(
                $key ?? $attribute->key ?? static::keyOf($class),
                $attribute?->label ?: static::labelOf($class),
                $attribute?->group ?: $this->group,
                $attribute->description ?? '',
                $attribute->trigger ?? '',
            ),
            fn (array $context) => static::sample($class, $context)
        );
    }

    /**
     * The mail classes of a PSR-4 directory with a #[CatalogEntry] attribute, in the order of their paths, scanned on
     * first use. Keys from the class path under the namespace: Account\PasswordReset => account.password_reset.
     * Entries without group get the current one.
     */
    public function discover(string $directory, string $namespace): static
    {
        $this->discoveries[] = ['directory' => $directory, 'namespace' => $namespace, 'group' => $this->group];
        if ($this->registered) {
            $this->boot();
        }

        return $this;
    }

    protected function scan(string $directory, string $namespace, string $group): void
    {
        $directory = rtrim($directory, '/\\');
        if (!is_dir($directory)) {
            return;
        }

        $paths = [];
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            if ($file->isFile() && 'php' === $file->getExtension()) {
                $paths[] = substr($file->getPathname(), strlen($directory) + 1, -4);
            }
        }
        sort($paths);

        $previous = $this->group;
        $this->group = $group;
        try {
            foreach ($paths as $path) {
                $class = trim($namespace, '\\') . '\\' . str_replace('/', '\\', $path);
                if (
                    !class_exists($class)
                    || !is_subclass_of($class, Mail::class)
                    || (new \ReflectionClass($class))->isAbstract()
                    || !($attribute = static::attribute($class))
                ) {
                    continue;
                }

                $this->addMail($class, $attribute->key ?? static::keyOf($class, $namespace));
            }
        } finally {
            $this->group = $previous;
        }
    }

    /**
     * @param class-string $class
     */
    public static function attribute(string $class): ?CatalogEntry
    {
        $attributes = (new \ReflectionClass($class))->getAttributes(CatalogEntry::class);
        return $attributes ? $attributes[0]->newInstance() : null;
    }

    /**
     * Key of a class, from its path under $namespace (its short name without): Account\\PasswordReset => account.password_reset
     */
    public static function keyOf(string $class, ?string $namespace = null): string
    {
        $class = trim($class, '\\');
        $namespace = trim((string)$namespace, '\\');
        $relative = '' !== $namespace && str_starts_with($class, $namespace . '\\')
            ? substr($class, strlen($namespace) + 1)
            : substr((string)strrchr('\\' . $class, '\\'), 1);

        return implode('.', array_map(fn ($part) => strtolower(static::words($part, '_')), explode('\\', $relative)));
    }

    /**
     * Label of a class without attribute: PasswordReset => "Password reset"
     */
    public static function labelOf(string $class): string
    {
        return ucfirst(strtolower(static::words(substr((string)strrchr('\\' . $class, '\\'), 1), ' ')));
    }

    /**
     * Words of a class name joined by $separator: HTMLMailPreview => HTML Mail Preview
     */
    protected static function words(string $name, string $separator): string
    {
        return (string)preg_replace('/(?<=[a-z0-9])(?=[A-Z])|(?<=[A-Z])(?=[A-Z][a-z])/', $separator, $name);
    }

    /**
     * The sample mail of a class: SampleMail::sample(), otherwise autowire()
     *
     * @param class-string<Mail> $class
     */
    public static function sample(string $class, array $context): ?Mail
    {
        if (is_subclass_of($class, SampleMail::class)) {
            return $class::sample($context);
        }

        return static::autowire($class, $context);
    }

    /**
     * A mail built with its constructor arguments taken from the context: the value of the same name when its type
     * matches, otherwise the first object of the context of the type of the parameter, otherwise the default value
     * or null. Null when a required argument is missing (preview unavailable).
     *
     * __construct(WP_User $user)              => $context['user'], or the first WP_User of the context
     * __construct(Order $order, bool $paid = false)
     *
     * @param class-string<Mail> $class
     */
    public static function autowire(string $class, array $context): ?Mail
    {
        $constructor = (new \ReflectionClass($class))->getConstructor();
        $args = [];

        foreach ($constructor?->getParameters() ?? [] as $parameter) {
            if ($parameter->isVariadic()) {
                break;
            }

            $type = $parameter->getType();
            $name = $parameter->getName();

            if (array_key_exists($name, $context) && static::accepts($type, $context[$name])) {
                $args[] = $context[$name];
                continue;
            }

            foreach ($context as $value) {
                if (is_object($value) && static::acceptsObject($type, $value)) {
                    $args[] = $value;
                    continue 2;
                }
            }

            if ($parameter->isDefaultValueAvailable()) {
                $args[] = $parameter->getDefaultValue();
            } elseif ($type?->allowsNull()) {
                $args[] = null;
            } else {
                return null;
            }
        }

        return new $class(...$args);
    }

    /**
     * Whether a value fits a parameter type: objects by class, scalars and arrays by their builtin type
     */
    protected static function accepts(?\ReflectionType $type, mixed $value): bool
    {
        if (null === $type) {
            return true;
        }

        if (null === $value) {
            return $type->allowsNull();
        }

        foreach (static::typeNames($type) as $name) {
            $accepted = match ($name) {
                'mixed' => true,
                'object' => is_object($value),
                'array', 'iterable' => is_array($value) || ('iterable' === $name && $value instanceof \Traversable),
                'string' => is_string($value),
                'int' => is_int($value),
                'float' => is_float($value) || is_int($value),
                'bool' => is_bool($value),
                'true' => true === $value,
                'false' => false === $value,
                'callable' => is_callable($value),
                default => $value instanceof $name,
            };

            if ($accepted) {
                return true;
            }
        }

        return false;
    }

    /**
     * Whether an object of the context fits a parameter typed with a class (never for untyped or builtin parameters)
     */
    protected static function acceptsObject(?\ReflectionType $type, object $value): bool
    {
        foreach ($type ? static::typeNames($type) : [] as $name) {
            if (class_exists($name) || interface_exists($name)) {
                if ($value instanceof $name) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * @return string[]
     */
    protected static function typeNames(\ReflectionType $type): array
    {
        if ($type instanceof \ReflectionNamedType) {
            return [$type->getName()];
        }

        $names = [];
        foreach ($type instanceof \ReflectionUnionType || $type instanceof \ReflectionIntersectionType ? $type->getTypes() : [] as $inner) {
            $names = array_merge($names, static::typeNames($inner));
        }

        return $names;
    }

    public function remove(string $key): static
    {
        $this->boot();
        unset($this->definitions[$key]);
        return $this;
    }

    public function has(string $key): bool
    {
        $this->boot();
        return isset($this->definitions[$key]);
    }

    /**
     * Context of the previews from the query string, and its toolbar fields (HTML)
     *
     * @param callable(array<string, string>): array $context
     * @param (callable(array): string)|null $fields
     */
    public function withContext(callable $context, ?callable $fields = null): static
    {
        $this->context = $context;
        $this->fields = $fields;
        return $this;
    }

    public function entries(): array
    {
        $this->boot();
        return array_values(array_column($this->definitions, 'entry'));
    }

    public function context(array $query): array
    {
        if ($this->context) {
            return (array)($this->context)($query);
        }

        return ['user' => \wp_get_current_user()];
    }

    public function contextFields(array $context): string
    {
        return $this->fields ? (string)($this->fields)($context) : '';
    }

    /**
     * The sample mail of an entry for this context, null when unknown or unavailable
     */
    public function mail(string $key, array $context): ?Mail
    {
        $this->boot();
        $definition = $this->definitions[$key] ?? null;
        $mail = $definition ? ($definition['mail'])($context) : null;

        return $mail instanceof Mail ? $mail : null;
    }

    public function preview(string $key, array $context): ?Preview
    {
        $mail = $this->mail($key, $context);
        return $mail ? Preview::fromEmail($this->mailer->compose($mail)) : null;
    }

    /**
     * Mailer::test(): recipient replaced, no copies, nothing recorded
     */
    public function sendTest(string $key, array $context, string $to): bool
    {
        $mail = $this->mail($key, $context);
        return $mail && $this->mailer->test($mail, $to);
    }
}
