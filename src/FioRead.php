<?php declare(strict_types = 1);

namespace h4kuna\Fio;

use DateTimeInterface;
use h4kuna\Fio\Account\FioAccount;
use h4kuna\Fio\Exception\InvalidStateException;
use h4kuna\Fio\Exception\LowAuthorizationException;
use h4kuna\Fio\Exception\QueueLimitException;
use h4kuna\Fio\Exception\ServiceUnavailableException;
use h4kuna\Fio\Read\TransactionList;
use function date;

/**
 * Read from information Fio account
 */
class FioRead
{

	public function __construct(
		private ApiClient $apiClient,
		private FioAccount $account,
	)
	{
	}

	/**
	 * Movements in date range.
	 *
	 * @throws InvalidStateException
	 * @throws LowAuthorizationException
	 * @throws QueueLimitException
	 * @throws ServiceUnavailableException
	 */
	public function movements(
		int|string|DateTimeInterface $from = '-1 week',
		int|string|DateTimeInterface $to = 'now',
	): TransactionList
	{
		return $this->apiClient->periods($this->account->getToken(), $from, $to);
	}

	/**
	 * Movements of the account statement.
	 *
	 * @param int $moveId number of the statement
	 * @param int $year format YYYY, 0 is current
	 *
	 * @throws InvalidStateException
	 * @throws LowAuthorizationException
	 * @throws QueueLimitException
	 * @throws ServiceUnavailableException
	 */
	public function movementId(
		int $moveId,
		int $year = 0,
	): TransactionList
	{
		if ($year === 0) {
			$year = (int) date('Y');
		}

		return $this->apiClient->byId($this->account->getToken(), $year, $moveId);
	}

	/**
	 * Last movements from last breakpoint.
	 *
	 * @throws InvalidStateException
	 * @throws LowAuthorizationException
	 * @throws QueueLimitException
	 * @throws ServiceUnavailableException
	 */
	public function lastDownload(): TransactionList
	{
		return $this->apiClient->last($this->account->getToken());
	}

	/**
	 * Set break point to id.
	 *
	 * @throws InvalidStateException
	 * @throws LowAuthorizationException
	 * @throws QueueLimitException
	 * @throws ServiceUnavailableException
	 */
	public function setLastId(int $moveId): void
	{
		$this->apiClient->setLastId($this->account->getToken(), $moveId);
	}

	/**
	 * Set breakpoint to date.
	 *
	 * @throws InvalidStateException
	 * @throws LowAuthorizationException
	 * @throws QueueLimitException
	 * @throws ServiceUnavailableException
	 */
	public function setLastDate(int|string|DateTimeInterface $date): void
	{
		$this->apiClient->setLastDate($this->account->getToken(), $date);
	}

	public function getAccount(): FioAccount
	{
		return $this->account;
	}

}
