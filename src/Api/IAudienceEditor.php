<?php declare(strict_types=1);

namespace Base3\UiFoundation\Api;

/** Shared audience row grammar with host-provided native role and group metadata. */
interface IAudienceEditor {

	/** Static composition parameter naming the host's discoverable native role criterion. */
	public const ROLE_CRITERION_PARAMETER = 'audienceRoleCriterion';

	/**
	 * @return list<array{name:string,schema:array}> Discoverable criteria with UI-only options
	 * @throws \Throwable On unavailable or conflicting criterion metadata
	 * @sideEffects None; UI options never constrain runtime validation.
	 */
	public function getCriteria(): array;
	/**
	 * Offers role metadata from the host usermanager, not effective grants.
	 * @return list<array{id:int,label:string}> Available native role options
	 * @throws \Throwable On catalog failure
	 * @sideEffects None.
	 */
	public function getRoleOptions(): array;
	/**
	 * @param array $rows Untrusted editor rows
	 * @param list<string>|null $groups Allowed BASE3 groups; null disallows groups
	 * @param bool $allowRoles Allow native role selections
	 * @return array Valid single BASE3 expression; empty means nobody
	 * @throws \InvalidArgumentException Invalid row, schema or reference; no write.
	 */
	public function parse(array $rows, ?array $groups, bool $allowRoles): array;
	/**
	 * @param array $expression Persisted complete expression
	 * @return list<array{kind:string,value:string,config:string}> Lossless editor rows
	 * @throws \InvalidArgumentException Invalid expression; read-only.
	 */
	public function describe(array $expression): array;
}
