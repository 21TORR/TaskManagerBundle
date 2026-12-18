5.5.1
=====

* (bug) Only check the process of a worker on the same host, if it also runs in the same PID namespace. Containers of the same Kubernetes pod share the hostname, but not their PIDs, so running workers in sidecar containers were hidden in the worker list.


5.5.0
=====

* (feature) Support wildcards in `task_manager.autoinstall_on_buses`: `*` adds the middleware to all buses, `test.*` to all buses starting with `test.`.
* (improvement) Unknown buses in `task_manager.autoinstall_on_buses` are skipped and logged in the container compile log, instead of throwing an exception.
* (feature) Add `task_manager.log.ignored_messages` with the classes (or their parent classes / interfaces) of messages, that are not stored in the task log.
* (bug) Never store emails of the Symfony mailer in the task log, as they contain personal data and sending emails with binary attachments failed.
* (feature) Add new option `task_manager.opaque_transports` for transports that don't contain `Task`s and can't be updated by the task manager itself.
* (bug) Only generate a Task Log entry for received messages that should be re-dispatched using `RedispatchStamp` + `TrustStamp` to a transport.


5.4.0
=====

* (feature) `TaskDetailsNormalizer::deserializeTask()` logs the error and throws a `TaskDeserializationFailedException` if the task can't be deserialized, instead of returning `null`. All errors are now caught, not only serializer exceptions.


5.3.1
=====

* (internal) Require Symfony Messenger 8.2 and use its native listing and counting of the in-memory transport.


5.3.0
=====

* (feature) Dispatch `TasksQueuedViaCliEvent` after queuing tasks via `task-manager:queue` and `QueuesClearedViaCliEvent` after clearing queues via `task-manager:clear-queue`.


5.2.1
=====

* (improvement) Fix Doctrine ORM deprecation.


5.2.0
=====

* (feature) Automatically add the `TaskIdentificationMiddleware` to the buses configured in `task_manager.autoinstall_on_buses` (default: `["default"]`, the default bus). Pass `[]` or `null` to disable it. You can remove the middleware from your `framework.messenger.buses` config.
* (feature) Store the available memory (PHP `memory_limit`) and the limits (`--limit`, `--failure-limit`, `--memory-limit`, `--time-limit`, `--sleep`) of every worker in `WorkerInfo` and display them in `task-manager:workers`.
* (bug) The `TaskIdentificationMiddleware` checks the handlers of the bus it is added to, instead of always the ones of the default bus.


5.1.0
=====

* (feature) Add `TaskLog::$taskUuid` virtual property to get the task id as `UuidV7`.


5.0.0
=====

* (bc) Store wait time and memory usage per run. You need to run the migrations.
* (bc) Remove `TaskIdentifier`.
* (feature) Add `WorkerRegistry`, which keeps track of all running messenger workers (host, PID, transports, status, handled / failed messages, memory usage) via heartbeats stored in the app cache.
* (feature) Add `task-manager:workers` command to list all running workers.
* (feature) Add `task-manager:clear-queue` command to remove all queued tasks from the given queues (or `--all`) and restart the workers.
* (feature) Add `QueueManager` to list the queued tasks per queue and remove single queued tasks (that weren't started yet) via a stable `QueuedTaskId`. Supports transports implementing `ListableReceiverInterface` (e.g. Doctrine, Redis) and the in-memory transport.
* (feature) Store the wait time of every `TaskRun` (time since the task was queued, or since the previous run finished for retries). Requires a migration: add a nullable `wait_time` float column to `task_manager_runs`.
* (feature) Store the peak memory usage of every `TaskRun`. Requires a migration: add a nullable `memory_usage` bigint column to `task_manager_runs`.
* (improvement) `RegisterTasksEvent::register()` is now variadic.
* (improvement) Every handled message now gets exactly one run per try, which is created when the handling starts – also for tasks whose handler doesn't use the `TaskDirector` and for tasks with multiple handlers.
* (bug) Fix the exception and the duplicate runs for messages that don't extend `Task` on sync transports.
* (bug) Keep the output of the handler in the run, if it throws or doesn't call `finish()`.
* (bug) Mark unfinished runs of crashed workers as failed when the task is retried, instead of marking them as successful.
* (bug) Finish the run properly, if the handler clears the entity manager.
* (bug) Add missing `Autowire` import in `TaskIdentificationMiddleware`.
* (improvement) Display class name of wrapped Task when running `sf debug:scheduler`.
* (bug) Add proper support for fetching and validating Tasks that are configured via `#[AsMessage(…)]` attribute.
* (internal) Remove previously used Tag `task-manager.task`.


4.1.1 
======

* (bug) Keep the task id of the `TaskIdStamp` stable through (de-)serialization.


4.1.0
=====

* (feature) Show "uses sync transport" info per task.


4.0.0
=====

* (bc) `Task` has no constructor anymore, so you need to remove your `parent::__construct()` calls.
* (bc) Remove `Task::$ulid` and `Task::withNewTaskUlid()`. The task id is not stored in the task itself anymore.
* (feature) Add `TaskIdStamp` and `TaskIdentifier`: the task id is attached as messenger stamp on dispatch and can be resolved for every message.
* (internal) Replace `MessengerEventListener` with `TaskIdentificationMiddleware`, so that the task log integration no longer depends on the used transport.
* (feature) Support arbitrary messages: `TaskManager::enqueue()`, `WrappedSchedule::cron()`, `WrappedSchedule::every()` and `DispatchAfterRunTask` accept any `object` now and log messages that don't extend `Task` as well.
* (improvement) Log a critical error instead of failing, if a task can't be identified during a run.


3.4.2
=====

* (impprovement) Display class name of wrapped Task when running `sf debug:scheduler`
* (bug) Add proper support for fetching and validating Tasks that are configured via `#[AsMessage(…)]` attribute.


3.4.1
=====

* (improvement) Return task uuid from task manager.


3.4.0
=====

* (improvement) Require Symfony 8.1+
* (feature) Use [Symfonys native message deduplication](https://symfony.com/doc/current/messenger.html#message-deduplication)
* (improvement) Use UUIDv7 instead of ULID for task ids
* (deprecation) Deprecate `TaskLog::$ulid`.
* (feature) Add `Task::prepareForTaskLog()` to be able to modify the payload before storing it in the database.


3.3.2
=====

* (improvement) Add a note about requeueing a single task in development.


3.3.1
=====

* (bug) Fix invalid index definition.


3.3.0
=====

* (feature) Properly serialize task objects in task log.
* (deprecation) Deprecate `TaskLog::getTaskObject()`. Use `TaskDetailsNormalizer::deserializeTask()` instead.
* (improvement) Avoid redundant `COUNT` queries in `LogCleaner` by using the count of fetched IDs directly.
* (internal) Add tests for `TaskDetailsNormalizer`, `LogCleaner`, `TaskRegistry`, `RegisterTasksEvent`, `TaskManager`, `TaskLog`, and `TaskRun`.
* (improvement) Add `TaskLogModel::findByTaskId()`.


3.2.4
=====

* (bug) Fix stamps passed to `TaskManager::enqueue()` being silently dropped due to `Envelope::with()` being immutable.
* (improvement) Add database index on `time_queued` column of `task_manager_tasks` for faster log queries and cleanup.
* (internal) Remove unused `Paginator` wrapper in `TaskLogModel::getMostRecentEntries()`.
* (security) Replace `serialize()`/`unserialize()` with Symfony Serializer in `TaskDetailsNormalizer`. Add `TaskDetailsNormalizer::deserializeTask()` as replacement for the deprecated `TaskLog::getTaskObject()`.


3.2.3
=====

* (improvements) Bump dependencies.


3.2.2
=====

* (internal) Add `TaskManagerInternalTask` as internal marker interface.
* (improvement) Heavily reduce memory usage of clean outdated task log implementation.
* (improvement) Work on clean outdatet task log asynchronously in `app` transport.


3.2.1
=====

* (improvement) Rename internal schedule to `TaskManagerInternalSchedule`.
* (improvement) Remove code, that was deprecated in `2.x`.


3.2.0
=====

* (feature) Add `TaskScheduler`.
* (improvement) Update task ULID when redispatching in the scheduler.
* (improvement) Require PHP 8.5+


3.1.1
=====

* (bug) Fix invalid task run duration calculation.


3.1.0
=====

* (feature) Add option to hide internal tasks in task log model.


3.0.0
=====

* (improvement) Simplify task run duration calculation.
* (improvement) Transform exception to log entry, so that the worker doesn't constantly fail.
* (deprecation) Deprecate entity getters in favor of properties.
* (bc) Add explicit task `class` field.
* (bug) Add missing run integration for `DispatchAfterRunTaskHandler`.


2.3.2
=====

* (improvement) Skip `task_manager_internals` queue when checking for sync-queues.


2.3.1
=====

* (bug) Properly handle `DispatchAfterRunTask`.
* (improvement) Add `task_manager_internals` transport for internal messages.
* (improvement) Increase default number of handled tasks in `run-worker` command.


2.3.0
=====

* (improvement) Always show key of task in queue tasks command.
* (feature) Add `DispatchAfterRunTask` to be able to redispatch tasks after the given run. You can use it in the Scheduler to reliably redispatch tasks.


2.2.0
=====

* (feature) Add app validator to ensure, that all tasks are properly configured in the routing.


2.1.1
=====

* (improvement) Replace `.` with `:` in `TaskMetaData::getKey`.
* (improvement) Change column of `TaskRun::$taskLog` to be not nullable.
* (internal) Update `21torr/janus` and use `phpunit` instead of `simple-phpunit`.


2.1.0
=====

* (feature) Add `task-manager:run-worker` command as wrapper for Symfony messengers `consume` command.
* (improvement) Default to `limit` of 5 messages in run worker command, if no other limit is given.
* (improvement) Validate unique task ids to a specific format.
* (feature) Also purge log entries with a max number of entries.


2.0.3
=====

* (improvement) Bump dependencies.
* (improvement) Require PHP 8.4.
* (improvement) Add upcoming method in `ChainOutput` to be forward-compatible with changes in the interface.


2.0.2
=====

* (bug) Add missing dependency.
* (improvement) Bump required Doctrine version.


2.0.1
=====

* (improvement) Add `TaskLog::getTaskObject()`.


2.0.0
=====

* (bc) **This bundle now requires that all your messages extend from the `Task` base class.** 
* (bc) Change signature of `TaskManager::enqueue()` to only accept tasks and a list of stamps.
* (bc) Remove `RegisterTasksEvent::registerTask()` and replace it with `RegisterTasksEvent::register(Task $task)`.
* (feature) Add `TaskDirector` and `RunDirector` to better integrate and log your task runs.
* (feature) Add native `Task` event that encapsulates commonly used logic.
* (feature) Add `TaskLog` to store already finished tasks.


1.3.1
=====

* (improvement) Display `Task`'s key in `task-manager:queue` overview for easier identification.


1.3.0
=====

* (improvement) Temporarily allow PHP 8.1 again.
* (feature) Add infrastructure to collect `Task` definitions to be able to build UI for it, by using the `RegisterTasksEvent`.
* (feature) Add `task-manager:list-tasks` command.
* (feature) Add `task-manager:queue` command.


1.2.0
=====

* (improvement) Add support for Symfony 7.
* (improvement) Require Symfony 6.4 and PHP 8.3


1.1.0
=====

* (feature) Add `UniqueMessageInterface`.


1.0.0
=====

Initial Release `\o/`
