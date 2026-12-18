<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Unit\Utils;

use h4kuna\Fio\Tests\Fixtures\TestCase;
use h4kuna\Fio\Utils\Fio;
use Tester\Assert;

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
		$date = Fio::toDate('2015-04-16');

		Assert::same('2015-04-16 00:00:00', $date->format('Y-m-d H:i:s'));
	}

}

(new FioTest())->run();
