<?php

namespace Raven\Support;

class Config
{
    public static function rootPath(): string
    {
        return dirname(__DIR__, 2);
    }
}