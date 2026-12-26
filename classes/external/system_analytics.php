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
 * External functions for system analytics (Free edition).
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_smartdashboard\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_multiple_structure;
use core_external\external_single_structure;
use core_external\external_value;

/**
 * External API for system-wide analytics.
 */
class system_analytics extends external_api {
    /**
     * Parameters for get_system_analytics.
     *
     * @return external_function_parameters
     */
    public static function get_system_analytics_parameters() {
        return new external_function_parameters([
            'categoryid' => new external_value(\PARAM_INT, 'Filter by Category ID', \VALUE_DEFAULT, 0),
            'courseid' => new external_value(\PARAM_INT, 'Filter by Course ID', \VALUE_DEFAULT, 0),
            'includesubcategories' => new external_value(\PARAM_BOOL, 'Include sub-categories', \VALUE_DEFAULT, true),
        ]);
    }

    /**
     * Get system-wide analytics for admin/manager or scoped teacher courses.
     *
     * @param int $categoryid Category filter.
     * @param int $courseid Course filter.
     * @param bool $includesubcategories Whether to include descendant categories.
     * @return array
     */
    public static function get_system_analytics($categoryid = 0, $courseid = 0, $includesubcategories = true) {
        global $CFG, $DB, $USER;

        require_once($CFG->dirroot . '/local/smartdashboard/lib.php');

        $params = self::validate_parameters(self::get_system_analytics_parameters(), [
            'categoryid' => $categoryid,
            'courseid' => $courseid,
            'includesubcategories' => $includesubcategories,
        ]);
        $categoryid = $params['categoryid'];
        $courseid = $params['courseid'];
        $includesubcategories = $params['includesubcategories'];

        $context = \context_system::instance();
        self::validate_context($context);
        \require_capability('local/smartdashboard:view', $context);

        $isprivileged = \has_capability('moodle/site:config', $context)
            || \has_capability('moodle/course:create', $context)
            || \is_siteadmin();

        $sysscope = $isprivileged ? 'all' : 'u' . (int) $USER->id;
        $syscachekey = 'sa_' . $sysscope . '_' . (int) $categoryid . '_' . (int) $courseid . '_' .
            ($includesubcategories ? '1' : '0');
        $syscache = null;
        try {
            $syscache = \cache::make('local_smartdashboard', 'system_analytics');
            $cachedsys = $syscache->get($syscachekey);
            if (is_array($cachedsys)) {
                return $cachedsys;
            }
        } catch (\Throwable $ce) {
            unset($ce);
            $syscache = null;
        }

        if ($isprivileged) {
            $allcategories = $DB->get_records('course_categories', null, 'sortorder ASC', 'id, name, parent, path, visible');
            $allcourses = $DB->get_records('course', null, 'fullname ASC', 'id, fullname, category');
            unset($allcourses[SITEID]);
        } else {
            $mycourses = \enrol_get_users_courses($USER->id, true, 'id, fullname, category');
            if (!empty($mycourses)) {
                \local_smartdashboard_preload_course_contexts(array_keys($mycourses));
            }
            $allcourses = [];
            foreach ($mycourses as $course) {
                $cctx = \context_course::instance($course->id);
                if (\has_capability('moodle/course:update', $cctx) || \has_capability('moodle/grade:viewall', $cctx)) {
                    $allcourses[$course->id] = $course;
                }
            }

            $allcategories = [];
            if (!empty($allcourses)) {
                $rawcats = $DB->get_records('course_categories', null, 'sortorder ASC', 'id, name, parent, path, visible');
                $allowedcatids = [];
                foreach ($allcourses as $c) {
                    $cid = (int) $c->category;
                    if (isset($rawcats[$cid])) {
                        $pathparts = array_filter(explode('/', trim((string) $rawcats[$cid]->path, '/')));
                        foreach ($pathparts as $pid) {
                            $allowedcatids[(int) $pid] = true;
                        }
                    }
                }
                foreach ($rawcats as $cat) {
                    if (isset($allowedcatids[(int) $cat->id]) && !empty($cat->visible)) {
                        $allcategories[$cat->id] = $cat;
                    }
                }
            }
        }

        $filteroptions = [
            'categories' => [],
            'courses' => [],
        ];
        foreach ($allcategories as $c) {
            $filteroptions['categories'][] = ['id' => $c->id, 'name' => $c->name, 'parent' => $c->parent];
        }
        foreach ($allcourses as $c) {
            $filteroptions['courses'][] = ['id' => $c->id, 'name' => $c->fullname, 'category' => $c->category];
        }

        // Determine target course IDs based on filters.
        $targetcourseids = [];

        if ($courseid > 0) {
            if (isset($allcourses[$courseid])) {
                $targetcourseids = [$courseid];
            }
        } else if ($categoryid > 0) {
            if ($includesubcategories) {
                $rootcat = $allcategories[$categoryid] ?? null;
                if ($rootcat) {
                    $catids = [$categoryid];
                    foreach ($allcategories as $c) {
                        if (strpos($c->path, $rootcat->path . '/') === 0) {
                            $catids[] = $c->id;
                        }
                    }
                    foreach ($allcourses as $c) {
                        if (in_array($c->category, $catids)) {
                            $targetcourseids[] = $c->id;
                        }
                    }
                }
            } else {
                foreach ($allcourses as $c) {
                    if ($c->category == $categoryid) {
                        $targetcourseids[] = $c->id;
                    }
                }
            }
        } else {
            $targetcourseids = array_keys($allcourses);
        }

        $emptyresult = [
            'total_students' => 0,
            'active_students' => 0,
            'total_enrollments' => 0,
            'total_teachers' => 0,
            'total_courses' => 0,
            'activities_by_type' => [
                'assessment' => 0,
                'collaboration' => 0,
                'communication' => 0,
                'resources' => 0,
                'interactive' => 0,
            ],
            'categories' => [],
            'filter_options' => $filteroptions,
        ];

        if (empty($targetcourseids)) {
            if ($syscache) {
                try {
                    $syscache->set($syscachekey, $emptyresult);
                } catch (\Throwable $ce) {
                    unset($ce);
                }
            }
            return $emptyresult;
        }

        [$insql, $inparams] = $DB->get_in_or_equal($targetcourseids);

        // Total Students (Unique users with student role archetype in context).
        $sqlstudents = "SELECT COUNT(DISTINCT ra.userid)
                          FROM {role_assignments} ra
                          JOIN {context} ctx ON ctx.id = ra.contextid
                          JOIN {role} r ON r.id = ra.roleid
                         WHERE ctx.contextlevel = 50
                           AND ctx.instanceid {$insql}
                           AND r.archetype = 'student'";
        $totalstudents = $DB->count_records_sql($sqlstudents, $inparams);

        // Active Students (Unique, active enrollment).
        $sqlactive = "SELECT COUNT(DISTINCT ue.userid)
                        FROM {user_enrolments} ue
                        JOIN {enrol} e ON e.id = ue.enrolid
                        JOIN {user} u ON u.id = ue.userid
                       WHERE e.courseid {$insql}
                         AND ue.status = 0
                         AND e.status = 0
                         AND u.deleted = 0
                         AND u.suspended = 0";
        $activestudents = $DB->count_records_sql($sqlactive, $inparams);

        // Total Enrollments (Count repeated, active enrollment).
        $sqlenrol = "SELECT COUNT(ue.id)
                       FROM {user_enrolments} ue
                       JOIN {enrol} e ON e.id = ue.enrolid
                       JOIN {user} u ON u.id = ue.userid
                      WHERE e.courseid {$insql}
                        AND ue.status = 0
                        AND e.status = 0
                        AND u.deleted = 0
                        AND u.suspended = 0";
        $totalenrollments = $DB->count_records_sql($sqlenrol, $inparams);

        // Teachers.
        $sqlteachers = "SELECT COUNT(DISTINCT ra.userid)
                          FROM {role_assignments} ra
                          JOIN {context} ctx ON ctx.id = ra.contextid
                          JOIN {role} r ON r.id = ra.roleid
                         WHERE ctx.contextlevel = 50
                           AND ctx.instanceid {$insql}
                           AND r.archetype IN ('editingteacher', 'teacher')";
        $totalteachers = $DB->count_records_sql($sqlteachers, $inparams);

        $totalcourses = count($targetcourseids);

        // Activities Breakdown.
        $sqlactivities = "SELECT m.name, COUNT(cm.id) AS cnt
                            FROM {course_modules} cm
                            JOIN {modules} m ON m.id = cm.module
                           WHERE cm.course {$insql}
                             AND cm.deletioninprogress = 0
                           GROUP BY m.name";
        $activitycounts = $DB->get_records_sql_menu($sqlactivities, $inparams);

        $activitiesbytype = [
            'assessment' => 0,
            'collaboration' => 0,
            'communication' => 0,
            'resources' => 0,
            'interactive' => 0,
        ];

        $modulemap = [
            'assign' => 'assessment',
            'quiz' => 'assessment',
            'workshop' => 'assessment',
            'attendance' => 'assessment',
            'forum' => 'collaboration',
            'wiki' => 'collaboration',
            'glossary' => 'collaboration',
            'data' => 'collaboration',
            'chat' => 'communication',
            'choice' => 'communication',
            'feedback' => 'communication',
            'survey' => 'communication',
            'bigbluebuttonbn' => 'communication',
            'book' => 'resources',
            'file' => 'resources',
            'folder' => 'resources',
            'imscp' => 'resources',
            'label' => 'resources',
            'page' => 'resources',
            'resource' => 'resources',
            'url' => 'resources',
            'h5pactivity' => 'interactive',
            'lesson' => 'interactive',
            'scorm' => 'interactive',
            'lti' => 'interactive',
            'external-tool' => 'interactive',
        ];

        foreach ($activitycounts as $modname => $cnt) {
            if (isset($modulemap[$modname])) {
                $activitiesbytype[$modulemap[$modname]] += $cnt;
            }
        }

        // Breakdown by Category.
        $coursecounts = $DB->get_records_sql_menu(
            "SELECT category, COUNT(id) AS cnt FROM {course} WHERE id {$insql} GROUP BY category",
            $inparams
        );

        $studentcounts = $DB->get_records_sql_menu(
            "SELECT c.category, COUNT(DISTINCT ra.userid) AS cnt
               FROM {course} c
               JOIN {context} ctx ON ctx.instanceid = c.id AND ctx.contextlevel = 50
               JOIN {role_assignments} ra ON ra.contextid = ctx.id
               JOIN {role} r ON r.id = ra.roleid
              WHERE c.id {$insql}
                AND r.archetype = 'student'
              GROUP BY c.category",
            $inparams
        );

        $teachercounts = $DB->get_records_sql_menu(
            "SELECT c.category, COUNT(DISTINCT ra.userid) AS cnt
               FROM {course} c
               JOIN {context} ctx ON ctx.instanceid = c.id AND ctx.contextlevel = 50
               JOIN {role_assignments} ra ON ra.contextid = ctx.id
               JOIN {role} r ON r.id = ra.roleid
              WHERE c.id {$insql}
                AND r.archetype IN ('editingteacher', 'teacher')
              GROUP BY c.category",
            $inparams
        );

        $activitycountsbycat = $DB->get_records_sql_menu(
            "SELECT c.category, COUNT(cm.id) AS cnt
               FROM {course} c
               JOIN {course_modules} cm ON cm.course = c.id
              WHERE c.id {$insql}
                AND cm.visible = 1
                AND cm.deletioninprogress = 0
              GROUP BY c.category",
            $inparams
        );

        $catstats = [];
        foreach ($coursecounts as $catid => $count) {
            $catname = isset($allcategories[$catid]) ? $allcategories[$catid]->name : 'Unknown';
            $catstats[] = [
                'id' => $catid,
                'name' => $catname,
                'course_count' => $count,
                'student_count' => $studentcounts[$catid] ?? 0,
                'teacher_count' => $teachercounts[$catid] ?? 0,
                'activity_count' => $activitycountsbycat[$catid] ?? 0,
            ];
        }

        usort($catstats, function ($a, $b) {
            return $b['student_count'] - $a['student_count'];
        });

        $sysresult = [
            'total_students' => $totalstudents,
            'active_students' => $activestudents,
            'total_enrollments' => $totalenrollments,
            'total_teachers' => $totalteachers,
            'total_courses' => $totalcourses,
            'activities_by_type' => $activitiesbytype,
            'categories' => $catstats,
            'filter_options' => $filteroptions,
        ];

        if ($syscache) {
            try {
                $syscache->set($syscachekey, $sysresult);
            } catch (\Throwable $ce) {
                unset($ce);
            }
        }

        return $sysresult;
    }

    /**
     * Returns description for get_system_analytics.
     *
     * @return external_single_structure
     */
    public static function get_system_analytics_returns() {
        return new external_single_structure([
            'total_students' => new external_value(\PARAM_INT, 'Total Students'),
            'active_students' => new external_value(\PARAM_INT, 'Total Active Students'),
            'total_enrollments' => new external_value(\PARAM_INT, 'Total Enrollments (Repeated)'),
            'total_teachers' => new external_value(\PARAM_INT, 'Total Teachers'),
            'total_courses' => new external_value(\PARAM_INT, 'Total Courses'),
            'activities_by_type' => new external_single_structure([
                'assessment' => new external_value(\PARAM_INT, 'Assessment'),
                'collaboration' => new external_value(\PARAM_INT, 'Collaboration'),
                'communication' => new external_value(\PARAM_INT, 'Communication'),
                'resources' => new external_value(\PARAM_INT, 'Resources'),
                'interactive' => new external_value(\PARAM_INT, 'Interactive content'),
            ]),
            'categories' => new external_multiple_structure(
                new external_single_structure([
                    'id' => new external_value(\PARAM_INT, 'Cat ID'),
                    'name' => new external_value(\PARAM_TEXT, 'Name'),
                    'course_count' => new external_value(\PARAM_INT, 'Course count'),
                    'student_count' => new external_value(\PARAM_INT, 'Student count'),
                    'teacher_count' => new external_value(\PARAM_INT, 'Teacher count'),
                    'activity_count' => new external_value(\PARAM_INT, 'Activity count'),
                ])
            ),
            'filter_options' => new external_single_structure([
                'categories' => new external_multiple_structure(
                    new external_single_structure([
                        'id' => new external_value(\PARAM_INT, 'ID'),
                        'name' => new external_value(\PARAM_TEXT, 'Name'),
                        'parent' => new external_value(\PARAM_INT, 'Parent ID'),
                    ])
                ),
                'courses' => new external_multiple_structure(
                    new external_single_structure([
                        'id' => new external_value(\PARAM_INT, 'ID'),
                        'name' => new external_value(\PARAM_TEXT, 'Name'),
                        'category' => new external_value(\PARAM_INT, 'Category ID'),
                    ])
                ),
            ]),
        ]);
    }
}
