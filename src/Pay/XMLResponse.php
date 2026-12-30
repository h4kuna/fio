<?php declare(strict_types = 1);

namespace h4kuna\Fio\Pay;

use h4kuna\Fio\Exception\ServiceUnavailableException;
use Override;
use SimpleXMLElement;
use Throwable;
use function array_key_exists;
use function libxml_clear_errors;
use function libxml_use_internal_errors;

class XMLResponse implements Response
{

	private SimpleXMLElement $xml;


	/**
	 * @throws ServiceUnavailableException
	 */
	public function __construct(string $xml)
	{
		$useErrors = libxml_use_internal_errors(true);
		try {
			$this->xml = new SimpleXMLElement($xml);
		} catch (Throwable $e) {
			throw ServiceUnavailableException::forInvalidXml($xml, $e);
		} finally {
			libxml_clear_errors();
			libxml_use_internal_errors($useErrors);
		}
	}

	#[Override]
	public function isOk(): bool
	{
		return $this->status() === 'ok' && $this->code() === 0;
	}

	/**
	 * READ XML ****************************************************************
	 * *************************************************************************
	 */
	public function getXml(): SimpleXMLElement
	{
		return $this->xml;
	}

	#[Override]
	public function code(): int
	{
		return (int) $this->getValue('result/errorCode');
	}

	public function getIdInstruction(): string
	{
		return $this->getValue('result/idInstruction');
	}

	#[Override]
	public function status(): string
	{
		return $this->getValue('result/status');
	}

	/**
	 * @return array<int, string>
	 */
	#[Override]
	public function errorMessages(): array
	{
		$errorMessages = [];
		/** @var array<SimpleXMLElement> $messages */
		$messages = $this->getXml()->xpath('ordersDetails/detail/messages');
		foreach ($messages as $message) {
			foreach ($message as $item) {
				if (isset($item['errorCode'])) {
					$errorMessages[(int) $item['errorCode']] = (string) $item;
				} else {
					$errorMessages[] = (string) $item;
				}
			}
		}

		return $errorMessages;
	}

	private function getValue(string $path): string
	{
		$val = $this->getXml()->xpath($path . '/text()');
		if ($val === false || $val === null || !array_key_exists(0, $val)) {
			return '';
		}

		return (string) $val[0];
	}

	public function saveXML(string $fileName): void
	{
		$this->getXml()->saveXML($fileName);
	}

	#[Override]
	public function __toString(): string
	{
		return (string) $this->xml->asXML();
	}

}
