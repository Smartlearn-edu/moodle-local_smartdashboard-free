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
 * External API for lazy-loading student grade details (Free edition).
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_smartdashboard\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;

/**
 * External endpoint for student grade details section.
 */
class grade_details extends external_api {
    /**
     * Parameters for get_student_grade_details.
     *
     * @return external_function_parameters
     */
    public static function get_student_grade_details_parameters() {
        return new external_function_parameters([
            'userid' => new external_value(\PARAM_INT, 'Target student user ID (0 = current user)', \VALUE_DEFAULT, 0),
        ]);
    }

    /**
     * Lazy-load full inline grades HTML for a student.
     *
     * @param int $userid Target user ID (0 defaults to $USER->id).
     * @return array
     */
    public static function get_student_grade_details($userid = 0) {
        global $CFG, $USER;

        require_once($CFG->dirroot . '/local/smartdashboard/lib.php');

        $params = self::validate_parameters(self::get_student_grade_details_parameters(), [
            'userid' => $userid,
        ]);
        $targetuserid = ($params['userid'] > 0) ? (int) $params['userid'] : (int) $USER->id;

        $context = \context_user::instance($targetuserid);
        self::validate_context($context);

        if (!local_smartdashboard_can_access_user($targetuserid, (int) $USER->id)) {
            throw new \required_capability_exception($context, 'local/smartdashboard:view', 'nopermissions', '');
        }

        $exporter = new \local_smartdashboard\grades_exporter($targetuserid, false);
        $inlinegrades = $exporter->get_inline_grades_html();

        return [
            'userid' => $targetuserid,
            'inlinegrades' => $inlinegrades,
        ];
    }

    /**
     * Return definition for get_student_grade_details.
     *
     * @return external_single_structure
     */
    public static function get_student_grade_details_returns() {
        return new external_single_structure([
            'userid' => new external_value(\PARAM_INT, 'Student user ID'),
            'inlinegrades' => new external_value(\PARAM_RAW, 'Rendered inline course grades HTML'),
        ]);
    }
}
