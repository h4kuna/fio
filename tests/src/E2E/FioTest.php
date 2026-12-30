<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\E2E;

use h4kuna\Fio\FioFactory;
use PHPUnit\Framework\TestCase;
use function is_file;
use function iterator_to_array;
use function parse_ini_file;
use function reset;

/**
 * It needs the file account.ini, see account.ini.example. The bank allows one request per 30 seconds.
 */
final class FioTest extends TestCase
{

	private const string Ini = __DIR__ . '/account.ini';


	public function testReadAndRefusedPayment(): void
	{
		if (is_file(self::Ini) === false) {
			self::markTestSkipped('Missing config file.');
		}

		/** @var non-empty-array<array{token: string, account: string}> $accounts */
		$accounts = parse_ini_file(self::Ini, true);
		$account = reset($accounts);
		$fioFactory = new FioFactory($accounts);

		$movements = $fioFactory->createFioRead()->movements('-14 days');
		self::assertSame($account['account'], $movements->getInfo()->accountId);
		self::assertCount($movements->count(), iterator_to_array($movements));

		$fioPay = $fioFactory->createFioPay();
		$fioPay->createNational(100, $account['account'] . '/2010'); // to the same account, the bank refuses it
		$response = $fioPay->send();

		self::assertFalse($response->isOk());
		self::assertSame(1, $response->code());
		self::assertSame([108 => 'Číslo účtu příjemce je identické s číslem účtu plátce.'], $response->errorMessages());
	}

}
