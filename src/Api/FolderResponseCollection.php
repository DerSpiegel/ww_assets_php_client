<?php

namespace DerSpiegel\WoodWingAssetsClient\Api;

use ArrayIterator;
use InvalidArgumentException;


class FolderResponseCollection extends ArrayIterator
{
    public function __construct(FolderResponse ...$values)
    {
        parent::__construct($values);
    }


    public function current(): FolderResponse
    {
        return parent::current();
    }


    public function offsetGet(mixed $key): FolderResponse
    {
        return parent::offsetGet($key);
    }


    // It's not possible to make the $value argument type-safe, so we throw an exception instead
    public function offsetSet(mixed $key, mixed $value): void
    {
        if (!($value instanceof FolderResponse)) {
            throw new InvalidArgumentException(
                sprintf('%s: Only <FolderResponse> supported, got <%s>', __METHOD__, get_class($value))
            );
        }

        parent::offsetSet($key, $value);
    }


    // Custom, type-safe method for appending an item
    public function add(FolderResponse $value): void
    {
        parent::offsetSet(null, $value);
    }
}