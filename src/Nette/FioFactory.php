<?php declare(strict_types = 1);

namespace h4kuna\Fio\Nette;

use h4kuna\Fio\Account\AccountCollection;
use h4kuna\Fio\ApiClient;
use h4kuna\Fio\Exceptions\InvalidState;
use h4kuna\Fio\FioPay;
use h4kuna\Fio\FioRead;
use h4kuna\Fio\Pay\XMLFile;

final readonly class FioFactory
{

	public function __construct(
		private ApiClient $apiClient,
		private AccountCollection $accountCollection,
	)
	{
	}

	/**
	 * @throws InvalidState no account is defined
	 */
	public function createFioPay(string $name = ''): FioPay
	{
		return new FioPay($this->apiClient, $this->accountCollection->account($name), new XMLFile());
	}

	/**
	 * @throws InvalidState no account is defined
	 */
	public function createFioRead(string $name = ''): FioRead
	{
		return new FioRead($this->apiClient, $this->accountCollection->account($name));
	}

}
