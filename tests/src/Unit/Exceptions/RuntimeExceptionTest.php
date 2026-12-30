<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Unit\Exceptions;

use Exception;
use h4kuna\Fio\Exceptions\InvalidState;
use h4kuna\Fio\Exceptions\ServiceUnavailable;
use PHPUnit\Framework\TestCase;

final class RuntimeExceptionTest extends TestCase
{

	public function testCodeIsTakenFromPrevious(): void
	{
		$previous = new Exception('foo', 12);
		$exception = InvalidState::fromException($previous);

		self::assertSame(12, $exception->getCode());
		self::assertSame($previous, $exception->getPrevious());
	}

	public function testStatusCode(): void
	{
		self::assertSame(500, ServiceUnavailable::forStatusCode(500, 'Error', '')->getCode());
	}

}
