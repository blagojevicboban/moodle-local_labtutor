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

namespace local_labtutor\hook;

use core\attribute\label;
use core\attribute\tags;

/**
 * Hook allowing question-type plugins to opt in to lab tutor hints on a specific quiz question.
 *
 * By default hints in quizzes are disallowed. A question type that supports teacher-configured
 * AI hints should listen to this hook and call allow() when the given question permits hints.
 *
 * @package    local_labtutor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[label('Allow lab tutor hints on a quiz question')]
#[tags('quiz', 'labtutor')]
class question_hints_allowed {
    /** @var bool Whether any listener allowed hints for this question. */
    private bool $allowed = false;

    /**
     * Constructor.
     *
     * @param \context $context the quiz or page context
     * @param int $questionid the question id inside the student's open attempt
     * @param int $userid the student's user id
     */
    public function __construct(
        /** @var \context The quiz or page context. */
        public readonly \context $context,
        /** @var int The question id inside the student's open attempt. */
        public readonly int $questionid,
        /** @var int The student's user id. */
        public readonly int $userid,
    ) {
    }

    /**
     * Mark this question as allowing lab tutor hints.
     */
    public function allow(): void {
        $this->allowed = true;
    }

    /**
     * Whether any listener allowed hints for this question.
     *
     * @return bool
     */
    public function is_allowed(): bool {
        return $this->allowed;
    }
}
