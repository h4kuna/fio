<?php declare(strict_types = 1);

namespace h4kuna\Fio\Exception;

use function sprintf;

final class QueueLimitException extends RuntimeException
{

	public static function forAttempts(int $attempts): self
	{
		return new self(sprintf('The server responded with HTTP status 409 to %d requests. Too many requests in a short time interval.', $attempts));
	}

}
