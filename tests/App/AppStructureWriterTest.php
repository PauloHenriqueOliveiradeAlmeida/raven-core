<?php

use PHPUnit\Framework\TestCase;

final class AppStructureWriterTest extends TestCase
{
    public function testSuccessfulWrite(): void
    {
        $structure = [
            'controllers' => [
                'HomeController.php' => '<?php class HomeController {} ?>',
            ],
        ];

        $writer = new Raven\App\AppStructureWriter();
        $writer->write($structure);

        $expectedContent = '<?php return ' . var_export($structure, true) . ';';
        $actualContent = file_get_contents(Raven\Support\Config::rootPath() . '.cache/app.php');

        assert($expectedContent === $actualContent, 'App structure was not written correctly.');
    }
}