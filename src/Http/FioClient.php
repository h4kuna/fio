<?php declare(strict_types = 1);

namespace h4kuna\Fio\Http;

use h4kuna\Fio\Contracts\RequestBlockingServiceContract;
use h4kuna\Fio\Exception\InvalidStateException;
use h4kuna\Fio\Exception\LowAuthorizationException;
use h4kuna\Fio\Exception\QueueLimitException;
use h4kuna\Fio\Exception\ServiceUnavailableException;
use h4kuna\Fio\Pay\XMLResponse;
use h4kuna\Fio\Utils\Fio;
use h4kuna\Fio\Utils\FioRequestFactory;
use Nette\Utils\Strings;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use RuntimeException;
use SensitiveParameter;
use function str_contains;
use function str_replace;

/**
 * Sends requests, one at a time for each token, and returns the body of the response.
 */
final readonly class FioClient
{

	private const int MaxAttempts = 3;

	private const int StatusConflict = 409;
	private const int StatusLowAuthorization = 422;


	public function __construct(
		private ClientInterface $client,
		private FioRequestFactory $requestFactory,
		private RequestBlockingServiceContract $requestBlockingService,
	)
	{
	}

	/**
	 * @throws InvalidStateException
	 * @throws LowAuthorizationException
	 * @throws QueueLimitException
	 * @throws ServiceUnavailableException
	 */
	public function get(
		#[SensitiveParameter]
		string $token,
		string $path,
	): string
	{
		$response = $this->send($token, $this->requestFactory->get(Fio::REST_URL . $path));
		$content = self::getContents($response);

		if ($response->getStatusCode() === self::StatusLowAuthorization) {
			throw LowAuthorizationException::forContent($content, self::StatusLowAuthorization);
		}

		if (self::isSuccess($response) === false) {
			throw self::createStatusException($response, $token, $content);
		}

		if (self::isXml($response)) { // the bank reports an error by xml with the status 200
			$xmlResponse = new XMLResponse($content);
			throw ServiceUnavailableException::forBankError($xmlResponse->status(), $xmlResponse->code());
		}

		return $content;
	}

	/**
	 * @param array{token: string, type: string, lng: string} $params
	 * @param string $content filepath or content
	 *
	 * @throws InvalidStateException
	 * @throws QueueLimitException
	 * @throws ServiceUnavailableException
	 */
	public function post(
		#[SensitiveParameter]
		string $token,
		string $path,
		#[SensitiveParameter]
		array $params,
		string $content,
	): string
	{
		$response = $this->send($token, $this->requestFactory->post(Fio::REST_URL . $path, $params, $content));
		$responseContent = self::getContents($response);

		if (self::isSuccess($response) || self::isXml($response)) { // xml contains the reason why the payment was refused
			return $responseContent;
		}

		throw self::createStatusException($response, $token, $responseContent);
	}

	/**
	 * @throws InvalidStateException
	 * @throws QueueLimitException
	 * @throws ServiceUnavailableException
	 */
	private function send(
		#[SensitiveParameter]
		string $token,
		RequestInterface $request,
	): ResponseInterface
	{
		$request = $request->withHeader('X-Powered-By', 'h4kuna/fio');

		for ($i = 0; $i < self::MaxAttempts; ++$i) {
			try {
				$response = $this->requestBlockingService->synchronize($token, fn (): ?ResponseInterface => $this->sendOnce($request));
			} catch (ClientExceptionInterface $e) {
				// the url contains the token, do not keep the previous exception
				throw ServiceUnavailableException::forClientError(self::hideToken($token, $e->getMessage()), $e->getCode());
			}

			if ($response !== null) {
				if ($response->getStatusCode() >= 500) {
					throw self::createStatusException($response, $token, self::getContents($response));
				}

				return $response;
			}
		}

		throw QueueLimitException::forAttempts(self::MaxAttempts);
	}

	/**
	 * @throws ClientExceptionInterface
	 * @throws InvalidStateException
	 */
	private function sendOnce(RequestInterface $request): ?ResponseInterface
	{
		$body = $request->getBody();
		if ($body->isSeekable()) {
			try {
				$body->rewind(); // the previous attempt read it
			} catch (RuntimeException $e) {
				throw InvalidStateException::fromException($e);
			}
		}

		$response = $this->client->sendRequest($request);
		if ($response->getStatusCode() === self::StatusConflict) {
			return null;
		}

		return $response;
	}

	/**
	 * @throws ServiceUnavailableException
	 */
	private static function getContents(ResponseInterface $response): string
	{
		try {
			$body = $response->getBody();
			if ($body->isSeekable()) {
				$body->rewind();
			}

			return $body->getContents();
		} catch (RuntimeException $e) {
			throw ServiceUnavailableException::fromException($e);
		}
	}

	private static function createStatusException(
		ResponseInterface $response,
		#[SensitiveParameter]
		string $token,
		string $content,
	): ServiceUnavailableException
	{
		return ServiceUnavailableException::forStatusCode(
			$response->getStatusCode(),
			$response->getReasonPhrase(),
			self::hideToken($token, $content),
		);
	}

	private static function hideToken(
		#[SensitiveParameter]
		string $token,
		string $message,
	): string
	{
		return str_replace($token, Strings::truncate($token, 10), $message);
	}

	private static function isSuccess(ResponseInterface $response): bool
	{
		return $response->getStatusCode() >= 200 && $response->getStatusCode() < 300;
	}

	private static function isXml(ResponseInterface $response): bool
	{
		return str_contains($response->getHeaderLine('Content-Type'), 'text/xml');
	}

}
