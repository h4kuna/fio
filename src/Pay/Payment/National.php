<?php declare(strict_types = 1);

namespace h4kuna\Fio\Pay\Payment;

use h4kuna\Fio\Exception\InvalidArgumentException;
use Override;

class National extends Property
{

	use Symbols;

	public const int PAYMENT_STANDARD = 431_001;
	public const int PAYMENT_PRIORITY = 431_005;
	public const int PAYMENT_COLLECTION = 431_022;

	private const array TYPES_PAYMENT = [self::PAYMENT_STANDARD, self::PAYMENT_PRIORITY, self::PAYMENT_COLLECTION];

	protected string $bankCode = '';

	protected string $messageForRecipient = '';

	protected int $paymentType = 0;


	public function setPaymentType(int $type): static
	{
		$this->paymentType = InvalidArgumentException::checkIsInList($type, self::TYPES_PAYMENT);

		return $this;
	}

	public function setMessage(string $message): static
	{
		$this->messageForRecipient = InvalidArgumentException::check($message, 140);

		return $this;
	}

	#[Override]
	public function setAccountTo(string $accountTo): static
	{
		$this->accountTo = $accountTo;

		return $this;
	}

	public function setBankCode(string $bankCode): static
	{
		$this->bankCode = $bankCode;

		return $this;
	}

	/**
	 * @return array<string, bool>
	 */
	#[Override]
	public function getExpectedProperty(): array
	{
		return [
			// key => mandatory,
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

}
