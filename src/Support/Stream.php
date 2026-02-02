<?php

namespace Raven\Support;

/**
 * @template T
 */
class Stream
{
    /**
     * @param T[] $resource
     */
    public function __construct(
        private array $resource
    ) {
    }

    /**
     * @param T[] $resource
     * @return self<T>
     */
    public static function of(array $resource): self
    {
        return new self($resource);
    }

    public static function empty(): self
    {
        return new self([]);
    }

    /**
     * @template R
     * @param callable(T): R $mapFn
     * @return self<R>
     */
    public function map(callable $mapFn): self
    {
        return new self(array_map($mapFn, $this->resource));
    }

    /**
     * @param callable(T): bool $filterFn
     * @return self<T>
     */
    public function filter(callable $filterFn): self
    {
        return new self(array_filter($this->resource, $filterFn));
    }

    /**
     * @param callable(T): bool $findFn
     * @return self<?T>
     */
    public function find(callable $findFn): self
    {
        return new self(array_find($this->resource, $findFn));
    }

    /**
     * @param callable(T): bool $anyFn
     * @return bool
     */
    public function any(callable $anyFn): bool
    {
        return array_any($this->resource, $anyFn);
    }

    /**
     * @param callable(T): bool $everyFn
     * @return bool
     */
    public function every(callable $everyFn): bool
    {
        return array_all($this->resource, $everyFn);
    }

    /**
     * @return self<T>
     */
    public function reverse(): self
    {
        return new self(array_reverse($this->resource));
    }

    /**
     * @template I
     * @param callable(I, T): I $reduceFn
     * @param I $initialValue
     * @return self<I>
     */
    public function reduce(callable $reduceFn, mixed $initialValue): self
    {
        return new self(array_reduce($this->resource, $reduceFn, $initialValue));
    }

    public function count(): int
    {
        return \count($this->resource);
    }

    public function isEmpty(): bool
    {
        return $this->count() === 0;
    }

    public function isNotEmpty(): bool
    {
        return !$this->isEmpty();
    }

    /**
     * @return ?T
     */
    public function first(): mixed
    {
        return $this->resource[0] ?? null;
    }

    /**
     * @param mixed $index
     * @return ?T
     */
    public function get(mixed $index): mixed
    {
        return $this->resource[$index] ?? null;
    }

    /**
     * @param mixed $index
     * @param T $defaultValue
     * @return T
     */
    public function getOrDefault(mixed $index, $defaultValue)
    {
        return $this->resource[$index] ?? $defaultValue;
    }

    /**
     * @param T $item
     * @return bool
     */
    public function contains(mixed $item): bool
    {
        return \in_array($item, $this->resource, true);
    }


    public function hasKey(mixed $key): bool
    {
        return \array_key_exists($key, $this->resource);
    }

    public function hasNotKey(mixed $key): bool
    {
        return !\array_key_exists($key, $this->resource);
    }

    public function hasKeys(array $keys): bool
    {
        foreach ($keys as $key) {
            if (!\array_key_exists($key, $this->resource))
                return false;

        }
        return true;
    }

    public function hasNotKeys(array $keys): bool
    {
        foreach ($keys as $key) {
            if (\array_key_exists($key, $this->resource))
                return false;

        }
        return true;
    }

    /**
     * @return ?T
     */
    public function last(): mixed
    {
        return $this->resource[$this->count() - 1] ?? null;
    }

    /**
     * @param T $item
     * @return self<T>
     */
    public function push(mixed $item): self
    {
        return new self([...$this->resource, $item]);
    }

    /**
     * @param self<T> $other
     * @return self<T>
     */
    public function merge(self $other): self
    {
        return new self([...$this->resource, ...$other->toArray()]);
    }

    /**
     * @param T[] $items
     * @return self<T>
     */
    public function append(array $items): self
    {
        return new self([...$this->resource, ...$items]);
    }

    public function slice(int $offset, ?int $length = null): self
    {
        return new self(\array_slice($this->resource, $offset, $length));
    }

    /**
     * @return T[]
     */
    public function toArray(): array
    {
        return $this->resource;
    }
}