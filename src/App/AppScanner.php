<?php

namespace Raven\App;

use Raven\App\Application;
use Raven\Support\Stream;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;
use RuntimeException;
class AppScanner
{

    public function scan(Application $application): array
    {
        return Stream::of($application->controllers)
            ->reduce(function ($accumulator, $controller) {
                $accumulator[$controller] = $this->mapClassMetadata($controller);
                return $accumulator;
            }, [])
            ->toArray();
    }

    /**
     * @param class-string $resource
     */
    private function mapClassMetadata(string $resource): array
    {
        $reflected = new ReflectionClass($resource);
        $attributes = $reflected->getAttributes();
        $methods = $reflected->getMethods();

        return [
            "attributes" => $attributes,
            "methods" => Stream::of($methods)
                ->reduce(function ($accumulator, ReflectionMethod $method) {
                    $accumulator[$method->getName()] = $this->mapMethodMetadata($method);
                    return $accumulator;
                }, [])->toArray()
        ];
    }

    private function mapMethodMetadata(ReflectionMethod $method): array
    {
        $attributes = $method->getAttributes();
        $params = $method->getParameters();

        return [
            "attributes" => $attributes,
            "parameters" => Stream::of($params)
                ->reduce(function ($accumulator, $param) {
                    /** @var ?ReflectionNamedType */
                    $type = $param->getType();
                    if ($type === null)
                        throw new RuntimeException("Parameter \${$param->getName()} of method {$param->getDeclaringClass()->getName()}::{$param->getDeclaringFunction()->getName()} has no type declaration.");


                    $isPrimitive = $type->isBuiltin();
                    $accumulator[$param->getName()] = match ($isPrimitive) {
                        true => ["type" => $type->getName()],
                        false => ["type" => $type->getName(), ...$this->mapClassMetadata($type->getName())],
                    };


                    return $accumulator;
                }, [])->toArray()
        ];
    }
}