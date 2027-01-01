<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace local_labtutor\local;

/**
 * The tutor beside a question of a quiz. A question type with the column aihints in its table qtype_<name>_options
 * only calls mount() in its renderer; the browser module local_labtutor/question reads the answer of the student from
 * the fields of the question.
 *
 * @package    local_labtutor
 * @copyright  2027 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class question {
    /**
     * Show the tutor beside a question, when its teacher allowed hints, the student can still answer it and the tutor is on.
     *
     * Options, all optional:
     * - lang: what the student writes in, for the prompt (such as 'HTML, CSS and JavaScript');
     * - about: a line about the exercise that the fields do not tell (such as the 3D model);
     * - exclude: names of fields of the answer that the tutor must not see;
     * - shown: true when the question text has values of this student, which the text in the database does not have.
     *
     * @param \moodle_page $page the page
     * @param \question_attempt $qa the attempt at the question
     * @param \question_display_options $options what is shown to the user
     * @param string $kind kind of lab, a key of tutor::KINDS
     * @param array $extra see above
     * @return bool is the tutor shown
     */
    public static function mount(
        \moodle_page $page,
        \question_attempt $qa,
        \question_display_options $options,
        string $kind,
        array $extra = []
    ): bool {
        $question = $qa->get_question(false);
        if (!empty($options->readonly) || empty($question->aihints) || !isset(tutor::KINDS[$kind])) {
            return false;
        }
        $config = tutor::config($page->context, (int) $question->id);
        if ($config === null) {
            return false;
        }
        $page->requires->js_call_amd('local_labtutor/question', 'init', [[
            'questionid' => (int) $question->id,
            'divid' => $qa->get_outer_question_div_unique_id(),
            'prefix' => $qa->get_field_prefix(),
            'kind' => $kind,
            'tutor' => $config,
            'lang' => (string) ($extra['lang'] ?? ''),
            'about' => (string) ($extra['about'] ?? ''),
            'exclude' => array_values($extra['exclude'] ?? []),
            'shown' => !empty($extra['shown']),
        ]]);
        return true;
    }
}
