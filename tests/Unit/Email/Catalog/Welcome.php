<?php

namespace Coretik\Tests\Unit\Email\Catalog;

use Coretik\Services\Email\Viewer\CatalogEntry;

#[CatalogEntry('Bienvenue', group: 'Compte', description: 'Premier message', trigger: 'Automatique : inscription')]
class Welcome extends CatalogMail
{
    public function __construct(public Customer $customer, public string $greeting = 'Bonjour', public ?string $coupon = null)
    {
    }

    public function key(): string
    {
        return 'welcome';
    }

    public function subject(): string
    {
        return sprintf('%s %s', $this->greeting, $this->customer->name);
    }
}
