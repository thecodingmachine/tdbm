<?php

declare(strict_types=1);

namespace TheCodingMachine\TDBM\Utils\Attribute;

use Attribute;

/**
 * Declares a column as "read-only".
 * Read-only columns cannot be set neither in a setter nor in a constructor argument.
 * They are very useful on generated/computed columns.
 *
 * This attribute can only be used in a database column comment.
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
final class ReadOnlyColumn {}
