<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Unit\Account;

use h4kuna\Fio\Account\Bank;
use h4kuna\Fio\Exception\InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class BankTest extends TestCase
{

	public function testFull(): void
	{
		$account = Bank::createNational('123-123456789/0987');
		self::assertSame('123', $account->getPrefix());
		self::assertSame('0987', $account->getBankCode());
		self::assertSame('123-123456789', $account->getAccount());
		self::assertSame('123-123456789/0987', $account->getAccountAndCode());
	}

	public function testCode(): void
	{
		$account = Bank::createNational('123456789/0987');
		self::assertSame('', $account->getPrefix());
		self::assertSame('0987', $account->getBankCode());
		self::assertSame('123456789/0987', $account->getAccountAndCode());
	}

	public function testPrefix(): void
	{
		$account = Bank::createNational('123-123456789');
		self::assertSame('123', $account->getPrefix());
		self::assertSame('', $account->getBankCode());
		self::assertSame('123-123456789', $account->getAccount());
		self::assertSame('123-123456789', $account->getAccountAndCode());
	}

	public function testMinimum(): void
	{
		$account = Bank::createNational('123456789');
		self::assertSame('', $account->getPrefix());
		self::assertSame('', $account->getBankCode());
		self::assertSame('123456789', $account->getAccount());
		self::assertSame('123456789', (string) $account);
		self::assertSame('123456789', $account->getAccountAndCode());
	}

	public function testEuroFull(): void
	{
		$account = Bank::createInternational('EE123745671789355096/LAVBDD33XXX');
		self::assertSame('EE123745671789355096', $account->getAccount());
		self::assertSame('LAVBDD33XXX', $account->getBankCode());
		self::assertSame('EE123745671789355096/LAVBDD33XXX', $account->getAccountAndCode());
	}

	public function testEuroMinimum(): void
	{
		$account = Bank::createInternational('EE123745671789355096');
		self::assertSame('EE123745671789355096', $account->getAccount());
		self::assertSame('', $account->getBankCode());
		self::assertSame('', $account->getPrefix());
		self::assertSame('EE123745671789355096', $account->getAccountAndCode());
	}

	public function testEuroThrowBadAccount(): void
	{
		$this->expectException(InvalidArgumentException::class);
		Bank::createInternational('EE1237456717-9355096');
	}

	/**
	 * @return array<string, array{string}>
	 */
	public static function provideBadAccount(): array
	{
		return [
			'prefix is not a number' => ['a-123456/0600'],
			'account is not a number' => ['1-a23456/0600'],
			'code is not a number' => ['1-123456/a600'],
			'long code' => ['1-123456/11600'],
			'short code' => ['1-123456/600'],
			'whitespace' => ['123456 / 0600'],
			'long account' => ['12345678901234567/0600'],
		];
	}

	#[DataProvider('provideBadAccount')]
	public function testBadAccount(string $account): void
	{
		$this->expectException(InvalidArgumentException::class);
		Bank::createNational($account);
	}

}
