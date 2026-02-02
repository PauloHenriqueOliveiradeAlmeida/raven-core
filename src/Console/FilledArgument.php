<?php

use Raven\Console\Argument;

final class FilledArgument
{
    public function __construct(
        public readonly string $name,
        public readonly mixed $value,
    ) {
    }

    public static function fromArgument(Argument $argument, mixed $value): self
    {
        return new self(
            name: $argument->name,
            value: $value,
        );
    }

    public static function fromString(string $keyAndValue): self
    {
        [trim($name), trim($value)] = explode('=', $keyAndValue, 2);
        if (!isset($name) || !isset($value))
            throw new InvalidArgumentException("Invalid argument format. Expected 'name=value'.");

        return new self(
            name: $name,
            value: $value,
        );
    }
}