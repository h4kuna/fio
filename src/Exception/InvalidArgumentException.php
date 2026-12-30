<?php declare(strict_types = 1);

namespace h4kuna\Fio\Exception;

use InvalidArgumentException as PhpInvalidArgumentException;
use Nette\Utils\Strings;
use Throwable;
use function implode;
use function in_array;
use function intval;
use function mb_strlen;
use function sprintf;
use function strlen;
use function strtoupper;

final class InvalidArgumentException extends PhpInvalidArgumentException
{

	private function __construct(
		string $message,
		?Throwable $previous = null,
	)
	{
		parent::__construct($message, 0, $previous);
	}

	public static function forDate(Throwable $previous): self
	{
		return new self($previous->getMessage(), $previous);
	}

	public static function forUnknownAlias(string $alias): self
	{
		return new self("This account alias does not exists: $alias");
	}

	public static function forDuplicateAlias(string $alias): self
	{
		return new self("This alias already exists: $alias");
	}

	public static function forMissingAccountKey(
		string $key,
		string|int $alias,
	): self
	{
		return new self(sprintf('Key "%s" is required for alias "%s".', $key, $alias));
	}

	public static function forInternationalAccount(): self
	{
		return new self('Account must have format account[/code].');
	}

	public static function forNationalAccount(): self
	{
		return new self('Account must have format [prefix-]account[/code].');
	}

	public static function forAccountLength(): self
	{
		return new self('Account max length is 16 chars.');
	}

	public static function forBankCode(): self
	{
		return new self('Code must have 4 chars length.');
	}

	private static function forAmount(): self
	{
		return new self('Amount must by positive number.');
	}

	private static function forCurrency(): self
	{
		return new self('Currency code must match ISO 4217.');
	}

	private static function forCountry(): self
	{
		return new self('Look at to manual for country code section 6.3.3.');
	}

	public static function forMissingContent(): self
	{
		return new self('Is supported only filepath or file content. Or missing payments.');
	}

	public static function forMissingProperty(
		string $property,
		string $method,
	): self
	{
		return new self(sprintf('Missing property "%s" or method "%s" for set value.', $property, $method));
	}

	public static function forUnsupportedType(
		string $value,
		string $type,
	): self
	{
		return new self(sprintf('Values "%s" does not have support type "%s".', $value, $type));
	}

	public static function check(
		string $text,
		int $size,
	): string
	{
		if (mb_strlen($text) > $size) {
			throw new self(sprintf('Value "%s" is longer then allowed limit (%s).', $text, $size));
		}

		return $text;
	}

	public static function checkAmount(float $amount): float
	{
		if ($amount <= 0) {
			throw self::forAmount();
		}

		return $amount;
	}

	public static function checkCurrency(string $code): string
	{
		if (Strings::match($code, '/[a-z]{3}/i') === null) {
			throw self::forCurrency();
		}

		return strtoupper($code);
	}

	public static function checkCountry(string $country): string
	{
		$country = strtoupper($country);
		if (strlen($country) !== 2 && $country !== 'TCH') {
			throw self::forCountry();
		}

		return $country;
	}

	public static function checkRange(
		int|string $number,
		int $limit,
	): void
	{
		$check = intval($number);
		if ($check < 0 || $check > $limit) {
			throw new self(sprintf('Value is out of range "%s" must contain 1-%s positive digits.', $check, $limit));
		}
	}

	/**
	 * @param T $value
	 * @param array<T> $list
	 * @return T
	 *
	 * @template T of string|int
	 */
	public static function checkIsInList(
		string|int $value,
		array $list,
	): string|int
	{
		if (!in_array($value, $list, true)) {
			throw new self(sprintf('Value "%s" is not contained in list: [%s].', $value, implode(', ', $list)));
		}

		return $value;
	}

	public static function checkLength(
		string $text,
		int $limit,
	): string
	{
		if (strlen($text) !== $limit) {
			throw new self(sprintf('Value has not exact length "%s" this is "%s" with length "%s".', $limit, $text, strlen($text)));
		}

		return $text;
	}

}
