<?php

declare(strict_types=1);

namespace TheCodingMachine\TDBM\Utils\Attribute;

use Attribute;

/**
 * Makes the inverse relationship of a foreign key protected.
 *
 * For instance, if this attribute is put on a column users.country_id,
 * the getUsers method of the Country bean will be protected.
 *
 * This attribute can only be used in a database column comment.
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
final class ProtectedOneToMany {}
