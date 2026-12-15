<?php

declare(strict_types=1);

namespace TheCodingMachine\TDBM\Utils\Attribute;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::IS_REPEATABLE)]
final class AddInterfaceOnDao
{
    /**
     * @param string $name The PHP interface that is implemented by the Dao.
     */
    public function __construct(private readonly string $name) {}

    public function getName(): string
    {
        return $this->name;
    }
}
