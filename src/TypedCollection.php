<?php

namespace DerSpiegel\WoodWingAssetsClient;

use ArrayAccess;
use ArrayIterator;
use Countable;
use IteratorAggregate;
use LogicException;
use OutOfBoundsException;


/**
 * Immutable, type-safe list of objects.
 *
 * Subclasses declare a public constructor with a typed variadic parameter
 * (e.g. `AssetResponse ...$items`). Since items can only be added through
 * that constructor, every item read from the collection is guaranteed
 * to be of that type at runtime. The subclass's "extends" docblock tag
 * gives PHPStan and IDEs the item type for foreach, [] access and toArray().
 *
 * @template T of object
 * @implements IteratorAggregate<int, T>
 * @implements ArrayAccess<int, T>
 */
abstract readonly class TypedCollection implements IteratorAggregate, Countable, ArrayAccess
{
    /** @var list<T> */
    private array $items;


    /**
     * @param T ...$items
     */
    protected function __construct(object ...$items)
    {
        $this->items = array_values($items);
    }


    /**
     * @return ArrayIterator<int, T>
     */
    public function getIterator(): ArrayIterator
    {
        return new ArrayIterator($this->items);
    }


    public function count(): int
    {
        return count($this->items);
    }


    public function isEmpty(): bool
    {
        return $this->items === [];
    }


    /**
     * @return T|null
     */
    public function first(): ?object
    {
        return $this->items[0] ?? null;
    }


    /**
     * @return list<T>
     */
    public function toArray(): array
    {
        return $this->items;
    }


    public function offsetExists(mixed $offset): bool
    {
        return isset($this->items[$offset]);
    }


    /**
     * @return T
     */
    public function offsetGet(mixed $offset): object
    {
        if (!isset($this->items[$offset])) {
            throw new OutOfBoundsException(
                sprintf('%s: Offset <%s> does not exist', __METHOD__, var_export($offset, true))
            );
        }

        return $this->items[$offset];
    }


    public function offsetSet(mixed $offset, mixed $value): never
    {
        throw new LogicException(sprintf('%s is immutable', static::class));
    }


    public function offsetUnset(mixed $offset): never
    {
        throw new LogicException(sprintf('%s is immutable', static::class));
    }
}
