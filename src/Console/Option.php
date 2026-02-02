<?php

namespace Raven\Console;

class Option
{
    public readonly string $name;
    public function __construct(
        string $name,
        public readonly string $description = '',
        public readonly string|null $shortcut = null,
        public readonly bool $required = false,
        public readonly mixed $default = null
    ) {
        $this->name = str_replace('--', '', $name);
    }
}