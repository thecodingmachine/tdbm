<?php

declare(strict_types=1);

namespace TheCodingMachine\TDBM\Utils\Attribute;

use PHPUnit\Framework\TestCase;
use TheCodingMachine\TDBM\Fixtures\Traits\TestUserTrait;

class AddTraitTest extends TestCase
{
    public function testGetName(): void
    {
        $trait = new AddTrait(TestUserTrait::class);
        $this->assertSame('\\' . TestUserTrait::class, $trait->getName());
    }

    public function testModifiers(): void
    {
        $trait = new AddTrait(TestUserTrait::class, modifiers: ['A::foo insteadof B', 'A::bar as baz']);
        $this->assertSame(['A::foo' => 'B'], $trait->getInsteadOf());
        $this->assertSame(['A::bar' => 'baz'], $trait->getAs());
    }
}
