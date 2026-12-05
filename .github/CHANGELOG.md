# Changelog

Todas as mudanças importantes em `correios-php` serão documentadas neste arquivo.

Atualizações devem seguir os princípios de [Keep a CHANGELOG](http://keepachangelog.com/).

## v1.1.0 (fhferreira/correios-php-fork) - não lançada

As versões deste fork (`v1.0`, `v1.0.1`, `v1.1.0`) seguem a numeração própria do pacote `fhferreira/correios-php-fork`. As seções abaixo desta são do projeto original `flyingluscas/correios-php`.

### Fixed
- Nenhum aviso de `E_DEPRECATED` no PHP 8.1 a 8.4:
  - `Client::__construct()`: os três parâmetros opcionais agora são nullable explícitos (`?ClientInterface $http = null`, `?FreightInterface`, `?ZipCodeInterface`). Antes o PHP 8.4 avisava "Implicitly marking parameter as nullable" ao carregar a classe.
  - `Client::$http` agora é uma propriedade declarada. Antes o construtor criava uma propriedade dinâmica, o que o PHP 8.2+ avisa.
  - `Freight::origin()`, `Freight::destination()` e `ZipCode` passavam `null` como substituição para `preg_replace()`/`str_replace()` (aviso no PHP 8.1+). Agora passam `''`, que é o mesmo resultado. Um CEP `null` continua virando `''`.

### Changed
- PHP mínimo: 7.1 (antes `~5.6|~7.0`), por causa da sintaxe `?Tipo`. Quem está no PHP 5.6 ou 7.0 continua recebendo a `v1.0.1` do Composer.
- Nenhuma mudança de comportamento ou de API pública.

### Dev
- PHPUnit 9.6 e PHP_CodeSniffer 3.7; testes do projeto original trazidos para o fork e adaptados (HTTP falso com o `MockHandler` do Guzzle, sem rede), mais os campos que o fork adicionou (`useDeliveryAlert()`, `delivery_*`, `*_price`).
- `NoDeprecationTest`: roda o SDK num PHP novo em que qualquer deprecated, notice ou warning vira exceção antes do autoloader; falha na `v1.0.1`.
- GitHub Actions (`.github/workflows/tests.yml`): PHPUnit no PHP 7.3 a 8.4 (e Guzzle 6.5 no 7.4), `php -l` no 7.1 e 7.2, PSR-2. O CircleCI (`.circleci/config.yml`, PHP 5.6 a 7.4, sem execuções neste repositório) foi removido.

## v2.4.0 - 2020-11-01

### Changed
- Atualização do `guzzlehttp/guzzle` para a versão `7.2`.

## v2.3.4 - 2019-10-13

### Changed
- Códigos dos serviços deixou de ter `0` na frente com a nova interface do Correios.
- Mensagem de erro quando um código de serviço inválido é informado.

### Fixed
- Cálculo para múltiplos serviços (Sedex, PAC...) que deixou de funcionar com a nova interface do Correios.

## v2.3.3 - 2018-12-26

### Fixed
- Corrigido o [erro disparado](https://github.com/flyingluscas/correios-php/issues/17) quando o campo "complemento" não está presente nas buscas de endereços por CEP.

## v2.3.2 - 2017-12-28

### Added
- Novos códigos de contrato do Correios - **[@lucascolette](https://github.com/lucascolette)**

## v2.2.2 - 2017-05-05

### Fixed
- **Sedex** e **PAC** atualizados de acordo com a atualização dos Correios no dia 05/05/2017 - **[@julianobailao](https://github.com/julianobailao)**
- Visibilidade do método **fetchZipCodeAddress** alterado para **protected** - **[@flyingluscas](https://github.com/flyingluscas)**

## v2.2.1 - 2017-04-26

### Fixed
- Implementado os métodos restantes na interface de frete.

## v2.2.0 - 2017-04-16

### Added
- Método `credentials` para informar código administrativo e senha dos Correios ao calcular frete.
- Método `package` para informar o tipo de embalagem (pacote, caixa, envelope e etc) ao calcular frete.
- Método `useOwnHand` para informar se deve ou não se usado o serviço adicional mão própria ao calcular frete.
- Método `declaredValue` para informar se deve ou não ser usado o serviço valor declarado ao calcular frete.

## v2.1.0 - 2017-04-09

### Added
- Busca de endereços via CEP

## v2.0.0 - 2017-04-05

### Changed
- Nova API implementada, tornando o uso do package mais simples e fluído.

## v1.1.1 - 2016-11-23

### Changed
- Estrutura do array de resposta quando calculando o frete foi alterada.

## v0.1.1 - 2016-11-21

### Fixed
- Laravel Collection removida resolvendo problemas de compatibilidade.

## v0.1.0 - 2016-11-15

### Added
- Cálculo de frete
