<?php

namespace Modules\Blog\Domain\ValueObjects;

use InvalidArgumentException;

class PostBody
{
    private string $value;

    public function __construct(string $value)
    {
        $value = trim($value);

        if (empty($value)) {
            throw new InvalidArgumentException('Post body cannot be empty.');
        }

        $this->value = $value;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }

    public function equals(PostBody $other): bool
    {
        return $this->value === $other->value;
    }
}
