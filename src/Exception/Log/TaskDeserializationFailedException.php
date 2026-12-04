<?php declare(strict_types=1);

namespace Torr\TaskManager\Exception\Log;

use Torr\TaskManager\Entity\TaskLog;
use Torr\TaskManager\Exception\TaskManagerException;

/**
 * The task stored in a task log couldn't be deserialized.
 */
final class TaskDeserializationFailedException extends \RuntimeException implements TaskManagerException
{
	/**
	 */
	public function __construct (
		public readonly TaskLog $log,
		?\Throwable $previous = null,
	)
	{
		parent::__construct(
			\sprintf(
				"Failed to deserialize task of class '%s' from log entry #%s: %s",
				$log->taskClass,
				$log->id,
				$previous?->getMessage() ?? "unknown error",
			),
			previous: $previous,
		);
	}
}
