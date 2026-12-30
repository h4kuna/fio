<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Unit\Exceptions;

use h4kuna\Fio\Exceptions\InvalidArgument;
use PHPUnit\Framework\Attributes\DoesNotPerformAssertions;
use PHPUnit\Framework\TestCase;

final class InvalidArgumentExceptionTest extends TestCase
{

	public function testCheck(): void
	{
		self::assertSame('Č', InvalidArgument::check('Č', 1));
	}

	public function testCheckThrow(): void
	{
		$this->expectException(InvalidArgument::class);
		InvalidArgument::check('Če', 1);
	}

	#[DoesNotPerformAssertions]
	public function testCheckRange(): void
	{
		InvalidArgument::checkRange(10, 99);
	}

	public function testCheckRangeThrow(): void
	{
		$this->expectException(InvalidArgument::class);
		InvalidArgument::checkRange(10, 1);
	}

	#[DoesNotPerformAssertions]
	public function testCheckIsInList(): void
	{
		InvalidArgument::checkIsInList('foo', ['foo']);
	}

	public function testCheckIsInListThrow(): void
	{
		$this->expectException(InvalidArgument::class);
		InvalidArgument::checkIsInList('bar', ['foo']);
	}

	public function testCheckLength(): void
	{
		self::assertSame('foo', InvalidArgument::checkLength('foo', 3));
	}

	public function testCheckLengthThrow(): void
	{
		$this->expectException(InvalidArgument::class);
		InvalidArgument::checkLength('bar', 4);
	}

}
