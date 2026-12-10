<?php

namespace DerSpiegel\WoodWingAssetsClient\Api;

use DerSpiegel\WoodWingAssetsClient\TypedCollection;


/**
 * @extends TypedCollection<FolderResponse>
 */
final readonly class FolderResponseCollection extends TypedCollection
{
    public function __construct(FolderResponse ...$items)
    {
        parent::__construct(...$items);
    }
}
