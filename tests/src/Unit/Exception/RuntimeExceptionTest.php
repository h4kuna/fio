<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Unit\Exception;

use Exception;
use h4kuna\Fio\Exception\InvalidStateException;
use h4kuna\Fio\Exception\ServiceUnavailableException;
use PHPUnit\Framework\TestCase;

final class RuntimeExceptionTest extends TestCase
{

	public function testCodeIsTakenFromPrevious(): void
	{
		$previous = new Exception('foo', 12);
		$exception = InvalidStateException::fromException($previous);

		self::assertSame(12, $exception->getCode());
		self::assertSame($previous, $exception->getPrevious());
	}

	public function testStatusCode(): void
	{
		self::assertSame(500, ServiceUnavailableException::forStatusCode(500, 'Error', '')->getCode());
	}

}
