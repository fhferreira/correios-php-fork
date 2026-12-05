<?php

namespace FlyingLuscas\Correios\Services;

use FlyingLuscas\Correios\PackageType;
use FlyingLuscas\Correios\Service;
use FlyingLuscas\Correios\TestCase;

class FreightTest extends TestCase
{
    /**
     * @var \FlyingLuscas\Correios\Services\Freight
     */
    protected $freight;

    protected function setUp(): void
    {
        parent::setUp();

        $this->freight = new Freight($this->http());
    }

    public function testSetOrigin()
    {
        $this->assertInstanceOf(Freight::class, $this->freight->origin('99999-999'));
        $this->assertPayloadHas('sCepOrigem', '99999999');
    }

    public function testSetDestination()
    {
        $this->assertInstanceOf(Freight::class, $this->freight->destination('99999-999'));
        $this->assertPayloadHas('sCepDestino', '99999999');
    }

    public function testZipCodesKeepOnlyDigits()
    {
        $this->freight->origin(' 01.001-000 ')->destination(87047230);

        $this->assertPayloadHas('sCepOrigem', '01001000')
            ->assertPayloadHas('sCepDestino', '87047230');
    }

    public function testNullZipCodesBecomeEmpty()
    {
        $this->freight->origin(null)->destination(null);

        $this->assertPayloadHas('sCepOrigem', '')
            ->assertPayloadHas('sCepDestino', '');
    }

    public function testSetServices()
    {
        $this->freight->services(Service::SEDEX);

        $this->assertPayloadHas('nCdServico', Service::SEDEX);
    }

    public function testDefaultPayload()
    {
        $this->assertSame([
            'nCdEmpresa' => '',
            'sDsSenha' => '',
            'nCdServico' => Service::SEDEX,
            'sCepOrigem' => '',
            'sCepDestino' => '',
            'nCdFormato' => PackageType::BOX,
            'nVlLargura' => 0,
            'nVlAltura' => 0,
            'nVlPeso' => 0,
            'nVlComprimento' => 0,
            'nVlDiametro' => 0,
            'sCdMaoPropria' => 'N',
            'nVlValorDeclarado' => 0,
            'sCdAvisoRecebimento' => 'N',
        ], $this->freight->payload(Service::SEDEX));
    }

    public function testPayloadWidth()
    {
        $this->freight->item(1, 10, 10, 10, 1)
            ->item(2.5, 10, 10, 10, 1)
            ->item(2, 10, 10, 10, 1);

        $this->assertPayloadHas('nVlLargura', 2.5);
    }

    public function testPayloadHeight()
    {
        $this->freight->item(10, 1, 10, 10, 1)
            ->item(10, 2.5, 10, 10, 1)
            ->item(10, 2, 10, 10, 1);

        $this->assertPayloadHas('nVlAltura', 5.5);
    }

    public function testPayloadLength()
    {
        $this->freight->item(10, 10, 1, 10, 1)
            ->item(10, 10, 2.5, 10, 1)
            ->item(10, 10, 2, 10, 1);

        $this->assertPayloadHas('nVlComprimento', 2.5);
    }

    public function testPayloadWeight()
    {
        $this->freight->item(10, 10, 10, 1, 1)
            ->item(10, 10, 10, 2.5, 1)
            ->item(10, 10, 10, 2, 1);

        $this->assertPayloadHas('nVlPeso', 5.5);
    }

    public function testPayloadWeightWithVolume()
    {
        $this->freight->item(50, 50, 50, 1, 1)
            ->item(50, 50, 50, 2.5, 1)
            ->item(50, 50, 50, 2, 1);

        $this->assertPayloadHas('nVlPeso', 62.5);
    }

    public function testQuantityMultipliesHeightAndWeight()
    {
        $this->freight->item(16, 2, 11, 0.5, 3);

        $this->assertPayloadHas('nVlAltura', 6)
            ->assertPayloadHas('nVlPeso', 1.5);
    }

    public function testSetCredentials()
    {
        $this->assertInstanceOf(Freight::class, $this->freight->credentials('08082650', 'n5f9t8'));
        $this->assertPayloadHas('nCdEmpresa', '08082650')
            ->assertPayloadHas('sDsSenha', 'n5f9t8');
    }

    /**
     * @dataProvider packageFormatProvider
     */
    public function testSetPackageFormat($format)
    {
        $this->assertInstanceOf(Freight::class, $this->freight->package($format));
        $this->assertPayloadHas('nCdFormato', $format);
    }

    public function testSetOwnHand()
    {
        $this->assertInstanceOf(Freight::class, $this->freight->useOwnHand(false));
        $this->assertPayloadHas('sCdMaoPropria', 'N');

        $this->freight->useOwnHand(true);
        $this->assertPayloadHas('sCdMaoPropria', 'S');
    }

    public function testSetDeliveryAlert()
    {
        $this->assertInstanceOf(Freight::class, $this->freight->useDeliveryAlert(false));
        $this->assertPayloadHas('sCdAvisoRecebimento', 'N');

        $this->freight->useDeliveryAlert(true);
        $this->assertPayloadHas('sCdAvisoRecebimento', 'S');
    }

    public function testSetDeclaredValue()
    {
        $this->assertInstanceOf(Freight::class, $this->freight->declaredValue('10.38'));
        $this->assertPayloadHas('nVlValorDeclarado', 10.38);
    }

    public function packageFormatProvider()
    {
        return [
            [PackageType::BOX],
            [PackageType::ROLL],
            [PackageType::ENVELOPE],
        ];
    }

    /**
     * @return $this
     */
    protected function assertPayloadHas($key, $value)
    {
        $payload = $this->freight->payload(Service::SEDEX);

        $this->assertArrayHasKey($key, $payload);
        $this->assertSame($value, $payload[$key], $key);

        return $this;
    }
}
