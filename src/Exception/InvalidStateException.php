<?php declare(strict_types = 1);

namespace h4kuna\Fio\Exception;

use Throwable;

final class InvalidStateException extends RuntimeException
{

	public static function forLockFile(string $path): self
	{
		return new self("Open file is failed $path");
	}

	public static function fromException(Throwable $previous): self
	{
		return new self($previous->getMessage(), $previous);
	}

	public static function forSerializedList(): self
	{
		return new self('The transaction list was serialized by an incompatible version of h4kuna/fio.');
	}

}
