<?php

namespace DerSpiegel\WoodWingAssetsClient\Api;

use DerSpiegel\WoodWingAssetsClient\AssetId;
use DerSpiegel\WoodWingAssetsClient\AssetsClient;
use DerSpiegel\WoodWingAssetsClient\Request;


/**
 * Remove a folder
 *
 * From the new Assets API (DELETE /api/folder/{id})
 */
class RemoveFolderRequest extends Request
{
    public function __construct(
        AssetsClient $assetsClient,
        readonly AssetId $id,
        readonly string $path = ''
    ) {
        parent::__construct($assetsClient);
    }


    public function __invoke(): void
    {
        $this->validate();

        $response = $this->assetsClient->apiRequest(
            'DELETE',
            sprintf('folder/%s', $this->id->id)
        );

        $this->logger->info(
            'Folder removed',
            [
                'method' => __METHOD__,
                'id' => $this->id->id,
                'folderPath' => $this->path,
                'response' => $response
            ]
        );
    }
}