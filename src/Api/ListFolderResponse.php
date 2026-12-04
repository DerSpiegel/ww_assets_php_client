<?php

namespace DerSpiegel\WoodWingAssetsClient\Api;

use DerSpiegel\WoodWingAssetsClient\MapFromJson;
use DerSpiegel\WoodWingAssetsClient\Response;
use Psr\Http\Message\ResponseInterface;


class ListFolderResponse extends Response
{
    public function __construct(
        readonly ?ResponseInterface $httpResponse = null,
        readonly ?FolderResponseList $folders = null,
        #[MapFromJson] readonly int $total = 0,
    ) {
    }


    protected static function applyJsonMapping(array $json): array
    {
        $result = parent::applyJsonMapping($json);

        if (isset($result['total'])) {
            $result['total'] = max(0, $result['total']);
        }

        if (isset($json['folders']) && is_array($json['folders'])) {
            $result['folders'] = new FolderResponseList();

            foreach ($json['folders'] as $folderJson) {
                $result['folders']->addValue(FolderResponse::createFromJson($folderJson));
            }
        }

        return $result;
    }
}
