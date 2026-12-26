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
 * Teacher and administrator course overview service for Smart Dashboard.
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_smartdashboard\local\service;

/**
 * Populates taught course cards with bulk-fetched categories, images, student counts, and pending grading counts.
 */
class teacher_overview_service {
    /**
     * Populate $data->courses for teachers and privileged users without N+1 queries.
     *
     * @param \stdClass $data Dashboard template context object.
     * @param array $coursesinput Candidate courses supplied to the dashboard.
     * @return void
     */
    public function populate(\stdClass $data, array $coursesinput): void {
        global $CFG, $DB;

        require_once($CFG->dirroot . '/local/smartdashboard/lib.php');
        $data->courses = [];

        if (empty($coursesinput)) {
            return;
        }

        $teachercids = array_values(array_map(static function ($c) {
            return (int) $c->id;
        }, $coursesinput));
        local_smartdashboard_preload_course_contexts($teachercids);

        $authorizedcourses = [];
        $authcids = [];
        $authctxids = [];
        $teachercatids = [];

        foreach ($coursesinput as $course) {
            $coursecontext = \context_course::instance($course->id);
            if (!\has_capability('moodle/course:update', $coursecontext) && !\has_capability('moodle/grade:viewall', $coursecontext)) {
                continue;
            }
            $cid = (int) $course->id;
            $authorizedcourses[] = [
                'course' => $course,
                'contextid' => (int) $coursecontext->id,
            ];
            $authcids[] = $cid;
            $authctxids[(int) $coursecontext->id] = $cid;
            if (!empty($course->category)) {
                $teachercatids[(int) $course->category] = (int) $course->category;
            }
        }

        if (empty($authorizedcourses)) {
            return;
        }

        // Bulk-fetch category names.
        $formattedcats = [];
        if (!empty($teachercatids)) {
            [$tcatsql, $tcatparams] = $DB->get_in_or_equal(array_values($teachercatids), SQL_PARAMS_NAMED, 'tcat');
            $catrecs = $DB->get_records_select('course_categories', "id {$tcatsql}", $tcatparams, '', 'id, name');
            foreach ($catrecs as $catrec) {
                $formattedcats[(int) $catrec->id] = \format_string($catrec->name);
            }
        }

        // Bulk-fetch overview image files per course context.
        $imagebyctx = [];
        foreach (array_chunk(array_keys($authctxids), 500) as $ctxchunk) {
            [$fctxsql, $fctxparams] = $DB->get_in_or_equal($ctxchunk, SQL_PARAMS_NAMED, 'tf');
            $files = $DB->get_records_sql(
                "SELECT id, contextid, component, filearea, itemid, filepath, filename, mimetype
                   FROM {files}
                  WHERE component = 'course'
                    AND filearea = 'overviewfiles'
                    AND filename <> '.'
                    AND contextid {$fctxsql}
                  ORDER BY contextid ASC, sortorder ASC, itemid ASC, filepath ASC, filename ASC",
                $fctxparams
            );
            foreach ($files as $f) {
                $ctxid = (int) $f->contextid;
                if (!isset($imagebyctx[$ctxid]) && strpos((string) $f->mimetype, 'image/') === 0) {
                    $imagebyctx[$ctxid] = \moodle_url::make_pluginfile_url(
                        $f->contextid,
                        $f->component,
                        $f->filearea,
                        null,
                        $f->filepath,
                        $f->filename
                    )->out(false);
                }
            }
        }

        // Bulk-fetch enrolled student counts per course.
        $studentcountsbycourse = [];
        foreach (array_chunk($authcids, 500) as $cidchunk) {
            [$scsql, $scparams] = $DB->get_in_or_equal($cidchunk, SQL_PARAMS_NAMED, 'ts');
            $scparams['ctxlevel'] = CONTEXT_COURSE;
            $scrows = $DB->get_records_sql_menu(
                "SELECT ctx.instanceid AS courseid, COUNT(DISTINCT ra.userid) AS cnt
                   FROM {role_assignments} ra
                   JOIN {context} ctx ON ctx.id = ra.contextid
                   JOIN {role} r ON r.id = ra.roleid
                  WHERE ctx.contextlevel = :ctxlevel
                    AND ctx.instanceid {$scsql}
                    AND r.archetype = 'student'
                  GROUP BY ctx.instanceid",
                $scparams
            );
            foreach ($scrows as $cid => $cnt) {
                $studentcountsbycourse[(int) $cid] = (int) $cnt;
            }
        }

        // Bulk-fetch pending assignment grading counts per course.
        $gradingcountsbycourse = [];
        try {
            foreach (array_chunk($authcids, 500) as $cidchunk) {
                [$gcsql, $gcparams] = $DB->get_in_or_equal($cidchunk, SQL_PARAMS_NAMED, 'tg');
                $gcparams['status'] = 'submitted';
                $gcrows = $DB->get_records_sql_menu(
                    "SELECT a.course, COUNT(s.id) AS cnt
                       FROM {assign_submission} s
                       JOIN {assign} a ON a.id = s.assignment
                      WHERE a.course {$gcsql}
                        AND s.status = :status
                        AND s.latest = 1
                        AND NOT EXISTS (
                            SELECT 1
                              FROM {assign_grades} g
                             WHERE g.assignment = a.id
                               AND g.userid = s.userid
                               AND g.attemptnumber = s.attemptnumber
                               AND g.grade >= 0
                        )
                      GROUP BY a.course",
                    $gcparams
                );
                foreach ($gcrows as $cid => $cnt) {
                    $gradingcountsbycourse[(int) $cid] = (int) $cnt;
                }
            }
        } catch (\Exception $e) {
            \debugging('Assign module may be disabled: ' . $e->getMessage());
        }

        foreach ($authorizedcourses as $entry) {
            $course = $entry['course'];
            $cid = (int) $course->id;
            $ctxid = $entry['contextid'];
            $gradingcount = $gradingcountsbycourse[$cid] ?? 0;
            $courseurl = new \moodle_url('/course/view.php', ['id' => $cid]);

            $data->courses[] = [
                'id' => $course->id,
                'fullname' => $course->fullname,
                'viewurl' => $courseurl->out(false),
                'imageurl' => $imagebyctx[$ctxid] ?? '',
                'categoryname' => $formattedcats[(int) ($course->category ?? 0)] ?? '',
                'studentcount' => $studentcountsbycourse[$cid] ?? 0,
                'gradingcount' => $gradingcount,
                'hasgrading' => ($gradingcount > 0),
            ];
        }
    }
}
