<?php declare(strict_types = 1);

namespace h4kuna\Fio\Pay\Payment;

use ArrayIterator;
use DateTimeInterface;
use h4kuna\Fio\Account\FioAccount;
use h4kuna\Fio\Exception\InvalidArgumentException;
use h4kuna\Fio\Utils\Fio;
use Override;

/**
 * Payment to a Czech or Slovak account.
 */
final class National implements Property
{

	use Symbols;

	public const int PAYMENT_STANDARD = 431_001;
	public const int PAYMENT_PRIORITY = 431_005;
	public const int PAYMENT_COLLECTION = 431_022;

	private const array TYPES_PAYMENT = [self::PAYMENT_STANDARD, self::PAYMENT_PRIORITY, self::PAYMENT_COLLECTION];

	private string $currency = 'CZK';

	private float $amount = 0.0;

	private string $accountTo = '';

	private string $date;

	private string $comment = '';

	private int $paymentReason = 0;

	private string $bankCode = '';

	private string $messageForRecipient = '';

	private int $paymentType = 0;


	public function __construct(private readonly FioAccount $accountFrom)
	{
		$this->date = Fio::date('now');
	}

	public function setAmount(float $amount): self
	{
		$this->amount = InvalidArgumentException::checkAmount($amount);

		return $this;
	}

	public function setAccountTo(string $accountTo): self
	{
		$this->accountTo = $accountTo;

		return $this;
	}

	public function setBankCode(string $bankCode): self
	{
		$this->bankCode = $bankCode;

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

	public function setMessage(string $message): self
	{
		$this->messageForRecipient = InvalidArgumentException::check($message, 140);

		return $this;
	}

	public function setPaymentType(int $type): self
	{
		$this->paymentType = InvalidArgumentException::checkIsInList($type, self::TYPES_PAYMENT);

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
			'bankCode' => true,
			'ks' => false,
			'vs' => false,
			'ss' => false,
			'date' => true,
			'messageForRecipient' => false,
			'comment' => false,
			'paymentReason' => false,
			'paymentType' => false,
		];
	}

	#[Override]
	public function getStartXmlElement(): string
	{
		return 'DomesticTransaction';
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
			'bankCode' => $this->bankCode,
			'ks' => $this->ks,
			'vs' => $this->vs,
			'ss' => $this->ss,
			'date' => $this->date,
			'messageForRecipient' => $this->messageForRecipient,
			'comment' => $this->comment,
			'paymentReason' => $this->paymentReason,
			'paymentType' => $this->paymentType,
		]);
	}

}
