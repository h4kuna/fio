<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Unit\Utils;

use Closure;
use h4kuna\Fio\Exception\ServiceUnavailableException;
use h4kuna\Fio\Utils\ResponseValue;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ResponseValueTest extends TestCase
{

	public function testValue(): void
	{
		$source = (object) ['string' => 'foo', 'float' => 1.5, 'int' => 2, 'date' => '2015-01-23+0100'];

		self::assertSame('foo', ResponseValue::string($source, 'string'));
		self::assertSame(1.5, ResponseValue::float($source, 'float'));
		self::assertSame(2.0, ResponseValue::float($source, 'int'));
		self::assertSame(2, ResponseValue::int($source, 'int'));
		self::assertSame('2015-01-23', ResponseValue::date($source, 'date')?->format('Y-m-d'));
	}

	public function testMissingValue(): void
	{
		$source = (object) ['float' => null];

		self::assertNull(ResponseValue::float($source, 'float'));
		self::assertNull(ResponseValue::int($source, 'int'));
		self::assertNull(ResponseValue::date($source, 'date'));
	}

	/**
	 * @return array<string, array{Closure(): mixed}>
	 */
	public static function provideInvalidValue(): array
	{
		return [
			'missing string' => [static fn () => ResponseValue::string((object) [], 'foo')],
			'string' => [static fn () => ResponseValue::string((object) ['foo' => 1], 'foo')],
			'float' => [static fn () => ResponseValue::float((object) ['foo' => '1.5'], 'foo')],
			'int' => [static fn () => ResponseValue::int((object) ['foo' => 1.5], 'foo')],
			'date' => [static fn () => ResponseValue::date((object) ['foo' => 1], 'foo')],
		];
	}

	/**
	 * @param Closure(): mixed $callback
	 */
	#[DataProvider('provideInvalidValue')]
	public function testInvalidValue(Closure $callback): void
	{
		$this->expectExceptionObject(ServiceUnavailableException::forInvalidValue('foo'));
		$callback();
	}

}
