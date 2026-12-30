<?php declare(strict_types = 1);

namespace h4kuna\Fio\Exceptions;

use RuntimeException;
use Throwable;

final class InvalidState extends RuntimeException
{

	private function __construct(
		string $message,
		?Throwable $previous,
	)
	{
		parent::__construct($message, 0, $previous);
	}

	public static function forMissingAccount(): self
	{
		return new self('Missing account, let\'s fill in configuration.', null);
	}

	public static function forLockFile(string $path): self
	{
		return new self("Open file is failed $path", null);
	}

	public static function fromException(Throwable $previous): self
	{
		return new self($previous->getMessage(), $previous);
	}

	public static function forEmptyXml(): self
	{
		return new self('First you must call setData(), the content can be read only once.', null);
	}

	public static function forSerializedList(): self
	{
		return new self('The transaction list was serialized by an incompatible version of h4kuna/fio.', null);
	}

}
