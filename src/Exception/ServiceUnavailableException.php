<?php declare(strict_types = 1);

namespace h4kuna\Fio\Exception;

use Nette\Utils\Strings;
use Throwable;
use function sprintf;

class ServiceUnavailableException extends RuntimeException
{

	private const int MaxContentLength = 250;


	final protected function __construct(
		string $message,
		int $code,
		?Throwable $previous,
	)
	{
		parent::__construct($message, $previous);
		$this->code = $code;
	}

	public static function fromException(Throwable $exception): self
	{
		return new self($exception->getMessage(), (int) $exception->getCode(), $exception);
	}

	public static function forClientError(
		string $message,
		int $code,
	): self
	{
		return new self($message, $code, null);
	}

	public static function forStatusCode(
		int $statusCode,
		string $reasonPhrase,
		string $content,
	): self
	{
		$message = "$statusCode $reasonPhrase";
		if ($content !== '') {
			$message .= ': ' . Strings::truncate($content, self::MaxContentLength);
		}

		return new self($message, $statusCode, null);
	}

	public static function forBankError(
		string $status,
		int $code,
	): self
	{
		return new self($status, $code, null);
	}

	public static function forInvalidXml(
		string $content,
		Throwable $previous,
	): self
	{
		return new self(sprintf('Response is not valid XML: %s', Strings::truncate($content, self::MaxContentLength)), 0, $previous);
	}

	public static function forInvalidJson(
		string $content,
		Throwable $previous,
	): self
	{
		return new self(sprintf('Response is not valid JSON: %s', Strings::truncate($content, self::MaxContentLength)), 0, $previous);
	}

	public static function forMissingStatement(string $content): self
	{
		return new self(sprintf('Unexpected response, key "accountStatement" is missing: %s', Strings::truncate($content, self::MaxContentLength)), 0, null);
	}

	public static function forInvalidValue(string $name): self
	{
		return new self(sprintf('The response contains missing or invalid value "%s".', $name), 0, null);
	}

	public static function forInvalidDate(string $value): self
	{
		return new self(sprintf('The response contains invalid date "%s".', $value), 0, null);
	}

}
