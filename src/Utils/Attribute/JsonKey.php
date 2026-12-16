<?php

declare(strict_types=1);

namespace TheCodingMachine\TDBM\Utils\Attribute;

use Attribute;
use Symfony\Contracts\Service\Attribute\Required;

#[Attribute(Attribute::TARGET_PROPERTY)]
final class JsonKey
{
    public function __construct(
        #[Required]
        public string $key,
    )
    {
    }
}
