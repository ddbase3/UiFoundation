<?php declare(strict_types=1);

namespace Base3\UiFoundation\Test\Settings;

use Base3\UiFoundation\Settings\JobExecutionPolicySummary;
use PHPUnit\Framework\TestCase;

final class JobExecutionPolicySummaryTest extends TestCase {

	public function testSchemaLabelsNestedPoliciesAndTechnicalInstanceIds(): void {
		$options = [
			'daily'=>['label'=>'Daily', 'schema'=>['type'=>'object','properties'=>[
				'time'=>['type'=>'string'],
				'id'=>['type'=>'string']
			]]],
			'weekly'=>['label'=>'Weekly','schema'=>['title'=>'Wöchentlich','properties'=>[
				'days'=>['title'=>'Tage','items'=>['enum'=>[1,5], 'enumNames'=>['Montag','Freitag']]]
			]]],
			'negated'=>['label'=>'Not','schema'=>['properties'=>['policy'=>[],'data'=>[]]]],
			'all'=>['label'=>'All','schema'=>['type'=>'array','items'=>['properties'=>['policy'=>[]]]]],
			'check'=>['label'=>'Check','schema'=>['properties'=>['expected'=>['type'=>'boolean']]]]
		];
		$labels = static fn(string $key, string $fallback): string => [
			'daily'=>'Täglich', 'all'=>'Alle', 'negated'=>'Nicht', 'time'=>'Uhrzeit', 'expected'=>'Erwartet'
		][$key] ?? $fallback;
		$boolean = static fn(bool $value): string => $value ? 'wahr' : 'falsch';
		$definition = ['policy'=>'all','data'=>['items'=>[
			['policy'=>'daily','data'=>['time'=>'07:00','id'=>'internal-id']],
			['policy'=>'weekly','data'=>['days'=>[1,5],'policy_id'=>'internal-id']],
			['policy'=>'negated','data'=>['policy'=>'check','data'=>['expected'=>false]]]
		]]];
		$original = $definition;
		self::assertSame([
			'label'=>'Alle',
			'parameters'=>'Täglich (Uhrzeit: 07:00); Wöchentlich (Tage: Montag, Freitag); Nicht (Check (Erwartet: falsch))'
		], JobExecutionPolicySummary::summarize($definition,$options,$labels,$boolean));
		self::assertSame($original,$definition);
		self::assertSame(['label'=>'','parameters'=>''],
			JobExecutionPolicySummary::summarize(['policy'=>''], $options,$labels,$boolean));
		self::assertSame(['label'=>'Täglich','parameters'=>''],
			JobExecutionPolicySummary::summarize(['policy'=>'daily','data'=>['id'=>'internal-id']],$options,$labels,$boolean));
	}
}
