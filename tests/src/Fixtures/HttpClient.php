<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Fixtures;

use h4kuna\Fio\Exceptions\LogicException;
use Override;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use function array_shift;

/**
 * Keeps the sent requests and reads their body like a real client.
 */
final class HttpClient implements ClientInterface
{

	/**
	 * @var list<RequestInterface>
	 */
	public array $requests = [];

	/**
	 * @var list<string>
	 */
	public array $bodies = [];

	/**
	 * @var array<ResponseInterface|ClientExceptionInterface>
	 */
	private array $responses;


	public function __construct(ResponseInterface|ClientExceptionInterface ...$responses)
	{
		$this->responses = $responses;
	}

	#[Override]
	public function sendRequest(RequestInterface $request): ResponseInterface
	{
		$this->requests[] = $request;
		$this->bodies[] = $request->getBody()->getContents();

		$response = array_shift($this->responses);
		if ($response === null) {
			throw new LogicException('No response is prepared.');
		}

		if ($response instanceof ClientExceptionInterface) {
			throw $response;
		}

		return $response;
	}

}
