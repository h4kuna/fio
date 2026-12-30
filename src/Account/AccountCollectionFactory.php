<?php declare(strict_types = 1);

namespace h4kuna\Fio\Account;

use h4kuna\Fio\Exception\InvalidArgumentException;
use function array_key_exists;

class AccountCollectionFactory
{

	/**
	 * @param array<string|int, array{token?: string|null, account?: string|null}> $accounts
	 */
	public static function create(array $accounts): AccountCollection
	{
		$accountCollection = new AccountCollection();
		foreach ($accounts as $alias => $info) {
			if (!array_key_exists('token', $info) || $info['token'] === null || $info['token'] === '') {
				throw InvalidArgumentException::forMissingAccountKey('token', $alias);
			} elseif (!array_key_exists('account', $info) || $info['account'] === null || $info['account'] === '') {
				throw InvalidArgumentException::forMissingAccountKey('account', $alias);
			}
			$accountCollection->addAccount((string) $alias, new FioAccount($info['account'], $info['token']));
		}

		return $accountCollection;
	}

}
