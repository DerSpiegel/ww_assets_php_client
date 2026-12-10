<?php

namespace DerSpiegel\WoodWingAssetsClient\Service;

use DerSpiegel\WoodWingAssetsClient\TypedCollection;


/**
 * @extends TypedCollection<AssetResponse>
 */
final readonly class AssetResponseCollection extends TypedCollection
{
    public function __construct(AssetResponse ...$items)
    {
        parent::__construct(...$items);
    }
}
