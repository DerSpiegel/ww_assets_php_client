<?php

namespace DerSpiegel\WoodWingAssetsClient\Service;

use DerSpiegel\WoodWingAssetsClient\AssetsClient;
use DerSpiegel\WoodWingAssetsClient\Request;


class CreateRequestBase extends Request
{
    public function __construct(
        AssetsClient $assetsClient,
        /** @var resource|null */
        readonly mixed $filedata = null,
        /** @var array<string, mixed> */
        readonly array $metadata = [],
        /** @var string[] */
        readonly array $metadataToReturn = ['all'],
        readonly bool $parseMetadataModification = false
    ) {
        parent::__construct($assetsClient);
    }


    /**
     * For some reason, Assets fails to empty the metadata field if the sent value is an empty array
     *
     * @param array<string, mixed> $metadata
     * @return array<string, mixed>
     */
    public static function cleanMetadata(array $metadata): array
    {
        foreach ($metadata as &$field) {
            if (is_array($field) && empty($field)) {
                $field = '';
            }
        }

        return $metadata;
    }
}
