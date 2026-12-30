<?php declare(strict_types = 1);

namespace h4kuna\Fio\Pay\Payment;

use ArrayIterator;
use DateTimeInterface;
use h4kuna\Fio\Account\FioAccount;
use h4kuna\Fio\Exception\InvalidArgumentException;
use h4kuna\Fio\Utils\Fio;
use Override;

/**
 * Payment outside the euro zone or in a foreign currency.
 */
final class International implements Foreign
{

	public const int CHARGES_OUR = 470_501;
	public const int CHARGES_BEN = 470_502;
	public const int CHARGES_SHA = 470_503;

	private const array TYPES_PAYMENT = [self::PAYMENT_STANDARD, self::PAYMENT_PRIORITY];
	private const array TYPES_CHARGES = [self::CHARGES_BEN, self::CHARGES_OUR, self::CHARGES_SHA];

	private string $currency = 'EUR';

	private float $amount = 0.0;

	private string $accountTo = '';

	private string $date;

	private string $comment = '';

	/**
	 * Default value is goods export.
	 */
	private int $paymentReason = 110;

	private string $bic = '';

	private string $benefName = '';

	private string $benefStreet = '';

	private string $benefCity = '';

	private string $benefCountry = '';

	private string $remittanceInfo1 = '';

	private string $remittanceInfo2 = '';

	private string $remittanceInfo3 = '';

	private string $remittanceInfo4 = '';

	private int $detailsOfCharges = self::CHARGES_BEN;


	public function __construct(private readonly FioAccount $accountFrom)
	{
		$this->date = Fio::date('now');
	}

	public function setAmount(float $amount): self
	{
		$this->amount = InvalidArgumentException::checkAmount($amount);

		return $this;
	}

	/**
	 * @param string $accountTo ISO 13616
	 */
	public function setAccountTo(string $accountTo): self
	{
		$this->accountTo = InvalidArgumentException::check($accountTo, 34);

		return $this;
	}

	/**
	 * @param string $bic ISO 9362
	 */
	public function setBic(string $bic): self
	{
		$this->bic = InvalidArgumentException::checkLength($bic, 11);

		return $this;
	}

	public function setName(string $name): self
	{
		$this->benefName = InvalidArgumentException::check($name, 35);

		return $this;
	}

	public function setStreet(string $street): self
	{
		$this->benefStreet = InvalidArgumentException::check($street, 35);

		return $this;
	}

	public function setCity(string $city): self
	{
		$this->benefCity = InvalidArgumentException::check($city, 35);

		return $this;
	}

	public function setCountry(string $benefCountry): self
	{
		$this->benefCountry = InvalidArgumentException::checkCountry($benefCountry);

		return $this;
	}

	public function setRemittanceInfo1(string $info): self
	{
		$this->remittanceInfo1 = InvalidArgumentException::check($info, 35);

		return $this;
	}

	public function setRemittanceInfo2(string $info): self
	{
		$this->remittanceInfo2 = InvalidArgumentException::check($info, 35);

		return $this;
	}

	public function setRemittanceInfo3(string $str): self
	{
		$this->remittanceInfo3 = InvalidArgumentException::check($str, 35);

		return $this;
	}

	public function setRemittanceInfo4(string $info): self
	{
		$this->remittanceInfo4 = InvalidArgumentException::check($info, 35);

		return $this;
	}

	/**
	 * Currency code ISO 4217.
	 */
	public function setCurrency(string $code): self
	{
		$this->currency = InvalidArgumentException::checkCurrency($code);

		return $this;
	}

	public function setMyComment(string $comment): self
	{
		$this->comment = InvalidArgumentException::check($comment, 255);

		return $this;
	}

	public function setDate(int|string|DateTimeInterface $date): self
	{
		$this->date = Fio::date($date);

		return $this;
	}

	/**
	 * Section in manual 7.2.3.1.
	 */
	public function setPaymentReason(int $code): self
	{
		InvalidArgumentException::checkRange($code, 999);
		$this->paymentReason = $code;

		return $this;
	}

	/**
	 * Section in manual 6.3.4.
	 */
	public function setDetailsOfCharges(int $type): self
	{
		$this->detailsOfCharges = InvalidArgumentException::checkIsInList($type, self::TYPES_CHARGES);

		return $this;
	}

	/**
	 * @deprecated the value is not sent, this type of payment does not support it
	 */
	public function setPaymentType(int $type): self
	{
		InvalidArgumentException::checkIsInList($type, self::TYPES_PAYMENT);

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

	/**
	 * @return ArrayIterator<string, FioAccount|float|int|string>
	 */
	#[Override]
	public function getIterator(): ArrayIterator
	{
		return new ArrayIterator([
			'accountFrom' => $this->accountFrom,
			'currency' => $this->currency,
			'amount' => $this->amount,
			'accountTo' => $this->accountTo,
			'bic' => $this->bic,
			'date' => $this->date,
			'comment' => $this->comment,
			'benefName' => $this->benefName,
			'benefStreet' => $this->benefStreet,
			'benefCity' => $this->benefCity,
			'benefCountry' => $this->benefCountry,
			'remittanceInfo1' => $this->remittanceInfo1,
			'remittanceInfo2' => $this->remittanceInfo2,
			'remittanceInfo3' => $this->remittanceInfo3,
			'remittanceInfo4' => $this->remittanceInfo4,
			'detailsOfCharges' => $this->detailsOfCharges,
			'paymentReason' => $this->paymentReason,
		]);
	}

}
