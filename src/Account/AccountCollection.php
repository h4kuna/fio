<?php declare(strict_types = 1);

namespace h4kuna\Fio\Account;

use ArrayIterator;
use Countable;
use h4kuna\Fio\Exceptions\InvalidArgument;
use h4kuna\Fio\Exceptions\InvalidState;
use IteratorAggregate;
use Override;
use function count;
use function reset;

/**
 * @implements IteratorAggregate<string, FioAccount>
 */
class AccountCollection implements Countable, IteratorAggregate
{

	/**
	 * @var array<string, FioAccount>
	 */
	private array $accounts = [];


	/**
	 * @throws InvalidState no account is defined
	 */
	public function account(string $alias = ''): FioAccount
	{
		if ($alias === '') {
			return $this->getDefault();
		}

		return $this->get($alias);
	}

	private function get(string $alias): FioAccount
	{
		if (isset($this->accounts[$alias])) {
			return $this->accounts[$alias];
		}
		throw new InvalidArgument('This account alias does not exists: ' . $alias);
	}

	/**
	 * @throws InvalidState
	 */
	private function getDefault(): FioAccount
	{
		if ($this->accounts === []) {
			throw InvalidState::forMissingAccount();
		}

		return reset($this->accounts);
	}

	public function addAccount(
		string $alias,
		FioAccount $account,
	): AccountCollection
	{
		if (isset($this->accounts[$alias])) {
			throw new InvalidArgument('This alias already exists: ' . $alias);
		}

		$this->accounts[$alias] = $account;

		return $this;
	}

	#[Override]
	public function count(): int
	{
		return count($this->accounts);
	}

	/**
	 * @return ArrayIterator<string, FioAccount>
	 */
	#[Override]
	public function getIterator(): ArrayIterator
	{
		return new ArrayIterator($this->accounts);
	}

}
