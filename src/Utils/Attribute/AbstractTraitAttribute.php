<?php

declare(strict_types=1);

namespace TheCodingMachine\TDBM\Utils\Attribute;

use TheCodingMachine\TDBM\TDBMException;

use function preg_match;

abstract class AbstractTraitAttribute
{
    /**
     * @var array<string, string> $insteadOf Key: method to use (A::foo), value: trait it replaces (B)
     */
    private array $insteadOf = [];

    /**
     * @var array<non-empty-string, non-empty-string> $as Key: method to alias (A::bar), value: new name (baz)
     */
    private array $as = [];

    /**
     * @param string $name The PHP trait that is used by the Bean/Dao.
     * @throws \BadMethodCallException
     */
    public function __construct(
        private readonly string $name,
        public readonly array $modifiers = []
    ) {
        foreach ($modifiers as $modifier) {
            if (preg_match('/(.*?)\s*insteadof\s(.*)/', $modifier, $matches) === 1) {
                $this->insteadOf[$matches[1]] = $matches[2];
            } elseif (preg_match('/(.+?)\s*as\s(.+)/', $modifier, $matches) === 1) {
                $this->as[$matches[1]] = $matches[2];
            } else {
                throw new TDBMException('In attribute #[AddTrait], the modifiers parameter must be passed either a "insteadof" or a "as" clause. For instance: \'#[AddTrait("Foo\\a", modifiers:["A::foo insteadof B", "A::bar as baz"])]\'');
            }
        }
    }

    public function getName(): string
    {
        return '\\' . ltrim($this->name, '\\');
    }

    /** @return array<string, string> */
    public function getInsteadOf(): array
    {
        return $this->insteadOf;
    }

    /** @return array<non-empty-string, non-empty-string> */
    public function getAs(): array
    {
        return $this->as;
    }
}
