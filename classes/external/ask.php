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

namespace local_labtutor\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;
use local_labtutor\local\cyrillic;
use local_labtutor\local\tutor;

/**
 * Ask the tutor for a hint about the student's work.
 *
 * @package    local_labtutor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class ask extends external_api {
    /**
     * Parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'contextid' => new external_value(PARAM_INT, 'Context of the page'),
            'kind' => new external_value(PARAM_ALPHANUMEXT, 'Kind of lab (codelab)'),
            'level' => new external_value(PARAM_INT, 'Level of help, 1 to 3'),
            'lang' => new external_value(PARAM_TEXT, 'Language of the work (python, c ...)', VALUE_DEFAULT, ''),
            'task' => new external_value(PARAM_RAW, 'The exercise', VALUE_DEFAULT, ''),
            'work' => new external_value(PARAM_RAW, 'The work of the student'),
            'problem' => new external_value(PARAM_RAW, 'Messages of the lab', VALUE_DEFAULT, ''),
            'questionid' => new external_value(PARAM_INT, 'Question id inside a quiz, 0 outside', VALUE_DEFAULT, 0),
            'question' => new external_value(PARAM_TEXT, 'Optional follow-up question of the student', VALUE_DEFAULT, ''),
            'history' => new external_value(PARAM_RAW, 'Optional recent conversation history in this session', VALUE_DEFAULT, ''),
        ]);
    }

    /**
     * Ask for the hint.
     *
     * @param int $contextid
     * @param string $kind
     * @param int $level
     * @param string $lang
     * @param string $task
     * @param string $work
     * @param string $problem
     * @param int $questionid
     * @param string $question
     * @param string $history
     * @return array
     */
    public static function execute(
        int $contextid,
        string $kind,
        int $level,
        string $lang,
        string $task,
        string $work,
        string $problem,
        int $questionid = 0,
        string $question = '',
        string $history = ''
    ): array {
        global $USER;
        $params = self::validate_parameters(self::execute_parameters(), ['contextid' => $contextid, 'kind' => $kind,
            'level' => $level, 'lang' => $lang, 'task' => $task, 'work' => $work, 'problem' => $problem,
            'questionid' => $questionid, 'question' => $question, 'history' => $history]);
        $context = \context::instance_by_id($params['contextid']);
        self::validate_context($context);
        require_capability('local/labtutor:ask', $context);
        if (!array_key_exists($params['kind'], tutor::KINDS)) {
            throw new \invalid_parameter_exception('Unknown lab kind: ' . $params['kind']);
        }
        if (!tutor::available($context, $params['questionid'])) {
            throw new \moodle_exception('aioff', 'local_labtutor');
        }
        if (!tutor::provider_available($context)) {
            throw new \moodle_exception('aioff', 'local_labtutor');
        }
        $quizname = tutor::open_quiz_name($context);
        if ($quizname !== null) {
            throw new \moodle_exception('openquiz', 'local_labtutor', '', $quizname);
        }
        if (!\core_ai\manager::get_user_policy_status((int) $USER->id)) {
            throw new \moodle_exception('aipolicy', 'local_labtutor');
        }
        if (trim($params['work']) === '') {
            throw new \moodle_exception('emptywork', 'local_labtutor');
        }
        // More requests than the AI can answer in time only make everybody wait: the browser shows a hint from rules.
        $running = tutor::begin_request();
        if ($running === null) {
            throw new \moodle_exception('aibusy', 'local_labtutor');
        }
        try {
            $reservation = tutor::reserve_requests((int) $USER->id, tutor::course_id($context));
        } catch (\moodle_exception $e) {
            tutor::end_request($running);
            throw $e;
        }
        $task = tutor::in_quiz($context) ? tutor::question_task($params['questionid']) : $params['task'];
        // The international name of the language of the user. The AI writes Serbian in the Latin script, also for sr_cr.
        $cyrillic = current_language() === 'sr_cr';
        $language = get_string('thislanguageint', 'langconfig');
        $language .= $cyrillic || current_language() === 'sr_lt' ? ' (Latin script)' : '';
        $action = new \core_ai\aiactions\generate_text(
            contextid: $context->id,
            userid: (int) $USER->id,
            prompttext: tutor::prompt(
                $params['kind'],
                $params['level'],
                $params['lang'],
                $task,
                $params['work'],
                $params['problem'],
                $language,
                $cyrillic ? cyrillic::to_latin($params['question']) : $params['question'],
                $cyrillic ? cyrillic::to_latin($params['history']) : $params['history']
            ),
        );
        // The AI can take long: other pages and requests of the student must not wait for the session.
        \core\session\manager::write_close();
        try {
            $response = \core\di::get(\core_ai\manager::class)->process_action($action);
        } catch (\Throwable $e) {
            tutor::release_requests($reservation);
            debugging('local_labtutor AI error: ' . $e->getMessage(), DEBUG_DEVELOPER);
            throw new \moodle_exception('aifailed', 'local_labtutor');
        } finally {
            tutor::end_request($running);
        }
        if (!$response->get_success()) {
            tutor::release_requests($reservation);
            debugging('local_labtutor AI error: ' . $response->get_errormessage(), DEBUG_DEVELOPER);
            throw new \moodle_exception('aifailed', 'local_labtutor');
        }
        $text = trim((string) ($response->get_response_data()['generatedcontent'] ?? ''));
        if ($text === '') {
            tutor::release_requests($reservation);
            debugging('local_labtutor AI error: empty generatedcontent', DEBUG_DEVELOPER);
            throw new \moodle_exception('aifailed', 'local_labtutor');
        }
        $event = \local_labtutor\event\hint_requested::create([
            'context' => $context,
            'userid' => (int) $USER->id,
            'other' => [
                'kind' => $params['kind'],
                'level' => max(1, min(tutor::MAX_LEVEL, $params['level'])),
                'source' => 'ai',
                'followup' => trim($params['question']) !== '',
            ],
        ]);
        $event->trigger();
        return ['text' => $cyrillic ? cyrillic::from_latin($text, $params['work']) : $text];
    }

    /**
     * Result.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'text' => new external_value(PARAM_RAW, 'The hint (plain text)'),
        ]);
    }
}
