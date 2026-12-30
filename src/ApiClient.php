<?php declare(strict_types = 1);

namespace h4kuna\Fio;

use DateTimeInterface;
use h4kuna\Fio\Exception\InvalidStateException;
use h4kuna\Fio\Exception\LowAuthorizationException;
use h4kuna\Fio\Exception\QueueLimitException;
use h4kuna\Fio\Exception\ServiceUnavailableException;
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
	 * @throws InvalidStateException
	 * @throws LowAuthorizationException
	 * @throws QueueLimitException
	 * @throws ServiceUnavailableException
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
	 * @throws InvalidStateException
	 * @throws LowAuthorizationException
	 * @throws QueueLimitException
	 * @throws ServiceUnavailableException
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
	 * @throws InvalidStateException
	 * @throws LowAuthorizationException
	 * @throws QueueLimitException
	 * @throws ServiceUnavailableException
	 */
	public function last(
		#[SensitiveParameter]
		string $token,
	): TransactionList
	{
		return $this->transactions($token, 'last', '');
	}

	/**
	 * @throws InvalidStateException
	 * @throws LowAuthorizationException
	 * @throws QueueLimitException
	 * @throws ServiceUnavailableException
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
	 * @throws InvalidStateException
	 * @throws LowAuthorizationException
	 * @throws QueueLimitException
	 * @throws ServiceUnavailableException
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
	 * @throws InvalidStateException
	 * @throws QueueLimitException
	 * @throws ServiceUnavailableException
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
	 * @throws InvalidStateException
	 * @throws LowAuthorizationException
	 * @throws QueueLimitException
	 * @throws ServiceUnavailableException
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
