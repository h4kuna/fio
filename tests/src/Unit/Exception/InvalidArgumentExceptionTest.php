<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Unit\Exception;

use h4kuna\Fio\Exception\InvalidArgumentException;
use PHPUnit\Framework\Attributes\DoesNotPerformAssertions;
use PHPUnit\Framework\TestCase;

final class InvalidArgumentExceptionTest extends TestCase
{

	public function testCheck(): void
	{
		self::assertSame('Č', InvalidArgumentException::check('Č', 1));
	}

	public function testCheckThrow(): void
	{
		$this->expectException(InvalidArgumentException::class);
		InvalidArgumentException::check('Če', 1);
	}

	#[DoesNotPerformAssertions]
	public function testCheckRange(): void
	{
		InvalidArgumentException::checkRange(10, 99);
	}

	public function testCheckRangeThrow(): void
	{
		$this->expectException(InvalidArgumentException::class);
		InvalidArgumentException::checkRange(10, 1);
	}

	#[DoesNotPerformAssertions]
	public function testCheckIsInList(): void
	{
		InvalidArgumentException::checkIsInList('foo', ['foo']);
	}

	public function testCheckIsInListThrow(): void
	{
		$this->expectException(InvalidArgumentException::class);
		InvalidArgumentException::checkIsInList('bar', ['foo']);
	}

	public function testCheckLength(): void
	{
		self::assertSame('foo', InvalidArgumentException::checkLength('foo', 3));
	}

	public function testCheckLengthThrow(): void
	{
		$this->expectException(InvalidArgumentException::class);
		InvalidArgumentException::checkLength('bar', 4);
	}

}
