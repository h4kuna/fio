<?php declare(strict_types = 1);

namespace h4kuna\Fio\Exception;

final class LowAuthorizationException extends ServiceUnavailableException
{

	public static function forContent(
		string $content,
		int $statusCode,
	): self
	{
		return new self($content, $statusCode, null);
	}

}
