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

namespace local_labtutor;

use local_labtutor\local\question;
use local_labtutor\local\tutor;

/**
 * Tests of the tutor beside a question, and of the option of the question types of the labs.
 *
 * @package    local_labtutor
 * @copyright  2027 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_labtutor\local\question
 */
final class question_test extends \advanced_testcase {
    /**
     * The tutor is shown only when the teacher allowed it, the question can be answered and the tutor is on.
     */
    public function test_mount(): void {
        global $PAGE;
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $this->setUser($this->getDataGenerator()->create_and_enrol($course));
        $PAGE->set_context(\context_course::instance($course->id));
        $options = new \question_display_options();
        $attempt = function (int $aihints): \question_attempt {
            $qa = $this->createStub(\question_attempt::class);
            $qa->method('get_question')->willReturn((object) ['id' => 5, 'aihints' => $aihints]);
            $qa->method('get_field_prefix')->willReturn('q1:1_');
            $qa->method('get_outer_question_div_unique_id')->willReturn('question-1-1');
            return $qa;
        };

        set_config('enabled', 0, 'local_labtutor');
        $this->assertFalse(question::mount($PAGE, $attempt(1), $options, 'netlab'));
        set_config('enabled', 1, 'local_labtutor');
        $this->assertTrue(question::mount($PAGE, $attempt(1), $options, 'netlab'));
        $this->assertFalse(question::mount($PAGE, $attempt(0), $options, 'netlab'));
        $this->assertFalse(question::mount($PAGE, $attempt(1), $options, 'unknown'));
        $options->readonly = true;
        $this->assertFalse(question::mount($PAGE, $attempt(1), $options, 'netlab'));
    }

    /**
     * Every installed question type of the labs keeps the option: when it is loaded, in Moodle XML and in a copy of a quiz.
     */
    public function test_option_is_kept(): void {
        global $CFG, $DB, $USER;
        require_once($CFG->dirroot . '/course/lib.php');
        require_once($CFG->libdir . '/xmlize.php');
        require_once($CFG->dirroot . '/question/format/xml/format.php');
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $quiz = $this->getDataGenerator()->create_module('quiz', ['course' => $course->id]);
        $generator = $this->getDataGenerator()->get_plugin_generator('core_question');
        $category = $generator->create_question_category(['contextid' => \context_module::instance($quiz->cmid)->id]);
        $tables = [];
        foreach (array_keys(tutor::KINDS) as $qtype) {
            $table = "qtype_{$qtype}_options";
            $columns = $DB->get_columns($table);
            if (!isset($columns['aihints'])) {
                continue;
            }
            $tables[$qtype] = $table;
            $created = $generator->create_question('shortanswer', null, ['category' => $category->id,
                'createdby' => $USER->id, 'name' => $qtype]);
            $DB->delete_records('question_answers', ['question' => $created->id]);
            $DB->delete_records('qtype_shortanswer_options', ['questionid' => $created->id]);
            $DB->set_field('question', 'qtype', $qtype, ['id' => $created->id]);
            $row = ['questionid' => $created->id, 'aihints' => 1];
            foreach ($columns as $name => $column) {
                if ($column->not_null && !$column->has_default && $name !== 'id' && !isset($row[$name])) {
                    $row[$name] = in_array($column->meta_type, ['C', 'X']) ? '' : 0;
                }
            }
            $DB->insert_record($table, (object) $row);
            \question_bank::notify_question_edited($created->id);

            $data = \question_bank::load_question_data($created->id);
            $this->assertEquals(1, $data->options->aihints, $qtype);
            $format = new \qformat_xml();
            $xml = $format->writequestion($data);
            $this->assertMatchesRegularExpression('~<aihints>(<text>)?1(</text>)?</aihints>~', $xml, $qtype);
            $type = \question_bank::get_qtype($qtype);
            $parsed = xmlize($xml)['question'];
            $this->assertEquals(1, $type->import_from_xml($parsed, null, $format)->aihints, $qtype);
            // A file from before the option: off.
            unset($parsed['#']['aihints']);
            $this->assertEmpty($type->import_from_xml($parsed, null, $format)->aihints ?? 0, $qtype);
        }
        if (!$tables) {
            $this->markTestSkipped('No question type of the labs has the option.');
        }

        duplicate_module($course, get_fast_modinfo($course)->get_cm($quiz->cmid));
        foreach ($tables as $qtype => $table) {
            $this->assertEquals(2, $DB->count_records($table, ['aihints' => 1]), $qtype);
        }
    }
}
