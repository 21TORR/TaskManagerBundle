<?php declare(strict_types=1);

namespace Torr\TaskManager\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

/**
 *
 */
final class TaskManagerBundleConfiguration implements ConfigurationInterface
{
	/**
	 * @inheritDoc
	 */
	public function getConfigTreeBuilder () : TreeBuilder
	{
		$treeBuilder = new TreeBuilder("task_manager");

		$treeBuilder->getRootNode()
			->children()
				->arrayNode("queues")
					->info("The list of queues to inspect. This list should be sorted by descending priority.")
					->scalarPrototype()->end()
				->end()
				->arrayNode("opaque_transports")
					->info("The transports whose messages are opaque to the task manager, as they are no tasks of this app (e.g. Kafka topics). They are no queues of the task manager: their messages are neither listed nor removed (removing them could consume them). Use `*` as wildcard, e.g. `kafka.*`.")
					->treatNullLike([])
					->defaultValue([])
					->scalarPrototype()->end()
				->end()
				->arrayNode("autoinstall_on_buses")
					->info("The messenger buses (service ids) to automatically add the task log middleware to. `default` is the default bus. Use `*` as wildcard, e.g. `*` for all buses or `test.*` for all buses starting with `test.`. Unknown buses are skipped. Pass an empty list or `null` to disable the automatic installation.")
					->treatNullLike([])
					->defaultValue(["default"])
					->scalarPrototype()->end()
				->end()
				->arrayNode("log")
					->addDefaultsIfNotSet()
					->children()
						->integerNode("ttl")
							->defaultValue(28)
							->info("The max age of log entries, before they are automatically cleaned.")
						->end()
						->integerNode("max_entries")
							->defaultValue(1000)
							->info("The max number of log entries, before they are automatically cleaned.")
						->end()
						->arrayNode("ignored_messages")
							->info("The classes (or their parent classes / interfaces) of the messages, that should not get stored in the task log.")
							->defaultValue([])
							->scalarPrototype()->end()
						->end()
					->end()
				->end()
			->end();

		return $treeBuilder;
	}
}
