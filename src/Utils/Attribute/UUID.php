<?php

declare(strict_types=1);

namespace TheCodingMachine\TDBM\Utils\Attribute;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY)]
final class UUID
{
    /**
     * @param 'v1'|'v4' $value
     */
    public function __construct(
        public string $value = 'v1',
    ) {
    }
}
