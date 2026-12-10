<?php

namespace DerSpiegel\WoodWingAssetsClient\Service;

use DerSpiegel\WoodWingAssetsClient\MapFromJson;
use DerSpiegel\WoodWingAssetsClient\Response;
use Psr\Http\Message\ResponseInterface;

/**
 * @see https://helpcenter.woodwing.com/hc/en-us/articles/360042268831-Assets-Server-REST-API-login
 */
class LoginResponse extends Response
{
    public function __construct(
        readonly ?ResponseInterface $httpResponse = null,
        #[MapFromJson] readonly bool $loginSuccess = false,
        #[MapFromJson] readonly string $loginFaultMessage = '',
        #[MapFromJson] readonly string $serverVersion = '',
        /** @var array<string, mixed> */
        #[MapFromJson] readonly array $userProfile = [],
        #[MapFromJson] readonly string $csrfToken = ''
    ) {
    }
}
