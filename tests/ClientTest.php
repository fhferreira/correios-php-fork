<?php

namespace FlyingLuscas\Correios;

use FlyingLuscas\Correios\Contracts\FreightInterface;
use FlyingLuscas\Correios\Contracts\ZipCodeInterface;
use FlyingLuscas\Correios\Services\Freight;
use FlyingLuscas\Correios\Services\ZipCode;

class ClientTest extends TestCase
{
    public function testFreightService()
    {
        $this->assertInstanceOf(FreightInterface::class, (new Client())->freight());
    }

    public function testZipCodeService()
    {
        $this->assertInstanceOf(ZipCodeInterface::class, (new Client())->zipcode());
    }

    public function testExplicitNullsUseTheDefaults()
    {
        $client = new Client(null, null, null);

        $this->assertInstanceOf(Freight::class, $client->freight());
        $this->assertInstanceOf(ZipCode::class, $client->zipcode());
    }

    public function testGivenServicesAreUsed()
    {
        $freight = new Freight($this->http());
        $zipcode = new ZipCode($this->http());

        $client = new Client($this->http(), $freight, $zipcode);

        $this->assertSame($freight, $client->freight());
        $this->assertSame($zipcode, $client->zipcode());
    }

    public function testGivenHttpClientReachesTheServices()
    {
        $client = new Client($this->http([Responses::freight('4014', '55,60', '3')]));

        $client->freight()->origin('01001-000')->destination('87047-230')->services(Service::SEDEX)->calculate();

        $this->assertCount(1, $this->sent);
    }
}
