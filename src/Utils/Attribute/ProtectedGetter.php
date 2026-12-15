<?php

declare(strict_types=1);

namespace TheCodingMachine\TDBM\Utils\Attribute;

use Attribute;

/**
 * Makes the getter of the column protected.
 *
 * This attribute can only be used in a database column comment.
 * When used, the column will also be removed from the default JSONSerialize
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
final class ProtectedGetter {}
