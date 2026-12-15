<?php

declare(strict_types=1);

namespace TheCodingMachine\TDBM\Utils\Attribute;

use Attribute;
use Symfony\Contracts\Service\Attribute\Required;

#[Attribute(Attribute::TARGET_CLASS)]
final class Bean
{
    /**
     * @param string $name The name of the bean in its singular form (does not contain prefix/suffix)
     */
    public function __construct(
        #[Required]
        public string $name
    )
    {
    }
}
