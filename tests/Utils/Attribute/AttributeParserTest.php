<?php

declare(strict_types=1);

namespace TheCodingMachine\TDBM\Utils\Attribute;

use Doctrine\DBAL\Schema\Column;
use Doctrine\DBAL\Schema\Table;
use Doctrine\DBAL\Types\Type;
use Doctrine\DBAL\Types\Types;
use PHPUnit\Framework\TestCase;
use TheCodingMachine\TDBM\TDBMException;

class AttributeParserTest extends TestCase
{
    public function testParse(): void
    {
        $parser = new AttributeParser([
            'UUID' => UUID::class,
            'Autoincrement' => Autoincrement::class,
        ]);
        $column = new Column('foo', Type::getType(Types::STRING), ['comment' => '#[UUID]']);
        $table = new Table('bar');
        $attributes = $parser->getColumnAttributes($column, $table);

        $attribute = $attributes->findAttribute(UUID::class);
        $this->assertInstanceOf(UUID::class, $attribute);

        $attributesArray = $attributes->getAttributes();
        $this->assertCount(1, $attributesArray);
        $this->assertSame($attribute, $attributesArray[0]);

        $attribute = $attributes->findAttribute('not_exist');
        $this->assertNull($attribute);
    }

    public function testParseMultiLine(): void
    {
        $parser = new AttributeParser([
            'UUID' => UUID::class,
            'Autoincrement' => Autoincrement::class,
        ]);
        $column = new Column('foo', Type::getType(Types::STRING), ['comment' => "\n#[UUID]"]);
        $table = new Table('bar');
        $attributes = $parser->getColumnAttributes($column, $table);

        $attribute = $attributes->findAttribute(UUID::class);
        $this->assertInstanceOf(UUID::class, $attribute);
    }

    public function testParseMultiAttributes(): void
    {
        $parser = new AttributeParser([
            'UUID' => UUID::class,
            'Autoincrement' => Autoincrement::class,
        ]);
        $column = new Column('foo', Type::getType(Types::STRING), ['comment' => "\n#[UUID]\n#[Autoincrement]"]);
        $table = new Table('bar');
        $attributes = $parser->getColumnAttributes($column, $table);

        $attribute = $attributes->findAttribute(Autoincrement::class);
        $this->assertInstanceOf(Autoincrement::class, $attribute);
    }

    public function testParseWithDefaultAttributes(): void
    {
        $parser = AttributeParser::buildWithDefaultAttributes([]);
        $column = new Column('foo', Type::getType(Types::STRING), ['comment' => "\n#[UUID]"]);
        $table = new Table('bar');
        $attributes = $parser->getColumnAttributes($column, $table);

        $attribute = $attributes->findAttribute(UUID::class);
        $this->assertInstanceOf(UUID::class, $attribute);
    }


    public function testException(): void
    {
        $parser = new AttributeParser([
            'Bean' => Bean::class,
            'Autoincrement' => Autoincrement::class,
        ]);
        $table = new Table('bar', [], [], [], [], ['comment' => "#[Bean]\n#[Bean]"]);
        $this->expectException(\Error::class);
        $this->expectExceptionMessage("Attribute \"TheCodingMachine\TDBM\Utils\Attribute\Bean\" must not be repeated");
        $parser->getTableAttributes($table);
    }

    public function testParseParameters(): void
    {
        $parser = new AttributeParser([
            'Bean' => Bean::class,
            'Autoincrement' => Autoincrement::class,
        ]);
        $table = new Table('bar', [], [], [], [], ['comment' => '#[Bean(name: "test")]']);
        $attributes = $parser->getTableAttributes($table);

        $attribute = $attributes->findAttribute(Bean::class);
        $this->assertInstanceOf(Bean::class, $attribute);
        $this->assertEquals("test", $attribute->name);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function bracketsInStringsProvider(): array
    {
        return [
            'closing bracket' => ['#[JsonKey(key: "a]b")]', 'a]b'],
            'opening bracket' => ["#[JsonKey(key: 'a[b')]", 'a[b'],
            'attribute start' => ['#[JsonKey(key: "#[x")]', '#[x'],
            'escaped quote' => ['#[JsonKey(key: "a\\"]")]', 'a"]'],
            'surrounding text' => ['see "quoted" #[JsonKey(key: "a]")] text', 'a]'],
        ];
    }

    /**
     * @dataProvider bracketsInStringsProvider
     */
    public function testBracketsInStrings(string $comment, string $expectedKey): void
    {
        $parser = new AttributeParser(['JsonKey' => JsonKey::class]);
        $column = new Column('foo', Type::getType(Types::STRING), ['comment' => $comment]);
        $attribute = $parser->getColumnAttributes($column, new Table('bar'))->findAttribute(JsonKey::class);

        $this->assertInstanceOf(JsonKey::class, $attribute);
        $this->assertSame($expectedKey, $attribute->key);
    }

    public function testBracketInStringDoesNotAllowCodeInjection(): void
    {
        $parser = new AttributeParser(['Bean' => Bean::class]);
        $table = new Table('bar', [], [], [], [], ['comment' => '#[Bean(\'[\')] class InjectedClass {} echo "INJECTED"; // ]']);

        $attributes = $parser->getTableAttributes($table);

        $attribute = $attributes->findAttribute(Bean::class);
        $this->assertInstanceOf(Bean::class, $attribute);
        $this->assertSame('[', $attribute->name);
        $this->assertFalse(class_exists('Tmp\\AttributeParser\\InjectedClass', false));
        $this->expectOutputString('');
    }


    public function testRejectsNestedAttributes(): void
    {
        $parser = new AttributeParser(['Bean' => Bean::class]);
        $table = new Table('bar', [], [], [], [], ['comment' => '#[Bean(#[Bean("x")])]']);

        $this->expectException(TDBMException::class);
        $this->expectExceptionMessage('Nested attributes');
        $parser->getTableAttributes($table);
    }

}
