<?php declare(strict_types = 1);

namespace h4kuna\Fio;

use DateTimeInterface;
use h4kuna\Fio\Exceptions\InvalidState;
use h4kuna\Fio\Exceptions\LowAuthorization;
use h4kuna\Fio\Exceptions\QueueLimit;
use h4kuna\Fio\Exceptions\ServiceUnavailable;
use h4kuna\Fio\Http\FioClient;
use h4kuna\Fio\Pay\Response;
use h4kuna\Fio\Pay\XMLResponse;
use h4kuna\Fio\Read\TransactionFactory;
use h4kuna\Fio\Read\TransactionList;
use h4kuna\Fio\Utils\Fio;
use SensitiveParameter;

/**
 * One method for each endpoint of the bank.
 *
 * @see https://www.fio.cz/docs/cz/API_Bankovnictvi.pdf
 */
final readonly class ApiClient
{

	public function __construct(
		private FioClient $client,
		private TransactionFactory $transactionFactory,
	)
	{
	}

	/**
	 * @throws InvalidState
	 * @throws LowAuthorization
	 * @throws QueueLimit
	 * @throws ServiceUnavailable
	 */
	public function periods(
		#[SensitiveParameter]
		string $token,
		int|string|DateTimeInterface $from,
		int|string|DateTimeInterface $to,
	): TransactionList
	{
		return $this->transactions($token, 'periods', Fio::date($from) . '/' . Fio::date($to) . '/');
	}

	/**
	 * @throws InvalidState
	 * @throws LowAuthorization
	 * @throws QueueLimit
	 * @throws ServiceUnavailable
	 */
	public function byId(
		#[SensitiveParameter]
		string $token,
		int $year,
		int $id,
	): TransactionList
	{
		return $this->transactions($token, 'by-id', "$year/$id/");
	}

	/**
	 * @throws InvalidState
	 * @throws LowAuthorization
	 * @throws QueueLimit
	 * @throws ServiceUnavailable
	 */
	public function last(
		#[SensitiveParameter]
		string $token,
	): TransactionList
	{
		return $this->transactions($token, 'last', '');
	}

	/**
	 * @throws InvalidState
	 * @throws LowAuthorization
	 * @throws QueueLimit
	 * @throws ServiceUnavailable
	 */
	public function setLastId(
		#[SensitiveParameter]
		string $token,
		int $moveId,
	): void
	{
		$this->client->get($token, "set-last-id/$token/$moveId/");
	}

	/**
	 * @throws InvalidState
	 * @throws LowAuthorization
	 * @throws QueueLimit
	 * @throws ServiceUnavailable
	 */
	public function setLastDate(
		#[SensitiveParameter]
		string $token,
		int|string|DateTimeInterface $date,
	): void
	{
		$this->client->get($token, "set-last-date/$token/" . Fio::date($date) . '/');
	}

	/**
	 * @param string $content filepath or content
	 *
	 * @throws InvalidState
	 * @throws QueueLimit
	 * @throws ServiceUnavailable
	 */
	public function import(
		#[SensitiveParameter]
		string $token,
		string $type,
		string $language,
		string $content,
	): Response
	{
		return new XMLResponse($this->client->post($token, 'import/', [
			'type' => $type,
			'token' => $token,
			'lng' => $language,
		], $content));
	}

	/**
	 * @throws InvalidState
	 * @throws LowAuthorization
	 * @throws QueueLimit
	 * @throws ServiceUnavailable
	 */
	private function transactions(
		#[SensitiveParameter]
		string $token,
		string $endpoint,
		string $parameters,
	): TransactionList
	{
		$content = $this->client->get($token, "$endpoint/$token/{$parameters}transactions.json");

		return TransactionList::fromJson($content, $this->transactionFactory);
	}

}
