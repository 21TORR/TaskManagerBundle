<?php declare(strict_types=1);

namespace Tests\Torr\TaskManager\DependencyInjection;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\Definition\Processor;
use Torr\TaskManager\DependencyInjection\TaskManagerBundleConfiguration;

/**
 * @internal
 */
final class TaskManagerBundleConfigurationTest extends TestCase
{
	/**
	 *
	 */
	public static function provideAutoinstallOnBuses () : iterable
	{
		yield "default" => [[], ["default"]];
		yield "null" => [["autoinstall_on_buses" => null], []];
		yield "empty" => [["autoinstall_on_buses" => []], []];
		yield "explicit" => [["autoinstall_on_buses" => ["command.bus", "default"]], ["command.bus", "default"]];
		yield "wildcards" => [["autoinstall_on_buses" => ["test.*", "*"]], ["test.*", "*"]];
	}

	/**
	 * @param array<string, mixed> $config
	 * @param list<string>         $expected
	 */
	#[DataProvider("provideAutoinstallOnBuses")]
	public function testAutoinstallOnBuses (array $config, array $expected) : void
	{
		$processed = (new Processor())->processConfiguration(new TaskManagerBundleConfiguration(), [$config]);

		self::assertSame($expected, $processed["autoinstall_on_buses"]);
	}

	/**
	 *
	 */
	public static function provideIgnoredMessages () : iterable
	{
		yield "default" => [[], []];
		yield "null" => [["log" => ["ignored_messages" => null]], []];
		yield "explicit" => [["log" => ["ignored_messages" => ["App\\Message"]]], ["App\\Message"]];
	}

	/**
	 * @param array<string, mixed> $config
	 * @param list<string>         $expected
	 */
	#[DataProvider("provideIgnoredMessages")]
	public function testIgnoredMessages (array $config, array $expected) : void
	{
		$processed = (new Processor())->processConfiguration(new TaskManagerBundleConfiguration(), [$config]);

		self::assertSame($expected, $processed["log"]["ignored_messages"]);
	}

	/**
	 *
	 */
	public static function provideOpaqueTransports () : iterable
	{
		yield "default" => [[], []];
		yield "null" => [["opaque_transports" => null], []];
		yield "explicit" => [["opaque_transports" => ["kafka.*", "sap"]], ["kafka.*", "sap"]];
	}

	/**
	 * @param array<string, mixed> $config
	 * @param list<string>         $expected
	 */
	#[DataProvider("provideOpaqueTransports")]
	public function testOpaqueTransports (array $config, array $expected) : void
	{
		$processed = (new Processor())->processConfiguration(new TaskManagerBundleConfiguration(), [$config]);

		self::assertSame($expected, $processed["opaque_transports"]);
	}
}
