<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Unit\Http;

use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Psr7\HttpFactory;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use h4kuna\Fio\Exception\LowAuthorizationException;
use h4kuna\Fio\Exception\QueueLimitException;
use h4kuna\Fio\Exception\ServiceUnavailableException;
use h4kuna\Fio\Http\FioClient;
use h4kuna\Fio\Tests\Fixtures\Data;
use h4kuna\Fio\Tests\Fixtures\Factory;
use h4kuna\Fio\Tests\Fixtures\HttpClient;
use h4kuna\Fio\Tests\Fixtures\NoBlockingService;
use h4kuna\Fio\Utils\FioRequestFactory;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class FioClientTest extends TestCase
{

	private const array Params = ['type' => 'xml', 'token' => Factory::Token, 'lng' => 'cs'];


	/**
	 * @return array<string, array{Response, string, int}>
	 */
	public static function provideGetThrowsServiceUnavailable(): array
	{
		return [
			'server error' => [new Response(500), '500 Internal Server Error', 500],
			'503 html' => [new Response(503, [], '<html>'), '503 Service Unavailable: <html>', 503],
			'not found' => [new Response(404, [], 'foo'), '404 Not Found: foo', 404],
			'redirect' => [new Response(302), '302 Found', 302],
			'xml with status 200' => [
				new Response(200, ['Content-Type' => 'text/xml;charset=UTF-8'], Data::load('payment/response-error.xml')),
				'error',
				1,
			],
			'broken xml' => [new Response(200, ['Content-Type' => 'text/xml'], 'foo'), 'Response is not valid XML: foo', 0],
			'token in body' => [new Response(500, [], 'bad ' . Factory::Token), '500 Internal Server Error: bad test…', 500],
		];
	}

	#[DataProvider('provideGetThrowsServiceUnavailable')]
	public function testGetThrowsServiceUnavailable(
		Response $response,
		string $message,
		int $code,
	): void
	{
		$this->expectExceptionObject(ServiceUnavailableException::forClientError($message, $code));
		self::create(new HttpClient($response))->get(Factory::Token, 'foo');
	}

	public function testLowAuthorization(): void
	{
		$this->expectException(LowAuthorizationException::class);
		$this->expectExceptionCode(422);
		self::create(new HttpClient(new Response(422, [], 'foo')))->get(Factory::Token, 'foo');
	}

	public function testTokenIsNotInException(): void
	{
		$message = 'Failed to connect https://fioapi.fio.cz/v1/rest/last/' . Factory::Token . '/transactions.json';
		$client = new HttpClient(new ConnectException($message, new Request('GET', '/')));

		try {
			self::create($client)->get(Factory::Token, 'foo');
			self::fail('Exception is expected.');
		} catch (ServiceUnavailableException $e) {
			self::assertStringNotContainsString(Factory::Token, (string) $e);
			self::assertNull($e->getPrevious());
		}
	}

	public function testQueueLimit(): void
	{
		$client = new HttpClient(new Response(409), new Response(409), new Response(409));

		try {
			self::create($client)->get(Factory::Token, 'foo');
			self::fail('Exception is expected.');
		} catch (QueueLimitException $e) {
			self::assertStringContainsString('409 to 3 requests', $e->getMessage());
			self::assertCount(3, $client->requests);
		}
	}

	public function testRepeatedPostHasSameBody(): void
	{
		$client = new HttpClient(new Response(409), new Response(200, [], 'ok'));

		self::assertSame('ok', self::create($client)->post(Factory::Token, 'import/', self::Params, '<foo/>'));
		self::assertStringContainsString('<foo/>', $client->bodies[0]);
		self::assertSame($client->bodies[0], $client->bodies[1]);
	}

	public function testPostIsNotRepeatedAfterFailure(): void
	{
		$client = new HttpClient(new Response(500));

		try {
			self::create($client)->post(Factory::Token, 'import/', self::Params, '<foo/>');
			self::fail('Exception is expected.');
		} catch (ServiceUnavailableException $e) {
			self::assertSame(500, $e->getCode());
			self::assertCount(1, $client->requests);
		}
	}

	public function testPostRefusedWithXml(): void
	{
		$client = new HttpClient(new Response(400, ['Content-Type' => 'text/xml'], '<foo/>'));

		self::assertSame('<foo/>', self::create($client)->post(Factory::Token, 'import/', self::Params, '<foo/>'));
	}

	public function testPostRefusedWithoutXml(): void
	{
		$this->expectExceptionObject(ServiceUnavailableException::forClientError('413 Request Entity Too Large', 413));
		self::create(new HttpClient(new Response(413, [], '', '1.1', 'Request Entity Too Large')))->post(Factory::Token, 'import/', self::Params, '<foo/>');
	}

	private static function create(HttpClient $client): FioClient
	{
		$factory = new HttpFactory();

		return new FioClient($client, new FioRequestFactory($factory, $factory), new NoBlockingService());
	}

}
