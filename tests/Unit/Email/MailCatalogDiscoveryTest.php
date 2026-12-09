<?php

namespace Coretik\Tests\Unit\Email;

use Brain\Monkey\Functions;
use Coretik\Services\Email\Mailer;
use Coretik\Services\Email\Viewer\MailCatalog;
use Coretik\Services\Email\Viewer\Viewer;
use Coretik\Tests\TestCase;
use Coretik\Tests\Unit\Email\Catalog\Customer;
use Coretik\Tests\Unit\Email\Catalog\NotListed;
use Coretik\Tests\Unit\Email\Catalog\Orders\OrderRefunded;
use Coretik\Tests\Unit\Email\Catalog\Orders\OrderShipped;
use Coretik\Tests\Unit\Email\Catalog\Showcase;
use Coretik\Tests\Unit\Email\Catalog\Welcome;

class MailCatalogDiscoveryTest extends TestCase
{
    private const DIRECTORY = __DIR__ . '/Catalog';
    private const NAMESPACE = 'Coretik\\Tests\\Unit\\Email\\Catalog';

    private Mailer $mailer;

    protected function setUp(): void
    {
        parent::setUp();
        FakeEmail::reset();
        Functions\when('is_email')->returnArg();
        Functions\when('home_url')->justReturn('https://example.org');
        Functions\when('wp_parse_url')->alias(fn ($url, $component = -1) => parse_url($url, $component));
        Functions\when('get_bloginfo')->justReturn('My site');
        Functions\when('wp_specialchars_decode')->returnArg();

        $this->mailer = new Mailer(fn () => new FakeEmail());
    }

    private function discovered(): MailCatalog
    {
        return (new MailCatalog($this->mailer))
            ->add('base', 'Socle', fn () => new Showcase())
            ->group('Divers')
            ->discover(self::DIRECTORY, self::NAMESPACE)
            ->withContext(fn (array $query) => ['customer' => new Customer('Marie')] + $query);
    }

    /**
     * Concrete mails with the attribute only, in the order of their paths, after the entries added by hand
     */
    public function testDiscoverListsTheMailsWithTheAttribute(): void
    {
        $entries = $this->discovered()->entries();

        $this->assertSame(
            ['base', 'order.refund', 'orders.order_shipped', 'showcase', 'welcome'],
            array_map(fn ($entry) => $entry->key, $entries)
        );

        $byKey = array_column(array_map(fn ($entry) => ['key' => $entry->key, 'entry' => $entry], $entries), 'entry', 'key');
        $this->assertSame('Bienvenue', $byKey['welcome']->label);
        $this->assertSame('Compte', $byKey['welcome']->group);
        $this->assertSame('Premier message', $byKey['welcome']->description);
        $this->assertSame('Automatique : inscription', $byKey['welcome']->trigger);
        $this->assertSame('Commandes', $byKey['orders.order_shipped']->group);
        // Without label nor group: the class name, the group current when discover() was called
        $this->assertSame('Showcase', $byKey['showcase']->label);
        $this->assertSame('Divers', $byKey['order.refund']->group);
        $this->assertSame('Divers', $byKey['showcase']->group);
        $this->assertSame(['', 'Divers', 'Commandes', 'Compte'], array_keys(Viewer::groups($entries)));
    }

    public function testDiscoverIsLazy(): void
    {
        $catalog = new class ($this->mailer) extends MailCatalog {
            public int $scans = 0;

            protected function scan(string $directory, string $namespace, string $group): void
            {
                $this->scans++;
                parent::scan($directory, $namespace, $group);
            }
        };

        $catalog->discover(self::DIRECTORY, self::NAMESPACE);
        $this->assertSame(0, $catalog->scans, 'Not scanned before the viewer needs it');

        $catalog->entries();
        $catalog->entries();
        $this->assertSame(1, $catalog->scans);

        // Once booted: scanned now
        $catalog->discover(self::DIRECTORY . '/Orders', self::NAMESPACE . '\\Orders');
        $this->assertSame(2, $catalog->scans);
    }

    public function testDiscoverSkipsAMissingDirectory(): void
    {
        $catalog = (new MailCatalog($this->mailer))->discover(__DIR__ . '/Missing', 'Nope');
        $this->assertSame([], $catalog->entries());
    }

    /**
     * Constructor arguments from the context: by name, then the first object of the type, then default or null
     */
    public function testSamplesAreAutowiredFromTheContext(): void
    {
        $catalog = $this->discovered();

        $preview = $catalog->preview('welcome', $catalog->context([]));
        $this->assertSame('Bonjour Marie', $preview->subject);

        $mail = $catalog->mail('welcome', ['customer' => new Customer('Paul'), 'greeting' => 'Salut', 'coupon' => 42]);
        $this->assertInstanceOf(Welcome::class, $mail);
        $this->assertSame('Salut Paul', $mail->subject());
        $this->assertNull($mail->coupon, 'Type mismatch: null for a nullable parameter');

        // Required int missing: unavailable; given by name: built, customer found by its type
        $this->assertNull($catalog->preview('order.refund', $catalog->context([])));
        $refund = $catalog->mail('order.refund', $catalog->context(['amount' => 30]));
        $this->assertInstanceOf(OrderRefunded::class, $refund);
        $this->assertSame('Marie : 30 €', $refund->subject());

        $this->assertNull($catalog->mail('welcome', []), 'No customer');
        $this->assertInstanceOf(Showcase::class, $catalog->mail('showcase', []));
    }

    public function testSampleMailBuildsItsOwnSample(): void
    {
        $catalog = $this->discovered();

        $this->assertSame('Commande 12 expédiée (TRACK-1)', $catalog->preview('orders.order_shipped', $catalog->context(['order' => 12]))->subject);
        $this->assertNull($catalog->preview('orders.order_shipped', $catalog->context([])));
    }

    public function testSendTestOfADiscoveredMail(): void
    {
        $catalog = $this->discovered();

        $this->assertTrue($catalog->sendTest('welcome', $catalog->context([]), 'admin@example.org'));
        $this->assertSame('[Test] Bonjour Marie', FakeEmail::$sent[0]->getSubject());
        $this->assertSame('admin@example.org', FakeEmail::$sent[0]->to);
    }

    public function testAddMail(): void
    {
        $catalog = (new MailCatalog($this->mailer))
            ->group('Compte')
            ->addMail(Welcome::class)
            ->addMail(NotListed::class)
            ->addMail(OrderShipped::class, 'shipped');

        $entries = $catalog->entries();
        $this->assertSame(['welcome', 'not_listed', 'shipped'], array_map(fn ($entry) => $entry->key, $entries));
        $this->assertSame(['Bienvenue', 'Not listed', 'Commande expédiée'], array_map(fn ($entry) => $entry->label, $entries));
        $this->assertSame(['Compte', 'Compte', 'Commandes'], array_map(fn ($entry) => $entry->group, $entries));
        $this->assertInstanceOf(NotListed::class, $catalog->mail('not_listed', []));
    }

    public function testAddMailRefusesWhatIsNotAConcreteMail(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new MailCatalog($this->mailer))->addMail(Customer::class);
    }

    public function testKeysAndLabelsFromTheClassName(): void
    {
        $this->assertSame('account.password_reset', MailCatalog::keyOf('App\\Mails\\Account\\PasswordReset', 'App\\Mails'));
        $this->assertSame('password_reset', MailCatalog::keyOf('App\\Mails\\Account\\PasswordReset'));
        $this->assertSame('html_mail_preview', MailCatalog::keyOf('HTMLMailPreview'));
        $this->assertSame('Password reset', MailCatalog::labelOf('App\\Mails\\PasswordReset'));
    }
}
