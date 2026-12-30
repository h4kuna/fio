<?php declare(strict_types = 1);

namespace h4kuna\Fio\Read;

use DateTimeImmutable;
use h4kuna\Fio\Exception\ServiceUnavailableException;
use h4kuna\Fio\Utils\ResponseValue;
use stdClass;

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
			ResponseValue::string($info, 'accountId'),
			ResponseValue::string($info, 'bankId'),
			ResponseValue::string($info, 'currency'),
			ResponseValue::string($info, 'iban'),
			ResponseValue::string($info, 'bic'),
			ResponseValue::float($info, 'openingBalance'),
			ResponseValue::float($info, 'closingBalance'),
			ResponseValue::date($info, 'dateStart'),
			ResponseValue::date($info, 'dateEnd'),
			ResponseValue::int($info, 'yearList'),
			ResponseValue::int($info, 'idList'),
			ResponseValue::int($info, 'idFrom'),
			ResponseValue::int($info, 'idTo'),
			ResponseValue::int($info, 'idLastDownload'),
		);
	}

}
