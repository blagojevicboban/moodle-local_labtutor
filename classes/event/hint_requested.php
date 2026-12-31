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

namespace local_labtutor\event;

/**
 * Event fired when a student requests an AI hint from the lab tutor.
 *
 * Records only metadata (lab kind, hint level, source and whether it was a follow-up question),
 * never the student's work, prompt text or AI reply.
 *
 * @package    local_labtutor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hint_requested extends \core\event\base {
    /**
     * Initialise event metadata.
     */
    protected function init(): void {
        $this->data['crud'] = 'r';
        $this->data['edulevel'] = self::LEVEL_PARTICIPATING;
    }

    /**
     * Return localised event name.
     *
     * @return string
     */
    public static function get_name(): string {
        return get_string('eventhintrequested', 'local_labtutor');
    }

    /**
     * Return non-localised description of what happened.
     *
     * @return string
     */
    public function get_description(): string {
        $kind = $this->other['kind'] ?? 'unknown';
        $level = (int) ($this->other['level'] ?? 1);
        $source = $this->other['source'] ?? 'ai';
        $extra = !empty($this->other['followup']) ? ' (follow-up)' : '';
        return "The user with id '{$this->userid}' requested a level {$level} {$source} hint " .
            "in lab kind '{$kind}'{$extra} in context '{$this->contextid}'.";
    }

    /**
     * Nothing in the other data refers to a record, so there is nothing to map when logs are restored.
     *
     * @return bool
     */
    public static function get_other_mapping(): bool {
        return false;
    }

    /**
     * Custom validation of event payload.
     */
    protected function validate_data(): void {
        parent::validate_data();
        if (empty($this->other['kind']) || !is_string($this->other['kind'])) {
            throw new \coding_exception('The \'kind\' value must be set in other.');
        }
        if (!isset($this->other['level']) || !is_int($this->other['level'])) {
            throw new \coding_exception('The \'level\' value must be an integer in other.');
        }
        if (empty($this->other['source']) || !is_string($this->other['source'])) {
            throw new \coding_exception('The \'source\' value must be set in other.');
        }
    }
}
