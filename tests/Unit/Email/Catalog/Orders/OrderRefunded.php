<?php

namespace Coretik\Tests\Unit\Email\Catalog\Orders;

use Coretik\Services\Email\Viewer\CatalogEntry;
use Coretik\Tests\Unit\Email\Catalog\CatalogMail;
use Coretik\Tests\Unit\Email\Catalog\Customer;

#[CatalogEntry('Remboursement', key: 'order.refund', description: 'Montant remboursé')]
class OrderRefunded extends CatalogMail
{
    public function __construct(public Customer $client, public int $amount)
    {
    }

    public function key(): string
    {
        return 'order.refunded';
    }

    public function subject(): string
    {
        return sprintf('%s : %d €', $this->client->name, $this->amount);
    }
}
