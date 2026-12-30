<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Unit\Account;

use h4kuna\Fio\Account\AccountCollection;
use h4kuna\Fio\Account\AccountCollectionFactory;
use h4kuna\Fio\Account\FioAccount;
use h4kuna\Fio\Exception\InvalidArgumentException;
use h4kuna\Fio\Exception\LogicException;
use PHPUnit\Framework\TestCase;
use function count;
use function iterator_to_array;

final class AccountCollectionTest extends TestCase
{

	public function testAddAccount(): void
	{
		$account1 = new FioAccount('323536', 'foo');
		self::assertEquals('', $account1->getBankCode());
		$account2 = new FioAccount('978654', 'bar');
		$accounts = new AccountCollection();
		$accounts->addAccount('foo', $account1);
		$accounts->addAccount('bar', $account2);

		self::assertSame($accounts->account('foo'), $account1);
		self::assertSame($accounts->account('bar'), $account2);
	}

	public function testInvalidAlias(): void
	{
		$account1 = new FioAccount('323536', 'foo');
		$accounts = new AccountCollection();
		$accounts->addAccount('foo', $account1);
		$this->expectException(InvalidArgumentException::class);
		$accounts->account('bar');
	}

	public function testCount(): void
	{
		$account1 = new FioAccount('323536', 'foo');
		$account2 = new FioAccount('978654', 'bar');
		$accounts = new AccountCollection();
		self::assertEquals(0, $accounts->count());

		$accounts->addAccount('foo', $account1);
		$accounts->addAccount('bar', $account2);
		self::assertSame(count($accounts), 2);
	}

	public function testIteration(): void
	{
		$account1 = new FioAccount('323536', 'foo');
		$account2 = new FioAccount('978654', 'bar');
		$accounts = new AccountCollection();
		$accounts->addAccount('foo', $account1);
		$accounts->addAccount('bar', $account2);

		self::assertSame(iterator_to_array($accounts), [
			'foo' => $account1,
			'bar' => $account2,
		]);
	}

	public function testEmpty(): void
	{
		$this->expectExceptionObject(new LogicException('Missing account, let\'s fill in configuration.'));
		(new AccountCollection())->account();
	}

	public function testDuplicity(): void
	{
		$account1 = new FioAccount('323536', 'foo');
		$account2 = new FioAccount('978654', 'bar');
		$accounts = new AccountCollection();
		$accounts->addAccount('foo', $account1);
		$this->expectException(InvalidArgumentException::class);
		$accounts->addAccount('foo', $account2);
	}

	public function testAccountCollectionFactoryThrowAccount(): void
	{
		$this->expectExceptionObject(new InvalidArgumentException('Key "account" is required for alias "foo".'));
		/** @phpstan-ignore-next-line */
		AccountCollectionFactory::create([
			'foo' => [
				'token' => 'bar',
			],
		]);
	}

	public function testAccountCollectionFactoryThrowToken(): void
	{
		$this->expectExceptionObject(new InvalidArgumentException('Key "token" is required for alias "foo".'));
		/** @phpstan-ignore-next-line */
		AccountCollectionFactory::create([
			'foo' => [
				'account' => 'bar',
			],
		]);
	}

	public function testKeysLikeNumber(): void
	{
		$collections = AccountCollectionFactory::create([
			'1' => [
				'account' => '123456/0800',
				'token' => 'bar',
			],
			2 => [
				'account' => '987564/0800',
				'token' => 'foo',
			],
		]);

		self::assertSame('bar', $collections->account('1')->getToken());
		self::assertSame('foo', $collections->account('2')->getToken());
	}

}
