<?php declare(strict_types = 1);

namespace h4kuna\Fio\Read;

use Countable;
use Generator;
use h4kuna\Fio\Exception\InvalidStateException;
use h4kuna\Fio\Exception\ServiceUnavailableException;
use IteratorAggregate;
use Nette\Utils\Json;
use Nette\Utils\JsonException;
use Override;
use stdClass;
use function assert;
use function count;
use function is_array;
use function is_int;
use function is_object;

/**
 * @implements IteratorAggregate<int, Transaction>
 */
final class TransactionList implements Countable, IteratorAggregate
{

	/**
	 * @param array<int|string, mixed> $transactions
	 */
	private function __construct(
		private Info $info,
		private array $transactions,
		private ?TransactionFactory $transactionFactory,
	)
	{
	}

	/**
	 * @throws ServiceUnavailableException
	 */
	public static function fromJson(
		string $content,
		TransactionFactory $transactionFactory,
	): self
	{
		try {
			$json = Json::decode($content);
		} catch (JsonException $e) {
			throw ServiceUnavailableException::forInvalidJson($content, $e);
		}

		if (!$json instanceof stdClass) {
			throw ServiceUnavailableException::forMissingStatement($content);
		}

		$statement = $json->accountStatement ?? null;
		if (!$statement instanceof stdClass) {
			throw ServiceUnavailableException::forMissingStatement($content);
		}

		$info = $statement->info ?? null;
		if (!$info instanceof stdClass) {
			throw ServiceUnavailableException::forInvalidValue('info');
		}

		return new self(Info::fromResponse($info), self::extractTransactions($statement), $transactionFactory);
	}

	public function getInfo(): Info
	{
		return $this->info;
	}

	/**
	 * @throws ServiceUnavailableException
	 */
	#[Override]
	public function getIterator(): Generator
	{
		foreach ($this->transactions as $k => $item) {
			if ($this->transactionFactory === null) { // unserialized
				yield $k => $item;
				continue;
			}

			if (!$item instanceof stdClass) {
				throw ServiceUnavailableException::forInvalidValue('transaction');
			}
			yield $k => $this->transactionFactory->create($item);
		}
	}

	#[Override]
	public function count(): int
	{
		return count($this->transactions);
	}

	/**
	 * @return array<string, mixed>
	 *
	 * @throws ServiceUnavailableException
	 */
	public function __serialize(): array
	{
		$transactions = [];
		foreach ($this as $k => $transaction) {
			assert(is_int($k) && is_object($transaction));
			if (isset($transaction->original)) {
				$transaction->original = null;
			}
			$transactions[$k] = $transaction;
		}

		return [
			'info' => $this->info,
			'transactions' => $transactions,
		];
	}

	/**
	 * @param array<string, mixed> $data
	 *
	 * @throws InvalidStateException
	 */
	public function __unserialize(array $data): void
	{
		$info = $data['info'] ?? null;
		$transactions = $data['transactions'] ?? null;
		if (!$info instanceof Info || is_array($transactions) === false) {
			throw InvalidStateException::forSerializedList();
		}

		$this->info = $info;
		$this->transactions = $transactions;
		$this->transactionFactory = null;
	}

	/**
	 * @return array<int|string, mixed>
	 *
	 * @throws ServiceUnavailableException
	 */
	private static function extractTransactions(stdClass $statement): array
	{
		$transactionList = $statement->transactionList ?? null;
		if ($transactionList === null) { // no movements
			return [];
		}

		if (!$transactionList instanceof stdClass) {
			throw ServiceUnavailableException::forInvalidValue('transactionList');
		}

		$transactions = $transactionList->transaction ?? [];
		if (is_array($transactions) === false) {
			throw ServiceUnavailableException::forInvalidValue('transaction');
		}

		return $transactions;
	}

}
