<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Fixtures;

use h4kuna\Fio\FioFactory;
use h4kuna\Fio\Read\TransactionFactory;
use Psr\Http\Client\ClientInterface;

final class Factory
{

	public const string Token = 'test_token_test_token_test_token_test_token_test_token_test_toke';


	public static function create(
		ClientInterface $client,
		?TransactionFactory $transactionFactory = null,
	): FioFactory
	{
		return new FioFactory([
			'foo' => ['account' => '123456789', 'token' => self::Token],
			'bar' => ['account' => '987654321', 'token' => 'hgfedcba'],
		], new NoBlockingService(), $client, transactionFactory: $transactionFactory);
	}

}
