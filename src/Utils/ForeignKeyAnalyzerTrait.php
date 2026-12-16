<?php

declare(strict_types=1);

namespace TheCodingMachine\TDBM\Utils;

use Doctrine\DBAL\Schema\Column;
use TheCodingMachine\TDBM\Utils\Attribute\AttributeParser;
use TheCodingMachine\TDBM\Utils\Attribute\Attributes;

trait ForeignKeyAnalyzerTrait
{
    /**
     * @var Attributes[]
     */
    private $attributes;
    /**
     * @var Column[]
     */
    private $localColumns;
    /**
     * @var AttributeParser
     */
    private $attributeParser;

    /**
     * @return Column[]
     */
    private function getLocalColumns(): array
    {
        if ($this->localColumns === null) {
            $localColumnNames = $this->foreignKey->getUnquotedLocalColumns();

            $this->localColumns = array_map([$this->foreignKey->getLocalTable(), 'getColumn'], $localColumnNames);
        }
        return $this->localColumns;
    }

    /**
     * @return Attributes[]
     */
    private function getAttributes(): array
    {
        if ($this->attributes === null) {
            $this->attributes = [];

            // Are all columns nullable?
            foreach ($this->getLocalColumns() as $column) {
                $this->attributes[] = $this->attributeParser->getColumnAttributes($column, $this->foreignKey->getLocalTable());
            }
        }
        return $this->attributes;
    }
}
