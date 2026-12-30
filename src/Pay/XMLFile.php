<?php declare(strict_types = 1);

namespace h4kuna\Fio\Pay;

use h4kuna\Fio\Exceptions\LogicException;
use h4kuna\Fio\Pay\Payment\Property;
use Stringable;
use XMLWriter;
use function assert;
use function is_scalar;

class XMLFile
{

	private ?XMLWriter $xml = null;


	public function setData(Property $data): self
	{
		$xml = $this->xml ??= self::createEmptyXml();
		$elements = $data->getExpectedProperty();
		$xml->startElement($data->getStartXmlElement());
		foreach ($data as $node => $value) {
			if ($value === false || $value === null || $value === '' || $value === 0 || $value === 0.0) {
				if ($elements[$node] === false) {
					continue;
				}
				$value = '';
			}

			assert(is_scalar($value) || $value instanceof Stringable);
			$xml->startElement($node);
			$xml->text((string) $value);
			$xml->endElement();
		}
		$xml->endElement();

		return $this;
	}

	public function getXml(): string
	{
		if ($this->xml === null) {
			throw new LogicException('First you must call setData(), the content can be read only once.');
		}

		$this->xml->endDocument();
		$xml = $this->xml->outputMemory();
		$this->xml = null;

		return $xml;
	}

	private static function createEmptyXml(): XMLWriter
	{
		$xml = new XMLWriter();
		$xml->openMemory();
		$xml->startDocument('1.0', 'UTF-8');
		$xml->startElement('Import');
		$xml->writeAttribute('xmlns:xsi', 'http://www.w3.org/2001/XMLSchema-instance');
		$xml->writeAttribute('xsi:noNamespaceSchemaLocation', 'http://www.fio.cz/schema/importIB.xsd');
		$xml->startElement('Orders');

		return $xml;
	}

}
