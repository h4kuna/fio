<?php declare(strict_types = 1);

/**
 * Deprecated names of exceptions from v3, use the namespace Exception and the names with the suffix Exception.
 *
 * It must be loaded always, catch does not run the autoloader.
 */

namespace h4kuna\Fio\Exception;

use function class_alias;

class_alias(InvalidArgumentException::class, 'h4kuna\Fio\Exceptions\InvalidArgument');
class_alias(InvalidStateException::class, 'h4kuna\Fio\Exceptions\InvalidState');
class_alias(LogicException::class, 'h4kuna\Fio\Exceptions\MissingDependency');
class_alias(LowAuthorizationException::class, 'h4kuna\Fio\Exceptions\LowAuthorization');
class_alias(QueueLimitException::class, 'h4kuna\Fio\Exceptions\QueueLimit');
class_alias(ServiceUnavailableException::class, 'h4kuna\Fio\Exceptions\ServiceUnavailable');
