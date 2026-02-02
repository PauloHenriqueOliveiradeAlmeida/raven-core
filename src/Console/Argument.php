<?php

namespace Raven\Console;
class Argument
{
    public function __construct(
        public readonly string $name,
        public readonly string $description = '',
        public readonly bool $required = false
    ) {
    }
}