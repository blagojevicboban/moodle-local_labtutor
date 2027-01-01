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

/**
 * Tests of the local_labtutor_ask external function.
 *
 * @package    local_labtutor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_labtutor\external\ask
 */
final class ask_test extends \advanced_testcase {
    /**
     * Set up a course with an enrolled student and return the course context and user.
     *
     * @return array
     */
    private function setup_student(): array {
        $course = $this->getDataGenerator()->create_course();
        $user = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->setUser($user);
        return [\context_course::instance($course->id), $user];
    }

    /**
     * Make AI text generation report as available (works on both Moodle 4.5 static manager and Moodle 5.0+ DI manager).
     */
    private function stub_ai_available(): void {
        $ref = new \ReflectionMethod(\core_ai\manager::class, 'is_action_available');
        if ($ref->isStatic()) {
            set_config('apikey', 'sk-test', 'aiprovider_openai');
            if (class_exists('\core\plugininfo\aiprovider')) {
                \core\plugininfo\aiprovider::enable_plugin('openai', 1);
            } else {
                set_config('enabled', 1, 'aiprovider_openai');
            }
            if (method_exists(\core_ai\manager::class, 'set_action_state')) {
                \core_ai\manager::set_action_state('aiprovider_openai', 'generate_text', 1);
            }
            return;
        }
        $manager = $this->createMock(\core_ai\manager::class);
        $manager->method('is_action_available')->willReturn(true);
        if (method_exists(\core_ai\manager::class, 'is_action_enabled_in_context')) {
            $manager->method('is_action_enabled_in_context')->willReturn(true);
        }
        \core\di::set(\core_ai\manager::class, $manager);
    }

    /**
     * Without an enabled tutor or AI provider, ask throws aioff.
     */
    public function test_ask_aioff(): void {
        $this->resetAfterTest();
        [$context] = $this->setup_student();

        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage(get_string('aioff', 'local_labtutor'));
        ask::execute($context->id, 'algorithm', 1, '', '', 'READ a', '');
    }

    /**
     * Empty work throws emptywork without consuming a request.
     */
    public function test_ask_emptywork(): void {
        $this->resetAfterTest();
        [$context, $user] = $this->setup_student();
        set_config('enabled', 1, 'local_labtutor');
        set_config('useai', 1, 'local_labtutor');
        $this->stub_ai_available();
        \core_ai\manager::user_policy_accepted((int) $user->id, $context->id);

        try {
            ask::execute($context->id, 'algorithm', 1, '', '', '   ', '');
            $this->fail('Expected moodle_exception for empty work');
        } catch (\moodle_exception $e) {
            $this->assertSame('emptywork', $e->errorcode);
        } finally {
            \core\di::reset_container();
        }
    }

    /**
     * Exceeding the hourly request limit throws limitreached.
     */
    public function test_ask_limitreached(): void {
        $this->resetAfterTest();
        [$context, $user] = $this->setup_student();
        set_config('enabled', 1, 'local_labtutor');
        set_config('useai', 1, 'local_labtutor');
        set_config('limit', 1, 'local_labtutor');
        $this->stub_ai_available();
        \core_ai\manager::user_policy_accepted((int) $user->id, $context->id);
        \local_labtutor\local\tutor::take_request((int) $user->id);

        try {
            ask::execute($context->id, 'algorithm', 1, '', '', 'READ a', '');
            $this->fail('Expected moodle_exception for limitreached');
        } catch (\moodle_exception $e) {
            $this->assertSame('limitreached', $e->errorcode);
        } finally {
            \core\di::reset_container();
        }
    }

    /**
     * Exceeding the per-course hourly limit throws courselimitreached.
     */
    public function test_ask_courselimitreached(): void {
        $this->resetAfterTest();
        [$context, $user] = $this->setup_student();
        set_config('enabled', 1, 'local_labtutor');
        set_config('useai', 1, 'local_labtutor');
        set_config('limit', 20, 'local_labtutor');
        set_config('courselimit', 1, 'local_labtutor');
        $this->stub_ai_available();
        \core_ai\manager::user_policy_accepted((int) $user->id, $context->id);
        \local_labtutor\local\tutor::take_course_request(\local_labtutor\local\tutor::course_id($context));

        try {
            ask::execute($context->id, 'algorithm', 1, '', '', 'READ a', '');
            $this->fail('Expected moodle_exception for courselimitreached');
        } catch (\moodle_exception $e) {
            $this->assertSame('courselimitreached', $e->errorcode);
        } finally {
            \core\di::reset_container();
        }
    }

    /**
     * During a quiz without AI hints a request with the context of the course is refused, and no request is counted.
     */
    public function test_ask_during_quiz(): void {
        global $CFG;
        require_once($CFG->dirroot . '/mod/quiz/locallib.php');
        $this->resetAfterTest();
        [$context, $user] = $this->setup_student();
        set_config('enabled', 1, 'local_labtutor');
        set_config('useai', 1, 'local_labtutor');
        set_config('limit', 1, 'local_labtutor');
        $this->stub_ai_available();
        \core_ai\manager::user_policy_accepted((int) $user->id, $context->id);
        $gen = $this->getDataGenerator();
        $quiz = $gen->create_module('quiz', ['course' => $context->instanceid, 'sumgrades' => 1, 'grade' => 10]);
        $qgen = $gen->get_plugin_generator('core_question');
        $question = $qgen->create_question('shortanswer', null, ['category' => $qgen->create_question_category()->id]);
        quiz_add_quiz_question($question->id, $quiz);
        quiz_prepare_and_start_new_attempt(\mod_quiz\quiz_settings::create($quiz->id, $user->id), 1, null);

        try {
            ask::execute($context->id, 'algorithm', 1, '', '', 'READ a', '');
            $this->fail('Expected moodle_exception for openquiz');
        } catch (\moodle_exception $e) {
            $this->assertSame('openquiz', $e->errorcode);
            // The message names the quiz, also in the settings of the page.
            $this->assertStringContainsString($quiz->name, $e->getMessage());
            $config = \local_labtutor\local\tutor::config($context);
            $this->assertFalse($config['ai']);
            $this->assertStringContainsString($quiz->name, $config['openquiz']);
            $this->assertTrue(\local_labtutor\local\tutor::take_request((int) $user->id));
        } finally {
            \core\di::reset_container();
        }
    }

    /**
     * An unknown lab kind is rejected.
     */
    public function test_ask_invalid_kind(): void {
        $this->resetAfterTest();
        [$context, $user] = $this->setup_student();
        set_config('enabled', 1, 'local_labtutor');
        set_config('useai', 1, 'local_labtutor');
        $this->stub_ai_available();
        \core_ai\manager::user_policy_accepted((int) $user->id, $context->id);

        try {
            ask::execute($context->id, 'unknownlab', 1, '', '', 'READ a', '');
            $this->fail('Expected invalid_parameter_exception for unknown kind');
        } catch (\invalid_parameter_exception $e) {
            $this->assertStringContainsString('unknownlab', $e->getMessage());
        } finally {
            \core\di::reset_container();
        }
    }

    /**
     * Reaching the course limit does not consume the user's own hourly quota.
     */
    public function test_ask_courselimit_preserves_user_quota(): void {
        $this->resetAfterTest();
        [$context, $user] = $this->setup_student();
        set_config('enabled', 1, 'local_labtutor');
        set_config('useai', 1, 'local_labtutor');
        set_config('limit', 1, 'local_labtutor');
        set_config('courselimit', 1, 'local_labtutor');
        $this->stub_ai_available();
        \core_ai\manager::user_policy_accepted((int) $user->id, $context->id);
        \local_labtutor\local\tutor::take_course_request(\local_labtutor\local\tutor::course_id($context));

        try {
            ask::execute($context->id, 'algorithm', 1, '', '', 'READ a', '');
            $this->fail('Expected courselimitreached');
        } catch (\moodle_exception $e) {
            $this->assertSame('courselimitreached', $e->errorcode);
            $this->assertTrue(\local_labtutor\local\tutor::take_request((int) $user->id));
        } finally {
            \core\di::reset_container();
        }
    }

    /**
     * An empty AI answer throws aifailed and rolls back both user and course quotas.
     */
    public function test_ask_empty_ai_response_rolls_back_quota(): void {
        $ref = new \ReflectionMethod(\core_ai\manager::class, 'is_action_available');
        if ($ref->isStatic()) {
            $this->markTestSkipped('DI core_ai manager stub requires Moodle 5.0+.');
        }
        $this->resetAfterTest();
        [$context, $user] = $this->setup_student();
        set_config('enabled', 1, 'local_labtutor');
        set_config('useai', 1, 'local_labtutor');
        set_config('limit', 1, 'local_labtutor');
        set_config('courselimit', 1, 'local_labtutor');
        \core_ai\manager::user_policy_accepted((int) $user->id, $context->id);

        $response = new \core_ai\aiactions\responses\response_generate_text(true);
        $response->set_response_data(['generatedcontent' => '   ']);
        $manager = $this->createMock(\core_ai\manager::class);
        $manager->method('is_action_available')->willReturn(true);
        if (method_exists(\core_ai\manager::class, 'is_action_enabled_in_context')) {
            $manager->method('is_action_enabled_in_context')->willReturn(true);
        }
        $manager->method('process_action')->willReturn($response);
        \core\di::set(\core_ai\manager::class, $manager);

        try {
            ask::execute($context->id, 'algorithm', 1, '', '', 'READ a', '');
            $this->fail('Expected aifailed for empty AI response');
        } catch (\moodle_exception $e) {
            $this->assertSame('aifailed', $e->errorcode);
            $this->assertDebuggingCalledCount(1);
            $this->assertTrue(\local_labtutor\local\tutor::take_request((int) $user->id));
            $this->assertTrue(\local_labtutor\local\tutor::take_course_request(
                \local_labtutor\local\tutor::course_id($context)
            ));
        } finally {
            \core\di::reset_container();
        }
    }

    /**
     * A provider failure hides raw error details from the exception, logs via debugging(), and rolls back quota.
     */
    public function test_ask_ai_error_hides_details_and_rolls_back_quota(): void {
        $ref = new \ReflectionMethod(\core_ai\manager::class, 'is_action_available');
        if ($ref->isStatic()) {
            $this->markTestSkipped('DI core_ai manager stub requires Moodle 5.0+.');
        }
        $this->resetAfterTest();
        [$context, $user] = $this->setup_student();
        set_config('enabled', 1, 'local_labtutor');
        set_config('useai', 1, 'local_labtutor');
        set_config('limit', 1, 'local_labtutor');
        set_config('courselimit', 1, 'local_labtutor');
        \core_ai\manager::user_policy_accepted((int) $user->id, $context->id);

        $manager = $this->createMock(\core_ai\manager::class);
        $manager->method('is_action_available')->willReturn(true);
        if (method_exists(\core_ai\manager::class, 'is_action_enabled_in_context')) {
            $manager->method('is_action_enabled_in_context')->willReturn(true);
        }
        $manager->method('process_action')->willThrowException(new \RuntimeException('SECRET_UPSTREAM_500'));
        \core\di::set(\core_ai\manager::class, $manager);

        try {
            ask::execute($context->id, 'algorithm', 1, '', '', 'READ a', '');
            $this->fail('Expected aifailed');
        } catch (\moodle_exception $e) {
            $this->assertSame('aifailed', $e->errorcode);
            $this->assertStringNotContainsString('SECRET_UPSTREAM_500', $e->getMessage());
            $this->assertDebuggingCalledCount(1);
            $this->assertTrue(\local_labtutor\local\tutor::take_request((int) $user->id));
        } finally {
            \core\di::reset_container();
        }
    }

    /**
     * Inside a quiz, the server uses the question's own text as the exercise, ignoring any task sent by the browser.
     */
    public function test_ask_quiz_uses_server_question_text(): void {
        global $CFG, $DB;
        $ref = new \ReflectionMethod(\core_ai\manager::class, 'is_action_available');
        if ($ref->isStatic() || !$DB->get_manager()->table_exists('qtype_algorithm_options')) {
            $this->markTestSkipped('Requires Moodle 5.0+ DI core_ai manager and qtype_algorithm.');
        }
        require_once($CFG->dirroot . '/mod/quiz/locallib.php');
        $this->resetAfterTest();
        [$coursectx, $user] = $this->setup_student();
        set_config('enabled', 1, 'local_labtutor');
        set_config('useai', 1, 'local_labtutor');
        $gen = $this->getDataGenerator();
        $quiz = $gen->create_module('quiz', ['course' => $coursectx->instanceid, 'sumgrades' => 1, 'grade' => 10]);
        $quizctx = \context_module::instance($quiz->cmid);
        $qgen = $gen->get_plugin_generator('core_question');
        $question = $qgen->create_question('shortanswer', null, [
            'category' => $qgen->create_question_category()->id,
            'questiontext' => ['text' => 'SERVER_REAL_TASK', 'format' => FORMAT_HTML],
        ]);
        quiz_add_quiz_question($question->id, $quiz);
        $DB->set_field('question', 'qtype', 'algorithm', ['id' => $question->id]);
        $DB->insert_record('qtype_algorithm_options', (object) ['questionid' => $question->id, 'aihints' => 1]);
        quiz_prepare_and_start_new_attempt(\mod_quiz\quiz_settings::create($quiz->id, $user->id), 1, null);
        \core_ai\manager::user_policy_accepted((int) $user->id, $quizctx->id);

        $captured = '';
        $response = new \core_ai\aiactions\responses\response_generate_text(true);
        $response->set_response_data(['generatedcontent' => 'Check your loop condition.']);
        $manager = $this->createMock(\core_ai\manager::class);
        $manager->method('is_action_available')->willReturn(true);
        if (method_exists(\core_ai\manager::class, 'is_action_enabled_in_context')) {
            $manager->method('is_action_enabled_in_context')->willReturn(true);
        }
        $manager->method('process_action')->willReturnCallback(function ($action) use (&$captured, $response) {
            $captured = $action->get_configuration('prompttext');
            return $response;
        });
        \core\di::set(\core_ai\manager::class, $manager);

        try {
            $result = ask::execute($quizctx->id, 'algorithm', 1, '', 'FORGED_BROWSER_TASK', 'READ a', '', (int) $question->id);
            $this->assertSame('Check your loop condition.', $result['text']);
            $this->assertStringContainsString('SERVER_REAL_TASK', $captured);
            $this->assertStringNotContainsString('FORGED_BROWSER_TASK', $captured);
        } finally {
            \core\di::reset_container();
        }
    }

    /**
     * On a site in Serbian Cyrillic the AI is asked for the Latin script and the student gets Cyrillic.
     */
    public function test_ask_serbian_cyrillic(): void {
        global $SESSION;
        $ref = new \ReflectionMethod(\core_ai\manager::class, 'is_action_available');
        if ($ref->isStatic()) {
            $this->markTestSkipped('DI core_ai manager stub requires Moodle 5.0+.');
        }
        $this->resetAfterTest();
        [$context, $user] = $this->setup_student();
        set_config('enabled', 1, 'local_labtutor');
        set_config('useai', 1, 'local_labtutor');
        \core_ai\manager::user_policy_accepted((int) $user->id, $context->id);
        $captured = '';
        $response = new \core_ai\aiactions\responses\response_generate_text(true);
        $response->set_response_data(['generatedcontent' => 'Klasa Ucenik nema override.']);
        $manager = $this->createMock(\core_ai\manager::class);
        $manager->method('is_action_available')->willReturn(true);
        if (method_exists(\core_ai\manager::class, 'is_action_enabled_in_context')) {
            $manager->method('is_action_enabled_in_context')->willReturn(true);
        }
        $manager->method('process_action')->willReturnCallback(function ($action) use (&$captured, $response) {
            $captured = $action->get_configuration('prompttext');
            return $response;
        });
        \core\di::set(\core_ai\manager::class, $manager);
        $SESSION->forcelang = 'sr_cr';

        $sink = $this->redirectEvents();
        try {
            $result = ask::execute($context->id, 'codelab', 1, 'C#', '', 'class Ucenik {}', '', 0, 'Шта је љубав?');
            $this->assertSame('Класа Ucenik нема override.', $result['text']);
            $this->assertStringContainsString('(Latin script)', $captured);
            $this->assertStringContainsString('Šta je ljubav?', $captured);
            $events = array_values(array_filter(
                $sink->get_events(),
                fn($e) => $e instanceof \local_labtutor\event\hint_requested
            ));
            $this->assertCount(1, $events);
            $this->assertSame('codelab', $events[0]->other['kind']);
            $this->assertFalse($events[0]::get_other_mapping());
            $this->assertSame(1, $events[0]->other['level']);
            $this->assertSame('ai', $events[0]->other['source']);
            $this->assertTrue($events[0]->other['followup']);
            $this->assertStringNotContainsString('Ucenik', $events[0]->get_description());
        } finally {
            $sink->close();
            unset($SESSION->forcelang);
            \core\di::reset_container();
        }
    }

    /**
     * With as many running AI requests as the setting allows the next one is refused and does not count for the student.
     */
    public function test_ask_busy(): void {
        $this->resetAfterTest();
        [$context, $user] = $this->setup_student();
        set_config('enabled', 1, 'local_labtutor');
        set_config('useai', 1, 'local_labtutor');
        set_config('limit', 1, 'local_labtutor');
        set_config('parallel', 1, 'local_labtutor');
        $this->stub_ai_available();
        \core_ai\manager::user_policy_accepted((int) $user->id, $context->id);
        $running = \local_labtutor\local\tutor::begin_request();
        $this->assertNotNull($running);

        try {
            ask::execute($context->id, 'algorithm', 1, '', '', 'READ a', '');
            $this->fail('Expected moodle_exception for aibusy');
        } catch (\moodle_exception $e) {
            $this->assertSame('aibusy', $e->errorcode);
        } finally {
            \core\di::reset_container();
        }
        \local_labtutor\local\tutor::end_request($running);
        // A request over the limit of the student leaves no running request behind.
        $this->assertTrue(\local_labtutor\local\tutor::take_request((int) $user->id));
        $this->stub_ai_available();
        try {
            ask::execute($context->id, 'algorithm', 1, '', '', 'READ a', '');
            $this->fail('Expected moodle_exception for limitreached');
        } catch (\moodle_exception $e) {
            $this->assertSame('limitreached', $e->errorcode);
        } finally {
            \core\di::reset_container();
        }
        $this->assertNotNull(\local_labtutor\local\tutor::begin_request());
    }
}
