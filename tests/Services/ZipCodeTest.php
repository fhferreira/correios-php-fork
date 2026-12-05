<?php

namespace FlyingLuscas\Correios\Services;

use FlyingLuscas\Correios\Responses;
use FlyingLuscas\Correios\TestCase;
use FlyingLuscas\Correios\WebService;

class ZipCodeTest extends TestCase
{
    public function testFindAddressByZipCode()
    {
        $zipcode = new ZipCode($this->http([Responses::zipCode()]));

        $this->assertSame([
            'zipcode' => '01001-000',
            'street' => 'Praça da Sé',
            'complement' => ['- lado ímpar'],
            'district' => 'Sé',
            'city' => 'São Paulo',
            'uf' => 'SP',
        ], $zipcode->find('01001-000'));

        $request = $this->sent[0]['request'];
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame(WebService::SIGEP, (string) $request->getUri());
        $this->assertStringContainsString('<cep>01001000</cep>', (string) $request->getBody());
    }

    public function testNotFoundZipCode()
    {
        $zipcode = new ZipCode($this->http([Responses::zipCodeNotFound()]));

        $this->assertSame(['error' => 'CEP não encontrado'], $zipcode->find('99999-999'));
    }

    public function testNullZipCodeSendsAnEmptyCep()
    {
        $zipcode = new ZipCode($this->http([Responses::zipCodeNotFound()]));

        $zipcode->find(null);

        $this->assertStringContainsString('<cep></cep>', (string) $this->sent[0]['request']->getBody());
    }
}
