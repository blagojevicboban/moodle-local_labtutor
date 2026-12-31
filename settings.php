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
 * Settings of the lab tutor.
 *
 * @package    local_labtutor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_labtutor', get_string('pluginname', 'local_labtutor'));
    $ADMIN->add('localplugins', $settings);

    if ($ADMIN->fulltree) {
        $enabled = (bool) get_config('local_labtutor', 'enabled');
        $aiok = $enabled && \local_labtutor\local\tutor::provider_available(\context_system::instance());
        if (!$enabled) {
            $status = \html_writer::div(
                get_string('status_off', 'local_labtutor'),
                'alert alert-secondary mb-2'
            );
        } else if ($aiok) {
            $status = \html_writer::div(
                get_string('status_ai', 'local_labtutor'),
                'alert alert-success mb-2'
            );
        } else {
            $status = \html_writer::div(
                get_string('status_rules', 'local_labtutor'),
                'alert alert-warning mb-2'
            );
        }
        $aiurl = (new \moodle_url('/admin/category.php', ['category' => 'ai']))->out(false);
        $status .= \html_writer::tag(
            'p',
            get_string('status_coursehint', 'local_labtutor', $aiurl),
            ['class' => 'mb-0']
        );
        $settings->add(new admin_setting_heading(
            'local_labtutor/status',
            get_string('status', 'local_labtutor'),
            $status
        ));
    }

    $settings->add(new admin_setting_configcheckbox(
        'local_labtutor/enabled',
        get_string('enabled', 'local_labtutor'),
        get_string('enabled_desc', 'local_labtutor'),
        0
    ));
    $settings->add(new admin_setting_configtext(
        'local_labtutor/name',
        get_string('name', 'local_labtutor'),
        get_string('name_desc', 'local_labtutor'),
        'Tesla',
        PARAM_TEXT
    ));
    $settings->add(new admin_setting_configcheckbox(
        'local_labtutor/useai',
        get_string('useai', 'local_labtutor'),
        get_string('useai_desc', 'local_labtutor'),
        1
    ));
    $settings->add(new admin_setting_configselect(
        'local_labtutor/speech',
        get_string('speech', 'local_labtutor'),
        get_string('speech_desc', 'local_labtutor'),
        'browser',
        [
            'off' => get_string('speech_off', 'local_labtutor'),
            'browser' => get_string('speech_browser', 'local_labtutor'),
        ]
    ));
    $settings->add(new admin_setting_configtext(
        'local_labtutor/limit',
        get_string('limit', 'local_labtutor'),
        get_string('limit_desc', 'local_labtutor'),
        20,
        PARAM_INT
    ));
    $settings->add(new admin_setting_configtext(
        'local_labtutor/courselimit',
        get_string('courselimit', 'local_labtutor'),
        get_string('courselimit_desc', 'local_labtutor'),
        200,
        PARAM_INT
    ));
    $settings->add(new admin_setting_configtext(
        'local_labtutor/parallel',
        get_string('parallel', 'local_labtutor'),
        get_string('parallel_desc', 'local_labtutor'),
        0,
        PARAM_INT
    ));
}
