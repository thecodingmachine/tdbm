<?php

declare(strict_types=1);

namespace TheCodingMachine\TDBM\Utils\Attribute;

use TheCodingMachine\TDBM\TDBMException;

use function array_values;

/**
 * Represents a list of attributes in a column comment.
 */
class Attributes
{
    /**
     * @param object[] $attributes
     */
    public function __construct(private readonly array $attributes) {}

    /**
     * @return object[]
     */
    public function getAttributes(): array
    {
        return $this->attributes;
    }

    /**
     * @param string $attributeType
     * @return object[]
     */
    public function findAttributes(string $attributeType): array
    {
        return array_values(array_filter($this->attributes, fn($attribute) => is_a($attribute, $attributeType)));
    }

    /**
     * @param string $attributeType
     * @return null|object
     * @throws TDBMException
     */
    public function findAttribute(string $attributeType)
    {
        $attributes = $this->findAttributes($attributeType);

        $attributesCount = count($attributes);
        if ($attributesCount === 1) {
            return $attributes[0];
        } elseif ($attributesCount === 0) {
            return null;
        } else {
            throw new TDBMException(sprintf('Unexpected column attribute. Found %d attributes of type %s', $attributesCount, $attributeType));
        }
    }
}
