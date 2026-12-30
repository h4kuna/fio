<?php declare(strict_types = 1);

namespace h4kuna\Fio\Account;

use h4kuna\Fio\Exception\InvalidArgumentException;
use function sprintf;

class AccountCollectionFactory
{

	/**
	 * @param array<string|int, array{token: string, account: string}> $accounts
	 */
	public static function create(array $accounts): AccountCollection
	{
		$accountCollection = new AccountCollection();
		foreach ($accounts as $alias => $info) {
			if (!isset($info['token']) || $info['token'] === '') { /* @phpstan-ignore-line */
				throw new InvalidArgumentException(sprintf('Key "token" is required for alias "%s".', $alias));
			} elseif (!isset($info['account']) || $info['account'] === '') { /* @phpstan-ignore-line */
				throw new InvalidArgumentException(sprintf('Key "account" is required for alias "%s".', $alias));
			}
			$accountCollection->addAccount((string) $alias, new FioAccount($info['account'], $info['token']));
		}

		return $accountCollection;
	}

}
