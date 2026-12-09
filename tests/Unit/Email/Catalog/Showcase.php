<?php

namespace Coretik\Tests\Unit\Email\Catalog;

use Coretik\Services\Email\Viewer\CatalogEntry;

#[CatalogEntry]
class Showcase extends CatalogMail
{
    public function key(): string
    {
        return 'showcase';
    }

    public function subject(): string
    {
        return 'Composants';
    }
}
