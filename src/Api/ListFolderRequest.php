<?php

namespace DerSpiegel\WoodWingAssetsClient\Api;

use DerSpiegel\WoodWingAssetsClient\AssetId;
use DerSpiegel\WoodWingAssetsClient\AssetsClient;
use DerSpiegel\WoodWingAssetsClient\Request;


/**
 * List subfolders
 *
 * From the new Assets API (GET /api/folder/list)
 */
class ListFolderRequest extends Request
{
    const int FROM_DEFAULT = 0;
    const int SIZE_DEFAULT = 100;

    public function __construct(
        AssetsClient $assetsClient,
        readonly AssetId $id,
        readonly int $from = self::FROM_DEFAULT,
        readonly int $size = self::SIZE_DEFAULT,
        readonly string $metadataToReturn = 'none',
    ) {
        parent::__construct($assetsClient);
    }


    public function __invoke(): ListFolderResponse
    {
        $response = $this->assetsClient->apiRequest(
            'GET',
            'folder/list',
            [
                'id' => $this->id->id,
                'from' => $this->from,
                'size' => $this->size,
                'metadataToReturn' => $this->metadataToReturn,
            ]
        );

        $result = ListFolderResponse::createFromJson($response);

        $this->logger->debug(
            sprintf(
                'Folder <%s> listing returned %d of %d subfolders',
                $this->id,
                count($result->folders ?? []),
                $result->total,
            ),
            [
                'method' => __METHOD__,
                'id' => $this->id->id
            ]
        );

        return $result;
    }
}
