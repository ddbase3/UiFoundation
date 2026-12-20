<?php declare(strict_types=1);

namespace Base3\UiFoundation\Test\Settings;

use Base3\UiFoundation\Settings\AudienceSummary;
use PHPUnit\Framework\TestCase;

final class AudienceSummaryTest extends TestCase {

	public function testSharedSummaryPreservesLabelsAndTechnicalIdentifiers(): void {
		$rules = [
			['kind'=>'group','value'=>'development'],
			['kind'=>'role','value'=>'4'],
			['kind'=>'user','value'=>'42'],
			['kind'=>'role','value'=>'99'],
			['kind'=>'criterion','value'=>'testcriterion'],
			['kind'=>'expression','value'=>'','config'=>'{"not":{"group":"development"}}']
		];
		$translate = static fn(string $key): string => substr($key, strlen('assignment_'));
		$summary = AudienceSummary::summarize($rules, [['id'=>4,'label'=>'Editor']],
			[['name'=>'testcriterion','schema'=>['title'=>'Test criterion']]], $translate);
		self::assertSame(['group: development','role: Editor [4]','user: 42','role: 99',
			'criterion: Test criterion [testcriterion]','expression'], $summary['audiences']);
		self::assertSame(['group','role','user','criterion','expression'], $summary['assignmentTypes']);
		self::assertSame(['development'], $summary['directGroups']);
		self::assertSame('assigned', $summary['assignmentState']);
		self::assertSame(['audiences'=>[], 'assignmentTypes'=>[], 'directGroups'=>[], 'assignmentState'=>'none'],
			AudienceSummary::summarize([], [], [], $translate));
	}

}
