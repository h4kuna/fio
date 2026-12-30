<?php declare(strict_types = 1);

namespace h4kuna\Fio\Nette\DI;

use GuzzleHttp\Client;
use GuzzleHttp\Psr7\HttpFactory;
use h4kuna\Dir\TempDir;
use h4kuna\Fio\Account\AccountCollection;
use h4kuna\Fio\Account\AccountCollectionFactory;
use h4kuna\Fio\ApiClient;
use h4kuna\Fio\Contracts\RequestBlockingServiceContract;
use h4kuna\Fio\Exceptions\LogicException;
use h4kuna\Fio\FioFactory as CoreFioFactory;
use h4kuna\Fio\Http\FioClient;
use h4kuna\Fio\Nette\FioFactory;
use h4kuna\Fio\Read\TransactionFactory;
use h4kuna\Fio\Utils\FileRequestBlockingService;
use h4kuna\Fio\Utils\FioRequestFactory;
use Nette\DI\CompilerExtension;
use Nette\DI\Definitions\Statement;
use Nette\Schema\Expect;
use Nette\Schema\Schema;
use Override;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use function assert;
use function class_exists;
use function is_string;

/**
 * @property-read Config $config
 */
final class FioExtension extends CompilerExtension
{

	public function __construct(private readonly ?string $tempDir = null)
	{
	}

	#[Override]
	public function getConfigSchema(): Schema
	{
		$tempDir = $this->tempDir ?? $this->getContainerBuilder()->parameters['tempDir'] ?? '';
		assert(is_string($tempDir));

		if ($tempDir !== '') {
			$tempDir .= '/';
		}
		$tempDir .= 'h4kuna/fio';

		$config = new Config();
		$config->tempDir = $tempDir;

		return Expect::from($config);
	}

	#[Override]
	public function loadConfiguration(): void
	{
		$builder = $this->getContainerBuilder();

		$builder->addDefinition($this->prefix('accounts'))
			->setFactory([AccountCollectionFactory::class, 'create'], [$this->accounts()])
			->setType(AccountCollection::class)
			->setAutowired(false);

		$builder->addDefinition($this->prefix('transaction.factory'))
			->setFactory(TransactionFactory::class)
			->setAutowired(false);

		$builder->addDefinition($this->prefix('request.blocking'))
			->setType(RequestBlockingServiceContract::class)
			->setFactory(FileRequestBlockingService::class, [
				new Statement([new Statement(TempDir::class, [$this->config->tempDir]), 'create']),
			])
			->setAutowired(false);

		$builder->addDefinition($this->prefix('api.client'))
			->setFactory(ApiClient::class, [
				new Statement(FioClient::class, [
					$this->prefix('@http.client'),
					new Statement(FioRequestFactory::class, [
						$this->prefix('@http.request.factory'),
						$this->prefix('@http.stream.factory'),
					]),
					$this->prefix('@request.blocking'),
				]),
				$this->prefix('@transaction.factory'),
			])
			->setAutowired(false);

		$builder->addDefinition($this->prefix('factory'))
			->setFactory(FioFactory::class, [
				$this->prefix('@api.client'),
				$this->prefix('@accounts'),
			]);
	}

	#[Override]
	public function beforeCompile(): void
	{
		if ($this->useRegistered('http.client', ClientInterface::class) === false) {
			if (class_exists(Client::class) === false) {
				throw new LogicException('Missing PSR-18 client, install the default one by: composer require guzzlehttp/guzzle');
			}

			$this->addHttpService('http.client', Client::class, [CoreFioFactory::GuzzleOptions]);
		}

		if ($this->useRegistered('http.request.factory', RequestFactoryInterface::class) === false) {
			$this->addHttpService('http.request.factory', HttpFactory::class, []);
		}

		if ($this->useRegistered('http.stream.factory', StreamFactoryInterface::class) === false) {
			$this->addHttpService('http.stream.factory', HttpFactory::class, []);
		}
	}

	/**
	 * @return array<array{account: string, token: string}>
	 */
	private function accounts(): array
	{
		if ($this->config->accounts !== []) {
			return $this->config->accounts;
		}

		if ($this->config->account === '' || $this->config->token === '') {
			return [];
		}

		return [
			'default' => [
				'account' => $this->config->account,
				'token' => $this->config->token,
			],
		];
	}

	/**
	 * @param class-string $type
	 */
	private function useRegistered(
		string $name,
		string $type,
	): bool
	{
		$builder = $this->getContainerBuilder();
		$service = $builder->getByType($type);
		if ($service === null) {
			return false;
		}

		$builder->addAlias($this->prefix($name), $service);

		return true;
	}

	/**
	 * @param class-string $class
	 * @param list<mixed> $arguments
	 */
	private function addHttpService(
		string $name,
		string $class,
		array $arguments,
	): void
	{
		$this->getContainerBuilder()
			->addDefinition($this->prefix($name))
			->setFactory($class, $arguments)
			->setAutowired(false);
	}

}
