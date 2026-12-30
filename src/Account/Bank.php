<?php declare(strict_types = 1);

namespace h4kuna\Fio\Account;

use h4kuna\Fio\Exception\InvalidArgumentException;
use Nette\Utils\Strings;
use Override;
use function array_key_exists;
use function strlen;
use function substr;

final readonly class Bank
{

	private function __construct(
		private string $account,
		private string $bankCode,
		private string $prefix,
	)
	{
	}

	public function getAccount(): string
	{
		return $this->prefix() . $this->account;
	}

	public function getBankCode(): string
	{
		return $this->bankCode;
	}

	public function getPrefix(): string
	{
		return $this->prefix;
	}

	public function getAccountAndCode(): string
	{
		return $this->getAccount() . $this->bankCode();
	}

	#[Override]
	public function __toString(): string
	{
		return $this->getAccount();
	}

	private function bankCode(): string
	{
		if ($this->bankCode !== '') {
			return '/' . $this->bankCode;
		}

		return $this->bankCode;
	}

	private function prefix(): string
	{
		if ($this->prefix !== '') {
			return $this->prefix . '-';
		}

		return $this->prefix;
	}

	public static function createInternational(string $account): self
	{
		/** @var ?array{account: string, code?: string} $find */
		$find = Strings::match($account, '~^(?P<account>[a-z0-9]{1,34})(?P<code>/[a-z0-9]{11})?$~i');
		if ($find === null) {
			throw InvalidArgumentException::forInternationalAccount();
		}

		$bankCode = '';
		if (array_key_exists('code', $find) && $find['code'] !== '') {
			$bankCode = substr($find['code'], 1);
		}

		return new self($find['account'], $bankCode, '');
	}

	public static function createNational(string $account): self
	{
		/** @var ?array{account: string, code?: string, prefix?: string} $find */
		$find = Strings::match($account, '~^(?P<prefix>\d+-)?(?P<account>\d+)(?P<code>/\d+)?$~');
		if ($find === null) {
			throw InvalidArgumentException::forNationalAccount();
		}

		if (strlen($find['account']) > 16) {
			throw InvalidArgumentException::forAccountLength();
		}

		$account = $find['account'];
		$prefix = $bankCode = '';
		if (array_key_exists('code', $find) && $find['code'] !== '') {
			$bankCode = substr($find['code'], 1);
			if (strlen($bankCode) !== 4) {
				throw InvalidArgumentException::forBankCode();
			}
		}

		if (array_key_exists('prefix', $find) && $find['prefix'] !== '') {
			$prefix = substr($find['prefix'], 0, -1);
		}

		return new self($account, $bankCode, $prefix);
	}

}
