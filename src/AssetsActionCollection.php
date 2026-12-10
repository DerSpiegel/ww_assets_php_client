<?php

namespace DerSpiegel\WoodWingAssetsClient;


/**
 * @extends TypedCollection<AssetsAction>
 */
final readonly class AssetsActionCollection extends TypedCollection
{
    public function __construct(AssetsAction ...$items)
    {
        parent::__construct(...$items);
    }
}
