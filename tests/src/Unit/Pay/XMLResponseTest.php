<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Unit\Pay;

use h4kuna\Fio\Pay\XMLResponse;
use h4kuna\Fio\Tests\Fixtures\Data;
use PHPUnit\Framework\TestCase;
use function file_get_contents;
use function sys_get_temp_dir;
use function tempnam;

final class XMLResponseTest extends TestCase
{

	public function testResponse(): void
	{
		$xml = Data::load('payment/response.xml');
		$xmlResponse = new XMLResponse($xml);
		self::assertTrue($xmlResponse->isOk());
		self::assertEquals('1247458', $xmlResponse->getIdInstruction());
	}

	public function testErrorResponse(): void
	{
		$xml = Data::load('payment/response-error.xml');
		$xmlResponse = new XMLResponse($xml);
		self::assertFalse($xmlResponse->isOk());

		self::assertEquals('error', $xmlResponse->status());
		self::assertEquals(1, $xmlResponse->code());

		self::assertEquals([
			303 => 'Chybný formát zadaného IBAN.',
			323 => 'Adresa majitele účtu není kompletní',
			324 => 'foo',
		], $xmlResponse->errorMessages());

		$xmlFile = (string) tempnam(sys_get_temp_dir(), 'fio');
		$xmlResponse->saveXML($xmlFile);
		self::assertSame($xml, file_get_contents($xmlFile));
	}

}
