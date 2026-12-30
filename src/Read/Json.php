<?php declare(strict_types = 1);

namespace h4kuna\Fio\Read;

use h4kuna\Fio\Exceptions\LowAuthorization;
use h4kuna\Fio\Exceptions\ServiceUnavailable;
use h4kuna\Fio\Utils\Fio;
use Nette\Utils\Json as NetteJson;
use Nette\Utils\JsonException;
use Nette\Utils\Strings;
use Psr\Http\Message\ResponseInterface;
use stdClass;
use function sprintf;

/* readonly */ class Json implements Reader
{

	public function __construct(private ?TransactionFactory $transactionFactory = null)
	{
	}

	public function getExtension(): string
	{
		return self::JSON;
	}

	public function create(ResponseInterface $response): TransactionList
	{
		$content = Fio::getContents($response);

		if ($response->getStatusCode() === 422) {
			throw new LowAuthorization($content, $response->getStatusCode());
		}

		if ($content === '') {
			$content = '{}';
		}

		try {
			$json = NetteJson::decode($content);
		} catch (JsonException $e) {
			throw new ServiceUnavailable(sprintf('%s: %s', $e->getMessage(), $content), 0, $e);
		}

		$accountStatement = $json instanceof stdClass ? $json->accountStatement ?? null : null;
		if (!$accountStatement instanceof stdClass) {
			throw new ServiceUnavailable(sprintf('Unexpected response, key "accountStatement" is missing: %s', Strings::truncate($content, 250)));
		}

		return new TransactionList($accountStatement, $this->transactionFactory);
	}

}
