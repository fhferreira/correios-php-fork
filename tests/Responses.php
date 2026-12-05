<?php

namespace FlyingLuscas\Correios;

use GuzzleHttp\Psr7\Response;

/**
 * Respostas no formato dos webservices dos Correios, para os testes.
 */
final class Responses
{
    public static function freight($code, $price, $deadline, array $extra = [])
    {
        $fields = array_merge([
            'Codigo' => $code,
            'Valor' => $price,
            'PrazoEntrega' => $deadline,
            'ValorMaoPropria' => '0,00',
            'ValorAvisoRecebimento' => '0,00',
            'ValorValorDeclarado' => '0,00',
            'EntregaDomiciliar' => 'S',
            'EntregaSabado' => 'S',
            'Erro' => '0',
            'MsgErro' => '',
            'ValorSemAdicionais' => $price,
            'obsFim' => '',
        ], $extra);

        $xml = '';
        foreach ($fields as $name => $value) {
            $xml .= $value === '' ? "<$name />" : "<$name>$value</$name>";
        }

        return new Response(200, [], '<?xml version="1.0" encoding="utf-8"?>
        <cResultado xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns="http://tempuri.org/">
          <Servicos><cServico>'.$xml.'</cServico></Servicos>
        </cResultado>');
    }

    public static function zipCode()
    {
        return new Response(200, [], '<soap:Envelope xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
          <soap:Body>
            <ns2:consultaCEPResponse xmlns:ns2="http://cliente.bean.master.sigep.bsb.correios.com.br/">
              <return>
                <bairro>Sé</bairro>
                <cep>01001000</cep>
                <cidade>São Paulo</cidade>
                <complemento2>- lado ímpar</complemento2>
                <end>Praça da Sé</end>
                <uf>SP</uf>
              </return>
            </ns2:consultaCEPResponse>
          </soap:Body>
        </soap:Envelope>');
    }

    public static function zipCodeNotFound()
    {
        return new Response(500, [], '<soap:Envelope xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
          <soap:Body>
            <soap:Fault>
              <faultcode>soap:Server</faultcode>
              <faultstring>CEP INVÁLIDO</faultstring>
              <detail><ns2:SigepClienteException xmlns:ns2="http://cliente.bean.master.sigep.bsb.correios.com.br/">CEP INVÁLIDO</ns2:SigepClienteException></detail>
            </soap:Fault>
          </soap:Body>
        </soap:Envelope>');
    }
}
