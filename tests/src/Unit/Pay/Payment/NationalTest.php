<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Unit\Pay\Payment;

use h4kuna\Fio\FioPay;
use h4kuna\Fio\Pay\Payment\National;
use h4kuna\Fio\Pay\XMLFile;
use h4kuna\Fio\Tests\Fixtures\Data;
use h4kuna\Fio\Tests\Fixtures\Factory;
use h4kuna\Fio\Tests\Fixtures\HttpClient;
use Override;
use PHPUnit\Framework\TestCase;
use function date;
use function str_replace;

final class NationalTest extends TestCase
{

	private FioPay $fioPay;

	private XMLFile $xmlFile;


	public function testMinimum(): void
	{
		$pay = $this->fioPay->createNational(500, '987654321/0123');
		$pay->setDate('2015-01-23');
		$xml = $this->xmlFile->setData($pay)->getXml();

		// Testinium\File::save('payment/pay-minimum.xml', $xml);
		self::assertEquals(Data::load('payment/pay-minimum.xml'), $xml);

		// same Property paymentFactory
		$pay->setAccountTo('987654321')->setBankCode('0123');
		$xml = $this->xmlFile->setData($pay)->getXml();
		self::assertEquals(Data::load('payment/pay-minimum.xml'), $xml);

		// cloned paymentFactory Property
		$pay = $this->fioPay->createNational(500, '987654321', '0123');
		$xml = $this->xmlFile->setData($pay)->getXml();
		$expectedXml = Data::load('payment/pay-minimum.xml');
		self::assertSame(str_replace('2015-01-23', date('Y-m-d'), $expectedXml, $count), $xml);
		self::assertSame(1, $count);
	}

	public function testMaximum(): void
	{
		$pay = $this->fioPay->createNational(1000, '987654/0123')
			->setConstantSymbol('321')
			->setCurrency('eur')
			->setMyComment('Lorem ipsum')
			->setDate('2014-01-23')
			->setPaymentReason(333)
			->setMessage('Hello Mr. Joe')
			->setSpecificSymbol('378')
			->setVariableSymbol('0123456789')
			->setPaymentType(National::PAYMENT_PRIORITY);
		$xml = $this->xmlFile->setData($pay)->getXml();

		self::assertSame(Data::load('payment/pay-maximum.xml'), $xml);
	}

	#[Override]
	protected function setUp(): void
	{
		$this->fioPay = Factory::create(new HttpClient())->createFioPay();
		$this->xmlFile = new XMLFile();
	}

}
