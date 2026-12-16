<?php

declare(strict_types=1);

namespace TheCodingMachine\TDBM\Utils\Attribute;

use PHPUnit\Framework\TestCase;
use TheCodingMachine\TDBM\Utils\GeneratorListenerInterface;

class AddInterfaceTest extends TestCase
{
    public function testGetName(): void
    {
        $interfaces = new AddInterface(GeneratorListenerInterface::class);
        $this->assertSame(GeneratorListenerInterface::class, $interfaces->getName());
    }
}
