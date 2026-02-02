<?php

declare(strict_types=1);

namespace Raven\Console;

use FilledArgument;
use InvalidArgumentException;
use Raven\Support\Stream;

abstract class Command
{

    protected(set) string $alias;
    protected(set) string $description;

    private Stream $arguments;

    private Stream $options;

    public function __construct()
    {
        $this->arguments = Stream::empty();
        $this->options = Stream::empty();
        $this->configure();
    }

    protected function setAlias(string $alias): self
    {
        $this->alias = $alias;
        return $this;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }

    abstract protected function configure(): void;

    /**
     * Execute the command with the provided arguments and options
     *
     * @param Stream $args Stream containing the filled command arguments.
     *                      Each item is an instance of FilledArgument with:
     *                      - name: the argument name
     *                      - value: the value provided by the user
     *                      Usage example: ```$args->get('username')->value```
     *
     * @param Stream $options Stream containing the provided command options (flags).
     *                         Each item is an instance of Option with:
     *                         - name: the option name
     *                         - value: the option value (true if flag, or string if --option=value)
     *                         Usage example: ```$options->get('verbose')->value```
     *
     *
     * ```php
     * public function execute(Stream $args, Stream $options = Stream::empty()): int
     * {
     *     // Access an argument
     *     $username = $args->get('username')?->value ?? 'anonymous';
     *
     *     // Check if an option was provided
     *     $verbose = $options->get('verbose')?->value ?? false;
     *
     *     // Process the data
     *     echo "User: {$username}\n";
     *
     *     return 0; // success
     * }
     * ```
     * * @return int Exit code of the command (0 = success, any other value = error)
     */
    abstract public function execute(Stream $args, Stream $options): int;

    /**
     * @param string[] $args
     * @param string[] $options
     * @return void
     */
    public function run(array $args, array $options = []): int
    {
        $this->validateArguments($args);
        $this->validateOptions($options);

        $argsStream = Stream::of($args)->reduce(function ($acc, $arg) {
            $argument = FilledArgument::fromString($arg);
            $acc[$argument->name] = $argument;
            return $acc;
        }, []);

        $optionsStream = Stream::of($options)->reduce(function ($acc, $opt) {
            $option = new Option($opt);
            $acc[$option->name] = $option;
            return $acc;
        }, []);
        return $this->execute($argsStream, $optionsStream);
    }

    public function addArgument(Argument $argument): self
    {
        $this->arguments = $this->arguments->append([
            $argument->name => $argument,
        ]);
        return $this;
    }

    public function addOption(Option $option): self
    {
        $this->options = $this->options->append([
            $option->name => $option,
        ]);
        return $this;
    }


    private function validateArguments(array $args): void
    {
        $providedArgs = Stream::of($args)->map(fn($arg) => FilledArgument::fromString($arg));
        $argNames = $providedArgs->map(mapFn: fn($arg) => $arg->name);

        $missingArguments = $this->arguments->filter(fn(Argument $arg) => $arg->required)
            ->map(fn(Argument $arg) => $arg->name)
            ->filter(fn(string $name) => !$argNames->contains($name));

        if ($missingArguments->isNotEmpty())
            throw new InvalidArgumentException("Missing required arguments: " . implode(', ', $missingArguments->toArray()) . "to execute command '{$this->alias}'.");
    }

    private function validateOptions(array $options): void
    {
        $providedOptions = Stream::of($options)->map(fn($opt) => new Option($opt));
        $optionNames = $providedOptions->map(fn($opt) => $opt->name);

        $missingOptions = $this->options->filter(fn(Option $opt) => $opt->required)
            ->map(fn(Option $opt) => $opt->name)
            ->filter(fn(string $name) => !$optionNames->contains($name));

        if ($missingOptions->isNotEmpty())
            throw new InvalidArgumentException("Missing required options: " . implode(', ', $missingOptions->toArray()) . "to execute command '{$this->alias}'.");
    }
}