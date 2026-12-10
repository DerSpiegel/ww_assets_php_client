<?php

namespace DerSpiegel\WoodWingAssetsClient\Service;

use BadFunctionCallException;
use DerSpiegel\WoodWingAssetsClient\AssetId;
use DerSpiegel\WoodWingAssetsClient\AssetsClient;
use DerSpiegel\WoodWingAssetsClient\Request;

/**
 * Remove Assets or Collections
 *
 * @see https://helpcenter.woodwing.com/hc/en-us/articles/360041851352-Assets-Server-REST-API-remove
 */
class RemoveRequest extends Request
{
    public function __construct(
        AssetsClient $assetsClient,
        readonly ?string $q = null,
        /** @var array<AssetId|string> */
        readonly ?array $ids = null,
        readonly ?string $folderPath = null,
        readonly bool $async = false
    ) {
        parent::__construct($assetsClient);
    }


    public function validate(): void
    {
        if ($this->q !== null) {
            if (($this->ids !== null) || ($this->folderPath !== null)) {
                throw new BadFunctionCallException(
                    sprintf("%s: Exactly one of q / ids / folderPath must be given", __METHOD__)
                );
            }

            if (trim($this->q) === '') {
                throw new BadFunctionCallException(
                    sprintf("%s: q must not be empty", __METHOD__)
                );
            }
        } elseif ($this->folderPath !== null) {
            if (($this->ids !== null)) {
                throw new BadFunctionCallException(
                    sprintf("%s: Exactly one of q / ids / folderPath must be given", __METHOD__)
                );
            }

            if (trim($this->folderPath) === '') {
                throw new BadFunctionCallException(
                    sprintf("%s: folderPath must not be empty", __METHOD__)
                );
            }
        } elseif ($this->ids !== null) {
            if (count($this->ids) === 0) {
                throw new BadFunctionCallException(
                    sprintf("%s: ids must not be empty", __METHOD__)
                );
            }
        } else {
            throw new BadFunctionCallException(
                sprintf("%s: Exactly one of q / ids / folderPath must be given", __METHOD__)
            );
        }
    }


    public function __invoke(): ProcessResponse
    {
        // Filtering removes "falsy" values
        $params = array_filter(
            [
                'q' => $this->q ?? false,
                'ids' => is_array($this->ids) ? implode(',', $this->ids) : false,
                'folderPath' => $this->folderPath ?? false,
                'async' => $this->async ? 'true' : 'false',
            ]
        );

        $httpResponse = $this->assetsClient->serviceRequest(
            'POST',
            'remove',
            $params
        );

        $this->logger->info(
            'Assets/Folders removed',
            array_merge(
                [
                    'method' => __METHOD__,
                    'response' => $httpResponse
                ],
                $params
            )
        );

        return ProcessResponse::createFromHttpResponse($httpResponse);
    }
}
