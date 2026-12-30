<?php declare(strict_types = 1);

namespace h4kuna\Fio\Read;

use DateTimeImmutable;
use h4kuna\Fio\Exception\ServiceUnavailableException;
use h4kuna\Fio\Utils\Fio;
use stdClass;
use function is_float;
use function is_int;
use function is_string;

final readonly class Info
{

	private function __construct(
		public string $accountId,
		public string $bankId,
		public string $currency,
		public string $iban,
		public string $bic,
		public ?float $openingBalance,
		public ?float $closingBalance,
		public ?DateTimeImmutable $dateStart,
		public ?DateTimeImmutable $dateEnd,
		public ?int $yearList,
		public ?int $idList,
		public ?int $idFrom,
		public ?int $idTo,
		public ?int $idLastDownload,
	)
	{
	}

	/**
	 * @throws ServiceUnavailableException
	 */
	public static function fromResponse(stdClass $info): self
	{
		return new self(
			self::string($info, 'accountId'),
			self::string($info, 'bankId'),
			self::string($info, 'currency'),
			self::string($info, 'iban'),
			self::string($info, 'bic'),
			self::float($info, 'openingBalance'),
			self::float($info, 'closingBalance'),
			self::date($info, 'dateStart'),
			self::date($info, 'dateEnd'),
			self::int($info, 'yearList'),
			self::int($info, 'idList'),
			self::int($info, 'idFrom'),
			self::int($info, 'idTo'),
			self::int($info, 'idLastDownload'),
		);
	}

	/**
	 * @throws ServiceUnavailableException
	 */
	private static function string(
		stdClass $info,
		string $name,
	): string
	{
		$value = $info->$name ?? null;
		if (is_string($value) === false) {
			throw ServiceUnavailableException::forInvalidValue($name);
		}

		return $value;
	}

	/**
	 * @throws ServiceUnavailableException
	 */
	private static function float(
		stdClass $info,
		string $name,
	): ?float
	{
		$value = $info->$name ?? null;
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
	private static function int(
		stdClass $info,
		string $name,
	): ?int
	{
		$value = $info->$name ?? null;
		if ($value === null || is_int($value)) {
			return $value;
		}

		throw ServiceUnavailableException::forInvalidValue($name);
	}

	/**
	 * @throws ServiceUnavailableException
	 */
	private static function date(
		stdClass $info,
		string $name,
	): ?DateTimeImmutable
	{
		$value = $info->$name ?? null;
		if ($value === null) {
			return null;
		}

		if (is_string($value) === false) {
			throw ServiceUnavailableException::forInvalidValue($name);
		}

		return Fio::toDate($value);
	}

}
