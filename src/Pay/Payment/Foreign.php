<?php declare(strict_types = 1);

namespace h4kuna\Fio\Pay\Payment;

interface Foreign extends Property
{

	public const int PAYMENT_STANDARD = 431_008;
	public const int PAYMENT_PRIORITY = 431_009;

}
