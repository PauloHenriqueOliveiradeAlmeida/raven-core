<?php

declare(strict_types=1);

namespace Raven\Console\Commands;

use Raven\App\Application;
use Raven\App\AppScanner;
use Raven\App\AppStructureWriter;
use Raven\Console\Argument;
use Raven\Console\Command;
use Raven\Support\Config;
use Raven\Support\Stream;

class StartCommand extends Command
{

    public function configure(): void
    {
        $this->setAlias('start')
            ->setDescription('Start the application with the specified environment')
            ->addArgument(
                new Argument(
                    name: 'environment',
                    description: 'The environment to run the application in (e.g., dev, prod, test)'
                )
            );
    }

    public function execute(Stream $args, Stream $options): int
    {
        $environment = $args->getOrDefault('environment', 'dev');

        /**
         * @var Application
         */
        $application = require Config::rootPath() . '/bootstrap/app.php';

        $tree = new AppScanner()->scan($application);
        new AppStructureWriter()->write($tree);

        return 0;
    }
}