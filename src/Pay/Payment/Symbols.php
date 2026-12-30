<?php declare(strict_types = 1);

namespace h4kuna\Fio\Pay\Payment;

use h4kuna\Fio\Exception\InvalidArgumentException;

trait Symbols
{

	private string $ks = '';

	private string $vs = '';

	private string $ss = '';


	/**
	 * @param string $ks - int is deprecated
	 */
	public function setConstantSymbol(int|string $ks): self
	{
		InvalidArgumentException::checkRange($ks, 9999);
		$this->ks = (string) $ks;

		return $this;
	}

	/**
	 * @param string $vs - int is deprecated
	 */
	public function setVariableSymbol(int|string $vs): self
	{
		InvalidArgumentException::checkRange($vs, 9_999_999_999);
		$this->vs = (string) $vs;

		return $this;
	}

	/**
	 * @param string $ss - int is deprecated
	 */
	public function setSpecificSymbol(int|string $ss): self
	{
		InvalidArgumentException::checkRange($ss, 9_999_999_999);
		$this->ss = (string) $ss;

		return $this;
	}

}
