<?php

namespace Coretik\Tests\Unit\Email\Catalog;

use Coretik\Services\Email\Mail;
use Coretik\Services\Email\Viewer\CatalogEntry;

/**
 * Base of the discovered mails: abstract, never listed despite its attribute
 */
#[CatalogEntry('Abstract')]
abstract class CatalogMail extends Mail
{
    public function to(): string|array
    {
        return 'pierre@example.org';
    }

    protected function template(): string
    {
        return 'catalog/' . $this->key();
    }
}
