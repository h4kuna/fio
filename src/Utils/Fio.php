<?php declare(strict_types = 1);

namespace h4kuna\Fio\Utils;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use h4kuna\Fio\Exceptions\InvalidArgument;
use h4kuna\Fio\Exceptions\ServiceUnavailable;
use Nette\Utils\DateTime;
use Throwable;

/**
 * @see doc https://www.fio.cz/docs/cz/API_Bankovnictvi.pdf
 * @support 1.8
 */
final class Fio
{

	public const string REST_URL = 'https://fioapi.fio.cz/v1/rest/';


	private function __construct()
	{
	}

	public static function date(
		int|string|DateTimeInterface $date,
		string $format = 'Y-m-d',
	): string
	{
		try {
			return DateTime::from($date)->format($format);
		} catch (Throwable $e) {
			throw InvalidArgument::forDate($e);
		}
	}

	/**
	 * @throws ServiceUnavailable
	 */
	public static function toDate(string $value): DateTimeImmutable
	{
		$date = DateTimeImmutable::createFromFormat('!Y-m-dO', $value);
		if ($date !== false) {
			return $date;
		}

		$date = DateTimeImmutable::createFromFormat('!Y-m-d', $value, new DateTimeZone('Europe/Prague'));
		if ($date === false) {
			throw ServiceUnavailable::forInvalidDate($value);
		}

		return $date;
	}

}
