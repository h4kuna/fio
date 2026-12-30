# Fio for Nette

The extension registers `h4kuna\Fio\Nette\FioFactory` to the DI container.

It is a part of `h4kuna/fio` since v4, it replaces the package [h4kuna/fio-nette](https://github.com/h4kuna/fio-nette). See [how to upgrade](#upgrade-from-h4kunafio-nette).

## Installation

```sh
composer require h4kuna/fio nette/di guzzlehttp/guzzle
```

Guzzle is the default HTTP client. If a service of the type `Psr\Http\Client\ClientInterface`, `Psr\Http\Message\RequestFactoryInterface` or `Psr\Http\Message\StreamFactoryInterface` is registered in the container, it is used instead.

## Configuration

```neon
extensions:
	fio: h4kuna\Fio\Nette\DI\FioExtension

fio:
	# mandatory
	account: 2600267402/2010
	token: 5asd64as5d46ad5a6

	# optional, the default is %tempDir%/h4kuna/fio
	tempDir: %tempDir%/fio
```

More accounts, the first one is the default:

```neon
fio:
	accounts:
		my-alias: # name to select the account
			account: 2600267402/2010
			token: 5asd64as5d46ad5a6
		next-alias:
			account: 123456789/3216
			token: 6a4sd54asadsasde564
```

## Usage

```php
use h4kuna\Fio\Nette\FioFactory;

/** @var FioFactory $fioFactory autowired from the DI container */
$fioPay = $fioFactory->createFioPay('next-alias');

// both are the same, because the first one is the default
$fioRead = $fioFactory->createFioRead();
$fioRead = $fioFactory->createFioRead('my-alias');
```

How to work with `FioRead` and `FioPay` is described in the [main documentation](../../README.md#reading).

## Upgrade from h4kuna/fio-nette

```sh
composer remove h4kuna/fio-nette
composer require h4kuna/fio:^4.0 nette/di
```

The namespace, the configuration and the service `fio.factory` are the same. Continue with the [changelog of v4](https://github.com/h4kuna/fio/blob/main/changelog.md).
