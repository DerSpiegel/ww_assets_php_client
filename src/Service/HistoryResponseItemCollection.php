<?php

namespace DerSpiegel\WoodWingAssetsClient\Service;

use DerSpiegel\WoodWingAssetsClient\TypedCollection;


/**
 * @extends TypedCollection<HistoryResponseItem>
 */
final readonly class HistoryResponseItemCollection extends TypedCollection
{
    public function __construct(HistoryResponseItem ...$items)
    {
        parent::__construct(...$items);
    }
}
