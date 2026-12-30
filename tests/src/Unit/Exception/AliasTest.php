<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Unit\Exception;

use h4kuna\Fio\Exception\InvalidArgumentException;
use h4kuna\Fio\Exception\InvalidStateException;
use h4kuna\Fio\Exception\LogicException;
use h4kuna\Fio\Exception\LowAuthorizationException;
use h4kuna\Fio\Exception\QueueLimitException;
use h4kuna\Fio\Exception\ServiceUnavailableException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use function class_exists;

final class AliasTest extends TestCase
{

	/**
	 * @return array<string, array{string, class-string}>
	 */
	public static function provideOldName(): array
	{
		return [
			'InvalidArgument' => ['InvalidArgument', InvalidArgumentException::class],
			'InvalidState' => ['InvalidState', InvalidStateException::class],
			'LowAuthorization' => ['LowAuthorization', LowAuthorizationException::class],
			'MissingDependency' => ['MissingDependency', LogicException::class],
			'QueueLimit' => ['QueueLimit', QueueLimitException::class],
			'ServiceUnavailable' => ['ServiceUnavailable', ServiceUnavailableException::class],
		];
	}

	/**
	 * @param class-string $expected
	 */
	#[DataProvider('provideOldName')]
	public function testOldName(
		string $oldName,
		string $expected,
	): void
	{
		$class = "h4kuna\\Fio\\Exceptions\\$oldName";

		self::assertTrue(class_exists($class, false)); // catch does not run the autoloader
		self::assertSame($expected, (new ReflectionClass($class))->getName());
	}

}
