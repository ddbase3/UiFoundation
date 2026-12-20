<?php declare(strict_types=1);

namespace Base3\UiFoundation\Api;

/** Host-specific catalog and round-trip of shared audience editor rows. */
interface IAudienceEditor {
	/** @return list<array{name:string,schema:array}> Discoverable criteria, read-only. */
	public function getCriteria(): array;
	/** @return list<array{id:int,label:string}> Native roles offered by the host, read-only. */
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
