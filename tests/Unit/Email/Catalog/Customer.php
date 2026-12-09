<?php

namespace Coretik\Tests\Unit\Email\Catalog;

/**
 * Sample object of the context, not a mail: skipped by the discovery
 */
class Customer
{
    public function __construct(public string $name = 'Pierre')
    {
    }
}
