<?php

namespace Coretik\Tests\Unit\Email\Catalog;

/**
 * Mail without #[CatalogEntry]: skipped by the discovery, addMail() still accepts it
 */
class NotListed extends CatalogMail
{
    public function key(): string
    {
        return 'not_listed';
    }

    public function subject(): string
    {
        return 'Not listed';
    }
}
