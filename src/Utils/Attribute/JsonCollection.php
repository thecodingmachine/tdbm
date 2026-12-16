<?php

declare(strict_types=1);

namespace TheCodingMachine\TDBM\Utils\Attribute;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY)]
final class JsonCollection
{
    public function __construct(
        public ?string $key = null
    )
    {
    }

}
