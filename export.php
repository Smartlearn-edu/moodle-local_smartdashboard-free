<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Grade report export endpoint (HTML and CSV).
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->dirroot . '/local/smartdashboard/lib.php');

require_login();
require_sesskey();
require_capability('local/smartdashboard:view', \context_system::instance());

$action = required_param('action', PARAM_ALPHANUMEXT);
$userid = optional_param('userid', (int) $USER->id, PARAM_INT);

if ($userid <= 0 || !local_smartdashboard_can_access_user($userid, (int) $USER->id)) {
    $errctx = ($userid > 0) ? \context_user::instance($userid, IGNORE_MISSING) : false;
    throw new \required_capability_exception(
        $errctx ?: \context_system::instance(),
        'local/smartdashboard:view',
        'nopermissions',
        ''
    );
}

$includedesc = (bool) optional_param('includedesc', 0, PARAM_BOOL);

switch ($action) {
    case 'export_html':
        $exporter = new \local_smartdashboard\grades_exporter($userid, $includedesc);
        $exporter->export_user_grades();
        exit;

    case 'export_csv':
        $exporter = new \local_smartdashboard\grades_exporter($userid, $includedesc);
        $exporter->export_user_grades_csv();
        exit;

    default:
        throw new \moodle_exception('invalidaction', 'local_smartdashboard');
}
