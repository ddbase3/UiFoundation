<?php declare(strict_types=1);

namespace Base3\UiFoundation\Settings;

/** Presentation of described audience rules, shared by administration UIs. */
final class AudienceSummary {

	/**
	 * Summarizes the rules from IAudienceEditor::describe without resolving
	 * memberships or changing the expression. IDs remain intact, including
	 * entries absent from the current catalogs.
	 * @param array $rules Described assignment rows
	 * @param array $roles Role options with id and label
	 * @param array $criteria Criterion options with name and schema
	 * @param callable(string): string $t Assignment-kind translation
	 * @return array Audience labels, assignment types, direct groups and assignment state
	 */
	public static function summarize(array $rules, array $roles, array $criteria, callable $t): array {
		$roleLabels = array_column($roles, 'label', 'id');
		$criterionLabels = [];
		foreach ($criteria as $criterion) {
			$criterionLabels[$criterion['name']] = $criterion['schema']['title'] ?? $criterion['name'];
		}
		$labels = [];
		$directGroups = [];
		$assignmentTypes = [];
		foreach ($rules as $rule) {
			$kind = (string)$rule['kind'];
			$value = (string)($rule['value'] ?? '');
			$assignmentTypes[] = $kind;
			if ($kind === 'group') $directGroups[] = $value;
			$label = $t('assignment_' . $kind);
			$displayValue = match ($kind) {
				'role' => isset($roleLabels[$value]) ? $roleLabels[$value] . ' [' . $value . ']' : $value,
				'criterion' => ($criterionLabels[$value] ?? $value) === $value ? $value : $criterionLabels[$value] . ' [' . $value . ']',
				'expression' => '',
				default => $value
			};
			$labels[] = $label . ($displayValue !== '' ? ': ' . $displayValue : '');
		}
		return [
			'audiences' => $labels,
			'assignmentTypes' => array_values(array_unique($assignmentTypes)),
			'directGroups' => array_values(array_unique($directGroups)),
			'assignmentState' => $labels === [] ? 'none' : 'assigned'
		];
	}
}
