<?php

namespace Raven\App;

use Raven\Support\Config;

class AppStructureWriter
{
    public function write(array $structure): void
    {
        file_put_contents(
            Config::rootPath() . '.cache/app.php',
            '<?php return ' . var_export($structure, true) . ';'
        );
    }
}