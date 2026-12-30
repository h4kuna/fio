<?php declare(strict_types = 1);

namespace h4kuna\Fio\Pay;

use Override;

interface Response
{

	public function isOk(): bool;

	public function status(): string;

	public function code(): int;

	/**
	 * @return array<int, string>
	 */
	public function errorMessages(): array;

	#[Override]
	public function __toString(): string;

}
