<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Unit;

use DateTimeImmutable;
use GuzzleHttp\Psr7\Response;
use h4kuna\Fio\Exception\InvalidArgumentException;
use h4kuna\Fio\Exception\InvalidStateException;
use h4kuna\Fio\Exception\ServiceUnavailableException;
use h4kuna\Fio\Read\Transaction;
use h4kuna\Fio\Read\TransactionList;
use h4kuna\Fio\Tests\Fixtures\Data;
use h4kuna\Fio\Tests\Fixtures\Factory;
use h4kuna\Fio\Tests\Fixtures\HttpClient;
use h4kuna\Fio\Tests\Fixtures\MyTransaction;
use h4kuna\Fio\Tests\Fixtures\MyTransactionFactory;
use h4kuna\Fio\Utils\Fio;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use function assert;
use function date;
use function iterator_to_array;
use function serialize;
use function str_replace;
use function strlen;
use function unserialize;

final class FioReadTest extends TestCase
{

	public function testMovements(): void
	{
		$client = self::client('2015-01-01-2015-04-16-transactions.json');
		$list = Factory::create($client)->createFioRead()->movements(1_420_070_400, '2015-04-16');

		self::assertSame('periods/' . Factory::Token . '/2015-01-01/2015-04-16/transactions.json', self::path($client));
		self::assertCount(10, $list);
		$transactions = iterator_to_array($list);
		self::assertCount(10, $transactions);

		$transaction = $transactions[1];
		self::assertInstanceOf(Transaction::class, $transaction);
		self::assertSame(7_139_752_766, $transaction->moveId);
		self::assertSame('CZK', $transaction->currency);
	}

	public function testMovementsEmpty(): void
	{
		$list = Factory::create(self::client('2011-01-01-2011-01-02-transactions.json'))
			->createFioRead()
			->movements('2011-01-01', '2011-01-02');

		self::assertCount(0, $list);
		self::assertSame([], iterator_to_array($list));
	}

	public function testMovementId(): void
	{
		$client = self::client('2015-2-transactions.json');
		$list = Factory::create($client)->createFioRead('bar')->movementId(2, 2015);

		self::assertSame('by-id/hgfedcba/2015/2/transactions.json', self::path($client));

		$info = $list->getInfo();
		self::assertSame('2000282668', $info->accountId);
		self::assertSame('2010', $info->bankId);
		self::assertSame('CZK', $info->currency);
		self::assertSame('CZ0620100000002000282668', $info->iban);
		self::assertSame('FIOBCZPPXXX', $info->bic);
		self::assertSame(4_102.04, $info->openingBalance);
		self::assertSame(100.26, $info->closingBalance);
		self::assertEquals(new DateTimeImmutable('2015-02-01 00:00:00 +0100'), $info->dateStart);
		self::assertEquals(new DateTimeImmutable('2015-02-28 00:00:00 +0100'), $info->dateEnd);
		self::assertSame(2_015, $info->yearList);
		self::assertSame(2, $info->idList);
		self::assertSame(7_142_478_437, $info->idFrom);
		self::assertSame(7_149_201_886, $info->idTo);
		self::assertNull($info->idLastDownload);

		$transaction = iterator_to_array($list)[0];
		self::assertInstanceOf(Transaction::class, $transaction);
		self::assertSame(7_142_478_437, $transaction->moveId);
		self::assertSame(-4_002.0, $transaction->amount);
		self::assertSame('2000242017', $transaction->toAccount);
		self::assertSame('2010', $transaction->bankCode);
		self::assertSame('', $transaction->specificSymbol);
		self::assertSame('pujčka', $transaction->comment);
		self::assertEquals(new DateTimeImmutable('2015-02-06 00:00:00 +0100'), $transaction->moveDate);
	}

	public function testMovementIdCurrentYear(): void
	{
		$client = self::client('2015-2-transactions.json');
		Factory::create($client)->createFioRead()->movementId(2);

		self::assertSame('by-id/' . Factory::Token . '/' . date('Y') . '/2/transactions.json', self::path($client));
	}

	public function testLastDownload(): void
	{
		$client = self::client('last-transactions.json');
		$list = Factory::create($client)->createFioRead()->lastDownload();

		self::assertSame('last/' . Factory::Token . '/transactions.json', self::path($client));
		self::assertCount(4, $list);
		self::assertSame(7_155_451_447, $list->getInfo()->idLastDownload);
	}

	public function testSetLastId(): void
	{
		$client = new HttpClient(new Response());
		Factory::create($client)->createFioRead()->setLastId(7_155_451_447);

		self::assertSame('set-last-id/' . Factory::Token . '/7155451447/', self::path($client));
	}

	public function testSetLastDate(): void
	{
		$client = new HttpClient(new Response());
		Factory::create($client)->createFioRead()->setLastDate('2015-04-16');

		self::assertSame('set-last-date/' . Factory::Token . '/2015-04-16/', self::path($client));
	}

	public function testInvalidDate(): void
	{
		$fioRead = Factory::create(new HttpClient())->createFioRead();

		$this->expectException(InvalidArgumentException::class);
		$fioRead->movements('foo');
	}

	public function testSerialization(): void
	{
		$list = Factory::create(self::client('last-transactions.json'))->createFioRead()->lastDownload();

		$copy = unserialize(serialize($list));
		assert($copy instanceof TransactionList);

		self::assertEquals($list->getInfo(), $copy->getInfo());
		self::assertCount(4, $copy);
		self::assertEquals(iterator_to_array($list), iterator_to_array($copy));
	}

	public function testUnserializeOldVersion(): void
	{
		$class = TransactionList::class;

		$this->expectException(InvalidStateException::class);
		unserialize('O:' . strlen($class) . ":\"$class\":2:{s:4:\"info\";O:8:\"stdClass\":0:{}s:12:\"transactions\";a:0:{}}");
	}

	public function testCustomTransactionClass(): void
	{
		$list = Factory::create(self::client('2015-01-01-2015-04-16-transactions.json'), new MyTransactionFactory())
			->createFioRead()
			->movements();

		$match = false;
		foreach ($list as $transaction) {
			assert($transaction instanceof MyTransaction);
			if ($transaction->amount === 0.25) {
				self::assertSame('0000', $transaction->bankCode);
				self::assertSame('', $transaction->toAccount);
				$match = true;
			}
		}

		self::assertTrue($match);
	}

	/**
	 * @return array<string, array{string}>
	 */
	public static function provideUnexpectedResponse(): array
	{
		$info = '"info": {"accountId": "1", "bankId": "2010", "currency": "CZK", "iban": "", "bic": ""}';

		return [
			'empty body' => [''],
			'invalid json' => ['this is not json'],
			'not an object' => ['[]'],
			'missing statement' => ['{"foo": 1}'],
			'statement is null' => ['{"accountStatement": null}'],
			'statement is not an object' => ['{"accountStatement": []}'],
			'missing info' => ['{"accountStatement": {}}'],
			'empty info' => ['{"accountStatement": {"info": {}}}'],
			'invalid balance' => ['{"accountStatement": {' . str_replace('""}', '"", "openingBalance": "1"}', $info) . '}}'],
			'invalid id' => ['{"accountStatement": {' . str_replace('""}', '"", "idFrom": "1"}', $info) . '}}'],
			'invalid type of date' => ['{"accountStatement": {' . str_replace('""}', '"", "dateStart": 1}', $info) . '}}'],
			'invalid date' => ['{"accountStatement": {' . str_replace('""}', '"", "dateStart": "foo"}', $info) . '}}'],
			'invalid list' => ["{\"accountStatement\": {{$info}, \"transactionList\": []}}"],
			'invalid transactions' => ["{\"accountStatement\": {{$info}, \"transactionList\": {\"transaction\": 1}}}"],
			'invalid transaction' => ["{\"accountStatement\": {{$info}, \"transactionList\": {\"transaction\": [1]}}}"],
			'invalid date of transaction' => ["{\"accountStatement\": {{$info}, \"transactionList\": {\"transaction\": [{}]}}}"],
		];
	}

	#[DataProvider('provideUnexpectedResponse')]
	public function testUnexpectedResponse(string $body): void
	{
		$fioRead = Factory::create(new HttpClient(new Response(body: $body)))->createFioRead();

		$this->expectException(ServiceUnavailableException::class);
		iterator_to_array($fioRead->movements());
	}

	public function testMissingTransactionList(): void
	{
		$body = '{"accountStatement": {"info": {"accountId": "1", "bankId": "2010", "currency": "CZK", "iban": "", "bic": "", "openingBalance": 1}}}';
		$list = Factory::create(new HttpClient(new Response(body: $body)))->createFioRead()->movements();

		self::assertCount(0, $list);
		self::assertSame(1.0, $list->getInfo()->openingBalance);
		self::assertNull($list->getInfo()->dateStart);
	}

	private static function client(string $file): HttpClient
	{
		return new HttpClient(new Response(headers: ['Content-Type' => 'application/json;charset=UTF-8'], body: Data::load($file)));
	}

	private static function path(HttpClient $client): string
	{
		return str_replace(Fio::REST_URL, '', (string) $client->requests[0]->getUri());
	}

}
