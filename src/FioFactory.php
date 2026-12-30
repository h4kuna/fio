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
use h4kuna\Fio\Exceptions\InvalidState;
use h4kuna\Fio\Exceptions\MissingDependency;
use h4kuna\Fio\Http\FioClient;
use h4kuna\Fio\Pay\XMLFile;
use h4kuna\Fio\Read\TransactionFactory;
use h4kuna\Fio\Utils\FileRequestBlockingService;
use h4kuna\Fio\Utils\FioRequestFactory;
use Psr\Http\Client\ClientInterface;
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
	 * @param array<array{token: string, account: string}> $accounts
	 *
	 * @throws InvalidState
	 * @throws MissingDependency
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

	/**
	 * @throws InvalidState no account is defined
	 */
	public function createFioRead(string $name = ''): FioRead
	{
		return new FioRead($this->apiClient, $this->accountCollection->account($name));
	}

	/**
	 * @throws InvalidState no account is defined
	 */
	public function createFioPay(string $name = ''): FioPay
	{
		return new FioPay($this->apiClient, $this->accountCollection->account($name), new XMLFile());
	}

	/**
	 * @throws InvalidState
	 */
	private static function createRequestBlockingService(string|Dir $temp): RequestBlockingServiceContract
	{
		try {
			$dir = is_string($temp) ? new TempDir($temp) : $temp;

			return new FileRequestBlockingService($dir->create());
		} catch (IOException $e) {
			throw InvalidState::fromException($e);
		}
	}

	/**
	 * @throws MissingDependency
	 */
	private static function createClient(): ClientInterface
	{
		MissingDependency::checkGuzzlehttp();

		return new Client(self::GuzzleOptions);
	}

	private static function createRequestFactory(): FioRequestFactory
	{
		$httpFactory = new HttpFactory();

		return new FioRequestFactory($httpFactory, $httpFactory);
	}

}
