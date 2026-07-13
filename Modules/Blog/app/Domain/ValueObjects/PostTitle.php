<?php

namespace Modules\Blog\Domain\ValueObjects;

use InvalidArgumentException;

class PostTitle
{
    private string $value;

    public function __construct(string $value)
    {
        $value = trim($value);

        if (empty($value)) {
            throw new InvalidArgumentException('Post title cannot be empty.');
        }

        if (mb_strlen($value) > 255) {
            throw new InvalidArgumentException('Post title cannot exceed 255 characters.');
        }

        $this->value = $value;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function getSlug(): string
    {
        return str($this->value)->slug()->toString();
    }

    public function __toString(): string
    {
        return $this->value;
    }

    public function equals(PostTitle $other): bool
    {
        return $this->value === $other->value;
    }
}
