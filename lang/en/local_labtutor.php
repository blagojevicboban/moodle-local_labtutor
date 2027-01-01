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

/**
 * Strings of local_labtutor, en.
 *
 * @package    local_labtutor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aibusy'] = 'The AI is busy with other students. Here is a hint from rules; ask again in a minute.';
$string['aifailed'] = 'The AI could not answer right now.';
$string['aioff'] = 'The AI help is not available here.';
$string['aipolicy'] = 'Accept the AI policy of the site first.';
$string['ask'] = 'Ask {$a}';
$string['asking'] = '{$a} is thinking...';
$string['avatarlabel'] = 'The tutor {$a}';
$string['cachedef_requests'] = 'Requests to the tutor in the last hour';
$string['chip_check'] = 'What to check first?';
$string['chip_error'] = 'Explain the error';
$string['chip_example'] = 'Small test example';
$string['clear'] = 'New conversation';
$string['close'] = 'Close';
$string['compact'] = 'Compact button';
$string['courselimit'] = 'Requests per course per hour';
$string['courselimit_desc'] = 'Most AI requests across all users in a single course in an hour (0: no limit). Each AI hint calls your site\'s configured AI provider and may incur provider costs; set both user and course limits to control spending.';
$string['courselimitreached'] = 'This course reached the limit of {$a} hints in the last hour. Try again later.';
$string['disclosure'] = 'An AI tutor inspired by Nikola Tesla. It gives hints, not solutions, and it can be wrong.';
$string['disclosure_other'] = 'An AI tutor. It gives hints, not solutions, and it can be wrong.';
$string['disclosure_rules'] = 'A tutor inspired by Nikola Tesla. It gives hints from rules, not from an AI, and it can be wrong.';
$string['disclosure_rules_other'] = 'A tutor that gives hints from rules, not from an AI, and it can be wrong.';
$string['dockleft'] = 'Move to the left';
$string['dockright'] = 'Move to the right';
$string['emptywork'] = 'Write or build something first, then ask for a hint.';
$string['enabled'] = 'Enable the tutor';
$string['enabled_desc'] = 'Shows the tutor character in the labs. In quizzes only when the teacher enables hints per question. Off by default.';
$string['eventhintrequested'] = 'Lab tutor hint requested';
$string['expand'] = 'Expand button';
$string['fallback1'] = 'Read the exercise again. What should the program do, and what does it do now? Say it in one sentence.';
$string['fallback2'] = 'Run the program with a very small example and compare the result with what you expected. The first place where they differ is the place to look at.';
$string['fallback3'] = 'Go through the program line by line with that small example and write down the value of each variable after each line. The line after which a value is not what you expected is the one to change.';
$string['followup'] = 'Ask a follow-up question';
$string['followup_placeholder'] = 'Ask a short question about this hint...';
$string['labhint1'] = 'Read the exercise again. What should the result be, and what do you have now? Say it in one sentence.';
$string['labhint2'] = 'Change one thing only, look at what happens and compare it with what you expected. The first difference shows the place to look at.';
$string['labhint3'] = 'Go through your work step by step from the start, and at each step say what it should do and check it. The first step that is not as expected is the one to change.';
$string['labtutor:ask'] = 'Ask the lab tutor for a hint';
$string['levelbadge'] = 'Hint {$a->level} of {$a->max}';
$string['limit'] = 'Requests per hour';
$string['limit_desc'] = 'Most requests to the AI one user can make in an hour (0: no limit).';
$string['limitreached'] = 'You asked for {$a} hints in the last hour, the most allowed. Try again later.';
$string['listen'] = 'Listen';
$string['mode_ai'] = 'AI';
$string['mode_paused'] = 'Paused';
$string['mode_rules'] = 'Rules';
$string['morehelp'] = 'More help';
$string['name'] = 'Name of the tutor';
$string['name_desc'] = 'The name shown on the tutor\'s button and in the speech bubble.';
$string['openquiz'] = 'AI hints are paused while you have an open quiz attempt without AI hints. Finish the quiz "{$a}" to use AI again; meanwhile, here are hints from rules.';
$string['parallel'] = 'AI requests at the same time';
$string['parallel_desc'] = 'How many AI requests of all users can run at the same time (0: no limit). Above the limit the student gets a hint from rules at once instead of waiting. With an AI model on your own server set it to about 20 divided by the seconds that one answer takes, for example 5; with a cloud provider leave 0.';
$string['pluginname'] = 'Lab tutor';
$string['privacy:metadata:core_ai'] = 'The lab tutor stores no data itself. When the AI of the site answers, the exercise and the work of the student are sent to the AI provider, and the request is recorded by the AI subsystem of Moodle.';
$string['runfirst'] = 'Run the program first, then ask me again. When I see what it prints or which error it reports, my hint is more accurate.';
$string['say_and'] = 'and';
$string['say_dec'] = 'minus minus';
$string['say_eq'] = 'equals';
$string['say_ge'] = 'is greater than or equal to';
$string['say_inc'] = 'plus plus';
$string['say_le'] = 'is less than or equal to';
$string['say_ne'] = 'is not equal to';
$string['say_or'] = 'or';
$string['send'] = 'Ask';
$string['speech'] = 'Read answers aloud';
$string['speech_browser'] = 'Voice of the browser';
$string['speech_desc'] = 'Shows a Listen button under each answer of the tutor. It uses the voice of the student\'s browser. Serbian is read by a Croatian or Bosnian voice when the browser has no Serbian one; without a suitable voice the button is hidden. Some browsers (for example Edge) use an online voice service of their vendor, so the text of the answer may leave the device. The text is the tutor\'s answer only, never the student\'s work.';
$string['speech_off'] = 'Off';
$string['speechrate'] = 'Reading speed: {$a}x';
$string['status'] = 'Status';
$string['status_ai'] = 'Active with AI provider (text generation is available).';
$string['status_coursehint'] = 'Configure providers in <a href="{$a}">Site administration → General → AI</a>. Teachers can turn off AI per course with the course AI setting (Moodle 5.1+) or hide the tutor via the <code>local/labtutor:ask</code> capability.';
$string['status_off'] = 'Tutor is disabled.';
$string['status_rules'] = 'Active in rule-based mode only (no text-generation AI provider is enabled, or AI is switched off).';
$string['stoplisten'] = 'Stop';
$string['timeout'] = 'The AI is taking too long. Switching to hints from rules.';
$string['typing'] = 'Thinking';
$string['useai'] = 'Use the AI of the site';
$string['useai_desc'] = 'With an AI provider of the site (Site administration, General, AI) the tutor answers the student\'s question about the work. Without one, or when this is off, the tutor gives hints from rules only.';
$string['userules'] = 'Use rules instead';
