<?php declare(strict_types = 1);

namespace h4kuna\Fio\Exceptions;

final class LowAuthorization extends ServiceUnavailable
{

	public static function forContent(
		string $content,
		int $statusCode,
	): self
	{
		return new self($content, $statusCode, null);
	}

}
