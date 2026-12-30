<?php declare(strict_types = 1);

namespace h4kuna\Fio\Exceptions;

use RuntimeException;
use function sprintf;

final class QueueLimit extends RuntimeException
{

	private function __construct(string $message)
	{
		parent::__construct($message);
	}

	public static function forAttempts(int $attempts): self
	{
		return new self(sprintf('The server responded with HTTP status 409 to %d requests. Too many requests in a short time interval.', $attempts));
	}

}
