<?php declare(strict_types=1);

namespace Torr\TaskManager\Worker;

use Symfony\Component\DependencyInjection\Attribute\Exclude;

/**
 * Identifies the PID namespace of the current process.
 *
 * Containers of the same Kubernetes pod share the hostname, but each container has its own PID namespace (unless
 * `shareProcessNamespace` is enabled). So a PID can only be checked, if the worker runs in the same PID namespace.
 */
#[Exclude]
final class PidNamespace
{
	private const string NAMESPACE_LINK = "/proc/self/ns/pid";

	/**
	 * Returns the PID namespace of the current process (e.g. `pid:[4026531836]`), `null` if the system has
	 * no PID namespaces (e.g. macOS) or it can't be read.
	 */
	public static function current () : ?string
	{
		if (!@is_link(self::NAMESPACE_LINK))
		{
			return null;
		}

		$namespace = @readlink(self::NAMESPACE_LINK);

		return false !== $namespace && "" !== $namespace
			? $namespace
			: null;
	}
}
