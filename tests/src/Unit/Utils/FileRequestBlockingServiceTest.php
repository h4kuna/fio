<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Unit\Utils;

use GuzzleHttp\Psr7\Response;
use h4kuna\Dir\Dir;
use h4kuna\Fio\Utils\FileRequestBlockingService;
use PHPUnit\Framework\TestCase;
use function microtime;
use function sys_get_temp_dir;
use function uniqid;

final class FileRequestBlockingServiceTest extends TestCase
{

	public function testSecondRequestWaits(): void
	{
		$service = self::create();
		$start = microtime(true);
		$service->synchronize('foo', static fn (): Response => new Response());
		$response = $service->synchronize('foo', static fn (): Response => new Response(201));

		self::assertSame(201, $response?->getStatusCode());
		self::assertGreaterThanOrEqual(1.0, microtime(true) - $start);
	}

	public function testDifferentTokensDoNotWait(): void
	{
		$service = self::create();
		$start = microtime(true);
		$service->synchronize('foo', static fn (): Response => new Response());
		$service->synchronize('bar', static fn (): Response => new Response());

		self::assertLessThan(1.0, microtime(true) - $start);
	}

	private static function create(): FileRequestBlockingService
	{
		return new FileRequestBlockingService((new Dir(sys_get_temp_dir() . '/' . uniqid('fio', true)))->create(), 2);
	}

}
