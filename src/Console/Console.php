<?php

namespace Raven\Console;

use Raven\Console\Commands\StartCommand;
use Raven\Support\Stream;

class Console
{
    /**
     * @var Stream<Command>
     */
    private static Stream $commands;

    public function __construct()
    {
        self::$commands = Stream::empty();
        $this->registerCommand(
            new StartCommand()
        );
    }

    public function run(string $command, array $args, array $options)
    {
        $commandToRun = self::$commands->get($command);
        if (!$commandToRun)
            return;
        $commandToRun->run($args, $options);
    }

    public function registerCommand(Command $command): self
    {
        self::$commands = self::$commands->append([$command->alias => $command]);
        return $this;
    }

    public function getCommands(): array
    {
        return self::$commands->toArray();
    }

    public function hasCommand(string $name): bool
    {
        return self::$commands->hasKey($name);
    }
}