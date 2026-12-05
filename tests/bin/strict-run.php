<?php

/*
 * Runs the SDK in a fresh PHP with every deprecation, notice and warning turned into an exception
 * *before* the autoloader is loaded, so a compile-time deprecation (an implicit nullable parameter,
 * a signature that does not match its parent) fails just like a runtime one. Prints "OK <n>" on
 * success; anything else on stdout or stderr is a failure. Used by NoDeprecationTest.
 */

error_reporting(-1);
ini_set('display_errors', 'stderr');

set_error_handler(function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

$root = dirname(__DIR__, 2);
require $root.'/vendor/autoload.php';

use FlyingLuscas\Correios\Client;
use FlyingLuscas\Correios\PackageType;
use FlyingLuscas\Correios\Responses;
use FlyingLuscas\Correios\Service;
use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;

// 1. Every class, interface and trait of src/, each with its parents and interfaces.
$loaded = 0;
$src = $root.'/src';
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($src, FilesystemIterator::SKIP_DOTS));
foreach ($files as $file) {
    if (substr($file, -4) !== '.php') {
        continue;
    }
    $class = 'FlyingLuscas\\Correios\\'.str_replace('/', '\\', substr($file, strlen($src) + 1, -4));
    if (! class_exists($class) && ! interface_exists($class) && ! trait_exists($class)) {
        throw new RuntimeException("$class not found");
    }
    $loaded++;
}

// 2. The calls an app makes: freight with every option, then the zip code lookup (found and not found).
$mock = new MockHandler([
    Responses::freight('4014', '55,60', '3'),
    Responses::freight('4510', '25,10', '7'),
    Responses::zipCode(),
    Responses::zipCodeNotFound(),
]);
$client = new Client(new HttpClient(['handler' => HandlerStack::create($mock)]));

$quotes = $client->freight()
    ->origin('01001-000')
    ->destination('87047-230')
    ->services(Service::SEDEX, Service::PAC)
    ->credentials('08082650', 'n5f9t8')
    ->package(PackageType::BOX)
    ->declaredValue(30)
    ->useOwnHand(true)
    ->useDeliveryAlert(true)
    ->item(16, 2, 11, 0.3, 2)
    ->calculate();
$address = $client->zipcode()->find('01001-000');
$missing = $client->zipcode()->find('99999-999');

// 3. The defaults: no arguments, explicit nulls, a null zip code.
(new Client(null, null, null))->freight()->origin(null)->destination(null)->payload(Service::PAC);

if (count($quotes) !== 2 || $address['zipcode'] !== '01001-000' || $missing !== ['error' => 'CEP não encontrado']) {
    throw new RuntimeException('unexpected result: '.json_encode([$quotes, $address, $missing]));
}

echo "OK $loaded";
