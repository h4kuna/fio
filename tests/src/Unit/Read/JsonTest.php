<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Unit\Read;

use GuzzleHttp\Psr7\Response;
use h4kuna\Fio\Exceptions\ServiceUnavailable;
use h4kuna\Fio\Read\Json;
use h4kuna\Fio\Tests\Fixtures\TestCase;
use Tester\Assert;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class JsonTest extends TestCase
{

	/**
	 * @return array<string, array{string}>
	 */
	public static function provideUnexpectedResponse(): array
	{
		return [
			'empty body' => [''],
			'invalid json' => ['this is not json'],
			'not an object' => ['[]'],
			'missing statement' => ['{"foo": 1}'],
			'statement is null' => ['{"accountStatement": null}'],
			'statement is not an object' => ['{"accountStatement": []}'],
		];
	}

	/**
	 * @dataProvider provideUnexpectedResponse
	 */
	public function testUnexpectedResponse(string $body): void
	{
		Assert::exception(static fn () => (new Json())->create(new Response(body: $body)), ServiceUnavailable::class);
	}

}

(new JsonTest())->run();
