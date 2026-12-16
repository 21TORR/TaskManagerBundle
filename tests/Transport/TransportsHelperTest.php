<?php declare(strict_types=1);

namespace Tests\Torr\TaskManager\Transport;

use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ServiceLocator;
use Symfony\Component\Messenger\Transport\InMemory\InMemoryTransport;
use Symfony\Component\Messenger\Transport\Sender\SendersLocatorInterface;
use Torr\TaskManager\Config\BundleConfig;
use Torr\TaskManager\Transport\TransportsHelper;

/**
 * @internal
 */
final class TransportsHelperTest extends TestCase
{
	public function testOrderedTransports () : void
	{
		// these should be ordered like this at the top
		$config = new BundleConfig([
			"very_urgent",
			// urgent should be filtered out as it is not defined
			"urgent",
			"app",
		]);

		// the ones not from the config should keep the order
		$locator = new ServiceLocator([
			"test" => static fn () => null,
			"app" => static fn () => null,
			"scheduler_1" => static fn () => null,
			"very_urgent" => static fn () => null,
			"test2" => static fn () => null,
			"scheduler_2" => static fn () => null,
			"scheduler_3" => static fn () => null,
		]);

		$helper = new TransportsHelper(
			$locator,
			$config,
			self::createStub(SendersLocatorInterface::class),
		);

		self::assertSame([
			"scheduler_1",
			"scheduler_2",
			"scheduler_3",
			"very_urgent",
			"app",
			"test",
			"test2",
		], $helper->getOrderedQueueNames());
	}

	/**
	 *
	 */
	public function testOpaqueTransportsAreNoQueues () : void
	{
		$transport = new InMemoryTransport();
		$helper = new TransportsHelper(
			new ServiceLocator([
				"app" => static fn () => $transport,
				"kafka.users" => static fn () => $transport,
				"kafka.init.users" => static fn () => $transport,
				"kafka_other" => static fn () => $transport,
				"sap" => static fn () => $transport,
			]),
			new BundleConfig(["app"], opaqueTransports: ["kafka.*", "sap"]),
			self::createStub(SendersLocatorInterface::class),
		);

		[$queues, $skipped] = $helper->getQueues();

		self::assertSame(["app", "kafka_other"], array_keys($queues));
		self::assertSame(["kafka.users", "kafka.init.users", "sap"], array_keys($skipped));
		self::assertStringContainsString("opaque transport", $skipped["sap"]);
		// they are still transports the workers consume
		self::assertSame(["app", "kafka.users", "kafka.init.users", "kafka_other", "sap"], $helper->getOrderedQueueNames());
	}
}
