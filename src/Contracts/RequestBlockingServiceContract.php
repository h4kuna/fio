<?php declare(strict_types = 1);

namespace h4kuna\Fio\Contracts;

use Closure;
use h4kuna\Fio\Exceptions\InvalidState;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Message\ResponseInterface;

interface RequestBlockingServiceContract
{

	/**
	 * @param Closure(): ?ResponseInterface $callback
	 *
	 * @param-immediately-invoked-callable $callback
	 * @throws ClientExceptionInterface
	 * @throws InvalidState
	 */
	public function synchronize(
		string $token,
		Closure $callback,
	): ?ResponseInterface;

}
