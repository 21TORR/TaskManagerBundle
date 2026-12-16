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

	/** @var string[] the classes / interfaces of all messages, that are ignored in the task log */
	private array $ignoredMessages;

	/**
	 * @param string[] $ignoredMessages  the additional classes / interfaces of the messages, that are ignored in the task log
	 * @param string[] $opaqueTransports the names of the transports, whose messages are opaque to the task manager (`*` as wildcard)
	 */
	public function __construct (
		/** @var string[] */
		public array $sortedQueues,
		/** @var string[] */
		public array $failureTransports = [],
		/** @var class-string[] */
		public array $taskClasses = [],
		array $ignoredMessages = [],
		/** @var string[] */
		public array $opaqueTransports = [],
	)
	{
		$this->ignoredMessages = [...self::ALWAYS_IGNORED_MESSAGES, ...$ignoredMessages];
	}

	/**
	 * Returns whether the message must not be stored in the task log.
	 */
	public function isIgnoredMessage (object $message) : bool
	{
		return array_any(
			$this->ignoredMessages,
			static fn (string $ignoredMessage) => is_a($message, $ignoredMessage),
		);
	}

	/**
	 * Returns whether the messages of the transport are opaque to the task manager (e.g. Kafka topics), so that it is
	 * no queue of the task manager.
	 */
	public function isOpaqueTransport (string $transportName) : bool
	{
		return array_any(
			$this->opaqueTransports,
			static fn (string $pattern) => 1 === preg_match(
				\sprintf("~^%s$~", str_replace("\\*", ".*", preg_quote($pattern, "~"))),
				$transportName,
			),
		);
	}
}
