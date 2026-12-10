<?php

namespace DerSpiegel\WoodWingAssetsClient\Service;

use DerSpiegel\WoodWingAssetsClient\TypedCollection;


/**
 * @extends TypedCollection<VersionResponse>
 */
final readonly class VersionResponseCollection extends TypedCollection
{
    public function __construct(VersionResponse ...$items)
    {
        parent::__construct(...$items);
    }


    /**
     * @return array<array-key, int> Collection keys, indexed and sorted by version number
     */
    public function keysByVersionNumber(): array
    {
        $result = [];

        foreach ($this as $key => $value) {
            if ($value->versionNumber === null) {
                continue;
            }

            $result[$value->versionNumber] = $key;
        }

        ksort($result, SORT_NUMERIC);

        return $result;
    }


    public function getFirstVersion(): ?VersionResponse
    {
        $keysByVersionNumber = $this->keysByVersionNumber();

        if (count($keysByVersionNumber) === 0) {
            return null;
        }

        return $this[array_first($keysByVersionNumber)];
    }


    public function getLatestVersion(): ?VersionResponse
    {
        $keysByVersionNumber = $this->keysByVersionNumber();

        if (count($keysByVersionNumber) === 0) {
            return null;
        }

        return $this[array_last($keysByVersionNumber)];
    }
}
