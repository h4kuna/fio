<?php declare(strict_types = 1);

namespace h4kuna\Fio\Utils;

use DateTimeImmutable;
use h4kuna\Fio\Exception\ServiceUnavailableException;
use stdClass;
use function is_float;
use function is_int;
use function is_string;

/**
 * Reads typed values from the decoded response of the bank.
 */
final class ResponseValue
{

	private function __construct()
	{
	}

	/**
	 * @throws ServiceUnavailableException
	 */
	public static function string(
		stdClass $source,
		string $name,
	): string
	{
		$value = $source->$name ?? null;
		if (is_string($value) === false) {
			throw ServiceUnavailableException::forInvalidValue($name);
		}

		return $value;
	}

	/**
	 * @throws ServiceUnavailableException
	 */
	public static function float(
		stdClass $source,
		string $name,
	): ?float
	{
		$value = $source->$name ?? null;
		if ($value === null || is_float($value)) {
			return $value;
		}

		if (is_int($value)) {
			return (float) $value;
		}

		throw ServiceUnavailableException::forInvalidValue($name);
	}

	/**
	 * @throws ServiceUnavailableException
	 */
	public static function int(
		stdClass $source,
		string $name,
	): ?int
	{
		$value = $source->$name ?? null;
		if ($value === null || is_int($value)) {
			return $value;
		}

		throw ServiceUnavailableException::forInvalidValue($name);
	}

	/**
	 * @throws ServiceUnavailableException
	 */
	public static function date(
		stdClass $source,
		string $name,
	): ?DateTimeImmutable
	{
		$value = $source->$name ?? null;
		if ($value === null) {
			return null;
		}

		if (is_string($value) === false) {
			throw ServiceUnavailableException::forInvalidValue($name);
		}

		return Fio::toDate($value);
	}

}
