<?php declare(strict_types=1);

namespace Base3\UiFoundation\Api;

/** Shared audience editor presentation; no settings writes or authorization decisions. */
interface IAudienceEditorView {
	/**
	 * @param array $rows Canonical editor rows
	 * @param array $groups Available BASE3 groups
	 * @param array $criteria Available criteria/schema catalog
	 * @param array $roles Native roles
	 * @param string $scope Authorized search scope
	 * @param string $csrf Session token
	 * @param bool $singleUser Only a single selected user, not an audience
	 * @return string Escaped editor HTML
	 */
	public function render(array $rows, array $groups, array $criteria, array $roles, string $scope, string $csrf, bool $singleUser = false): string;
	/** @return string Shared editor styles and script markup. */
	public function assets(): string;
}
