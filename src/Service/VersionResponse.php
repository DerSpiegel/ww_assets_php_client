<?php

namespace DerSpiegel\WoodWingAssetsClient\Service;

use DerSpiegel\WoodWingAssetsClient\AssetId;
use DerSpiegel\WoodWingAssetsClient\AssetsUtils;
use DerSpiegel\WoodWingAssetsClient\MapFromJson;
use DerSpiegel\WoodWingAssetsClient\Response;
use Uri\Rfc3986\Uri;


class VersionResponse extends Response
{
    public function __construct(
        readonly ?AssetId $assetId = null,
        readonly ?int $versionNumber = null,
        #[MapFromJson] readonly string $permissionMask = '',
        /** @var array<string, mixed> */
        #[MapFromJson] readonly array $metadata = [],
        readonly ?Uri $originalUrl = null,
        readonly ?Uri $previewUrl = null,
        readonly ?Uri $thumbnailUrl = null,
    ) {
    }


    /**
     * @param array<string, mixed> $json
     * @return array<string, mixed>
     */
    protected static function applyJsonMapping(array $json): array
    {
        $result = parent::applyJsonMapping($json);

        $metadata = AssetsUtils::toJsonObject($json['metadata'] ?? null);

        if (isset($metadata['id']) && is_string($metadata['id'])) {
            $result['assetId'] = new AssetId($metadata['id']);
        }

        if (isset($metadata['versionNumber']) && is_numeric($metadata['versionNumber'])) {
            $result['versionNumber'] = intval($metadata['versionNumber']);
        }

        foreach (['originalUrl', 'previewUrl', 'thumbnailUrl'] as $key) {
            if (isset($json[$key]) && is_string($json[$key]) && $json[$key] !== '') {
                $result[$key] = new Uri($json[$key]);
            }
        }

        return $result;
    }
}
