<?php declare(strict_types = 1);

namespace h4kuna\Fio\Pay\Payment;

use IteratorAggregate;
use Stringable;

/**
 * Iterates names and values of elements for the xml, the order is important.
 *
 * @extends IteratorAggregate<string, float|int|string|Stringable>
 */
interface Property extends IteratorAggregate
{

	/**
	 * @return array<string, bool> name => is mandatory
	 */
	public function getExpectedProperty(): array;

	public function getStartXmlElement(): string;

}
