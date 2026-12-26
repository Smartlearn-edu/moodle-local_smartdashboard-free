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
 * Helper for student data aggregation in the Moodle Mobile App view.
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_smartdashboard\local;

/**
 * Mobile helper class using Zero-N+1 bulk SQL queries for student progress cards.
 */
class mobile_helper {
    /**
     * Get student's enrolled courses with completion percentage, upcoming 48h deadlines,
     * and course grade percentage without N+1 database queries.
     *
     * @param int $userid Student user ID.
     * @return array List of formatted course cards for Mobile Mustache templates.
     */
    public static function get_student_courses_summary(int $userid): array {
        global $CFG, $DB;

        if ($userid <= 0) {
            return [];
        }

        $courses = enrol_get_users_courses(
            $userid,
            true,
            'id, fullname, shortname, category, enablecompletion, visible, enddate',
            'fullname ASC'
        );
        if (empty($courses)) {
            return [];
        }

        require_once($CFG->dirroot . '/local/smartdashboard/lib.php');
        local_smartdashboard_preload_course_contexts(array_keys($courses));

        $visiblecourses = [];
        $categoryids = [];
        foreach ($courses as $course) {
            $cid = (int) $course->id;
            $cctx = \context_course::instance($cid, IGNORE_MISSING);
            if (!$course->visible) {
                if (!$cctx || !has_capability('moodle/course:viewhiddencourses', $cctx, $userid)) {
                    continue;
                }
            }
            $visiblecourses[$cid] = $course;
            if (!empty($course->category)) {
                $categoryids[(int) $course->category] = (int) $course->category;
            }
        }

        if (empty($visiblecourses)) {
            return [];
        }

        // 1. Bulk-fetch category names & contexts.
        $categorynames = [];
        if (!empty($categoryids)) {
            $syscontext = \context_system::instance();
            foreach (array_chunk(array_values($categoryids), 500) as $catchunk) {
                [$catsql, $catparams] = $DB->get_in_or_equal($catchunk, SQL_PARAMS_NAMED, 'mcat');
                $ctxfields = \context_helper::get_preload_record_columns_sql('ctx');
                $catctxparams = $catparams;
                $catctxparams['catlevel'] = CONTEXT_COURSECAT;
                $ctxrecs = $DB->get_records_sql(
                    "SELECT {$ctxfields}
                       FROM {context} ctx
                      WHERE ctx.contextlevel = :catlevel
                        AND ctx.instanceid {$catsql}",
                    $catctxparams
                );
                foreach ($ctxrecs as $ctxrec) {
                    \context_helper::preload_from_record($ctxrec);
                }

                $catrecs = $DB->get_records_select('course_categories', "id {$catsql}", $catparams, '', 'id, name');
                foreach ($catrecs as $catrec) {
                    $catid = (int) $catrec->id;
                    $catctx = \context_coursecat::instance($catid, IGNORE_MISSING) ?: $syscontext;
                    $categorynames[$catid] = format_string($catrec->name, true, ['context' => $catctx]);
                }
            }
        }

        $courseids = array_keys($visiblecourses);
        $totalactivities = [];
        $completedactivities = [];
        $completedcourses = [];
        $deadlines48h = [];
        $coursegrades = [];

        $now = time();
        $in48h = $now + (48 * HOURSECS);

        foreach (array_chunk($courseids, 500) as $chunk) {
            [$csql, $cparams] = $DB->get_in_or_equal($chunk, SQL_PARAMS_NAMED, 'mc');

            // 2. Total trackable activities per course.
            $totrows = $DB->get_records_sql_menu(
                "SELECT cm.course, COUNT(cm.id) AS total
                   FROM {course_modules} cm
                  WHERE cm.course {$csql}
                    AND cm.visible = 1
                    AND cm.deletioninprogress = 0
                    AND cm.completion > 0
                  GROUP BY cm.course",
                $cparams
            );
            foreach ($totrows as $cid => $cnt) {
                $totalactivities[(int) $cid] = (int) $cnt;
            }

            // 3. Completed activities per course (COMPLETION_COMPLETE = 1, COMPLETION_COMPLETE_PASS = 2).
            $cmpparams = array_merge($cparams, ['userid' => $userid]);
            $cmprows = $DB->get_records_sql_menu(
                "SELECT cm.course, COUNT(DISTINCT cmc.coursemoduleid) AS completed
                   FROM {course_modules_completion} cmc
                   JOIN {course_modules} cm ON cm.id = cmc.coursemoduleid
                  WHERE cmc.userid = :userid
                    AND cm.course {$csql}
                    AND cm.visible = 1
                    AND cm.deletioninprogress = 0
                    AND cm.completion > 0
                    AND cmc.completionstate IN (1, 2)
                  GROUP BY cm.course",
                $cmpparams
            );
            foreach ($cmprows as $cid => $cnt) {
                $completedactivities[(int) $cid] = (int) $cnt;
            }

            // 4. Course completions fallback when courses use non-activity criteria.
            $ccparams = array_merge($cparams, ['ccuserid' => $userid]);
            $ccrows = $DB->get_records_sql_menu(
                "SELECT course, timecompleted
                   FROM {course_completions}
                  WHERE userid = :ccuserid
                    AND course {$csql}
                    AND timecompleted IS NOT NULL
                    AND timecompleted > 0",
                $ccparams
            );
            foreach ($ccrows as $cid => $ts) {
                $completedcourses[(int) $cid] = (int) $ts;
            }

            // 5. Upcoming 48h deadlines count per course.
            $evparams = array_merge($cparams, [
                'evuserid' => $userid,
                'now' => $now,
                'in48h' => $in48h,
            ]);
            $evrows = $DB->get_records_sql_menu(
                "SELECT e.courseid, COUNT(DISTINCT e.id) AS cnt
                   FROM {event} e
                  WHERE e.courseid {$csql}
                    AND e.visible = 1
                    AND (e.userid = 0 OR e.userid = :evuserid)
                    AND e.timestart >= :now
                    AND e.timestart <= :in48h
                    AND e.eventtype IN ('due', 'close', 'expectcompletionon')
                  GROUP BY e.courseid",
                $evparams
            );
            foreach ($evrows as $cid => $cnt) {
                $deadlines48h[(int) $cid] = (int) $cnt;
            }

            // 6. Current course grade per course.
            $gparams = array_merge($cparams, ['guserid' => $userid]);
            $grows = $DB->get_records_sql(
                "SELECT gi.courseid, gg.finalgrade, gi.grademax, gi.grademin
                   FROM {grade_grades} gg
                   JOIN {grade_items} gi ON gi.id = gg.itemid
                  WHERE gg.userid = :guserid
                    AND gi.courseid {$csql}
                    AND gi.itemtype = 'course'
                    AND gg.finalgrade IS NOT NULL
                    AND gi.hidden = 0
                    AND gg.hidden = 0
                    AND gi.grademax > 0",
                $gparams
            );
            foreach ($grows as $grow) {
                $coursegrades[(int) $grow->courseid] = $grow;
            }
        }

        $unknowncat = get_string('unknown', 'local_smartdashboard');
        $result = [];

        foreach ($visiblecourses as $cid => $course) {
            $cctx = \context_course::instance($cid, IGNORE_MISSING) ?: \context_system::instance();

            $total = $totalactivities[$cid] ?? 0;
            $completed = $completedactivities[$cid] ?? 0;
            if ($total > 0) {
                $pct = (int) min(100, max(0, round(($completed / $total) * 100)));
            } else if (!empty($completedcourses[$cid])) {
                $pct = 100;
            } else {
                $pct = 0;
            }

            $color = ($pct === 100) ? 'success' : (($pct >= 50) ? 'primary' : 'warning');
            $deadlinecount = $deadlines48h[$cid] ?? 0;

            $gradedisplay = '';
            $hasgrade = false;
            if (isset($coursegrades[$cid])) {
                $grow = $coursegrades[$cid];
                $range = (float) $grow->grademax - (float) $grow->grademin;
                if ($range > 0) {
                    $gradepct = (int) round((((float) $grow->finalgrade - (float) $grow->grademin) / $range) * 100);
                } else {
                    $gradepct = (int) round(((float) $grow->finalgrade / (float) $grow->grademax) * 100);
                }
                $gradedisplay = $gradepct . '%';
                $hasgrade = true;
            }

            $result[] = [
                'id' => $cid,
                'name' => format_string($course->fullname, true, ['context' => $cctx]),
                'shortname' => format_string($course->shortname, true, ['context' => $cctx]),
                'categoryname' => $categorynames[(int) $course->category] ?? $unknowncat,
                'completion_percentage' => $pct,
                'completion_color' => $color,
                'deadlines_48h' => $deadlinecount,
                'has_deadlines_48h' => ($deadlinecount > 0),
                'grade_display' => $gradedisplay,
                'has_grade' => $hasgrade,
            ];
        }

        return $result;
    }
}
