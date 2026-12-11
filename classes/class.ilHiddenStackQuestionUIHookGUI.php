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

use ILIAS\Plugin\HiddenStackQuestion\StackQuestionSelectHtml;

/**
 * Class ilHiddenStackQuestionUIHookGUI
 * @author            Michael Jansen <mjansen@databay.de>
 * @ilCtrl_isCalledBy ilHiddenStackQuestionUIHookGUI: ilUIPluginRouterGUI
 */
class ilHiddenStackQuestionUIHookGUI extends ilUIHookPluginGUI
{
    /**
     * @var ilPlugin|ilHiddenStackQuestionPlugin|null
     */
    protected ?ilUserInterfaceHookPlugin $plugin_object = null;
    public const STACK_QUESTION_TYPE = 'assStackQuestion';

    private ?StackQuestionSelectHtml $selectHtml = null;

    public function getHTML(
        string $a_comp,
        string $a_part,
        array $a_par = []
    ): array {
        $templateId = (string) ($a_par['tpl_id'] ?? '');
        if ($a_part !== 'template_get' || !StackQuestionSelectHtml::appliesToTemplate($templateId)) {
            return parent::getHTML($a_comp, $a_part, $a_par);
        }

        if (!$this->plugin_object instanceof ilHiddenStackQuestionPlugin
            || $this->plugin_object->isAssignedToRequiredRole($this->currentUserId())
        ) {
            return parent::getHTML($a_comp, $a_part, $a_par);
        }

        $html = (string) ($a_par['html'] ?? '');
        $restricted = $this->selectHtml()->withoutStackOption($html);
        if ($restricted === $html) {
            return parent::getHTML($a_comp, $a_part, $a_par);
        }

        return [
            'mode' => ilUIHookPluginGUI::REPLACE,
            'html' => $restricted,
        ];
    }

    private function selectHtml(): StackQuestionSelectHtml
    {
        if ($this->selectHtml instanceof StackQuestionSelectHtml) {
            return $this->selectHtml;
        }

        $labels = [];
        $questionTypeId = null;
        foreach (ilObjQuestionPool::_getQuestionTypes(true) as $label => $row) {
            $labels[(string) $label] = true;
            if ((string) ($row['type_tag'] ?? '') === self::STACK_QUESTION_TYPE) {
                $questionTypeId = (string) $row['question_type_id'];
            }
        }

        return $this->selectHtml = new StackQuestionSelectHtml(
            self::STACK_QUESTION_TYPE,
            $questionTypeId,
            $labels
        );
    }

    private function currentUserId(): int
    {
        global $DIC;

        return $DIC->user()->getId();
    }
}
