<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Unit\Nette;

use GuzzleHttp\Psr7\Response;
use h4kuna\Fio\Exceptions\LogicException;
use h4kuna\Fio\Nette\DI\FioExtension;
use h4kuna\Fio\Nette\FioFactory;
use h4kuna\Fio\Tests\Fixtures\Data;
use h4kuna\Fio\Tests\Fixtures\HttpClient;
use Nette\DI\Compiler;
use Nette\DI\Container;
use Nette\DI\ContainerLoader;
use PHPUnit\Framework\TestCase;
use function assert;
use function sys_get_temp_dir;
use function uniqid;

final class FioExtensionTest extends TestCase
{

	public function testNoAccount(): void
	{
		$fioFactory = self::createContainer([], [])->getByType(FioFactory::class);

		$this->expectException(LogicException::class);
		$fioFactory->createFioRead();
	}

	public function testOneAccount(): void
	{
		$container = self::createContainer(['account' => '123123/5050', 'token' => 'token_test'], []);
		$fioFactory = $container->getService('fio.factory');
		assert($fioFactory instanceof FioFactory);

		self::assertSame('123123', $fioFactory->createFioRead()->getAccount()->getAccount());
	}

	public function testMoreAccounts(): void
	{
		$fioFactory = self::createContainer([
			'accounts' => [
				'my' => ['account' => '123123/5050', 'token' => 'token_test'],
				'wife' => ['account' => '321654/0300', 'token' => 'wife_token'],
			],
		], [])->getByType(FioFactory::class);

		self::assertSame($fioFactory->createFioPay('my')->getAccount(), $fioFactory->createFioPay()->getAccount());
		self::assertSame('321654', $fioFactory->createFioPay('wife')->getAccount()->getAccount());
	}

	public function testRegisteredClientIsUsed(): void
	{
		$container = self::createContainer(['account' => '123123/5050', 'token' => 'token_test'], [
			'client' => ['type' => HttpClient::class, 'imported' => true],
		]);
		$client = new HttpClient(new Response(body: Data::load('last-transactions.json')));
		$container->addService('client', $client);

		self::assertCount(4, $container->getByType(FioFactory::class)->createFioRead()->lastDownload());
		self::assertCount(1, $client->requests);
	}

	/**
	 * @param array<string, mixed> $config
	 * @param array<string, mixed> $services
	 */
	private static function createContainer(
		array $config,
		array $services,
	): Container
	{
		$tempDir = sys_get_temp_dir() . '/' . uniqid('fio-nette', true);
		$class = (new ContainerLoader($tempDir, true))->load(static function (Compiler $compiler) use ($config, $services, $tempDir): null {
			$compiler->addExtension('fio', new FioExtension());
			$compiler->addConfig([
				'fio' => $config,
				'parameters' => ['tempDir' => $tempDir],
				'services' => $services,
			]);

			return null;
		}, $tempDir);

		return new $class();
	}

}
