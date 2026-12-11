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

/**
 * Removes the STACK option from a question-type select.
 *
 * Option values are not enough to recognise that select: question ids and pool
 * ref ids use the same integers as question_type_id. A select is a question-type
 * catalogue when every option with a value shows a known question-type label.
 */
final readonly class StackQuestionSelectHtml
{
    public const string KITCHEN_SINK_TEMPLATE = 'components/ILIAS/UI/src/templates/default/Input/tpl.select.html';
    public const string LEGACY_TEMPLATE = 'components/ILIAS/Form/tpl.prop_select.html';

    /**
     * @param array<string, true> $catalogueLabels translated question-type labels
     */
    public function __construct(
        private string $typeTag,
        private ?string $questionTypeId,
        private array $catalogueLabels,
    ) {
    }

    public static function appliesToTemplate(string $templateId): bool
    {
        return $templateId === self::KITCHEN_SINK_TEMPLATE
            || $templateId === self::LEGACY_TEMPLATE;
    }

    public function withoutStackOption(string $selectHtml): string
    {
        if (!$this->isQuestionTypeCatalogue($this->options($selectHtml))) {
            return $selectHtml;
        }

        $restricted = preg_replace_callback(
            '/<option\b[^>]*>.*?<\/option>/si',
            function (array $match): string {
                $option = $this->options($match[0])[0] ?? null;
                if ($option === null || !$this->isStackOption($option)) {
                    return $match[0];
                }

                return '';
            },
            $selectHtml
        );

        return is_string($restricted) ? $restricted : $selectHtml;
    }

    /**
     * @param list<array{value: string, text: string}> $options
     */
    private function isQuestionTypeCatalogue(array $options): bool
    {
        $withValue = [];
        foreach ($options as $option) {
            if ($option['value'] !== '') {
                $withValue[] = $option;
            }
        }
        if ($withValue === []) {
            return false;
        }

        foreach ($withValue as $option) {
            if (!isset($this->catalogueLabels[$option['text']])) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param array{value: string, text: string} $option
     */
    private function isStackOption(array $option): bool
    {
        return $option['value'] === $this->typeTag
            || ($this->questionTypeId !== null && $option['value'] === $this->questionTypeId);
    }

    /**
     * @return list<array{value: string, text: string}>
     */
    private function options(string $html): array
    {
        $matched = preg_match_all(
            '/<option\b([^>]*)>(.*?)<\/option>/si',
            $html,
            $matches,
            PREG_SET_ORDER
        );
        if ($matched === false || $matched === 0) {
            return [];
        }

        $options = [];
        foreach ($matches as $match) {
            $value = '';
            if (preg_match('/\bvalue="([^"]*)"/', $match[1], $valueMatch) === 1) {
                $value = $valueMatch[1];
            }
            $options[] = [
                'value' => html_entity_decode($value, ENT_QUOTES | ENT_HTML5),
                'text' => trim(html_entity_decode(strip_tags($match[2]), ENT_QUOTES | ENT_HTML5)),
            ];
        }

        return $options;
    }
}
