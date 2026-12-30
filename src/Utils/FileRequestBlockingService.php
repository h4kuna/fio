<?php declare(strict_types = 1);

namespace h4kuna\Fio\Utils;

use Closure;
use h4kuna\Dir\Dir;
use h4kuna\Dir\Exceptions\IOException;
use h4kuna\Fio\Contracts\RequestBlockingServiceContract;
use h4kuna\Fio\Exception\InvalidStateException;
use Nette\SafeStream\Wrapper;
use Override;
use Psr\Http\Message\ResponseInterface;
use function fclose;
use function fgets;
use function fopen;
use function fputs;
use function fseek;
use function ftruncate;
use function hash;
use function is_file;
use function sleep;
use function time;
use function touch;

final class FileRequestBlockingService implements RequestBlockingServiceContract
{

	/**
	 * @param int $waitTime - seconds
	 */
	public function __construct(
		private Dir $tempDir,
		private int $waitTime = 31,
	)
	{
	}

	#[Override]
	public function synchronize(
		string $token,
		Closure $callback,
	): ?ResponseInterface
	{
		$tempFile = $this->loadFileName($token);
		$file = self::createFileResource($tempFile);
		$sleep = $this->waitTime - (time() - ((int) fgets($file, 30)));
		if ($sleep > 0) {
			sleep($sleep);
		}

		try {
			$response = $callback();
		} finally {
			fseek($file, 0);
			ftruncate($file, 0);
			fputs($file, (string) time());
			fclose($file);
		}

		return $response;
	}

	/**
	 * @return resource
	 *
	 * @throws InvalidStateException
	 */
	private static function createFileResource(string $filePath)
	{
		if (is_file($filePath) === false) {
			touch($filePath);
		}
		$file = fopen(self::safeProtocol($filePath), 'r+');
		if ($file === false) {
			throw InvalidStateException::forLockFile($filePath);
		}

		return $file;
	}

	/**
	 * @throws InvalidStateException
	 */
	private function loadFileName(string $token): string
	{
		try {
			return $this->tempDir->filename(hash('sha256', $token));
		} catch (IOException $e) {
			throw InvalidStateException::fromException($e);
		}
	}

	private static function safeProtocol(string $filename): string
	{
		return Wrapper::Protocol . "://$filename";
	}

}
