<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Unit;

use h4kuna\Fio\Exception\InvalidStateException;
use h4kuna\Fio\FioFactory;
use PHPUnit\Framework\TestCase;
use function sys_get_temp_dir;
use function tempnam;
use function uniqid;

final class FioFactoryTest extends TestCase
{

	public function testDefaultServices(): void
	{
		$fioFactory = new FioFactory(['foo' => ['account' => '123456789', 'token' => 'foo']], uniqid('fio', true));

		self::assertSame('123456789', $fioFactory->createFioRead()->getAccount()->getAccount());
		self::assertSame('foo', $fioFactory->createFioPay('foo')->getAccount()->getToken());
	}

	public function testInvalidTempDir(): void
	{
		$file = (string) tempnam(sys_get_temp_dir(), 'fio');

		$this->expectException(InvalidStateException::class);
		new FioFactory([], "$file/foo");
	}

}
