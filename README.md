[![Latest Stable Version](http://poser.pugx.org/idetik/coretik/v)](https://packagist.org/packages/idetik/coretik) [![License](http://poser.pugx.org/idetik/coretik/license)](https://github.com/idetik/coretik/blob/master/LICENSE.md)
# Coretik : Wordpress framework

Manage models, queries, services and more...

## Installation

`composer require idetik/coretik`


## Tests

```bash
# Unit tests (no WordPress, no database)
composer test

# Integration tests: WordPress test suite with a MySQL database
docker run -d --name coretik-tests-mysql -e MYSQL_ROOT_PASSWORD=root -e MYSQL_DATABASE=coretik_tests -p 3307:3306 --tmpfs /var/lib/mysql mysql:8.4
composer test:integration

# Static analysis
composer phpstan

# Forms scripts (node:test + jsdom), then rebuild the prebuilt bundle after a change of the scripts
npm ci && npm run test:js
npm run build:forms # src/Services/Forms/dist/forms.min.js, committed: a test fails when it is outdated
```

The database settings can be changed with the `WP_TESTS_DB_HOST`, `WP_TESTS_DB_NAME`, `WP_TESTS_DB_USER` and `WP_TESTS_DB_PASSWORD` environment variables.

To test a project built with coretik, see [Testing](#testing).

## Acorn

coretik can be used with [Acorn](https://roots.io/acorn/) (Laravel components in WordPress, versions 5 and 6). Acorn discovers the coretik service provider, which exposes the coretik application in the Acorn container:

```php
app('coretik')->schema('product'); // same as coretik()->schema('product')
```

With Acorn, `app()` is the Laravel helper: use `coretik()` to reach the coretik application.

## Get started

### Dependency Injection Container

A coretik application uses Pimple as Dependency injection containers.
As many other dependency injection containers, Pimple manages two different kind of data: services and parameters.
Please read the official documentation on Github: https://github.com/silexphp/Pimple.
Coretik comes with severals services built in. You can find them in `src/Services` (doc in the todoux list...)

First, create your application container in your functions.php :

```php
use Coretik\App;
use Coretik\Core\Container;

$container = new Container();

$container['my-service'] = function ($container) {
    return new MyService();
};

App::run($container);
```


### Schema : declare custom post type and taxonomies

#### Simple use case

```php
use Coretik\Core\Builders\Taxonomy;
use Coretik\Core\Builders\PostType;

// Declare post type
PostType::make('my_custom_post_type')
    ->setSingularName('Title')
    ->setPluralName('Titles')
    ->addToSchema();

// Declare taxonomy
Taxonomy::make('my_taxonomy')
    ->setSingularName('Title')
    ->setPluralName('Titles')
    ->for('my_custom_post_type')
    ->addToSchema();
```

#### Advanced

This is an advanced use case using [models](#models), [queries](#queries), [handlers](#handlers) and [macros](#macros)

##### Post type

```php
use Coretik\Core\Builders\Taxonomy;

use App\Model\MyModel;
use App\Query\MyQuery;
use App\Handler\MyHandlerA;
use App\Handler\MyHandlerB;

// Accept same arguments as register_post_type() (https://developer.wordpress.org/reference/functions/register_post_type/) and register_extended_post_type() (https://github.com/johnbillion/extended-cpts/wiki/Registering-Post-Types)
$register_extended_post_type_args = [];

PostType::make('my_custom_post_type')
    ->setSingularName('Title')
    ->setPluralName('Titles')
    ->setArgs($register_extended_post_type_args) // Optional, 
    ->factory(MyModel::class) // Optional, you can add a custom model factory or use the default factory built in Coretik 
    ->querier(MyQuery::class) // Optional, you can add a custom query class or use the default querier built in Coretik
    ->handler(MyHandlerA::class) // Optional, you can use many handlers on the same builder
    ->handler(MyHandlerB::class)
    ->attach('myMacroA', 'my_callable') // Optional, you can attach all callables you want
    ->attach('myMacroB', 'my_callable')
    ->addToSchema();
```

##### Taxonomy

```php
use Coretik\Core\Builders\Taxonomy;

use App\Model\MyTermModel;
use App\Query\MyTermQuery;
use App\Handler\MyTermHandlerA;
use App\Handler\MyTermHandlerB;

// Accept same arguments as register_taxonomy() (https://developer.wordpress.org/reference/functions/register_taxonomy/) and register_extended_taxonomy() (https://github.com/johnbillion/extended-cpts/wiki/Registering-taxonomies)
$register_extended_taxonomy_args = [];

Taxonomy::make('my_custom_taxonomy')
    ->setSingularName('Title')
    ->setPluralName('Titles')
    ->setArgs($register_extended_taxonomy_args) // Optional, 
    ->factory(MyTermModel::class) // Optional, you can add a custom model factory or use the default factory built in Coretik 
    ->querier(MyTermQuery::class) // Optional, you can add a custom query class or use the default querier built in Coretik
    ->handler(MyTermHandlerA::class) // Optional, you can use many handlers on the same builder
    ->handler(MyTermHandlerB::class)
    ->attach('myMacroA', 'my_callable') // Optional, you can attach all callables you want
    ->attach('myMacroB', 'my_callable')
    ->addToSchema();
```

### Models

As model in MVC design pattern, it contains only the pure application data. This makes it easier to maintain and scale the application over time.
It supports relathionships between post types and taxonomies or others customs stuffs.


#### Setup

```php
use Coretik\Core\Models\Wp\PostModel;

class MyPostModel extends PostModel
{
    public function foo()
    {
        return 'bar';
    }
}

$postSchema = coretik()->schema('post');
$postSchema->factory(MyPostModel::class);
```

#### Usage

```php
$models = coretik()->schema('post')->query()->models();

foreach ($models as $model) {
    echo $model->foo(); // 'bar'
}
```

#### Advanced

Models can handle post metas easily, including protected metas. Models provides a meta accessor like object properties. Metas have to be declared in the model constructor.
Only declared metas will be saved in database on a CRUD action.

```php
use Coretik\Core\Models\Wp\PostModel;
use Coretik\Core\Models\Interfaces\ModelInterface;
use Coretik\Core\Collection;

class MyPostModel extends PostModel
{
    protected function initializeModel(): void
    {
        $this->declareMetas([
            'ma_meta_a' => 'bdd_field_name',
            'ma_meta_b' => 'other_bdd_field_name',
        ]);

        // Each meta
        // @see Core/Models/MetaDefinition.php
        $this->metaDefinition('ma_meta_a')->castTo('array');
        $this->metaDefinition('ma_meta_b')->protectWith(fn ($model) => (bool)$model->canIUpdateThisValue());
    }

    public function canIUpdateThisValue(): bool
    {
        // @todo create a guard
        return true;
    }

    public function foo(): string
    {
        if (in_array('bar', $this->get('ma_meta_a'))) {
            return 'bar';
        }

        return 'foo';
    }

    /**
     * Accessor
     * 
     * To define an accessor, create a getFooAttribute method on your model where Foo is the "studly" cased name of the column you wish to access.
     * In this example, we'll define an accessor for the first_name attribute. The accessor will automatically be called when attempting to retrieve the value of the first_name attribute:
     */
    public function getFirstNameAttribute(): string
    {
        if (empty($this->get('ma_meta_b'))) {
            return 'toto';
        }
        
        return $this->get('ma_meta_b');
    }

    /**
     * Mutator
     * 
     * To define a mutator, define a setFooAttribute method on your model where Foo is the "studly" cased name of the column you wish to access.
     * So, again, let's define a mutator for the first_name attribute. This mutator will be automatically called when we attempt to set the value of the first_name attribute on the model:
     */
    public function setFirstNameAttribute($value)
    {
        $this->ma_meta_b = strtolower($value);
    }

    /**
     * Relationships
     * 
     * For now, only post <-> taxonomy relationships are ready to use with wp-admin.
     * Posts to posts relationships (1, n) require an extra handler on the post type builder, who update the post_parent column on save post.
     * We are working to include this feature on a next release.
     */
    public function setCategory(ModelInterface|int|string $category): self
    {
        $current = $this->category();
        if (!empty($current)) {
            $this->detachTerm($current, 'my_category_taxonomy');
        }
        $this->setTerm($category, 'my_category_taxonomy');
        return $this;
    }

    public function category(): ?ModelInterface
    {
        return $this->hasOne('my_category_taxonomy');
    }

    public function setAttributes(array $attributes): self
    {
        $this->attributes()->each(fn ($attribute) => $this->detachTerm($attribute, 'my_attributes_taxonomy'));
        $this->attributes = [];
        foreach ($attributes as $attr) {
            $this->setTerm($attribute, 'my_attributes_taxonomy');
        }
        return $this;
    }

    public function attributes(): Collection
    {
        return $this->hasMany('my_attributes_taxonomy');
    }

    public function addToGroup(int $post_group_id): self
    {
        $this->post_parent = $group_id;
        return $this;
    }

    public function group(): ?ModelInterface
    {
        return $this->belongsTo('my_post_type_group'); // require an extra handler
    }
}

$postSchema = coretik()->schema('my_custom_post_type');
$postSchema->factory(MyPostModel::class);
```

`coretik()->schema($name)` returns a `BuilderInterface` (or `null`): typed builders of the application, by name or model class, throw a `ContainerValueNotFoundException` when missing (built-in ones such as `post` or `category`: `schema($name)`):

```php
coretik()->postType('my_custom_post_type'); // PostType: endpoint(), handlers…
coretik()->taxonomy('my_taxonomy');         // Taxonomy
coretik()->userType('customer');            // UserType
coretik()->schema()->postType(MyPostModel::class); // same accessors on the schema
```

The roles of the user types are saved on admin requests, when their definitions change. A database installed from WP-CLI (seeding, deployment) has none of them until then: save them right away with `\Coretik\Core\Builders\Users\Registry::instance()->persist()`.

Create & save a model :
```php
$model = coretik()->schema('my_custom_post_type')->model();
$model->post_title = 'Mr Bar Foo';
$model->post_status = 'publish';
$model->ma_meta_a = 'Foo';
$model->first_name = 'Bar';
$model->setAttributes(['smart', 'tall']);
$model->addToGroup(100); // a post with title 'Groupe 1' from 'my_post_type_group' with ID 100, 
$model->save();

$modelId = $model->id();
```

Use a model :

```php
$myModel = coretik()->schema('my_custom_post_type')->model($modelId);

echo $myModel->foo(); // foo
echo $myModel->ma_meta_a; // ['Foo']
echo $myModel->first_name; // bar
echo $myModel->ma_meta_b; // bar
echo $myModel->group()->title(); // Groupe 1
$myModel->attributes()->each(fn ($attributeModel) => echo $attributeModel->title() . ', '); // smart, tall, 
```

Update metas quietly, without saving the model (no `saving` / `updating` / `saved` events, no `wp_update_post()` nor `save_post` hooks), for data the model updates on its own (sync state, counters, logs…):

```php
$myModel->updateMetaQuietly('ma_meta_a', ['Foo', 'Baz']); // local or database key
$myModel->updateMetasQuietly(['ma_meta_a' => ['Foo'], 'other_bdd_field_name' => 'qux']); // all keys checked first
$myModel->deleteMetaQuietly('ma_meta_a');
```

Values are stored as given (a collection as an array). A value assigned before (`$myModel->ma_meta_a = …`) is dropped: reads go back to the database and a later `save()` won't write it again. Protected metas and unsaved models are rejected (`LogicException`).


### Queries

Use coretik queries to retrieve models behind complex clauses. Queries are more readables and useables than a basic wp_query who need to manage metas, taxonomies and settings directly.
Four kinds of query are ready to use: PostQuery, TermQuery, UserQuery and CommentQuery.

#### Simple query

One way to query all wp_post filtered by default query args, and browse result models :

See `src/Core/Query/Post::getQueryArgsDefault()`

By default, only published posts are queried on frontend and in AJAX requests. Other statuses (draft, private, future…) are queried in admin, cron and CLI, and in AJAX for users who can edit the post type. Use the `coretik/query/post/default_status` filter to change it:

```php
add_filter('coretik/query/post/default_status', function ($status, string $post_type) {
    return 'my_custom_post_type' === $post_type && is_user_logged_in() ? ['publish', 'private'] : $status;
}, 10, 2);
```

```php
$models = coretik()->schema('my_custom_post_type')->query()->models();

foreach ($models as $model) {
    echo $model->title();
}
```
#### Count

```php
$query = coretik()->schema('my_custom_post_type')->query()->limit(10);

$query->count(); // Results of the current page (10 max)
$query->total(); // Results of all pages (found_posts)
```

#### Ids

```php
$query = coretik()->schema('my_custom_post_type')->query()->all();

$query->ids();     // Loads the posts (and primes their metas and terms caches), then reads their ID
$query->onlyIds(); // int[] in one light query: fields=ids, no row count, no meta / term cache (posts only)
```

`onlyIds()` leaves the query unchanged: use it for id lists and counts on large sets, `models()` when the models are needed.

#### Others query
See `src/Core/Query/Adapters` folder. 

#### Where clauses

```php
$query = coretik()->schema('my_custom_post_type')->query();

$query->where('post_parent', 100);       // Query parameter, same as set('post_parent', 100)
$query->whereMeta('price', 50, '>');     // Meta query
$query->whereTax('my_taxonomy', 12);     // Tax query (posts only)
```

`where($key, $value)` only accepts the query parameters listed in the adapter `PARAMETERS` constant, with the `=` operator, outside of an `or()`. Anything else throws an `InvalidArgumentException`: use `whereMeta()` to filter on a meta.


### Custom query
#### Setup

```php
use Coretik\Core\Query\Post as PostQuery;
use Coretik\Core\Models\Interfaces\ModelInterface;

class MyPostQuery enxtends PostQuery
{
    public function myCustomFilter(): self
    {
        $this->set([...]);
        $this->whereMeta([...]);
        $this->whereTax([...]);
        return $this;
    }

    public function ordered(): self
    {
        $this->set('orderby', 'menu_order title');
        $this->set('order', 'ASC');
        return $this;
    }

    public function category(int $category): self
    {
        $this->whereTax('my_taxonomy', $category);
        return $this;
    }

    public function inGroup(int $group_id): self
    {
        $this->set('post_parent', $group_id);
        return $this;
    }

    public function withAttribute(string $attribute): self
    {
        $this->whereTax('my_attributes_taxonomy', $attribute, 'IN', 'slug');
        return $this;
    }
}

$postSchema = coretik()->schema('my_custom_post_type');
$postSchema->querier(MyPostQuery::class);
```

#### Usage

```php
$result = coretik()
            ->schema('my_custom_post_type')
                ->query()
                    ->ordered()
                    ->inGroup(100)
                    ->withAttribute('smart')
                        ->or('small')
                    ->whereMeta('ma_meta_b', 'bar')
                    ->first();

echo $result->title(); // Mr Bar Foo
```

### Handlers

Handlers were designed to be reusable, maintainable and flexible. Handlers allow us to hook anythings about a post type or taxonomy, and give us the capability to modify the default workflow as you want.

Your handler have to implement `Coretik\Core\Builders\Interfaces\HandlerInterface;`

The handlers of a builder are found by class (subclasses included), in the declaration order:

```php
coretik()->schema('session')->getHandler(ScheduledEventsHandler::class);                  // first one, or null
coretik()->schema('camp')->getHandlersOf(EndpointHandler::class, fn ($handler) => /* … */ true); // array
coretik()->schema('camp')->endpoint('inscription');                                        // post types: EndpointHandler by name
```

Let's take an example of an application with many formations belongs to categories. Each formation has many events belongs to the same categories.
We have a formation post type, an event post type and a category taxonomy.
I want to update the event category when I change its formation category.


```php
use Coretik\Core\Builders\Interfaces\HandlerInterface;
use Coretik\Core\Builders\Interfaces\HandlerInterface;

/**
 * Reset session domain on formation saving
 */
class FormationCategoryOnChangeHandler implements HandlerInterface
{
    private $builder;

    public function handle(BuilderInterface $builder): void
    {
        $this->builder = $builder;
        \add_action('set_object_terms', [$this, 'setEventsCategory'], 10, 6);
    }

    public function freeze(): void
    {
        \remove_action('set_object_terms', [$this, 'setEventsCategory'], 10, 6);
    }

    public function setEventsCategory($object_id, $terms, $tt_ids, $taxonomy, $append, $old_tt_ids)
    {
        // Ensure current post editing belongs to our builder
        if (!$this->builder->concern((int)$object_id)) {
            return;
        }

        // Bypass if any diff about terms after save (You have to verify the taxonomy name if many taxonomies exist)
        if (empty(\array_diff($tt_ids, $old_tt_ids))) {
            return;
        }

        $model = $this->builder->model((int)$object_id);
        $model->events()->each(fn ($event) => $event->setCategories($tt_ids)->save());
    }
}

```

#### Scheduled events

`ScheduledEventsHandler` triggers a model event at a date read on the model (a meta, an ACF field…), with WP-Cron. One event per post and model event, rescheduled when the post, its metas or its status change; past or empty dates and inactive posts (trash, auto-draft, archive) have no event.

```php
use Coretik\Core\Models\Handlers\ScheduledEventsHandler;

PostType::make('camp')
    ->factory(Camp::class)
    ->handler(
        ScheduledEventsHandler::make()
            ->at('registrationsOpened', fn (Camp $camp) => $camp->opens_at) // DateTimeInterface, timestamp, date string (site timezone) or null
            ->at('registrationsClosed', fn (Camp $camp) => $camp->closes_at)
            ->when(fn (Camp $camp, string $event, \DateTimeInterface $date) => $camp->isEffective($event)) // Optional last check when it runs
    )
    ->addToSchema();

// Listen like any model event (the date is given in $args['date']): in the model initializeModel()…
$this->on('registrationsOpened', fn (Camp $camp) => $camp->notifyFamilies());
// … or for every camp
\add_action('coretik/model/camp/registrationsOpened', fn (Camp $camp, array $args) => /* … */ null, 10, 2);
```

When it runs, the date is read again: the model event is only triggered if it is still due.

Existing posts are synced once when the declared events change (first deploy, new event), by batches of `syncBatchSize()` posts (200), without meta query. Call `syncAll()` after an import or a database restore. `syncEvery('daily')` makes the sync recurring: opt-in, as it reads every post of the type.

WP-Cron runs on page visits: use a system cron to run the events on time.


#### Endpoints

`EndpointHandler` adds an endpoint to the single pages of a post type: `/{slug}/{post}/{endpoint}/` (`?{endpoint}=1` without pretty permalinks).

```php
use Coretik\Core\Models\Handlers\EndpointHandler;

$registration = EndpointHandler::make('inscription', function (Camp $camp, string $value) {
    // template_redirect, priority 0 (before redirect_canonical()): guard, redirection, data loading…
    if (!$camp->isOpen()) {
        wp_safe_redirect(get_permalink($camp->id()));
        exit;
    }
})
    ->template('camp-registration.php') // Optional, locate_template(): the single template otherwise
    ->noIndex()                         // Optional, noindex robots meta
    ->hideAdminBar()                    // Optional
    ->acceptsValue();                   // Optional, /inscription/{value}/ (404 otherwise)

PostType::make('camp')
    ->handler($registration)
    ->addToSchema();

// Anywhere else: coretik()->schema('camp')->endpoint('inscription')
$registration->url($camp);        // https://example.org/camps/ete-2027/inscription/
$registration->isRequested();     // templates, hooks…
$registration->value();           // null when not requested, "" without value
```

The endpoint requested anywhere else (posts and most post types share the `EP_PERMALINK` mask, archives…) is a 404: it never duplicates a page. To only add the rules to one post type, give it its own mask (`rewrite.ep_mask`) and pass it to `setMask()`. Several post types can declare the same endpoint.

The rewrite rules are flushed once when an endpoint is missing from them (first deploy, new endpoint).


### Macros

Use to extend a builder.

```php
PostType::make('my_custom_post_type')
    ->setSingularName('Title')
    ->setPluralName('Titles')
    ->attach('myMacroA', fn ($input) => 'my_custom_post_type : ' . $input) // Optional, you can attach all callables you want
    ->addToSchema();

echo coretik()->schema('my_custom_post_type')->myMacroA('foo'); // my_custom_post_type : foo
```

### Forms anti-spam

Forms are protected by a nonce and a honeypot field. Two more protections are available, disabled by default:

```php
// Rate limit by client IP: true for 5 submissions per 10 minutes, or your own values
add_filter('coretik/forms/rate_limit', fn () => ['max' => 5, 'window' => 600]);

// Behind a proxy / CDN, return the real client IP (only trust headers set by your own proxy)
add_filter('coretik/forms/client_ip', fn ($ip) => $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $ip);

// Words blacklist, matched as whole words ("cock" does not match "cocktail")
add_filter('coretik/forms/blacklist/enabled', '__return_true');
add_filter('coretik/forms/blacklist', fn (array $words) => array_merge($words, ['crypto']));
```

A submission flagged as spam is silently ignored: the visitor gets no error message.

### JSON forms and tunnel forms

Opt-in layer on top of `AsyncForm`: forms answering JSON (errors per field, global messages, values, redirect) and multi-step forms ("tunnels": one server validation per step, navigation, summary), driven by dependency-free ES modules shipped in `src/Services/Forms/scripts`.

Declare the forms service and register the forms lazily (an `ID` constant is enough, their AJAX action is `form-{ID}`):

```php
use Coretik\Services\Forms\Core\Handler;

$container['forms'] = fn () => new Handler();
$container['forms.factories'] = [Newsletter::class, Registration::class];
```

#### JSON form

```php
use Coretik\Services\Forms\JsonForm;

class Newsletter extends JsonForm
{
    const ID = 'newsletter'; // template: templates/forms/newsletter.php

    public function getRules(): array
    {
        return ['email' => ['name' => 'Email', 'constraints' => ['required' => true, 'email' => true]]];
    }

    protected function isValidContext(): bool
    {
        return true;
    }

    protected function run(): void
    {
        subscribe($this->getValues()['email']);
        // Optional: $this->setSuccessTpl('<p>…</p>') (server HTML), or $this->redirectTo($url)
    }
}
```

`run()` may throw a `Coretik\Services\Forms\Core\Exception`: its message is displayed as a global error. The template opens and closes the form with the default parts (`<form data-form>`, form id, nonce, honeypot and the containers filled by the scripts), and wraps each field in a `[data-field="{rule key}"]` element:

```php
<?php $form->viewPart('parts/json-form-open', ['class' => 'my-form']); ?>
    <div data-field="email">
        <input type="email" name="<?= esc_attr($form->fieldName('email')) ?>">
    </div>
    <button type="submit">OK</button>
<?php $form->viewPart('parts/json-form-close'); ?>
```

A field shown on condition (client side only: check it again server side, e.g. `required-if-fields-equals`): `data-conditional-field='[{"field":"kind","value":"pro"}]'` (first level OR, nested array AND; operators `= != > < >= <= contains not-contains in not-in`).

#### Tunnel form

```php
use Coretik\Services\Forms\Tunnel\FormStep;
use Coretik\Services\Forms\Tunnel\Step\SummaryStep;
use Coretik\Services\Forms\Tunnel\TunnelForm;
use Coretik\Services\Forms\Enums\RgpdDataCategory;

class ContactStep extends FormStep
{
    const STEP_NAME = 'contact'; // template: templates/forms/steps/contact.php ($step, $form)
    public string $title = 'Contact';

    public function getRules(): array
    {
        return ['email' => [
            'name' => 'Email',
            'constraints' => ['required' => true, 'email' => true],
            'rgpd' => ['category' => RgpdDataCategory::CONTACT_DATA, 'private' => true],
        ]];
    }

    // Optional: non blocking warnings once the step is valid
    public function notices(): array
    {
        return [];
    }
}

class Registration extends TunnelForm
{
    const ID = 'registration';

    protected function buildSteps(): void
    {
        $this->addStep(ContactStep::make($this))->addStep(SummaryStep::make($this));
    }

    protected function isValidContext(): bool
    {
        return true;
    }

    protected function run(): void
    {
        $values = $this->getValues();   // [field => value]
        $byStep = $this->payload();     // [['title' => …, 'payload' => [field => value]], …], e.g. for an email
    }
}

coretik()->forms()->get('registration')->view();
```

A step depends on the previous one: it is only valid when the previous steps are (`withDependencies()` to change it). The tunnel is rendered by `templates/forms/{ID}.php`, else `templates/forms/tunnel-form.php`, else the Coretik default views. Every default view can be overridden by a file of the same path in the theme (`templates/forms/`): `tunnel-form`, `parts/json-form-open`, `parts/json-form-close`, `parts/tunnel-timeline`, `parts/tunnel-steps`, `parts/tunnel-actions`, `steps/summary`, `fields/spam`. The default views use the `block-form*` CSS classes and are not styled.

Hooks: `coretik/forms/tunnel/valid_step_submitted`, `coretik/forms/tunnel/valid_form_submitted`. The rate limit (`coretik/forms/rate_limit`) only counts the final submissions of a tunnel. `getRgpdDataCategories()` lists the categories of personal data collected (`'rgpd' => ['category' => …]`), e.g. for the information notice.

#### JSON answer

```json
{ "success": true, "data": {
  "valid": false,
  "errors":   [{ "field": "email", "messages": ["…"], "step": 0 }],
  "values":   [{ "field": "email", "label": "Email", "private": true, "value": "…", "step": 0 }],
  "messages": ["Global error"],
  "notices":  ["Non blocking warning"],
  "redirect_url": "https://…",
  "data":     { "successTpl": "<p>Server HTML</p>" }
} }
```

`step` is 0-based server side, `data-step` is 1-based in the DOM. Messages, values and errors are inserted as plain text by the scripts, only `successTpl` is HTML: it must never hold unescaped user input.

#### Scripts

Coretik is installed in `vendor/`, often out of the web root (Bedrock). Two ways to load the scripts, **use only one**: both would initialize each form twice.

##### Prebuilt bundle, enqueued by Coretik

For a theme without build of these scripts. Coretik ships `src/Services/Forms/dist/forms.min.js` (the `window.CoretikForms` global), published into the theme by Composer. In the `composer.json` of the project:

```json
"scripts": {
    "post-install-cmd": ["Coretik\\Composer\\Assets::publish"],
    "post-update-cmd": ["Coretik\\Composer\\Assets::publish"]
},
"extra": {
    "coretik": { "assets-dir": "web/app/themes/my-theme/dist/coretik" }
}
```

`assets-dir` is relative to the project root: ignore it in git, it is published again by each `composer install` (deployment included). Then declare the service:

```php
use Coretik\Services\Forms\Scripts;

$container['forms.scripts'] = fn () => (new Scripts()) // {theme}/dist/coretik by default: new Scripts($dir, $url) otherwise
    ->configure(['messages' => ['next' => __('Next', 'my-theme'), 'submit' => __('Send', 'my-theme')]]);
```

The JSON forms and tunnels enqueue the bundle (footer, versioned by its content) when they are rendered, followed by `CoretikForms.configure({ ajaxUrl, messages })` and `CoretikForms.init(document)`: pages without form load nothing. `->autoInit(false)` lets the theme call `init()` itself, `coretik()->get('forms.scripts')->enqueue()` enqueues it on a page rendering its forms otherwise (fetched through AJAX), the `coretik/forms/scripts/settings` filter changes the settings. When the bundle is not published or comes from an older Coretik version, it is printed inline (`_doing_it_wrong` notice with `WP_DEBUG`).

The theme extends it through the global, from a script depending on the `coretik-forms` handle:

```js
CoretikForms.FieldFactory.register((dom) => dom.matches('[data-field-type="map"]'), class MapField extends CoretikForms.AbstractField {});
CoretikForms.container.get('form-registration-…').onSuccess((form) => {});
```

##### Sources imported in the theme build

The theme imports the ES modules in its own build (rollup, vite, webpack…), which transpiles them with its targets and bundles them with its scripts. Do not declare `forms.scripts` then.

```js
// rollup: @rollup/plugin-alias { find: '@coretik/forms', replacement: '<root>/vendor/idetik/coretik/src/Services/Forms/scripts/index.js' }
import Forms, { FieldFactory, AbstractField } from '@coretik/forms';

Forms.configure({
    ajaxUrl: window.AppData.ajax_url, // when a form has no data-ajax-endpoint
    messages: { networkError: 'Something went wrong.', next: 'Next', submit: 'Send', stepTitle: 'Step {index} / {total}' },
});
Forms.init(document); // [data-form] and [data-form-tunnel], call it again on a fragment loaded through AJAX

// Custom field type
FieldFactory.register((dom) => dom.matches('[data-field-type="map"]'), class MapField extends AbstractField {});

// Events dispatched on the <form>: submitting, submitting-success, submitting-error, submitted,
// stepChange, validating-step, step-is-valid, step-is-invalid, step-validated
Forms.container.get('form-registration-…').onSuccess((form) => {});
```

The default messages are French. State CSS classes to style: `form-is-loading`, `form-is-success`, `form-error`, `form-error--visible`, `form-notice--visible`, `shake`, `btn--loading`, `btn--error`, `btn--success`, `fade-in--from-{left,right}`, `fade-out--to-{left,right}`, `block-form-step--{current,valid,selectable,has-error,loading}`.

#### Render a form through AJAX (modal)

```php
use Coretik\Services\Forms\Fetcher;

$container['forms.fetcher'] = fn () => new Fetcher(['registration']); // public action: allowed forms only
add_action('init', fn () => coretik()->get('forms.fetcher')->listen());
```

```js
Forms.fetch('registration').then(({ form }) => {
    container.innerHTML = form; // the modals of the Coretik modals service are appended to #modals-container
    Forms.init(container);
});
```

### Queue

Background jobs, run by WP-Cron every minute: bulk emails, exports, API calls… Opt-in, declare the service:

```php
use Coretik\Services\Queue\{DatabaseStore, Queue};

$container['queue'] = fn () => (new Queue(new DatabaseStore())) // Table {prefix}coretik_jobs, created on first use
    ->limit(100)        // Optional, jobs per worker run (provider rate limits…)
    ->timeBudget(45);   // Optional, seconds per worker run
```

A job is stored as its class and a JSON payload: keep ids and scalars in it, the job loads its models again when it runs.

```php
use Coretik\Services\Queue\{Job, ShouldQueue};

class SendNewsletter extends Job implements ShouldQueue
{
    public function __construct(protected int $userId) {}

    public function handle(): void
    {
        // An exception fails the attempt: retried after backoff(), until tries(), then failed() is called
    }

    public function toPayload(): array { return ['user' => $this->userId]; }
    public static function fromPayload(array $payload): static { return new static((int)$payload['user']); }

    // Optional: queue() ("default"), tries() (3), backoff(int $attempts) (1 min × attempts), failed(\Throwable $e)
}

coretik()->queue()->dispatch(new SendNewsletter($id));                     // ShouldQueue: queued, otherwise run now
coretik()->queue()->push(new SendNewsletter($id), delay: 600, group: 'newsletter-42');
coretik()->queue()->stats('newsletter-42');                                 // ['pending' => 12, 'running' => 1, 'done' => 30, 'failed' => 0]
coretik()->queue()->retry('newsletter-42');                                 // Failed jobs run again
```

- Concurrent workers never run the same job; a job still running after `timeout()` (10 min, worker killed) is released and counts one attempt.
- Done jobs are kept 7 days, failed jobs 30 days, with their last error (`keepDone()`, `keepFailed()`).
- `sync()` or the filter `coretik/queue/sync`: jobs run when pushed (development without cron).
- Hooks: `coretik/queue/pushed`, `coretik/queue/processing`, `coretik/queue/done`, `coretik/queue/retrying`, `coretik/queue/failed`.
- WP-CLI: `wp coretik queue work [--queue=] [--limit=] [--time=]`, `wp coretik queue stats [--group=]`, `wp coretik queue retry [<id>] [--group=]`.

Back-office page **Coretik > File d'attente** (`manage_options`): worker health (last / next run, warning when jobs wait and the worker did not run for 5 minutes), jobs by status, filters (queue, group), last error and payload of each job, retry or delete a job, retry the failed jobs, run the worker now. Options: `->admin(['parent' => 'tools.php', 'capability' => 'edit_others_posts', 'per_page' => 50, 'late_after' => 300])`, `->admin(false)` to disable it.

#### Server cron

WP-Cron runs on page visits by default. In production, disable it and run it every minute from the system cron, with WP-CLI (no HTTP timeout, no loopback request) and `flock` (no overlapping runs):

```php
// config/environments/production.php
define('DISABLE_WP_CRON', true);
```

```cron
* * * * * cd /path/to/project && flock -n /tmp/my-site-wp-cron.lock vendor/bin/wp cron event run --due-now --quiet > /dev/null 2>&1
```

Run it as the web server user (same rights on uploads and logs). Without WP-CLI, call `wp-cron.php` over HTTP instead (`curl -s https://example.org/wp/wp-cron.php > /dev/null`): a worker run lasts up to `timeBudget()` (45 s), keep it under the HTTP timeouts of the server.

### Migrations

Data migrations and seeders of the application, run from WP-CLI (deployment), or from the back-office. Opt-in, declare the service and its migrations:

```php
use Coretik\Services\Migrations\Migrations;

$container['migrations'] = fn () => (new Migrations()) // Statuses in the option coretik_migrations
    ->add(
        SplitAddress::class,    // Class names are built on first use (or instances)
        InitialSeeder::class,
    );
    // ->admin(['parent' => 'tools.php'])  Optional, back-office page options, admin(false) to disable it
    // ->cli('app migrate')                 Optional, WP-CLI command name, cli(false) to disable it
```

A **migration** runs once: once done, it is skipped unless forced. A **seeder** (initial settings and content, test data, cache clear…) runs each time it is asked, and never with the pending migrations. Write seeders so that they can run again.

```php
use Coretik\Services\Migrations\{Migration, MigrationErrorException, Seeder};

class SplitAddress extends Migration
{
    const MIGRATION_KEY = 'split-address';               // wp app migrate split-address
    const DESCRIPTION = 'Address split into street, postcode and city'; // Optional, shown in the lists

    public function migrate()
    {
        if (!$this->ready()) {
            // Recorded as failed with this message, still pending
            throw new MigrationErrorException('The address fields are not declared');
        }

        // …
        $this->log(sprintf('%d address(es) split', $count)); // Types: success (default), info, warning, error
    }
}

class InitialSeeder extends Seeder
{
    const MIGRATION_KEY = 'initial-seeder';

    public function migrate()
    {
        update_option('timezone_string', 'Europe/Paris');
        $this->log('&#x2714; Settings');
    }
}
```

Any class implementing `MigrationInterface` (or `SeederInterface`) works too. Another exception than `MigrationErrorException` is recorded as failed, then thrown.

Run them:

```bash
wp app migrate                      # Pending migrations, in the order they were added
wp app migrate initial-seeder       # Some migrations or seeders, in this order
wp app migrate split-address --force  # A migration already done, again
wp app migrate --list               # Migrations and seeders, status of their last run
wp app migrate --mark-done [<key>...] # Recorded as done without running (see below)
```

The command stops at the first failure with a non zero exit code, and an unknown key fails before any run: call it from the deployment scripts (`wp app migrate` after each deployment, `wp app migrate initial-seeder` after the WordPress install of a new environment).

Back-office page **Coretik > Migrations** (`manage_options`): migrations and seeders with their last run, run the pending migrations, run (again) one of them, with their messages (HTML allowed). Options: `->admin(['parent' => 'tools.php', 'capability' => '…', 'title' => '…'])`.

From the code:

```php
coretik()->migrations()->migrate();                 // Result[]: pending migrations, stops at the first failure
coretik()->migrations()->run('initial-seeder');     // Result: status (done, failed, skipped), message, logs
coretik()->migrations()->runMany(['a', 'b'], force: true);
coretik()->migrations()->pending();                 // ['split-address']
coretik()->migrations()->status('split-address');   // ['status' => 'done', 'ran_at' => 1764000000, 'message' => ''], null when never run
coretik()->migrations()->reset('split-address');    // Pending again
```

- Hooks: `coretik/migrations/running` (migration), `coretik/migrations/done` (migration, Result), `coretik/migrations/failed` (migration, Result, Throwable).
- Statuses are stored by a `StatusStoreInterface`: `new Migrations(new OptionStatusStore('my_option'))`, or your own store.
- Existing site: migrations applied before the service was installed have no status, and would run again with `wp app migrate`. Record them once with `wp app migrate --mark-done <key>...` (or `--mark-done` alone: all the pending ones).

### Back-office menu

The back-office tools of coretik are gathered in a **Coretik** top level menu (`manage_options`): Schéma (with `WP_DEBUG`), Emails, File d'attente, Migrations. The menu links to the first page the user can open. A tool can still go elsewhere with its `parent` option (`'tools.php'`, or `null` for its own top level menu).

```php
// Label, capability, icon and position of the menu
add_filter('coretik/admin/menu', fn (array $options) => ['title' => 'Outils techniques', 'position' => 3] + $options);

// A page of the project in the same menu
\Coretik\Services\Admin\Menu::register();
add_action('admin_menu', fn () => add_submenu_page(\Coretik\Services\Admin\Menu::SLUG, 'Imports', 'Imports', 'manage_options', 'my-imports', 'my_imports_page'));
```

### Emails viewer

Back-office page listing the emails of the application with their preview (envelope, HTML in desktop / mobile width) and a test sending to the current user. The theme describes its emails by implementing `Coretik\Services\Email\Viewer\Catalog`:

```php
use Coretik\Services\Email\Viewer\{Catalog, Entry, Preview, Viewer};

class MyEmails implements Catalog
{
    public function entries(): array
    {
        return [new Entry('order.confirmation', 'Confirmation de commande', 'Commandes', 'Envoyé après le paiement', 'Automatique')];
    }

    // Sample data, from the query string (fields of contextFields())
    public function context(array $query): array
    {
        return ['order' => (int)($query['order'] ?? 0) ?: latest_order_id()];
    }

    public function contextFields(array $context): string
    {
        return sprintf('<label>Commande <input name="order" value="%d"></label>', $context['order']);
    }

    public function preview(string $key, array $context): ?Preview
    {
        $email = coretik()->email()->setSubject('Votre commande')->useTemplate('order/confirmation', $context);
        return Preview::fromEmail($email); // CSS inlined (Email::render())
    }

    // Test only: no side effects (history, tokens…)
    public function sendTest(string $key, array $context, string $to): bool
    {
        return (bool)coretik()->email()->setTo($to)->setSubject('[Test] Votre commande')->useTemplate('order/confirmation', $context)->send();
    }
}

(new Viewer(new MyEmails(), ['slug' => 'app-emails', 'capability' => 'manage_options']))->hooks();
```

Options: `slug`, `title`, `capability`, `icon`, `position`, `parent` (submenu). The accent color is the CSS variable `--coretik-email-viewer-accent` on `.coretik-email-viewer`.

### Mailer

Application emails as classes, sent now or in the background by the [queue](#queue), in the layout of the `Email` service. Opt-in, declare the services:

```php
use Coretik\Services\Email\{Builder, Email, Mailer};

$container['email'] = $container->factory(function ($container) {   // A new email for each sending
    $builder = (new Builder())->setBasePath('templates/emails/layout')->setStylesheetPath(get_theme_file_path('dist/email.css'));
    return new Email($builder, 'templates/emails');
});

$container['mailer'] = fn ($container) => (new Mailer(fn () => $container->get('email')))
    ->from('noreply@example.org', 'Mon site')                           // Optional: noreply@{domain}, site name by default
    ->replyTo(['name' => 'Support', 'email' => 'support@example.org']); // Optional
    // ->useQueue(false)             The "queue" service is used when declared: false to always send now
    // ->deliverability(false)       Text version and envelope sender of the HTML emails, on by default
```

`App` calls `hooks()` (filter `coretik/app/init/mailer`): the WordPress default sender (`wordpress@…`) is replaced by `from()`, every HTML email gets its text version (`multipart/alternative`) and its envelope sender (`Return-Path` = From, for SPF / DMARC alignment), and the emails viewer is registered when declared (`viewer()`). A `mailer` service which is not a `Coretik\Services\Email\Mailer` is left alone.

#### Declare a mail

One class per email, extending `Coretik\Services\Email\Mail`. The template (`templates/emails/order/confirmation.php`) receives `data()` and `$email`.

```php
use Coretik\Services\Email\{Email, Mail, QueueableMail};

class OrderConfirmation extends Mail implements QueueableMail
{
    public function __construct(protected Order $order) {}

    public function key(): string { return 'order.confirmation'; }      // Hooks, logs, viewer
    public function to(): string|array { return ['name' => $this->order->customerName(), 'email' => $this->order->email]; }
    public function subject(): string { return sprintf('Commande n° %s', $this->order->number); }
    protected function template(): string { return 'order/confirmation'; }
    public function data(): array { return ['order' => $this->order]; }

    // Optional: cc(), bcc(), replyTo(), title(), attachments(), headers(), label() (the subject by default)

    // Last touch on the composed email: slots of the project layout (AppEmail extends Email)
    public function configure(Email $email): void { $email instanceof AppEmail && $email->setPreheader('Merci pour votre commande'); }

    // Sent, or failed (after the last attempt when queued): history of a model…
    public function delivered(bool $sent, ?int $actor = null): void
    {
        $this->order->log($sent ? 'Confirmation envoyée' : 'Échec de la confirmation', $actor);
    }

    // QueueableMail: ids and scalars, the job rebuilds the mail (null: object deleted, the job fails without sending)
    public function toPayload(): array { return ['order' => $this->order->id()]; }
    public static function fromPayload(array $payload): ?static
    {
        $order = Order::find((int)$payload['order']);
        return $order ? new static($order) : null;
    }
}
```

A recipient is an address, `['name' => …, 'email' => …]`, `"Name <address>"` or a list of them; names are cleaned for the headers. `Mail::formatText()` turns a text typed in the back-office into HTML (paragraphs, `**bold**`, sanitized).

#### Send

```php
coretik()->mailer()->send(new OrderConfirmation($order));                    // Now: true when sent
coretik()->mailer()->queue(new OrderConfirmation($order), 'orders-2026-11');  // Background: job id
coretik()->mailer()->queue($mail, group: 'newsletter-42', delay: 600);
coretik()->queue()->stats('newsletter-42');                                   // Follow a batch
coretik()->mailer()->render($mail);                                           // HTML, CSS inlined (preview)
coretik()->mailer()->compose($mail);                                          // The Email, ready to send
```

- `queue()` pushes a `Coretik\Services\Email\SendMail` job (queue `mail`, 3 attempts, 1 then 2 minutes apart), with the current user as actor. A failed attempt is retried silently; the sending is recorded once sent, or after the last attempt. Without queue, or in sync mode, the mail is sent now.
- The job sends with the `mailer` service of the app (filter `coretik/mail/mailer` to give another one).
- A mail without recipient is neither sent nor recorded.
- Hooks: `coretik/mail/headers` (filter: headers, mail), `coretik/mail/sent` and `coretik/mail/failed` (actions: mail, Email or null, actor id or null), `coretik/mail/queue` (filter: the queue, or null to send now).

WordPress core emails in the same layout: `coreEmail()` replaces subject, message and headers, WordPress keeps its recipient.

```php
add_filter('password_change_email', fn ($email, $user) => coretik()->mailer()->coreEmail($email, new PasswordChanged(get_userdata($user['ID']))), 10, 2);
```

#### Emails viewer of the mails

`Coretik\Services\Email\Viewer\MailCatalog` fills the [emails viewer](#emails-viewer) with the mails: each entry has a sample builder, which makes the mail from the context (sample data). Previews go through `compose()`, test sendings through `Mailer::test()` (recipient replaced, no copies, subject prefixed, nothing recorded).

```php
use Coretik\Services\Email\Viewer\MailCatalog;

$container['mailer'] = fn ($container) => (new Mailer(fn () => $container->get('email')))
    ->viewer(function (MailCatalog $catalog) {
        $catalog
            ->group('Compte')
            ->add('account.password_reset', 'Mot de passe oublié', fn (array $context) => new PasswordReset($context['user'], '#'),
                'Lien de réinitialisation du mot de passe.', 'Automatique : mot de passe oublié')
            ->group('Commandes')
            // null: preview unavailable for this context
            ->add('order.confirmation', 'Confirmation', fn (array $context) => $context['order'] ? new OrderConfirmation($context['order']) : null)
            // Optional: ['user' => current user] by default, no toolbar fields
            ->withContext(
                fn (array $query) => ['user' => wp_get_current_user(), 'order' => Order::find((int)($query['order'] ?? 0)) ?? Order::latest()],
                fn (array $context) => sprintf('<label>Commande <input name="order" value="%d"></label>', $context['order']?->id())
            );
    }, ['capability' => 'edit_others_posts']); // Viewer options
```

Bigger catalogs extend `MailCatalog`: `register()` declares the entries (called once, on first use), `context()` and `contextFields()` choose the samples; pass the instance to `viewer()`, or to `new Viewer()` yourself.

##### Mails found automatically

No sample builder to write: put a `#[CatalogEntry]` attribute on the mail classes, and let the catalog find them in their directory (PSR-4).

```php
use Coretik\Services\Email\Viewer\{CatalogEntry, MailCatalog, SampleMail};

#[CatalogEntry('Mot de passe modifié', group: 'Compte', description: 'Alerte de sécurité.', trigger: 'Automatique : changement de mot de passe')]
class PasswordChanged extends Mail
{
    public function __construct(protected \WP_User $user) {}   // Sample: the WP_User of the context
    …
}

#[CatalogEntry('Confirmation', group: 'Commandes')]
class OrderConfirmation extends Mail implements SampleMail
{
    // Arguments the context cannot give (fake link, sample never saved…): null, preview unavailable
    public static function sample(array $context): ?static
    {
        return ($order = Order::latest()) ? new static($order, 'https://example.org/#apercu') : null;
    }
    …
}

$container['mailer'] = fn ($container) => (new Mailer(fn () => $container->get('email')))
    ->viewer(fn (MailCatalog $catalog) => $catalog
        ->discover(get_theme_file_path('src/Mails'), 'App\Mails')       // Scanned on the viewer page only
        ->group('Divers')->addMail(LegacyMail::class));                 // One class, attribute optional
```

- `discover()` lists the concrete `Mail` classes of the directory with the attribute, in the order of their paths, after the entries already added. Key from the path under the namespace (`Account\PasswordReset` => `account.password_reset`), or the `key` of the attribute. Label from the class name without `label`, group of the catalog when `discover()` is called without `group`.
- Sample: `SampleMail::sample($context)` when the class implements it, otherwise the constructor arguments taken from the context (`MailCatalog::autowire()`): the value of the same name when its type fits, otherwise the first object of the context of the parameter class, otherwise the default value, or `null` when nullable. A required argument missing: preview unavailable for this context.
- The default context is `['user' => current user]`: mails built from a `WP_User` need nothing more. Give the other samples with `withContext()` (`['order' => …]`), or extend `MailCatalog`.

## Testing

coretik ships an integration testing kit (`Coretik\Testing`) for the projects: the WordPress test suite loads the theme and its plugins in a MySQL database emptied at each run, each test runs in a transaction rolled back afterwards. Unit tests (no WordPress) stay plain PHPUnit, with [Brain Monkey](https://github.com/Brain-WP/BrainMonkey) to mock the WordPress functions.

The kit is only loaded by the tests: `Coretik\Testing\IntegrationTestCase` extends `WP_UnitTestCase`, which only exists in the WordPress test suite.

### Setup

```bash
composer require --dev phpunit/phpunit:^9.6 wp-phpunit/wp-phpunit yoast/phpunit-polyfills
```

The major version of `wp-phpunit/wp-phpunit` follows the one of WordPress. Then the PHPUnit configurations, one for each suite:

```xml
<!-- phpunit.xml.dist: unit tests, bootstrap requiring vendor/autoload.php -->
<phpunit bootstrap="tests/bootstrap.php" colors="true" failOnWarning="true" failOnRisky="true">
    <testsuites>
        <testsuite name="unit"><directory>tests/Unit</directory></testsuite>
    </testsuites>
</phpunit>

<!-- phpunit-integration.xml.dist -->
<phpunit bootstrap="tests/Integration/bootstrap.php" colors="true" failOnRisky="true">
    <testsuites>
        <testsuite name="integration"><directory>tests/Integration</directory></testsuite>
    </testsuites>
</phpunit>
```

```json
"autoload-dev": { "psr-4": { "App\\Tests\\": "tests/" } },
"scripts": {
    "test": "phpunit",
    "test:integration": "phpunit -c phpunit-integration.xml.dist"
}
```

`tests/Integration/bootstrap.php` installs WordPress and loads the theme, as a request would:

```php
<?php

require_once dirname(__DIR__, 2) . '/vendor/autoload.php';

\Coretik\Testing\Bootstrap::make(dirname(__DIR__, 2))  // Project root: relative paths are resolved from it
    ->database('my_project_tests')                     // Default name, WP_TESTS_DB_NAME first
    ->wordpress('web/wp')                              // ABSPATH (default: vendor/johnpbloch/wordpress-core)
    ->content('web/app', 'web/app/plugins')            // WP_CONTENT_DIR, WP_PLUGIN_DIR
    ->theme('my-theme')                                // Activated theme, in WP_CONTENT_DIR/themes
    ->plugins('advanced-custom-fields-pro/acf.php')    // Loaded on muplugins_loaded, in this order
    ->define('WP_ENV', 'testing')                      // Any other constant of wp-config.php
    ->run();
```

| Method | |
| --- | --- |
| `database(string $name)` | Default database name. The database settings come from the `WP_TESTS_DB_HOST` (`127.0.0.1:3307`), `WP_TESTS_DB_NAME`, `WP_TESTS_DB_USER` (`root`) and `WP_TESTS_DB_PASSWORD` (`root`) environment variables first. Its tables are dropped at each run: the name must contain `test`, otherwise the tests stop |
| `wordpress(string $path)` | WordPress core directory (`ABSPATH`) |
| `content(string $path, ?string $plugins = null)` | `WP_CONTENT_DIR` and `WP_PLUGIN_DIR` (default `{content}/plugins`) |
| `theme(string $stylesheet)` | `WP_DEFAULT_THEME`, activated by the installation |
| `plugins(string ...$files)` | Plugins main files, relative to `WP_PLUGIN_DIR` or absolute |
| `muPlugins(string $path)` | `WPMU_PLUGIN_DIR`. Default: none, the must-use plugins of the project (logs, monitoring, security…) are not loaded. A directory of test-only must-use plugins (fake API clients…) can be given |
| `define(string $name, $value)` | Any constant (scalar value), overrides the defaults |
| `on(string $hook, callable $callback, int $priority = 10)` | Callback added before WordPress loads (`tests_add_filter()`) |
| `uploads(string\|false $path)` | Uploads directory. Default: a temporary directory, never the project one. `false`: WordPress default |
| `queueTable(bool $install)` | Creates the [queue](#queue) table before the tests (default `true`): the tests turn `CREATE TABLE` into temporary tables |
| `tablePrefix(string $prefix)` | Default `wptests_` |
| `config(string $file)` | Own `wp-tests-config.php` instead of the generated configuration |

Safe defaults: `WP_DEBUG`, `WP_HTTP_BLOCK_EXTERNAL` (no outgoing HTTP request: mock the APIs with the `pre_http_request` filter, or `define('WP_ACCESSIBLE_HOSTS', ...)`), no must-use plugin, uploads in a temporary directory, `example.org` domain, the PHP binary running PHPUnit for the installation. WP-Cron is disabled by the WordPress test suite (`DISABLE_WP_CRON`: do not define it again, the warning would be printed before the tests).

### MySQL

A MySQL server in memory (`tmpfs`), one database per project (or per branch / worktree):

```bash
docker run -d --name coretik-tests-mysql -e MYSQL_ROOT_PASSWORD=root -p 3307:3306 --tmpfs /var/lib/mysql mysql:8.4
docker exec coretik-tests-mysql mysql -uroot -proot -e "CREATE DATABASE IF NOT EXISTS my_project_tests"
composer test:integration
```

The data is lost when the container stops: create the database again after a Docker restart. A run stuck at `Installing...` waits for a lock held by an interrupted run: kill its connections (`SHOW PROCESSLIST`, `KILL <id>`).

In CI, a `mysql:8.4` service and the `WP_TESTS_DB_*` variables.

### Writing a test

```php
namespace App\Tests\Integration;

use Coretik\Testing\AjaxRequests;
use Coretik\Testing\IntegrationTestCase;

class OrderTest extends IntegrationTestCase
{
    use AjaxRequests;

    public function testConfirmationEmail(): void
    {
        $order = model('order');                 // Project fixtures: through the application code
        $order->post_title = 'Order #1';
        $order->save();

        $this->admin();
        $response = $this->ajax('order_confirm', ['order' => $order->id(), '_ajax_nonce' => wp_create_nonce('order_confirm')]);

        $this->assertTrue($response['success']);
        $this->assertSame('confirmed', $this->fresh($order)->status);
        $this->assertSame('Votre commande', $this->lastEmail()['subject']);
    }
}
```

Before each test, `Coretik\Testing\IntegrationTestCase` forgets the models and queries kept in memory, resets the ACF stores and the caught emails, and saves the roles of the user types of the schema (coretik saves them on back-office requests only: a fresh test database has none of them). A project adds its own fixtures (`order()`, `customer()`…) in an abstract test case extending it.

| Helper | |
| --- | --- |
| `newRequest()` | Forgets the models, queries and ACF values kept in memory, as a new HTTP request would: needed after a change made outside of the models (`wp_update_post()`, `update_post_meta()`…) |
| `fresh(Model $model)` | The model loaded again from the database |
| `persistRoles()` | Saves the roles of the schema (called by `set_up()`) |
| `loginAs(string $role, array $args = [])`, `admin()`, `subscriber()`, `logout()` | New user of this role, logged in (`$args`: `wp_insert_user()` arguments) |
| `sentEmails()`, `lastEmail()` | Emails caught by the test mailer (`to`, `subject`, `body`, `header`…), never sent. `lastEmail()` fails the test when none was sent |
| `workQueue()` | Runs the jobs of the [queue](#queue) which are due, as WP-Cron does |

The `Coretik\Testing\AjaxRequests` trait runs AJAX handlers as `admin-ajax.php` does:

- `ajax(string $action, array $post = [])`: runs the `wp_ajax_{$action}` handlers (`wp_ajax_nopriv_{$action}` when no user is logged in) with these `$_POST` / `$_REQUEST`, and returns the JSON printed (`['success' => true, 'data' => ...]`), or `['die' => $message]` when the handler stopped with `wp_die()` without printing anything (`check_ajax_referer()` failure: `['die' => '-1']`);
- `captureJson(callable $handler)`: the same for any handler answering with `wp_send_json*()` (admin-post, webhook endpoint…).

The HTTP status is not observable under PHPUnit (headers already sent): check the payload.

### Static analysis

[PHPStan](https://phpstan.org) with [szepeviktor/phpstan-wordpress](https://github.com/szepeviktor/phpstan-wordpress), `php-stubs/acf-pro-stubs` for ACF and `php-stubs/wp-cli-stubs` for WP-CLI commands (the `WP_CLI` class only exists in WP-CLI). Constants defined by the configuration of the project (`WP_ENV`…) go in a stubs file of the project (`scanFiles`), with `dynamicConstantNames` for the ones which change between environments. To analyse the tests too, scan the WordPress test suite (`vendor/wp-phpunit/wp-phpunit/includes`: `functions.php`, `mock-mailer.php`, `phpunit-adapter-testcase.php`, `abstract-testcase.php`, `testcase.php`, and the `factory` directory).
