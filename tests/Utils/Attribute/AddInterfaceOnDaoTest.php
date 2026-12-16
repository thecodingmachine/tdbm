<?php

declare(strict_types=1);

namespace TheCodingMachine\TDBM\Utils\Attribute;

use PHPUnit\Framework\TestCase;
use TheCodingMachine\TDBM\Utils\GeneratorListenerInterface;

class AddInterfaceOnDaoTest extends TestCase
{
    public function testGetName(): void
    {
        $interfaces = new AddInterfaceOnDao(GeneratorListenerInterface::class);
        $this->assertSame(GeneratorListenerInterface::class, $interfaces->getName());
    }
}
