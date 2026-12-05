<?php

namespace FlyingLuscas\Correios\Services;

use FlyingLuscas\Correios\Responses;
use FlyingLuscas\Correios\Service;
use FlyingLuscas\Correios\TestCase;
use FlyingLuscas\Correios\WebService;

class CalculateFreightTest extends TestCase
{
    public function testInvalidServiceError()
    {
        $freight = new Freight($this->http([Responses::freight('99999', '0,00', '0', [
            'EntregaDomiciliar' => '',
            'EntregaSabado' => '',
            'Erro' => '-888',
            'MsgErro' => 'Para este serviço só está disponível o cálculo do PRAZO.',
        ])]));

        $result = $freight->origin('01001-000')->destination('87047-230')->services('99999')
            ->item(16, 16, 16, .3, 1)->calculate();

        $this->assertSame([[
            'name' => null,
            'code' => '99999',
            'price' => 0.0,
            'deadline' => 0,
            'error' => [
                'code' => '-888',
                'message' => 'Para este serviço só está disponível o cálculo do PRAZO.',
            ],
            'delivery_in_house' => false,
            'delivery_saturday' => false,
            'delivery_alert_price' => 0.0,
            'own_hands_price' => 0.0,
            'declared_amount_price' => 0.0,
        ]], $result);
    }

    public function testWithSingleService()
    {
        $freight = new Freight($this->http([Responses::freight('4014', '55,60', '3', [
            'ValorMaoPropria' => '7,00',
            'ValorAvisoRecebimento' => '5,50',
            'ValorValorDeclarado' => '2,10',
            'EntregaSabado' => 'N',
        ])]));

        $result = $freight->origin('01001-000')->destination('87047-230')->services(Service::SEDEX)
            ->declaredValue(30)->useOwnHand(true)->useDeliveryAlert(true)
            ->item(16, 16, 16, .3, 1)->calculate();

        $this->assertSame([[
            'name' => 'Sedex',
            'code' => Service::SEDEX,
            'price' => 55.6,
            'deadline' => 3,
            'error' => [],
            'delivery_in_house' => true,
            'delivery_saturday' => false,
            'delivery_alert_price' => 5.5,
            'own_hands_price' => 7.0,
            'declared_amount_price' => 2.1,
        ]], $result);

        $this->assertCount(1, $this->sent);
        $request = $this->sent[0]['request'];
        parse_str($request->getUri()->getQuery(), $query);
        $this->assertSame('GET', $request->getMethod());
        $this->assertStringStartsWith(WebService::CALC_PRICE_DEADLINE, (string) $request->getUri());
        $this->assertSame('01001000', $query['sCepOrigem']);
        $this->assertSame('87047230', $query['sCepDestino']);
        $this->assertSame(Service::SEDEX, $query['nCdServico']);
        $this->assertSame('S', $query['sCdMaoPropria']);
        $this->assertSame('S', $query['sCdAvisoRecebimento']);
        $this->assertSame('30', $query['nVlValorDeclarado']);
    }

    public function testWithMultipleServices()
    {
        $freight = new Freight($this->http([
            Responses::freight('4014', '55,60', '3'),
            Responses::freight('4510', '25,10', '7'),
        ]));

        $result = $freight->origin('01001-000')->destination('87047-230')
            ->services(Service::SEDEX, Service::PAC, Service::SEDEX)
            ->item(16, 16, 16, .3, 1)->calculate();

        $this->assertSame(['Sedex', 'PAC'], array_column($result, 'name'));
        $this->assertSame([Service::SEDEX, Service::PAC], array_column($result, 'code'));
        $this->assertSame([55.6, 25.1], array_column($result, 'price'));
        $this->assertSame([3, 7], array_column($result, 'deadline'));
        $this->assertCount(2, $this->sent, 'repeated services are requested once');
    }
}
