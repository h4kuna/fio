<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Unit\Utils;

use h4kuna\Fio\Exception\ServiceUnavailableException;
use h4kuna\Fio\Utils\Fio;
use PHPUnit\Framework\TestCase;
use function date_default_timezone_get;
use function date_default_timezone_set;

final class FioTest extends TestCase
{

	public function testToDateWithTimezoneOffset(): void
	{
		$date = Fio::toDate('2015-04-16+0200');

		self::assertSame('2015-04-16 00:00:00 +02:00', $date->format('Y-m-d H:i:s P'));
	}

	public function testToDateInvalid(): void
	{
		$this->expectException(ServiceUnavailableException::class);
		Fio::toDate('foo');
	}

	public function testToDateWithoutTimezoneOffset(): void
	{
		$timezone = date_default_timezone_get();
		date_default_timezone_set('UTC');

		try {
			$summer = Fio::toDate('2015-04-16');
			$winter = Fio::toDate('2015-01-16');

			self::assertSame('2015-04-16 00:00:00 +02:00', $summer->format('Y-m-d H:i:s P'));
			self::assertSame('2015-01-16 00:00:00 +01:00', $winter->format('Y-m-d H:i:s P'));

		} finally {
			date_default_timezone_set($timezone);
		}
	}

}
