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

use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Tests of the local_labtutor_ask external function.
 *
 * @package    local_labtutor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(ask::class)]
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
                \core_ai\manager::set_action_state('aiprovider_openai', \core_ai\aiactions\generate_text::class, 1);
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
}
