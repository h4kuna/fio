<?php declare(strict_types = 1);

namespace h4kuna\Fio;

use GuzzleHttp\Client;
use GuzzleHttp\Psr7\HttpFactory;
use h4kuna\Dir\Dir;
use h4kuna\Dir\Exceptions\IOException;
use h4kuna\Dir\TempDir;
use h4kuna\Fio\Account\AccountCollection;
use h4kuna\Fio\Account\AccountCollectionFactory;
use h4kuna\Fio\Contracts\RequestBlockingServiceContract;
use h4kuna\Fio\Exception\InvalidStateException;
use h4kuna\Fio\Exception\LogicException;
use h4kuna\Fio\Http\FioClient;
use h4kuna\Fio\Pay\XMLFile;
use h4kuna\Fio\Read\TransactionFactory;
use h4kuna\Fio\Utils\FileRequestBlockingService;
use h4kuna\Fio\Utils\FioRequestFactory;
use Psr\Http\Client\ClientInterface;
use function class_exists;
use function is_string;

final readonly class FioFactory
{

	/**
	 * Timeouts in seconds for the built-in Guzzle client only.
	 *
	 * @internal
	 */
	public const array GuzzleOptions = [
		'timeout' => 60.0,
		'connect_timeout' => 5.0,
	];

	private AccountCollection $accountCollection;

	private ApiClient $apiClient;


	/**
	 * @param array<array{token?: string|null, account?: string|null}> $accounts
	 *
	 * @throws InvalidStateException
	 */
	public function __construct(
		array $accounts,
		string|Dir|RequestBlockingServiceContract $temp = 'fio',
		?ClientInterface $client = null,
		?FioRequestFactory $fioRequestFactory = null,
		?TransactionFactory $transactionFactory = null,
	)
	{
		$this->accountCollection = AccountCollectionFactory::create($accounts);
		$this->apiClient = new ApiClient(
			new FioClient(
				$client ?? self::createClient(),
				$fioRequestFactory ?? self::createRequestFactory(),
				$temp instanceof RequestBlockingServiceContract ? $temp : self::createRequestBlockingService($temp),
			),
			$transactionFactory ?? new TransactionFactory(),
		);
	}

	public function createFioRead(string $name = ''): FioRead
	{
		return new FioRead($this->apiClient, $this->accountCollection->account($name));
	}

	public function createFioPay(string $name = ''): FioPay
	{
		return new FioPay($this->apiClient, $this->accountCollection->account($name), new XMLFile());
	}

	/**
	 * @throws InvalidStateException
	 */
	private static function createRequestBlockingService(string|Dir $temp): RequestBlockingServiceContract
	{
		try {
			$dir = is_string($temp) ? new TempDir($temp) : $temp;

			return new FileRequestBlockingService($dir->create());
		} catch (IOException $e) {
			throw InvalidStateException::fromException($e);
		}
	}

	private static function createClient(): ClientInterface
	{
		if (class_exists(Client::class) === false) {
			throw new LogicException('Missing PSR-18 client, install the default one by: composer require guzzlehttp/guzzle');
		}

		return new Client(self::GuzzleOptions);
	}

	private static function createRequestFactory(): FioRequestFactory
	{
		$httpFactory = new HttpFactory();

		return new FioRequestFactory($httpFactory, $httpFactory);
	}

}
