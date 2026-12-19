<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Unit\Utils;

use h4kuna\Fio\Tests\Fixtures\TestCase;
use h4kuna\Fio\Utils\Fio;
use Tester\Assert;
use function date_default_timezone_get;
use function date_default_timezone_set;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class FioTest extends TestCase
{

	public function testToDateWithTimezoneOffset(): void
	{
		$date = Fio::toDate('2015-04-16+0200');

		Assert::same('2015-04-16 00:00:00 +02:00', $date->format('Y-m-d H:i:s P'));
	}

	public function testToDateWithoutTimezoneOffset(): void
	{
		$timezone = date_default_timezone_get();
		date_default_timezone_set('UTC');

		try {
			$summer = Fio::toDate('2015-04-16');
			$winter = Fio::toDate('2015-01-16');

			Assert::same('2015-04-16 00:00:00 +02:00', $summer->format('Y-m-d H:i:s P'));
			Assert::same('2015-01-16 00:00:00 +01:00', $winter->format('Y-m-d H:i:s P'));

		} finally {
			date_default_timezone_set($timezone);
		}
	}

}

(new FioTest())->run();
