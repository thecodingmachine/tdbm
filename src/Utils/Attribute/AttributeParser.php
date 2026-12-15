<?php

declare(strict_types=1);

namespace TheCodingMachine\TDBM\Utils\Attribute;

use Doctrine\DBAL\Schema\Column;
use Doctrine\DBAL\Schema\Table;
use ReflectionAttribute;
use ReflectionClass;
use TheCodingMachine\TDBM\TDBMException;

/**
 * Parses attributes in database columns.
 */
class AttributeParser
{
    private static int $counter = 0;

    /**
     * @param array<string, class-string> $attributes An array mapping the attribute names to the fully qualified class name
     */
    public function __construct(private readonly array $attributes) {}

    /**
     * @param array<string,class-string> $additionalAttributes An array associating the name of the attribute in DB comments to the name of a fully qualified Doctrine attribute class
     */
    public static function buildWithDefaultAttributes(array $additionalAttributes): self
    {
        $defaultAttributes = [
            'UUID' => UUID::class,
            'Autoincrement' => Autoincrement::class,
            'Bean' => Bean::class,
            'ProtectedGetter' => ProtectedGetter::class,
            'ProtectedSetter' => ProtectedSetter::class,
            'ProtectedOneToMany' => ProtectedOneToMany::class,
            'ReadOnlyColumn' => ReadOnlyColumn::class,
            'JsonKey' => JsonKey::class,
            'JsonIgnore' => JsonIgnore::class,
            'JsonInclude' => JsonInclude::class,
            'JsonRecursive' => JsonRecursive::class,
            'JsonCollection' => JsonCollection::class,
            'JsonFormat' => JsonFormat::class,
            'AddInterface' => AddInterface::class,
            'AddInterfaceOnDao' => AddInterfaceOnDao::class,
            'AddTrait' => AddTrait::class,
            'AddTraitOnDao' => AddTraitOnDao::class,
        ];
        $attributes = array_merge($defaultAttributes, $additionalAttributes);

        return new self($attributes);
    }

    /**
     * Parses the doc comment and initializes all the attributes.
     */
    private function parse(string $comment, bool $isClassAttribute, string $context): Attributes
    {
        $attributeStrings = $this->getAttributeStrings($comment, $context);

        try {
            $reflectAttributes = $isClassAttribute ? $this->getClassReflectionAttributes($attributeStrings) : $this->getPropertyReflectionAttribute($attributeStrings);
        } catch (\ParseError | \ReflectionException $exception) {
            throw new TDBMException("Invalid " . $context . " : '" . $comment . "'. Error when trying to parse the attributes", previous: $exception);
        }

        $attributes = array_map(static fn(ReflectionAttribute $attribute) => $attribute->newInstance(), $reflectAttributes);

        return new Attributes($attributes);
    }

    /**
     * Isolate the attribute string parts
     *
     * @example getAttributeStrings('foo\n#[UUID("v4")]\nbar#[Autoincrement]') returns ['#[UUID("v4")]', '#[Autoincrement]']
     * @return string[]
     */
    private function getAttributeStrings(string $comment, string $context): array
    {
        $attributeStrings = [];
        $offset = 0;

        while (preg_match('/#\[[a-zA-Z_\\\\]/', $comment, $matches, PREG_OFFSET_CAPTURE, $offset) === 1) {
            $startIndex = $matches[0][1];
            $closingBracketIndex = $this->getClosingBracketIndex($comment, $startIndex + 2, $context);

            $attributeString = substr($comment, $startIndex, $closingBracketIndex - $startIndex + 1);
            $attributeStrings[] = $attributeString;

            $offset = $closingBracketIndex + 1;
        }

        return $attributeStrings;
    }

    private function getClosingBracketIndex(string $comment, int $offset, string $context): int
    {
        $commentLength = strlen($comment);
        $bracketDepth = 1;
        $quote = null;

        for ($i = $offset; $i < $commentLength; $i++) {
            $char = $comment[$i];

            if ($quote !== null) {
                if ($char === '\\') {
                    $i++;
                } elseif ($char === $quote) {
                    $quote = null;
                }
                continue;
            }

            if ($char === '"' || $char === "'") {
                $quote = $char;
            } elseif ($char === '#' && ($comment[$i + 1] ?? '') === '[') {
                throw new TDBMException("Invalid " . $context . " : '" . $comment . "'. Nested attributes");
            } elseif ($char === '[') {
                $bracketDepth++;
            } elseif ($char === ']') {
                $bracketDepth--;
                if ($bracketDepth === 0) {
                    return $i;
                }
            }
        }

        throw new TDBMException("Invalid " . $context . " : '" . $comment . "'. Missing closing bracket");
    }

    /**
     * @param string[] $attributeStrings
     * @return ReflectionAttribute[]
     * @throws TDBMException
     * @throws \ReflectionException
     * @throws \ParseError
     */
    private function getClassReflectionAttributes(array $attributeStrings): array
    {
        $className = self::getUniqueClassName();

        $code = "namespace Tmp\AttributeParser;
        " . $this->getAttributeAliasCode() . "
        " . implode("\n", $attributeStrings) . "
            class $className {}
        ";

        eval($code);

        return (new ReflectionClass("Tmp\\AttributeParser\\" . $className))->getAttributes();
    }

    /**
     * @param string[] $attributeStrings
     * @return ReflectionAttribute[]
     * @throws TDBMException
     * @throws \ReflectionException
     * @throws \ParseError
     */
    private function getPropertyReflectionAttribute(array $attributeStrings): array
    {
        $className = self::getUniqueClassName();
        $code = "namespace Tmp\AttributeParser;
            " . $this->getAttributeAliasCode() . "
            class $className {
                " . implode("\n", $attributeStrings) . "
                private \$id;
            }";

        eval($code);

        return (new ReflectionClass("Tmp\\AttributeParser\\" . $className))->getProperty("id")->getAttributes();
    }

    private function getAttributeAliasCode(): string
    {
        $lines = [];

        foreach ($this->attributes as $alias => $attribute) {
            $lines[] = "use " . $attribute . " as " . $alias . ";\n";
        }

        return implode('', $lines);
    }

    public function getTableAttributes(Table $table): Attributes
    {
        $options = $table->getOptions();
        if (isset($options['comment'])) {
            return $this->parse($options['comment'], true, 'comment in table `' . $table->getName() . '`');
        }
        return new Attributes([]);
    }

    public function getColumnAttributes(Column $column, Table $table): Attributes
    {
        $comment = $column->getComment();
        if ($comment === null) {
            return new Attributes([]);
        }
        return $this->parse($comment, false, sprintf('comment of column `%s` in table `%s`', $column->getName(), $table->getName()));
    }

    private static function getUniqueClassName(): string
    {
        self::$counter++;
        return "tmp" . self::$counter;
    }
}
