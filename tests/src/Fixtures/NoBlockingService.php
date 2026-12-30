<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Fixtures;

use Closure;
use h4kuna\Fio\Contracts\RequestBlockingServiceContract;
use Override;
use Psr\Http\Message\ResponseInterface;

final class NoBlockingService implements RequestBlockingServiceContract
{

	#[Override]
	public function synchronize(
		string $token,
		Closure $callback,
	): ?ResponseInterface
	{
		return $callback();
	}

}
