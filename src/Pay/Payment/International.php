<?php declare(strict_types = 1);

namespace h4kuna\Fio\Pay\Payment;

use h4kuna\Fio\Exception\InvalidArgumentException;
use Override;

class International extends Foreign
{

	public const int CHARGES_OUR = 470_501;
	public const int CHARGES_BEN = 470_502;
	public const int CHARGES_SHA = 470_503;

	private const array TYPES_CHARGES = [self::CHARGES_BEN, self::CHARGES_OUR, self::CHARGES_SHA];

	protected string $remittanceInfo4 = '';

	/**
	 * Default value is goods export.
	 *
	 * @see Property
	 */
	protected int $paymentReason = 110;

	protected int $detailsOfCharges = self::CHARGES_BEN;


	/**
	 * Section in manual 6.3.4.
	 *
	 * @throws InvalidArgumentException
	 */
	public function setDetailsOfCharges(int $type): static
	{
		$this->detailsOfCharges = InvalidArgumentException::checkIsInList($type, self::TYPES_CHARGES);

		return $this;
	}

	public function setRemittanceInfo4(string $info): static
	{
		$this->remittanceInfo4 = InvalidArgumentException::check($info, 35);

		return $this;
	}

	/**
	 * @return array<string, bool>
	 */
	#[Override]
	public function getExpectedProperty(): array
	{
		return [
			'accountFrom' => true,
			'currency' => true,
			'amount' => true,
			'accountTo' => true,
			'bic' => true,
			'date' => true,
			'comment' => false,
			'benefName' => true,
			'benefStreet' => true,
			'benefCity' => true,
			'benefCountry' => true,
			'remittanceInfo1' => true,
			'remittanceInfo2' => false,
			'remittanceInfo3' => false,
			'remittanceInfo4' => false,
			'detailsOfCharges' => true,
			'paymentReason' => true,
		];
	}

	#[Override]
	public function getStartXmlElement(): string
	{
		return 'ForeignTransaction';
	}

}
