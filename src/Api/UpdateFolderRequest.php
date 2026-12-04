<?php

namespace DerSpiegel\WoodWingAssetsClient\Api;

use DerSpiegel\WoodWingAssetsClient\AssetId;
use DerSpiegel\WoodWingAssetsClient\AssetsClient;
use DerSpiegel\WoodWingAssetsClient\Request;


/**
 * Update folder metadata
 *
 * From the new Assets API (PUT /api/folder/{id})
 */
class UpdateFolderRequest extends Request
{
    public function __construct(
        AssetsClient $assetsClient,
        readonly AssetId $id,
        readonly string $path = '',
        /** @var array<string, mixed> */
        readonly array $metadata = []
    ) {
        parent::__construct($assetsClient);
    }


    public function __invoke(): FolderResponse
    {
        $this->validate();

        $response = $this->assetsClient->apiRequest(
            'PUT',
            sprintf('folder/%s', $this->id->id),
            ['metadata' => (object)$this->metadata]
        );

        $this->logger->info(
            sprintf('Updated metadata for folder <%s> (%s)', $this->path, $this->id->id),
            [
                'method' => __METHOD__,
                'folderPath' => $this->path,
                'folderId' => $this->id
            ]
        );

        return FolderResponse::createFromJson($response);
    }
}
