<?php

declare(strict_types=1);

namespace TheCodingMachine\TDBM\Utils\Attribute;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY)]
final class JsonFormat
{
    /**
     * @see date
     * @see number_format
     *
     * @param string $datetime The datetime format
     * @param int|null $decimals The number of decimals
     * @param string|null $point The decimal point
     * @param string|null $separator The thousands separator
     * @param string|null $unit The suffix to append after a number
     * @param string|null $property The property to get from an object.
     * @param string|null $method The method to call from an object.
     */
    public function __construct(
        public string $datetime = 'c',
        public ?int $decimals = null,
        public ?string $point = null,
        public ?string $separator = null,
        public ?string $unit = null,
        public ?string $property = null,
        public ?string $method = null,
    ) {
    }
}
