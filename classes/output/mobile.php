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
 * Mobile output class for Smart Dashboard.
 *
 * Provides the PHP methods called by the Moodle App via
 * tool_mobile_get_content to render Ionic templates.
 *
 * @package     local_smartdashboard
 * @copyright   2025 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_smartdashboard\output;

/**
 * Mobile output class.
 *
 * Contains static methods referenced from db/mobile.php handlers.
 * Each method returns a content response array with templates,
 * otherdata, and optional JavaScript.
 */
class mobile {
    /**
     * Returns the main dashboard view for the mobile app.
     *
     * This is a dynamic template: it is generated each time the user
     * opens the Smart Dashboard from the app's main menu. The method
     * detects the user's role and renders the appropriate welcome view.
     *
     * @param array $args Arguments passed by the app (userid, appversioncode, etc.)
     * @return array Content response with templates and otherdata
     */
    public static function mobile_view_dashboard($args) {
        global $OUTPUT, $USER, $CFG, $DB;

        // Determine user role (supports dual-role users who both teach and study in different courses).
        $context = \context_system::instance();
        require_capability('local/smartdashboard:view', $context);
        $isprivileged = has_capability('moodle/site:config', $context)
                     || has_capability('moodle/course:create', $context)
                     || is_siteadmin();

        $isstudent = false;
        $isteacher = false;
        if (!$isprivileged) {
            $studentroles = get_archetype_roles('student');
            if (!empty($studentroles)) {
                [$rinsql, $rparams] = $DB->get_in_or_equal(array_keys($studentroles), SQL_PARAMS_NAMED, 'strole');
                $rparams['userid'] = (int) $USER->id;
                $isstudent = $DB->record_exists_sql(
                    "SELECT 1 FROM {role_assignments} WHERE userid = :userid AND roleid {$rinsql}",
                    $rparams
                );
            }

            $mycourses = enrol_get_all_users_courses($USER->id, true, 'id');
            if (!empty($mycourses)) {
                require_once($CFG->dirroot . '/local/smartdashboard/lib.php');
                local_smartdashboard_preload_course_contexts(array_keys($mycourses));
            }
            foreach ($mycourses as $course) {
                $cctx = \context_course::instance($course->id, IGNORE_MISSING);
                if ($cctx && (has_capability('moodle/grade:viewall', $cctx) || has_capability('moodle/course:update', $cctx))) {
                    $isteacher = true;
                    break;
                }
            }
        }

        // Build template data.
        $data = [
            'userid' => $USER->id,
            'userfullname' => fullname($USER),
            'isstudent' => $isstudent,
            'isprivileged' => $isprivileged,
            'isteacher' => $isteacher,
            'wwwroot' => $CFG->wwwroot,
            'dashboardurl' => (new \moodle_url('/local/smartdashboard/index.php'))->out(false),
            'courses' => [],
        ];

        // Fetch student specific data.
        if ($isstudent) {
            $data['welcomemessage'] = get_string('welcomebackstudent', 'local_smartdashboard', fullname($USER));

            try {
                $data['courses'] = \local_smartdashboard\local\mobile_helper::get_student_courses_summary((int) $USER->id);
            } catch (\Exception $e) {
                debugging('local_smartdashboard mobile student progress error: ' . $e->getMessage(), DEBUG_DEVELOPER);
            }
        }

        // Fetch teacher/admin specific data.
        if ($isteacher || $isprivileged) {
            try {
                // Fetch grading overview (courseid 0 means all courses).
                $grading = \local_smartdashboard\external\grading::get_grading_overview(0);
                if (!empty($grading['courses'])) {
                    $data['gradingcourses'] = $grading['courses'];
                    $data['hasgrading'] = true;
                }
            } catch (\Exception $e) {
                unset($e);
            }
        }

        return [
            'templates' => [
                [
                    'id' => 'main',
                    'html' => $OUTPUT->render_from_template(
                        'local_smartdashboard/mobileapp/dashboard',
                        $data
                    ),
                ],
            ],
            'javascript' => '',
            'otherdata' => [
                'isstudent' => $isstudent ? '1' : '0',
                'isprivileged' => $isprivileged ? '1' : '0',
                'isteacher' => $isteacher ? '1' : '0',
                'userid' => (string) $USER->id,
            ],
        ];
    }
}
