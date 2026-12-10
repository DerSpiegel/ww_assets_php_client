<?php

namespace DerSpiegel\WoodWingAssetsClient\Service;

use DerSpiegel\WoodWingAssetsClient\AssetId;
use DerSpiegel\WoodWingAssetsClient\AssetsClient;
use DerSpiegel\WoodWingAssetsClient\Request;


/**
 * List asset versions
 */
class VersionListRequest extends Request
{
    public function __construct(
        AssetsClient $assetsClient,
        readonly AssetId $assetId
    ) {
        parent::__construct($assetsClient);
    }


    public function __invoke(): VersionListResponse
    {
        $this->validate();

        $httpResponse = $this->assetsClient->serviceRequest(
            'POST',
            'version/list',
            $this->toArray()
        );

        return VersionListResponse::createFromHttpResponse($httpResponse);
    }


    /**
     * @return array<string, mixed>
     */
    protected function toArray(): array
    {
        return [
            'assetId' => $this->assetId->id
        ];
    }
}
