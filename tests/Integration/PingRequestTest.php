<?php

namespace DerSpiegel\WoodWingAssetsClientTests\Integration;

use DerSpiegel\WoodWingAssetsClient\Service\PingRequest;
use DerSpiegel\WoodWingAssetsClientTests\Fixtures\IntegrationFixture;


final class PingRequestTest extends IntegrationFixture
{
    public function test(): void
    {
        $response = new PingRequest($this->assetsClient, uid: uniqid('', true))();

        $this->assertNotNull($response->httpResponse);
        $this->assertEquals(200, $response->httpResponse->getStatusCode());
        $this->assertEquals(true, $this->assetsClient->health->serviceIsAvailable());
    }
}