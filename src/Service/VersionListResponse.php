<?php

namespace DerSpiegel\WoodWingAssetsClient\Service;

use DerSpiegel\WoodWingAssetsClient\MapFromJson;
use DerSpiegel\WoodWingAssetsClient\Response;
use Psr\Http\Message\ResponseInterface;


class VersionListResponse extends Response
{
    public function __construct(
        readonly ?ResponseInterface $httpResponse = null,
        readonly ?VersionResponseCollection $hits = null,
        #[MapFromJson] readonly int $totalHits = 0,
    ) {
    }


    /**
     * @param array<string, mixed> $json
     * @return array<string, mixed>
     */
    protected static function applyJsonMapping(array $json): array
    {
        $result = parent::applyJsonMapping($json);

        if (isset($result['totalHits'])) {
            $result['totalHits'] = max(0, $result['totalHits']);
        }

        if (isset($json['hits']) && is_array($json['hits'])) {
            $result['hits'] = new VersionResponseCollection(
                ...VersionResponse::createListFromJson(
                    array_map(
                        // Strange format: Older versions are wrapped in a "hit" object, the latest is not
                        fn(mixed $hitJson) => is_array($hitJson) ? ($hitJson['hit'] ?? $hitJson) : $hitJson,
                        $json['hits']
                    )
                )
            );
        }

        return $result;
    }
}
