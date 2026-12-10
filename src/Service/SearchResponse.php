<?php

namespace DerSpiegel\WoodWingAssetsClient\Service;

use DerSpiegel\WoodWingAssetsClient\MapFromJson;
use DerSpiegel\WoodWingAssetsClient\Response;
use Psr\Http\Message\ResponseInterface;


/**
 * @see https://helpcenter.woodwing.com/hc/en-us/articles/360041851432-Assets-Server-REST-API-search
 */
class SearchResponse extends Response
{
    public function __construct(
        readonly ?ResponseInterface $httpResponse = null,
        readonly ?AssetResponseCollection $hits = null,
        /** @var array<string, mixed> */
        #[MapFromJson] readonly array $facets = [],
        #[MapFromJson] readonly int $firstResult = 0,
        #[MapFromJson] readonly int $maxResultHits = 0,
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
            $result['hits'] = new AssetResponseCollection(
                ...array_map(AssetResponse::createFromJson(...), array_values($json['hits']))
            );
        }

        return $result;
    }
}
