<?php declare(strict_types = 1);

namespace h4kuna\Fio\Utils;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use h4kuna\Fio\Exception\InvalidArgumentException;
use h4kuna\Fio\Exception\ServiceUnavailableException;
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
			throw InvalidArgumentException::forDate($e);
		}
	}

	/**
	 * @throws ServiceUnavailableException
	 */
	public static function toDate(string $value): DateTimeImmutable
	{
		$date = DateTimeImmutable::createFromFormat('!Y-m-dO', $value);
		if ($date !== false) {
			return $date;
		}

		$date = DateTimeImmutable::createFromFormat('!Y-m-d', $value, new DateTimeZone('Europe/Prague'));
		if ($date === false) {
			throw ServiceUnavailableException::forInvalidDate($value);
		}

		return $date;
	}

}
