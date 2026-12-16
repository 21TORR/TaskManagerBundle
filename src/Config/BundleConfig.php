<?php declare(strict_types=1);

namespace Torr\TaskManager\Config;

use Symfony\Component\Mailer\Messenger\SendEmailMessage;

final readonly class BundleConfig
{
	/**
	 * The messages that are always ignored in the task log.
	 *
	 * Emails contain personal data, and their (binary) attachments can't be stored in the log.
	 */
	private const array ALWAYS_IGNORED_MESSAGES = [
		SendEmailMessage::class,
	];

	/**
	 */
	public function __construct (
		/** @var string[] */
		public array $sortedQueues,
		/** @var string[] */
		public array $failureTransports = [],
		/** @var class-string[] */
		public array $taskClasses = [],
		/** @var string[] the additional classes / interfaces of the messages, that are ignored in the task log */
		private array $ignoredMessages = [],
	) {}

	/**
	 * Returns whether the message must not be stored in the task log.
	 */
	public function isIgnoredMessage (object $message) : bool
	{
		return array_any(
			[...self::ALWAYS_IGNORED_MESSAGES, ...$this->ignoredMessages],
			static fn (string $ignoredMessage) => is_a($message, $ignoredMessage),
		);
	}
}
