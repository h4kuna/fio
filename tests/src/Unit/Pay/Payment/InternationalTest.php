<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Unit\Pay\Payment;

use h4kuna\Fio\FioPay;
use h4kuna\Fio\Pay\Payment\International;
use h4kuna\Fio\Pay\XMLFile;
use h4kuna\Fio\Tests\Fixtures\Data;
use h4kuna\Fio\Tests\Fixtures\Factory;
use h4kuna\Fio\Tests\Fixtures\HttpClient;
use Override;
use PHPUnit\Framework\TestCase;

final class InternationalTest extends TestCase
{

	private FioPay $fioPay;

	private XMLFile $xmlFile;


	public function testMinimum(): void
	{
		$pay = $this->fioPay->createInternational(500, 'AT611904300234573201', 'Milan', 'Street 44', 'Prague', 'jp', 'Info 1', 'ABAGATWWXXX');
		$pay->setDate('2015-01-23');
		$xml = $this->xmlFile->setData($pay)->getXml();
		self::assertEquals(Data::load('payment/international-minimum.xml'), $xml);
	}

	public function testMaximum(): void
	{
		$pay = $this->fioPay->createInternational(500, 'AT611904300234573201', 'Milan', 'Street 44', 'Prague', 'jp', 'Info 1', 'ABAGATWWXXX')
			->setDetailsOfCharges(International::CHARGES_SHA)
			->setRemittanceInfo2('info 2')
			->setRemittanceInfo3('info 3')
			->setRemittanceInfo4('info 4')
			->setCurrency('Usd')
			->setMyComment('Lorem ipsum')
			->setDate('2014-01-23')
			->setPaymentReason(311);
		$xml = $this->xmlFile->setData($pay)->getXml();
		self::assertEquals(Data::load('payment/international-maximum.xml'), $xml);
	}

	#[Override]
	protected function setUp(): void
	{
		$this->fioPay = Factory::create(new HttpClient())->createFioPay();
		$this->xmlFile = new XMLFile();
	}

}
