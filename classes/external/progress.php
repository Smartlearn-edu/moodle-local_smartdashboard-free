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
 * External functions for cross-course student progress, grades, and detailed progress.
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
 * External API for teacher/admin cross-course progress, cross-course grades, and detailed student progress.
 */
class progress extends external_api {
    /**
     * Parameters for get_cross_course_progress.
     *
     * @return external_function_parameters
     */
    public static function get_cross_course_progress_parameters() {
        return new external_function_parameters([
            'courseid' => new external_value(\PARAM_INT, 'Optional course ID filter', \VALUE_DEFAULT, 0),
            'categoryid' => new external_value(\PARAM_INT, 'Optional category ID filter', \VALUE_DEFAULT, 0),
            'subcatids' => new external_multiple_structure(
                new external_value(\PARAM_INT, 'Sub-category ID'),
                'Optional sub-category IDs to include',
                \VALUE_DEFAULT,
                []
            ),
            'status' => new external_value(\PARAM_ALPHANUMEXT, 'Optional completion status filter', \VALUE_DEFAULT, ''),
            'search' => new external_value(\PARAM_TEXT, 'Optional student name or email search', \VALUE_DEFAULT, ''),
            'page' => new external_value(\PARAM_INT, '0-indexed page number', \VALUE_DEFAULT, 0),
            'perpage' => new external_value(\PARAM_INT, 'Students per page (1-500)', \VALUE_DEFAULT, 25),
            'includecourses' => new external_value(\PARAM_BOOL, 'Include accessible courses list in response', \VALUE_DEFAULT, true),
            'includesummary' => new external_value(\PARAM_BOOL, 'Include aggregate KPI summaries', \VALUE_DEFAULT, true),
        ]);
    }

    /**
     * Get cross-course progress data with server-side filtering, pagination, and sparse completions.
     *
     * @param int $courseid Optional course ID filter.
     * @param int $categoryid Optional category ID filter.
     * @param int[] $subcatids Optional sub-category IDs to include.
     * @param string $status Optional completion status filter (enrolled, completed, not_completed).
     * @param string $search Optional student name or email search.
     * @param int $page Zero-indexed page number.
     * @param int $perpage Students per page (1-500).
     * @param bool $includecourses Whether to include accessible courses list in the response.
     * @param bool $includesummary Whether to include aggregate KPI summaries.
     * @return array
     */
    public static function get_cross_course_progress(
        $courseid = 0,
        $categoryid = 0,
        $subcatids = [],
        $status = '',
        $search = '',
        $page = 0,
        $perpage = 25,
        $includecourses = true,
        $includesummary = true
    ) {
        global $CFG, $DB, $USER;

        require_once($CFG->dirroot . '/local/smartdashboard/lib.php');

        $params = self::validate_parameters(self::get_cross_course_progress_parameters(), [
            'courseid' => $courseid,
            'categoryid' => $categoryid,
            'subcatids' => $subcatids,
            'status' => $status,
            'search' => $search,
            'page' => $page,
            'perpage' => $perpage,
            'includecourses' => $includecourses,
            'includesummary' => $includesummary,
        ]);
        $context = \context_system::instance();
        self::validate_context($context);
        \require_capability('local/smartdashboard:view', $context);

        $courseid = max(0, (int) $params['courseid']);
        $categoryid = max(0, (int) $params['categoryid']);
        $subcatids = array_values(array_unique(array_filter(array_map('intval', $params['subcatids']))));
        $status = in_array($params['status'], ['enrolled', 'completed', 'not_completed'], true) ? $params['status'] : '';
        $search = trim((string) $params['search']);
        $page = max(0, (int) $params['page']);
        $perpage = max(1, min(500, (int) $params['perpage']));
        $includecourses = (bool) $params['includecourses'];
        $includesummary = (bool) $params['includesummary'];

        // 1. Get teacher/admin accessible courses without N+1 context or category queries.
        $isprivileged = \is_siteadmin()
            || \has_capability('moodle/site:config', $context)
            || \has_capability('moodle/course:create', $context);
        $hassitewideaccess = \is_siteadmin()
            || \has_capability('moodle/course:update', $context)
            || \has_capability('moodle/grade:viewall', $context);

        if ($isprivileged) {
            $coursesql = "SELECT c.id, c.fullname, c.shortname, c.category,
                                 cc.name AS categoryname, cc.path AS categorypath
                            FROM {course} c
                            LEFT JOIN {course_categories} cc ON cc.id = c.category
                           WHERE c.id <> :siteid
                        ORDER BY c.fullname ASC";
            $courses = $DB->get_records_sql($coursesql, ['siteid' => SITEID], 0, 500);
            if ($courseid > 0 && !isset($courses[$courseid])) {
                $extracourse = $DB->get_record_sql(
                    "SELECT c.id, c.fullname, c.shortname, c.category,
                            cc.name AS categoryname, cc.path AS categorypath
                       FROM {course} c
                       LEFT JOIN {course_categories} cc ON cc.id = c.category
                      WHERE c.id = :courseid AND c.id <> :siteid",
                    ['courseid' => $courseid, 'siteid' => SITEID]
                );
                if ($extracourse) {
                    $courses[$extracourse->id] = $extracourse;
                }
            }
        } else {
            $courses = \enrol_get_users_courses($USER->id, true, 'id, fullname, shortname, category');
            $catids = [];
            foreach ($courses as $course) {
                if (!empty($course->category)) {
                    $catids[(int) $course->category] = (int) $course->category;
                }
            }
            $categories = [];
            if (!empty($catids)) {
                [$catsql, $catparams] = $DB->get_in_or_equal(array_values($catids), SQL_PARAMS_NAMED, 'cat');
                $categories = $DB->get_records_select('course_categories', "id {$catsql}", $catparams, '', 'id, name, path');
            }
            foreach ($courses as $course) {
                $catid = isset($course->category) ? (int) $course->category : 0;
                $course->categoryname = isset($categories[$catid]) ? $categories[$catid]->name : 'Unknown';
                $course->categorypath = isset($categories[$catid]) ? $categories[$catid]->path : '';
            }
        }

        if (!$hassitewideaccess && !empty($courses)) {
            \local_smartdashboard_preload_course_contexts(array_keys($courses));
        }

        $mycourses = [];
        $accessiblecourseids = [];
        foreach ($courses as $course) {
            if (!$hassitewideaccess) {
                $coursecontext = \context_course::instance($course->id, IGNORE_MISSING);
                if (
                    !$coursecontext
                    || (
                        !\has_capability('moodle/course:update', $coursecontext)
                        && !\has_capability('moodle/grade:viewall', $coursecontext)
                    )
                ) {
                    continue;
                }
            }

            $catid = isset($course->category) ? (int) $course->category : 0;
            $mycourses[] = [
                'id' => (int) $course->id,
                'name' => $course->fullname,
                'category' => $catid,
                'categoryname' => $course->categoryname ?? 'Unknown',
                'categorypath' => $course->categorypath ?? '',
            ];
            $accessiblecourseids[] = (int) $course->id;
        }

        $emptysummary = [
            'completedallcount' => 0,
            'coursestats' => [],
        ];

        if (empty($accessiblecourseids)) {
            $response = [
                'courses' => [],
                'students' => [],
                'totalstudents' => 0,
                'page' => $page,
                'perpage' => $perpage,
                'totalpages' => 0,
                'activecourseids' => [],
            ];
            if ($includesummary) {
                $response = array_merge($response, $emptysummary);
            }
            return $response;
        }

        // 2. Apply server-side course filters (course, category/subcategories).
        $activecourses = $mycourses;

        if ($courseid > 0) {
            $activecourses = array_values(array_filter($activecourses, static function ($c) use ($courseid) {
                return (int) $c['id'] === $courseid;
            }));
        }

        if ($categoryid > 0) {
            $allowedcats = [$categoryid => true];
            foreach ($subcatids as $scid) {
                $allowedcats[$scid] = true;
            }
            $activecourses = array_values(array_filter($activecourses, static function ($c) use ($allowedcats) {
                return isset($allowedcats[(int) $c['category']]);
            }));
        }

        $activecourseids = array_values(array_map(static function ($c) {
            return (int) $c['id'];
        }, $activecourses));

        if (empty($activecourseids)) {
            $response = [
                'courses' => $includecourses ? $mycourses : [],
                'students' => [],
                'totalstudents' => 0,
                'page' => $page,
                'perpage' => $perpage,
                'totalpages' => 0,
                'activecourseids' => [],
            ];
            if ($includesummary) {
                $response = array_merge($response, $emptysummary);
            }
            return $response;
        }

        // 3. Build server-side filtered student query.
        [$acsql, $acparams] = $DB->get_in_or_equal($activecourseids, SQL_PARAMS_NAMED, 'ac');
        $fromsql = " FROM {user} u
                     JOIN {user_enrolments} ue ON ue.userid = u.id AND ue.status = 0
                     JOIN {enrol} e ON e.id = ue.enrolid AND e.status = 0";
        $wheresql = " WHERE e.courseid {$acsql}
                        AND u.deleted = 0
                        AND u.id <> :currentuserid";
        $queryparams = array_merge($acparams, ['currentuserid' => $USER->id]);

        if ($search !== '') {
            $fullnameexpr = $DB->sql_concat('u.firstname', "' '", 'u.lastname');
            $wheresql .= " AND (" . $DB->sql_like($fullnameexpr, ':search1', false, false)
                . " OR " . $DB->sql_like('u.email', ':search2', false, false) . ")";
            $likepattern = '%' . $DB->sql_like_escape($search) . '%';
            $queryparams['search1'] = $likepattern;
            $queryparams['search2'] = $likepattern;
        }

        if ($status === 'completed') {
            [$ccsql, $ccparams] = $DB->get_in_or_equal($activecourseids, SQL_PARAMS_NAMED, 'cc');
            $wheresql .= " AND EXISTS (
                               SELECT 1
                                 FROM {course_completions} cc
                                WHERE cc.userid = u.id
                                  AND cc.course {$ccsql}
                                  AND cc.timecompleted > 0
                           )";
            $queryparams = array_merge($queryparams, $ccparams);
        } else if ($status === 'not_completed') {
            [$ncsql, $ncparams] = $DB->get_in_or_equal($activecourseids, SQL_PARAMS_NAMED, 'nc');
            $wheresql .= " AND EXISTS (
                               SELECT 1
                                 FROM {user_enrolments} ue2
                                 JOIN {enrol} e2 ON e2.id = ue2.enrolid
                                 LEFT JOIN {course_completions} cc2
                                        ON cc2.userid = ue2.userid
                                       AND cc2.course = e2.courseid
                                       AND cc2.timecompleted > 0
                                WHERE ue2.userid = u.id
                                  AND ue2.status = 0
                                  AND e2.status = 0
                                  AND e2.courseid {$ncsql}
                                  AND cc2.id IS NULL
                           )";
            $queryparams = array_merge($queryparams, $ncparams);
        }

        $countsql = "SELECT COUNT(DISTINCT u.id) {$fromsql} {$wheresql}";
        $totalstudents = (int) $DB->count_records_sql($countsql, $queryparams);

        $totalpages = ($totalstudents > 0) ? (int) ceil($totalstudents / $perpage) : 0;
        $page = ($totalpages > 0) ? min($page, $totalpages - 1) : 0;

        $students = [];
        if ($totalstudents > 0) {
            $studentsql = "SELECT DISTINCT u.id, u.firstname, u.lastname, u.firstnamephonetic,
                                           u.lastnamephonetic, u.middlename, u.alternatename,
                                           u.email, u.lastaccess
                           {$fromsql}
                           {$wheresql}
                           ORDER BY u.lastname ASC, u.firstname ASC, u.id ASC";
            $students = $DB->get_records_sql($studentsql, $queryparams, $page * $perpage, $perpage);
        }

        // 4. Fetch enrollments and completions ONLY for the current page of students.
        $enrollmentmap = [];
        $completionmap = [];

        if (!empty($students)) {
            $pageuserids = array_values(array_map('intval', array_keys($students)));

            [$pu1sql, $pu1params] = $DB->get_in_or_equal($pageuserids, SQL_PARAMS_NAMED, 'pu1');
            [$ac1sql, $ac1params] = $DB->get_in_or_equal($activecourseids, SQL_PARAMS_NAMED, 'ac1');
            $sqlconcat = $DB->sql_concat('ue.userid', "'-'", 'e.courseid');
            $enrolsql = "SELECT DISTINCT {$sqlconcat} AS uniqueid, ue.userid, e.courseid
                           FROM {user_enrolments} ue
                           JOIN {enrol} e ON e.id = ue.enrolid
                          WHERE ue.userid {$pu1sql}
                            AND e.courseid {$ac1sql}
                            AND ue.status = 0
                            AND e.status = 0";
            $enrollments = $DB->get_records_sql($enrolsql, array_merge($pu1params, $ac1params));
            foreach ($enrollments as $e) {
                $enrollmentmap[(int) $e->userid][(int) $e->courseid] = true;
            }

            [$pu2sql, $pu2params] = $DB->get_in_or_equal($pageuserids, SQL_PARAMS_NAMED, 'pu2');
            [$ac2sql, $ac2params] = $DB->get_in_or_equal($activecourseids, SQL_PARAMS_NAMED, 'ac2');
            $sqlconcatcomp = $DB->sql_concat('userid', "'-'", 'course');
            $completesql = "SELECT DISTINCT {$sqlconcatcomp} AS uniqueid, userid, course, timecompleted
                              FROM {course_completions}
                             WHERE userid {$pu2sql}
                               AND course {$ac2sql}
                               AND timecompleted > 0";
            $completions = $DB->get_records_sql($completesql, array_merge($pu2params, $ac2params));
            foreach ($completions as $c) {
                $completionmap[(int) $c->userid][(int) $c->course] = true;
            }
        }

        // 5. Build SPARSE student completion payloads.
        $studentdata = [];
        $now = time();
        $threedays = 3 * DAYSECS;
        $sevendays = 7 * DAYSECS;
        $fourteendays = 14 * DAYSECS;

        foreach ($students as $student) {
            $sid = (int) $student->id;
            $studentcourses = ($enrollmentmap[$sid] ?? []) + ($completionmap[$sid] ?? []);

            $sparsecompletions = [];
            $enrolledcount = 0;
            $completedcount = 0;

            foreach ($studentcourses as $cid => $unused) {
                $iscompleted = isset($completionmap[$sid][$cid]);
                $enrolledcount++;
                if ($iscompleted) {
                    $completedcount++;
                }
                $sparsecompletions[] = [
                    'courseid' => (int) $cid,
                    'enrolled' => true,
                    'completed' => $iscompleted,
                ];
            }

            $recencyscore = 0;
            if ($student->lastaccess > 0) {
                $diff = $now - $student->lastaccess;
                if ($diff < $threedays) {
                    $recencyscore = 100;
                } else if ($diff < $sevendays) {
                    $recencyscore = 70;
                } else if ($diff < $fourteendays) {
                    $recencyscore = 40;
                } else {
                    $recencyscore = 10;
                }
            }

            $completionscore = ($enrolledcount > 0) ? (($completedcount / $enrolledcount) * 100) : 0;
            $engagementscore = ($recencyscore * 0.6) + ($completionscore * 0.4);

            $studentdata[] = [
                'id' => $sid,
                'name' => \fullname($student),
                'email' => $student->email,
                'engagement_score' => (int) round($engagementscore),
                'enrolledcount' => $enrolledcount,
                'completedcount' => $completedcount,
                'completions' => $sparsecompletions,
            ];
        }

        $response = [
            'courses' => $includecourses ? $mycourses : [],
            'students' => $studentdata,
            'totalstudents' => $totalstudents,
            'page' => $page,
            'perpage' => $perpage,
            'totalpages' => $totalpages,
            'activecourseids' => $activecourseids,
        ];

        // 6. Aggregate KPI summaries only when requested.
        if ($includesummary) {
            $completedallcount = 0;
            if ($totalstudents > 0) {
                $compallsql = "SELECT COUNT(*)
                                 FROM (
                                     SELECT u.id
                                     {$fromsql}
                                     LEFT JOIN {course_completions} cc_all
                                            ON cc_all.userid = ue.userid
                                           AND cc_all.course = e.courseid
                                           AND cc_all.timecompleted > 0
                                     {$wheresql}
                                     GROUP BY u.id
                                     HAVING COUNT(DISTINCT e.courseid) > 0
                                        AND COUNT(DISTINCT e.courseid) = COUNT(DISTINCT cc_all.course)
                                 ) compall";
                $completedallcount = (int) $DB->count_records_sql($compallsql, $queryparams);
            }

            $coursestats = [];
            if (count($activecourseids) <= 6) {
                $statsbycourse = [];
                if ($totalstudents > 0) {
                    $csql = "SELECT e.courseid,
                                    COUNT(DISTINCT ue.userid) AS enrolledcount,
                                    COUNT(DISTINCT cc_stat.userid) AS completedcount
                             {$fromsql}
                             LEFT JOIN {course_completions} cc_stat
                                    ON cc_stat.userid = ue.userid
                                   AND cc_stat.course = e.courseid
                                   AND cc_stat.timecompleted > 0
                             {$wheresql}
                             GROUP BY e.courseid";
                    $statsbycourse = $DB->get_records_sql($csql, $queryparams);
                }
                foreach ($activecourseids as $cid) {
                    $row = $statsbycourse[$cid] ?? null;
                    $coursestats[] = [
                        'courseid' => (int) $cid,
                        'enrolledcount' => $row ? (int) $row->enrolledcount : 0,
                        'completedcount' => $row ? (int) $row->completedcount : 0,
                    ];
                }
            }

            $response['completedallcount'] = $completedallcount;
            $response['coursestats'] = $coursestats;
        }

        return $response;
    }

    /**
     * Returns description for get_cross_course_progress.
     *
     * @return external_single_structure
     */
    public static function get_cross_course_progress_returns() {
        return new external_single_structure([
            'courses' => new external_multiple_structure(
                new external_single_structure([
                    'id' => new external_value(\PARAM_INT, 'Course ID'),
                    'name' => new external_value(\PARAM_TEXT, 'Course Name'),
                    'category' => new external_value(\PARAM_INT, 'Category ID'),
                    'categoryname' => new external_value(\PARAM_TEXT, 'Category Name'),
                    'categorypath' => new external_value(\PARAM_TEXT, 'Category Path'),
                ])
            ),
            'students' => new external_multiple_structure(
                new external_single_structure([
                    'id' => new external_value(\PARAM_INT, 'Student ID'),
                    'name' => new external_value(\PARAM_TEXT, 'Student Name'),
                    'email' => new external_value(\PARAM_TEXT, 'Student Email'),
                    'engagement_score' => new external_value(\PARAM_INT, 'Engagement Score (0-100)', \VALUE_OPTIONAL),
                    'enrolledcount' => new external_value(\PARAM_INT, 'Enrolled course count in scope', \VALUE_OPTIONAL),
                    'completedcount' => new external_value(\PARAM_INT, 'Completed course count in scope', \VALUE_OPTIONAL),
                    'completions' => new external_multiple_structure(
                        new external_single_structure([
                            'courseid' => new external_value(\PARAM_INT, 'Course ID'),
                            'enrolled' => new external_value(\PARAM_BOOL, 'Is enrolled?'),
                            'completed' => new external_value(\PARAM_BOOL, 'Is completed?'),
                        ])
                    ),
                ])
            ),
            'totalstudents' => new external_value(\PARAM_INT, 'Total matching students', \VALUE_OPTIONAL),
            'page' => new external_value(\PARAM_INT, 'Current 0-indexed page', \VALUE_OPTIONAL),
            'perpage' => new external_value(\PARAM_INT, 'Students per page', \VALUE_OPTIONAL),
            'totalpages' => new external_value(\PARAM_INT, 'Total pages', \VALUE_OPTIONAL),
            'completedallcount' => new external_value(\PARAM_INT, 'Students completing all enrolled courses', \VALUE_OPTIONAL),
            'coursestats' => new external_multiple_structure(
                new external_single_structure([
                    'courseid' => new external_value(\PARAM_INT, 'Course ID'),
                    'enrolledcount' => new external_value(\PARAM_INT, 'Enrolled students count'),
                    'completedcount' => new external_value(\PARAM_INT, 'Completed students count'),
                ]),
                'Per-course completion stats when <= 6 courses in scope',
                \VALUE_OPTIONAL
            ),
            'activecourseids' => new external_multiple_structure(
                new external_value(\PARAM_INT, 'Active filtered course ID'),
                'Filtered course IDs in scope',
                \VALUE_OPTIONAL
            ),
        ]);
    }

    /**
     * Parameters for get_cross_course_grades.
     *
     * @return external_function_parameters
     */
    public static function get_cross_course_grades_parameters() {
        return new external_function_parameters([
            'courseid' => new external_value(\PARAM_INT, 'Optional course ID filter', \VALUE_DEFAULT, 0),
            'categoryid' => new external_value(\PARAM_INT, 'Optional category ID filter', \VALUE_DEFAULT, 0),
            'status' => new external_value(\PARAM_ALPHANUMEXT, 'Optional status filter', \VALUE_DEFAULT, ''),
            'search' => new external_value(\PARAM_TEXT, 'Optional student name or email search', \VALUE_DEFAULT, ''),
            'page' => new external_value(\PARAM_INT, '0-indexed page number', \VALUE_DEFAULT, 0),
            'perpage' => new external_value(\PARAM_INT, 'Students per page (1-500)', \VALUE_DEFAULT, 25),
            'includecourses' => new external_value(\PARAM_BOOL, 'Include accessible courses list', \VALUE_DEFAULT, true),
        ]);
    }

    /**
     * Get cross-course grades data with server-side filtering, pagination, and sparse grades.
     *
     * @param int $courseid Optional course ID filter.
     * @param int $categoryid Optional category ID filter.
     * @param string $status Optional completion status filter.
     * @param string $search Optional search string.
     * @param int $page 0-indexed page number.
     * @param int $perpage Students per page.
     * @param bool $includecourses Whether to include accessible courses list.
     * @return array
     */
    public static function get_cross_course_grades(
        $courseid = 0,
        $categoryid = 0,
        $status = '',
        $search = '',
        $page = 0,
        $perpage = 25,
        $includecourses = true
    ) {
        global $CFG, $DB, $USER;

        require_once($CFG->dirroot . '/local/smartdashboard/lib.php');

        $params = self::validate_parameters(self::get_cross_course_grades_parameters(), [
            'courseid' => $courseid,
            'categoryid' => $categoryid,
            'status' => $status,
            'search' => $search,
            'page' => $page,
            'perpage' => $perpage,
            'includecourses' => $includecourses,
        ]);
        $context = \context_system::instance();
        self::validate_context($context);
        \require_capability('local/smartdashboard:view', $context);

        $courseid = max(0, (int) $params['courseid']);
        $categoryid = max(0, (int) $params['categoryid']);
        $search = trim((string) $params['search']);
        $page = max(0, (int) $params['page']);
        $perpage = max(1, min(500, (int) $params['perpage']));
        $includecourses = (bool) $params['includecourses'];

        $isprivileged = \is_siteadmin()
            || \has_capability('moodle/site:config', $context)
            || \has_capability('moodle/course:create', $context);
        $hassitewideaccess = \is_siteadmin()
            || \has_capability('moodle/course:update', $context)
            || \has_capability('moodle/grade:viewall', $context);

        if ($isprivileged) {
            $coursesql = "SELECT c.id, c.fullname, c.shortname, c.category,
                                 cc.name AS categoryname, cc.path AS categorypath
                            FROM {course} c
                            LEFT JOIN {course_categories} cc ON cc.id = c.category
                           WHERE c.id <> :siteid
                        ORDER BY c.fullname ASC";
            $courses = $DB->get_records_sql($coursesql, ['siteid' => SITEID], 0, 500);
            if ($courseid > 0 && !isset($courses[$courseid])) {
                $extracourse = $DB->get_record_sql(
                    "SELECT c.id, c.fullname, c.shortname, c.category,
                            cc.name AS categoryname, cc.path AS categorypath
                       FROM {course} c
                       LEFT JOIN {course_categories} cc ON cc.id = c.category
                      WHERE c.id = :courseid AND c.id <> :siteid",
                    ['courseid' => $courseid, 'siteid' => SITEID]
                );
                if ($extracourse) {
                    $courses[$extracourse->id] = $extracourse;
                }
            }
        } else {
            $courses = \enrol_get_users_courses($USER->id, true, 'id, fullname, shortname, category');
            $catids = [];
            foreach ($courses as $course) {
                if (!empty($course->category)) {
                    $catids[(int) $course->category] = (int) $course->category;
                }
            }
            $categories = [];
            if (!empty($catids)) {
                [$catsql, $catparams] = $DB->get_in_or_equal(array_values($catids), SQL_PARAMS_NAMED, 'gcat');
                $categories = $DB->get_records_select('course_categories', "id {$catsql}", $catparams, '', 'id, name, path');
            }
            foreach ($courses as $course) {
                $catid = isset($course->category) ? (int) $course->category : 0;
                $course->categoryname = isset($categories[$catid]) ? $categories[$catid]->name : 'Unknown';
                $course->categorypath = isset($categories[$catid]) ? $categories[$catid]->path : '';
            }
        }

        if (!$hassitewideaccess && !empty($courses)) {
            \local_smartdashboard_preload_course_contexts(array_keys($courses));
        }

        $mycourses = [];
        $accessiblecourseids = [];
        foreach ($courses as $course) {
            if (!$hassitewideaccess) {
                $coursecontext = \context_course::instance($course->id, IGNORE_MISSING);
                if (
                    !$coursecontext
                    || (
                        !\has_capability('moodle/course:update', $coursecontext)
                        && !\has_capability('moodle/grade:viewall', $coursecontext)
                    )
                ) {
                    continue;
                }
            }

            $catid = isset($course->category) ? (int) $course->category : 0;
            $mycourses[] = [
                'id' => (int) $course->id,
                'name' => $course->fullname,
                'category' => $catid,
                'categoryname' => $course->categoryname ?? 'Unknown',
                'categorypath' => $course->categorypath ?? '',
            ];
            $accessiblecourseids[] = (int) $course->id;
        }

        if (empty($accessiblecourseids)) {
            return [
                'courses' => [],
                'students' => [],
                'totalstudents' => 0,
                'page' => $page,
                'perpage' => $perpage,
                'totalpages' => 0,
                'activecourseids' => [],
            ];
        }

        $activecourses = $mycourses;
        if ($courseid > 0) {
            $activecourses = array_values(array_filter($activecourses, static function ($c) use ($courseid) {
                return (int) $c['id'] === $courseid;
            }));
        }
        if ($categoryid > 0) {
            $activecourses = array_values(array_filter($activecourses, static function ($c) use ($categoryid) {
                return (int) $c['category'] === $categoryid;
            }));
        }

        $activecourseids = array_values(array_map(static function ($c) {
            return (int) $c['id'];
        }, $activecourses));

        if (empty($activecourseids)) {
            return [
                'courses' => $includecourses ? $mycourses : [],
                'students' => [],
                'totalstudents' => 0,
                'page' => $page,
                'perpage' => $perpage,
                'totalpages' => 0,
                'activecourseids' => [],
            ];
        }

        [$acsql, $acparams] = $DB->get_in_or_equal($activecourseids, SQL_PARAMS_NAMED, 'gac');
        $fromsql = " FROM {user} u
                     JOIN {user_enrolments} ue ON ue.userid = u.id AND ue.status = 0
                     JOIN {enrol} e ON e.id = ue.enrolid AND e.status = 0";
        $wheresql = " WHERE e.courseid {$acsql}
                        AND u.deleted = 0
                        AND u.id <> :currentuserid";
        $queryparams = array_merge($acparams, ['currentuserid' => $USER->id]);

        if ($search !== '') {
            $fullnameexpr = $DB->sql_concat('u.firstname', "' '", 'u.lastname');
            $wheresql .= " AND (" . $DB->sql_like($fullnameexpr, ':gsearch1', false, false)
                . " OR " . $DB->sql_like('u.email', ':gsearch2', false, false) . ")";
            $likepattern = '%' . $DB->sql_like_escape($search) . '%';
            $queryparams['gsearch1'] = $likepattern;
            $queryparams['gsearch2'] = $likepattern;
        }

        $totalstudents = (int) $DB->count_records_sql("SELECT COUNT(DISTINCT u.id) {$fromsql} {$wheresql}", $queryparams);
        $totalpages = ($totalstudents > 0) ? (int) ceil($totalstudents / $perpage) : 0;
        $page = ($totalpages > 0) ? min($page, $totalpages - 1) : 0;

        $students = [];
        if ($totalstudents > 0) {
            $studentsql = "SELECT DISTINCT u.id, u.firstname, u.lastname, u.firstnamephonetic,
                                           u.lastnamephonetic, u.middlename, u.alternatename,
                                           u.email, u.lastaccess
                           {$fromsql}
                           {$wheresql}
                           ORDER BY u.lastname ASC, u.firstname ASC, u.id ASC";
            $students = $DB->get_records_sql($studentsql, $queryparams, $page * $perpage, $perpage);
        }

        $enrollmentmap = [];
        $grademap = [];
        if (!empty($students)) {
            $pageuserids = array_values(array_map('intval', array_keys($students)));

            [$pu1sql, $pu1params] = $DB->get_in_or_equal($pageuserids, SQL_PARAMS_NAMED, 'gpu1');
            [$ac1sql, $ac1params] = $DB->get_in_or_equal($activecourseids, SQL_PARAMS_NAMED, 'gac1');
            $sqlconcat = $DB->sql_concat('ue.userid', "'-'", 'e.courseid');
            $enrolsql = "SELECT DISTINCT {$sqlconcat} AS uniqueid, ue.userid, e.courseid
                           FROM {user_enrolments} ue
                           JOIN {enrol} e ON e.id = ue.enrolid
                          WHERE ue.userid {$pu1sql}
                            AND e.courseid {$ac1sql}
                            AND ue.status = 0
                            AND e.status = 0";
            $enrollments = $DB->get_records_sql($enrolsql, array_merge($pu1params, $ac1params));
            foreach ($enrollments as $e) {
                $enrollmentmap[(int) $e->userid][(int) $e->courseid] = true;
            }

            [$pu2sql, $pu2params] = $DB->get_in_or_equal($pageuserids, SQL_PARAMS_NAMED, 'gpu2');
            [$ac2sql, $ac2params] = $DB->get_in_or_equal($activecourseids, SQL_PARAMS_NAMED, 'gac2');
            $sqlconcatgrade = $DB->sql_concat('g.userid', "'-'", 'i.courseid');
            $gradesql = "SELECT DISTINCT {$sqlconcatgrade} AS uniqueid, g.userid, i.courseid, g.finalgrade
                           FROM {grade_items} i
                           JOIN {grade_grades} g ON g.itemid = i.id
                          WHERE g.userid {$pu2sql}
                            AND i.courseid {$ac2sql}
                            AND i.itemtype = 'course'";
            $coursegrades = $DB->get_records_sql($gradesql, array_merge($pu2params, $ac2params));
            foreach ($coursegrades as $g) {
                $grademap[(int) $g->userid][(int) $g->courseid] = $g->finalgrade;
            }
        }

        $studentdata = [];
        foreach ($students as $student) {
            $sid = (int) $student->id;
            $studentcourses = ($enrollmentmap[$sid] ?? []) + ($grademap[$sid] ?? []);

            $sparsegrades = [];
            $enrolledcount = 0;
            $gradedcount = 0;

            foreach ($studentcourses as $cid => $unused) {
                $isenrolled = isset($enrollmentmap[$sid][$cid]);
                $rawgrade = array_key_exists($cid, $grademap[$sid] ?? []) ? $grademap[$sid][$cid] : null;
                if ($isenrolled) {
                    $enrolledcount++;
                }

                $gradeformatted = '-';
                if (!is_null($rawgrade)) {
                    $gradeformatted = \format_float($rawgrade, 2);
                    $gradedcount++;
                }

                $sparsegrades[] = [
                    'courseid' => (int) $cid,
                    'enrolled' => $isenrolled,
                    'grade' => $gradeformatted,
                ];
            }

            $studentdata[] = [
                'id' => $sid,
                'name' => \fullname($student),
                'email' => $student->email,
                'engagement_score' => 0,
                'enrolledcount' => $enrolledcount,
                'gradedcount' => $gradedcount,
                'grades' => $sparsegrades,
            ];
        }

        return [
            'courses' => $includecourses ? $mycourses : [],
            'students' => $studentdata,
            'totalstudents' => $totalstudents,
            'page' => $page,
            'perpage' => $perpage,
            'totalpages' => $totalpages,
            'activecourseids' => $activecourseids,
        ];
    }

    /**
     * Returns description for get_cross_course_grades.
     *
     * @return external_single_structure
     */
    public static function get_cross_course_grades_returns() {
        return new external_single_structure([
            'courses' => new external_multiple_structure(
                new external_single_structure([
                    'id' => new external_value(\PARAM_INT, 'Course ID'),
                    'name' => new external_value(\PARAM_TEXT, 'Course Name'),
                    'category' => new external_value(\PARAM_INT, 'Category ID'),
                    'categoryname' => new external_value(\PARAM_TEXT, 'Category Name'),
                    'categorypath' => new external_value(\PARAM_TEXT, 'Category Path'),
                ])
            ),
            'students' => new external_multiple_structure(
                new external_single_structure([
                    'id' => new external_value(\PARAM_INT, 'Student ID'),
                    'name' => new external_value(\PARAM_TEXT, 'Student Name'),
                    'email' => new external_value(\PARAM_TEXT, 'Student Email'),
                    'engagement_score' => new external_value(\PARAM_INT, 'Engagement Score (0-100)', \VALUE_OPTIONAL),
                    'enrolledcount' => new external_value(\PARAM_INT, 'Enrolled course count in scope', \VALUE_OPTIONAL),
                    'gradedcount' => new external_value(\PARAM_INT, 'Graded course count in scope', \VALUE_OPTIONAL),
                    'grades' => new external_multiple_structure(
                        new external_single_structure([
                            'courseid' => new external_value(\PARAM_INT, 'Course ID'),
                            'enrolled' => new external_value(\PARAM_BOOL, 'Is enrolled?'),
                            'grade' => new external_value(\PARAM_TEXT, 'Formatted grade or dash'),
                        ])
                    ),
                ])
            ),
            'totalstudents' => new external_value(\PARAM_INT, 'Total matching students', \VALUE_OPTIONAL),
            'page' => new external_value(\PARAM_INT, 'Current 0-indexed page', \VALUE_OPTIONAL),
            'perpage' => new external_value(\PARAM_INT, 'Students per page', \VALUE_OPTIONAL),
            'totalpages' => new external_value(\PARAM_INT, 'Total pages', \VALUE_OPTIONAL),
            'activecourseids' => new external_multiple_structure(
                new external_value(\PARAM_INT, 'Active filtered course ID'),
                'Filtered course IDs in scope',
                \VALUE_OPTIONAL
            ),
        ]);
    }

    /**
     * Parameters for get_student_detailed_progress.
     *
     * @return external_function_parameters
     */
    public static function get_student_detailed_progress_parameters() {
        return new external_function_parameters([
            'studentid' => new external_value(\PARAM_INT, 'Student ID'),
        ]);
    }

    /**
     * Get detailed activity progress for a specific student.
     *
     * @param int $studentid Student user ID.
     * @return array
     */
    public static function get_student_detailed_progress($studentid) {
        global $DB, $USER, $CFG;

        require_once($CFG->libdir . '/completionlib.php');
        require_once($CFG->libdir . '/gradelib.php');
        require_once($CFG->dirroot . '/local/smartdashboard/lib.php');

        $params = self::validate_parameters(self::get_student_detailed_progress_parameters(), ['studentid' => $studentid]);
        $studentid = $params['studentid'];
        $context = \context_system::instance();
        self::validate_context($context);

        if (!\local_smartdashboard_can_access_user($studentid, $USER->id)) {
            throw new \moodle_exception('nopermissions', 'error', '', 'view student progress');
        }

        // 1. Get Teacher's Courses.
        $isprivileged = \has_capability('moodle/site:config', $context)
            || \has_capability('moodle/course:create', $context)
            || \is_siteadmin();
        if ($isprivileged) {
            $teachercourses = \enrol_get_users_courses($studentid, true, 'id, fullname, shortname');
        } else {
            $teachercourses = \enrol_get_users_courses($USER->id, true, 'id, fullname, shortname');
        }

        if (!empty($teachercourses)) {
            \local_smartdashboard_preload_course_contexts(array_keys($teachercourses));
        }

        $enrolledset = [];
        if (!$isprivileged && !empty($teachercourses)) {
            [$tcinsql, $tcinparams] = $DB->get_in_or_equal(array_keys($teachercourses), SQL_PARAMS_NAMED, 'tc');
            $tcinparams['sid'] = $studentid;
            $enrolledcids = $DB->get_fieldset_sql(
                "SELECT DISTINCT e.courseid
                   FROM {user_enrolments} ue
                   JOIN {enrol} e ON e.id = ue.enrolid
                  WHERE ue.userid = :sid
                    AND ue.status = 0
                    AND e.status = 0
                    AND e.courseid {$tcinsql}",
                $tcinparams
            );
            $enrolledset = array_flip(array_map('intval', $enrolledcids));
        }

        // 2. Filter for shared courses where teacher has capability.
        $sharedcourses = [];
        foreach ($teachercourses as $course) {
            $ccontext = \context_course::instance($course->id);
            if (!\has_capability('moodle/course:update', $ccontext) && !\has_capability('moodle/grade:viewall', $ccontext)) {
                continue;
            }

            if ($isprivileged || isset($enrolledset[(int) $course->id])) {
                $sharedcourses[] = $course;
            }
        }

        if (empty($sharedcourses)) {
            return ['student' => ['id' => $studentid, 'fullname' => 'Unknown', 'email' => ''], 'courses' => []];
        }

        // Get Student Details.
        $student = $DB->get_record(
            'user',
            ['id' => $studentid],
            'id, firstname, lastname, firstnamephonetic, lastnamephonetic, middlename, alternatename, email',
            MUST_EXIST
        );
        $studentdata = [
            'id' => $student->id,
            'fullname' => \fullname($student),
            'email' => $student->email,
        ];

        // Bulk-fetch all module grades across shared courses in 1 query.
        $sharedcourseids = array_values(array_map(static function ($c) {
            return (int) $c->id;
        }, $sharedcourses));
        $gradesbycourse = [];
        if (!empty($sharedcourseids)) {
            [$scinsql, $scinparams] = $DB->get_in_or_equal($sharedcourseids, SQL_PARAMS_NAMED, 'sg');
            $scinparams['userid'] = $studentid;
            $sql = "SELECT g.id, i.courseid, i.itemmodule, i.iteminstance, i.itemnumber, g.finalgrade
                      FROM {grade_items} i
                      JOIN {grade_grades} g ON g.itemid = i.id
                     WHERE i.courseid {$scinsql}
                       AND i.itemtype = 'mod'
                       AND g.userid = :userid
                     ORDER BY i.itemnumber ASC";
            $graderecords = $DB->get_records_sql($sql, $scinparams);
            foreach ($graderecords as $rec) {
                $cid = (int) $rec->courseid;
                if (!isset($gradesbycourse[$cid][$rec->itemmodule][$rec->iteminstance]) || $rec->itemnumber == 0) {
                    $gradesbycourse[$cid][$rec->itemmodule][$rec->iteminstance] = $rec->finalgrade;
                }
            }
        }

        $coursesdata = [];

        foreach ($sharedcourses as $course) {
            $courseinfo = [
                'id' => $course->id,
                'fullname' => $course->fullname,
                'activities' => [],
            ];

            $modinfo = \get_fast_modinfo($course, $studentid);
            $completion = new \completion_info($course);
            $iscompletionenabled = $completion->is_enabled();
            $grades = $gradesbycourse[(int) $course->id] ?? [];

            foreach ($modinfo->cms as $cm) {
                if (!$cm->uservisible) {
                    continue;
                }

                if ($cm->modname == 'label' && $cm->completion == COMPLETION_TRACKING_NONE) {
                    continue;
                }

                $activity = [
                    'id' => $cm->id,
                    'name' => $cm->name,
                    'type' => $cm->modname,
                    'completed' => false,
                    'status' => 'Pending',
                    'grade' => '',
                ];

                if ($iscompletionenabled && $cm->completion != COMPLETION_TRACKING_NONE) {
                    $completiondata = $completion->get_data($cm, true, $studentid);
                    if (
                        $completiondata->completionstate == COMPLETION_COMPLETE ||
                        $completiondata->completionstate == COMPLETION_COMPLETE_PASS ||
                        $completiondata->completionstate == COMPLETION_COMPLETE_FAIL
                    ) {
                        $activity['completed'] = true;
                        $activity['status'] = 'Completed';

                        if ($completiondata->completionstate == COMPLETION_COMPLETE_PASS) {
                            $activity['status'] = 'Passed';
                        }
                        if ($completiondata->completionstate == COMPLETION_COMPLETE_FAIL) {
                            $activity['status'] = 'Failed';
                        }
                    }
                } else {
                    $activity['status'] = 'No Tracking';
                }

                if (isset($grades[$cm->modname][$cm->instance])) {
                    $rawgrade = $grades[$cm->modname][$cm->instance];
                    if (!is_null($rawgrade)) {
                        $activity['grade'] = \format_float($rawgrade, 2);
                    }
                }

                $courseinfo['activities'][] = $activity;
            }
            $coursesdata[] = $courseinfo;
        }

        return [
            'student' => $studentdata,
            'courses' => $coursesdata,
        ];
    }

    /**
     * Returns description for get_student_detailed_progress.
     *
     * @return external_single_structure
     */
    public static function get_student_detailed_progress_returns() {
        return new external_single_structure([
            'student' => new external_single_structure([
                'id' => new external_value(\PARAM_INT, 'ID'),
                'fullname' => new external_value(\PARAM_TEXT, 'Name'),
                'email' => new external_value(\PARAM_TEXT, 'Email'),
            ]),
            'courses' => new external_multiple_structure(
                new external_single_structure([
                    'id' => new external_value(\PARAM_INT, 'Course ID'),
                    'fullname' => new external_value(\PARAM_TEXT, 'Course Name'),
                    'activities' => new external_multiple_structure(
                        new external_single_structure([
                            'id' => new external_value(\PARAM_INT, 'CM ID'),
                            'name' => new external_value(\PARAM_TEXT, 'Activity Name'),
                            'type' => new external_value(\PARAM_TEXT, 'Module Type'),
                            'completed' => new external_value(\PARAM_BOOL, 'Completed?'),
                            'status' => new external_value(\PARAM_TEXT, 'Status Text'),
                            'grade' => new external_value(\PARAM_TEXT, 'Grade'),
                        ])
                    ),
                ])
            ),
        ]);
    }
}
