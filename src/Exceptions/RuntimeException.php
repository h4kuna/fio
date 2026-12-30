<?php declare(strict_types = 1);

namespace h4kuna\Fio\Exceptions;

use RuntimeException as PhpRuntimeException;
use Throwable;

abstract class RuntimeException extends PhpRuntimeException
{

	protected function __construct(
		string $message = '',
		?Throwable $previous = null,
	)
	{
		parent::__construct($message, (int) $previous?->getCode(), $previous);
	}

}
