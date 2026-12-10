<?php

/**
 * This file is part of ILIAS, a powerful learning management system
 * published by ILIAS open source e-Learning e.V.
 *
 * ILIAS is licensed with the GPL-3.0,
 * see https://www.gnu.org/licenses/gpl-3.0.en.html
 * You should have received a copy of said license along with the
 * source code, too.
 *
 * If this is not the case or you just want to try ILIAS, you'll find
 * us at:
 * https://www.ilias.de
 * https://github.com/ILIAS-eLearning
 *
 *********************************************************************/

declare(strict_types=1);

namespace ILIAS\Plugin\HiddenStackQuestion;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class StackQuestionSelectHtmlTest extends TestCase
{
    private StackQuestionSelectHtml $selectHtml;

    protected function setUp(): void
    {
        $this->selectHtml = new StackQuestionSelectHtml(
            'assStackQuestion',
            '17',
            [
                'Single Choice' => true,
                'Multiple Choice' => true,
                'STACK Question' => true,
            ]
        );
    }

    public function testKitchenSinkQuestionTypeSelectDropsStackAndKeepsThePlaceholder(): void
    {
        $html = <<<'HTML'
<select id="id2" name="form/input_0/input_0">
	<option hidden selected="selected" disabled value="">
		Please choose
	</option>
	<option  value="1">
		Single Choice
	</option>
	<option  value="17">
		STACK Question
	</option>
	<option  value="3">
		Multiple Choice
	</option>
</select>
HTML;

        $restricted = $this->selectHtml->withoutStackOption($html);

        self::assertStringNotContainsString('STACK Question', $restricted);
        self::assertStringNotContainsString('value="17"', $restricted);
        self::assertStringContainsString('Please choose', $restricted);
        self::assertStringContainsString('Single Choice', $restricted);
        self::assertStringContainsString('Multiple Choice', $restricted);
    }

    public function testPositionSelectKeepsAnOptionWhoseValueEqualsTheStackTypeId(): void
    {
        $html = <<<'HTML'
<select id="id1" name="form/input_0/input_1">
	<option  value="">
		-
	</option>
	<option  value="0">
		First
	</option>
	<option  value="17">
		Behind Intro [Question ID: 17]
	</option>
</select>
HTML;

        self::assertSame($html, $this->selectHtml->withoutStackOption($html));
    }

    public function testLegacySelectDropsStackByTypeTag(): void
    {
        $html = <<<'HTML'
<select class="form-control" id="type" name="type">
	<option value="">All question types</option>
	<option value="assSingleChoice">Single Choice</option>
	<option value="assStackQuestion" selected="selected">STACK Question</option>
	<option value="assMultipleChoice">Multiple Choice</option>
</select>
HTML;

        $restricted = $this->selectHtml->withoutStackOption($html);

        self::assertStringNotContainsString('assStackQuestion', $restricted);
        self::assertStringContainsString('assSingleChoice', $restricted);
        self::assertStringContainsString('All question types', $restricted);
    }

    public function testSelectOfOnlyStackIsStillAQuestionTypeCatalogue(): void
    {
        $html = '<select><option hidden disabled value=""></option><option value="17">STACK Question</option></select>';

        self::assertStringNotContainsString('value="17"', $this->selectHtml->withoutStackOption($html));
    }

    public function testPoolSelectWhoseRefIdEqualsTheStackTypeIdStaysIntact(): void
    {
        $html = <<<'HTML'
<select name="form/input_0/input_3">
	<option hidden selected="selected" disabled value="">
		Please choose
	</option>
	<option  value="17">
		STACK Question
	</option>
	<option  value="4">
		Semester pool
	</option>
</select>
HTML;

        self::assertSame($html, $this->selectHtml->withoutStackOption($html));
    }

    #[DataProvider('templates')]
    public function testAppliesOnlyToQuestionSelectTemplates(string $templateId, bool $applies): void
    {
        self::assertSame($applies, StackQuestionSelectHtml::appliesToTemplate($templateId));
    }

    /**
     * @return array<string, array{string, bool}>
     */
    public static function templates(): array
    {
        return [
            'kitchen sink' => [StackQuestionSelectHtml::KITCHEN_SINK_TEMPLATE, true],
            'legacy form' => [StackQuestionSelectHtml::LEGACY_TEMPLATE, true],
            'ilias 9 path' => ['Services/Form/tpl.prop_select.html', false],
            'multiselect' => ['components/ILIAS/UI/src/templates/default/Input/tpl.multiselect.html', false],
        ];
    }
}
