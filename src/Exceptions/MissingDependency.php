<?php declare(strict_types = 1);

namespace h4kuna\Fio\Exceptions;

use GuzzleHttp\Client;
use RuntimeException;
use function class_exists;

final class MissingDependency extends RuntimeException
{

	private function __construct(string $message)
	{
		parent::__construct($message);
	}

	/**
	 * @throws self
	 */
	public static function checkGuzzlehttp(): void
	{
		if (class_exists(Client::class) === false) {
			throw self::forClass(Client::class, 'guzzlehttp/guzzle');
		}
	}

	private static function forClass(
		string $class,
		string $package,
	): self
	{
		return new self("Missing class \"$class\", you can install by: composer require $package");
	}

}
