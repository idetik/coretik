<?php

namespace Coretik\Tests\Unit\Email\Catalog\Orders;

use Coretik\Services\Email\Viewer\CatalogEntry;
use Coretik\Services\Email\Viewer\SampleMail;
use Coretik\Tests\Unit\Email\Catalog\CatalogMail;

#[CatalogEntry('Commande expédiée', group: 'Commandes')]
class OrderShipped extends CatalogMail implements SampleMail
{
    public function __construct(public int $order, public string $tracking)
    {
    }

    public static function sample(array $context): ?static
    {
        return isset($context['order']) ? new static((int)$context['order'], 'TRACK-1') : null;
    }

    public function key(): string
    {
        return 'order.shipped';
    }

    public function subject(): string
    {
        return sprintf('Commande %d expédiée (%s)', $this->order, $this->tracking);
    }
}
