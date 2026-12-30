<?php declare(strict_types = 1);

namespace h4kuna\Fio\Account;

use Override;
use SensitiveParameter;
use Stringable;

final readonly class FioAccount implements Stringable
{

	private Bank $account;


	public function __construct(
		string $account,
		#[SensitiveParameter]
		private string $token,
	)
	{
		$this->account = Bank::createNational($account);
	}

	public function getAccount(): string
	{
		return $this->account->getAccount();
	}

	public function getBankCode(): string
	{
		return $this->account->getBankCode();
	}

	public function getToken(): string
	{
		return $this->token;
	}

	#[Override]
	public function __toString(): string
	{
		return $this->getAccount();
	}

}
