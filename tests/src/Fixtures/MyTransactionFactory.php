<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Fixtures;

use h4kuna\Fio\Read\TransactionFactory;
use Override;

final class MyTransactionFactory extends TransactionFactory
{

	#[Override]
	protected function createTransaction(): object
	{
		return new MyTransaction();
	}

}
