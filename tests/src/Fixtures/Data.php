<?php declare(strict_types = 1);

namespace h4kuna\Fio\Tests\Fixtures;

use RuntimeException;
use function file_get_contents;

final class Data
{

	public static function path(string $name): string
	{
		return __DIR__ . "/../../data/$name";
	}

	public static function load(string $name): string
	{
		$content = file_get_contents(self::path($name));
		if ($content === false) {
			throw new RuntimeException("Missing file $name.");
		}

		return $content;
	}

}
