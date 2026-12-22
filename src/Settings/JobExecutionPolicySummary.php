<?php declare(strict_types=1);

namespace Base3\UiFoundation\Settings;

/**
 * Read-only presentation of an execution policy using its discovered schema.
 * Shared by administration grids; does not resolve, validate or execute policies.
 */
final class JobExecutionPolicySummary {

	/**
	 * Produce the display label and parameter summary for an existing policy.
	 * @param array $policy Stored policy/data pair, including nested policy definitions.
	 * @param array $policies Options from JobExecutionPolicyResolver::options().
	 * @param callable(string,string): string $label Localized label from the owning UI,
	 *   given the technical key and the option/schema fallback.
	 * @param callable(bool): string $boolean Localized boolean value.
	 * @return array{label:string,parameters:string} Plain text for safe text insertion.
	 *   No internal policy instance IDs are displayed.
	 * @throws \JsonException If a non-scalar parameter cannot be JSON-encoded.
	 * No settings, state, policy instance or translation catalog is changed.
	 */
	public static function summarize(array $policy, array $policies, callable $label, callable $boolean): array {
		$id = $policy['policy'] ?? '';
		return [
			'label' => $id === '' ? '' : self::policyLabel($id, $policies, $label),
			'parameters' => self::policyDataText($policy, $policies, $label, $boolean)
		];
	}

	private static function policyLabel(string $id, array $policies, callable $label): string {
		return $policies[$id]['schema']['title'] ?? $label($id, $policies[$id]['label'] ?? $id);
	}

	private static function policyDataText(array $policy, array $policies, callable $label, callable $boolean): string {
		$id = $policy['policy'] ?? '';
		$data = $policy['data'] ?? [];
		$schema = $policies[$id]['schema'] ?? [];
		if ($id === '' || $data === []) return '';
		$nested = static function (array $child) use ($policies, $label, $boolean): string {
			$title = self::policyLabel($child['policy'], $policies, $label);
			$detail = self::policyDataText($child, $policies, $label, $boolean);
			return $title . ($detail === '' ? '' : ' (' . $detail . ')');
		};
		if (($schema['type'] ?? null) === 'array' && isset($schema['items']['properties']['policy'])) {
			return implode('; ', array_map($nested, $data['items'] ?? $data));
		}
		if (isset($schema['properties']['policy'], $schema['properties']['data'])) {
			return $nested($data['item'] ?? $data);
		}
		$parts = [];
		foreach ($data as $key => $value) {
			if (in_array($key, ['id', 'policy_id'], true)) continue;
			$property = $schema['properties'][$key] ?? [];
			$title = $property['title'] ?? $label((string)$key, (string)$key);
			if (isset($property['enum'], $property['enumNames'])) {
				$index = array_search($value, $property['enum'], true);
				if ($index !== false) $value = $property['enumNames'][$index] ?? $value;
			}
			if (is_array($value) && array_is_list($value) && isset($property['items']['enum'], $property['items']['enumNames'])) {
				$value = implode(', ', array_map(static function ($entry) use ($property) {
					$index = array_search($entry, $property['items']['enum'], true);
					return $index === false ? (string)$entry : ($property['items']['enumNames'][$index] ?? (string)$entry);
				}, $value));
			}
			if (is_bool($value)) {
				$value = $boolean($value);
			} elseif (!is_scalar($value)) {
				$value = json_encode($value, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
			}
			$parts[] = $title . ': ' . $value;
		}
		return implode('; ', $parts);
	}
}
