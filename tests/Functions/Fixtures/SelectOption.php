<?php declare(strict_types=1);

namespace PHP_SF\Tests\Functions\Fixtures;

final class SelectOption
{
    public function __construct(
        private readonly string|int $value,
        private readonly string $label,
    ) {}


    public function getValue(): string|int
    {
        return $this->value;
    }

    public function getLabel(): string
    {
        return $this->label;
    }
}
