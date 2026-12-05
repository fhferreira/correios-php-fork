<?php

namespace FlyingLuscas\Correios;

use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use PHPUnit\Framework\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Requisições enviadas pelo cliente HTTP falso.
     *
     * @var array
     */
    protected $sent = [];

    protected function setUp(): void
    {
        parent::setUp();

        error_reporting(E_ALL);
        $this->sent = [];
    }

    /**
     * Cliente HTTP que responde com as respostas dadas, na ordem, e guarda as requisições.
     *
     * @param  \Psr\Http\Message\ResponseInterface[] $responses
     *
     * @return \GuzzleHttp\Client
     */
    protected function http(array $responses = [])
    {
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::history($this->sent));

        return new HttpClient(['handler' => $stack]);
    }
}
