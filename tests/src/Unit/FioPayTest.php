<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Unit;

use GuzzleHttp\Psr7\Response;
use h4kuna\Fio\Exception\InvalidArgumentException;
use h4kuna\Fio\Exception\ServiceUnavailableException;
use h4kuna\Fio\FioPay;
use h4kuna\Fio\Tests\Fixtures\Data;
use h4kuna\Fio\Tests\Fixtures\Factory;
use h4kuna\Fio\Tests\Fixtures\HttpClient;
use h4kuna\Fio\Utils\Fio;
use Override;
use PHPUnit\Framework\TestCase;

final class FioPayTest extends TestCase
{

	private HttpClient $client;

	private FioPay $fioPay;


	public function testSend(): void
	{
		$this->fioPay->createNational(100, '24301556/0654')
			->setDate('2016-01-12');
		$this->fioPay->createNational(200, '9865/0123')
			->setDate('2016-01-12');

		self::assertTrue($this->fioPay->send()->isOk());

		$request = $this->client->requests[0];
		self::assertSame('POST', $request->getMethod());
		self::assertSame(Fio::REST_URL . 'import/', (string) $request->getUri());
		self::assertSame('h4kuna/fio', $request->getHeaderLine('X-Powered-By'));
		self::assertStringStartsWith('multipart/form-data; boundary=', $request->getHeaderLine('Content-Type'));

		$body = $this->client->bodies[0];
		self::assertStringContainsString('<amount>100</amount>', $body);
		self::assertStringContainsString('<amount>200</amount>', $body);
		self::assertMatchesRegularExpression('~name="type".*\r\n\r\nxml\r\n~sU', $body);
		self::assertMatchesRegularExpression('~name="lng".*\r\n\r\ncs\r\n~sU', $body);
		self::assertMatchesRegularExpression('~name="token".*\r\n\r\n' . Factory::Token . '\r\n~sU', $body);
	}

	public function testMorePaymentsXml(): void
	{
		$this->fioPay->createNational(100, '24301556/0654')
			->setDate('2016-01-12');
		$this->fioPay->createNational(200, '9865/0123')
			->setDate('2016-01-12');

		self::assertSame(Data::load('payment/multi-pay.xml'), $this->fioPay->getXml());
	}

	public function testNoPayments(): void
	{
		$this->expectException(InvalidArgumentException::class);
		$this->fioPay->send();
	}

	public function testNoContent(): void
	{
		$this->fioPay->createNational(200, '9865/0123');
		$this->fioPay->getXml();

		$this->expectException(InvalidArgumentException::class);
		$this->fioPay->send();
	}

	public function testContent(): void
	{
		$this->fioPay->createNational(200, '9865/0123')
			->setDate('2016-01-12');
		$xml = $this->fioPay->getXml();
		self::assertSame(Data::load('payment/xml-pay.xml'), $xml);

		$this->fioPay->setLanguage('EN');
		$this->fioPay->send($xml);

		self::assertStringContainsString($xml, $this->client->bodies[0]);
		self::assertStringContainsString('filename="h4kuna.memory.xml"', $this->client->bodies[0]);
		self::assertMatchesRegularExpression('~name="lng".*\r\n\r\nen\r\n~sU', $this->client->bodies[0]);
	}

	public function testFile(): void
	{
		$this->fioPay->send(Data::path('payment/xml-pay.xml'));

		self::assertStringContainsString('filename="xml-pay.xml"', $this->client->bodies[0]);
		self::assertStringContainsString(Data::load('payment/xml-pay.xml'), $this->client->bodies[0]);
	}

	public function testUnsupportedFile(): void
	{
		$this->expectException(InvalidArgumentException::class);
		$this->fioPay->send('/path/to/file.txt');
	}

	public function testRefusedPayment(): void
	{
		$client = new HttpClient(new Response(200, ['Content-Type' => 'text/xml'], Data::load('payment/xml-pay-response-error.xml')));
		$fioPay = Factory::create($client)->createFioPay();
		$fioPay->createNational(200, '9865/0123');
		$response = $fioPay->send();

		self::assertFalse($response->isOk());
		self::assertSame(1, $response->code());
		self::assertSame([108 => 'Číslo účtu příjemce je identické s číslem účtu plátce.'], $response->errorMessages());
	}

	public function testUnreadableResponse(): void
	{
		$fioPay = Factory::create(new HttpClient(new Response(body: '<html><br></html>')))->createFioPay();
		$fioPay->createNational(200, '9865/0123');

		$this->expectExceptionObject(ServiceUnavailableException::forClientError('Response is not valid XML: <html><br></html>', 0));
		$fioPay->send();
	}

	#[Override]
	protected function setUp(): void
	{
		$this->client = new HttpClient(new Response(200, ['Content-Type' => 'text/xml'], Data::load('payment/xml-pay-response-ok.xml')));
		$this->fioPay = Factory::create($this->client)->createFioPay();
	}

}
