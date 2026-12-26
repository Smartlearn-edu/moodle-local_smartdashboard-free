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
 * Student overview service for Smart Dashboard.
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_smartdashboard\local\service;

/**
 * Builds enrolled/expiring/expired student courses, grades, deadlines, and recent feedback without N+1 queries.
 */
class student_overview_service {
    /**
     * Populate student overview properties on $data and return the count of failing courses.
     *
     * @param \stdClass $data Dashboard template context object.
     * @param int $targetuserid Target student user ID.
     * @param \renderer_base $output Moodle core/theme renderer instance.
     * @return int Count of failing courses for parent at-risk summary.
     */
    public function populate(\stdClass $data, int $targetuserid, \renderer_base $output): int {
        global $CFG, $DB, $PAGE, $USER;

        require_once($CFG->dirroot . '/local/smartdashboard/lib.php');
        require_once($CFG->libdir . '/completionlib.php');
        require_once($CFG->libdir . '/gradelib.php');

        // Welcome banner & configurable student shortcut icons.
        $userpicture = new \user_picture($USER);
        $userpicture->size = 1;
        $data->userprofileurl = $userpicture->get_url($PAGE)->out(false);
        $data->userfullname = \fullname($USER);
        $data->welcomebackstudent = \get_string('welcomebackstudent', 'local_smartdashboard', $data->userfullname);

        $studenticons = [];
        for ($i = 1; $i <= 10; $i++) {
            $name = \get_config('local_smartdashboard', 'icon_name_' . $i);
            $class = \get_config('local_smartdashboard', 'icon_class_' . $i);
            $url = \get_config('local_smartdashboard', 'icon_url_' . $i);

            if (!empty($name)) {
                $studenticons[] = [
                    'name' => $name,
                    'iconclass' => $class ?: 'fa-circle-o',
                    'url' => $url ?: '#',
                ];
            }
        }
        $data->studenticons = $studenticons;
        $data->hasstudenticons = !empty($studenticons);

        $viewerid = !empty($USER->id) ? (int) $USER->id : $targetuserid;
        $courseduelimit = (int) \get_user_preferences('local_smartdashboard_course_due_limit', 5, $viewerid);
        if ($courseduelimit < 0) {
            $courseduelimit = 5;
        } else if ($courseduelimit > 50) {
            $courseduelimit = 50;
        }
        $data->courseduelimit = ($courseduelimit > 0) ? $courseduelimit : 5;
        $data->isduelimitall = ($courseduelimit === 0);

        // Pre-fetch course-level grades once so both course cards and My Grades summary share the same data.
        $gradesql = "SELECT gg.id, gi.courseid, c.shortname AS courseshortname, c.fullname AS coursefullname,
                            gg.finalgrade, gi.grademax, gi.grademin, gi.gradepass
                       FROM {grade_grades} gg
                       JOIN {grade_items} gi ON gi.id = gg.itemid
                       JOIN {course} c ON c.id = gi.courseid
                      WHERE gg.userid = :userid
                        AND gi.itemtype = 'course'
                        AND gg.finalgrade IS NOT NULL
                        AND gi.hidden = 0
                        AND gg.hidden = 0
                        AND gi.grademax > 0
                   ORDER BY c.fullname ASC";
        $grades = $DB->get_records_sql($gradesql, ['userid' => $targetuserid]);

        $syscontext = \context_system::instance();
        $defaultletters = \grade_get_letters($syscontext);
        $lettersbyctx = [];

        if (!empty($grades)) {
            $gradecourseids = [];
            foreach ($grades as $g) {
                $gradecourseids[(int) $g->courseid] = (int) $g->courseid;
            }
            \local_smartdashboard_preload_course_contexts(array_values($gradecourseids));

            $ancestorctxids = [(int) $syscontext->id => (int) $syscontext->id];
            foreach ($gradecourseids as $gcid) {
                $cctx = \context_course::instance($gcid, IGNORE_MISSING);
                if ($cctx) {
                    $ancestorctxids[(int) $cctx->id] = (int) $cctx->id;
                    foreach ($cctx->get_parent_context_ids() as $pid) {
                        $ancestorctxids[(int) $pid] = (int) $pid;
                    }
                }
            }

            if (!empty($ancestorctxids)) {
                [$lctxsql, $lctxparams] = $DB->get_in_or_equal(array_values($ancestorctxids), SQL_PARAMS_NAMED, 'glctx');
                $letterrecords = $DB->get_records_sql(
                    "SELECT id, contextid, lowerboundary, letter
                       FROM {grade_letters}
                      WHERE contextid {$lctxsql}
                   ORDER BY lowerboundary DESC",
                    $lctxparams
                );
                foreach ($letterrecords as $lr) {
                    $lettersbyctx[(int) $lr->contextid][(string) $lr->lowerboundary] = (string) $lr->letter;
                }
            }
        }

        $data->studentgrades = [];
        $coursegradesbyid = [];
        $totalpercentage = 0;
        $gradecount = 0;
        $failingcourses = 0;

        foreach ($grades as $g) {
            $cid = (int) $g->courseid;
            $cctx = \context_course::instance($cid, IGNORE_MISSING) ?: $syscontext;

            $range = (float) $g->grademax - (float) $g->grademin;
            $rawpct = ($range > 0)
                ? (((float) $g->finalgrade - (float) $g->grademin) / $range) * 100.0
                : (((float) $g->finalgrade / (float) $g->grademax) * 100.0);
            $percent = (int) round($rawpct);

            // Resolve course/category/system grade letters in memory from preloaded {grade_letters}.
            $courseletters = $defaultletters;
            foreach ($cctx->get_parent_context_ids(true) as $ctxid) {
                $ctxid = (int) $ctxid;
                if (!empty($lettersbyctx[$ctxid])) {
                    $courseletters = $lettersbyctx[$ctxid];
                    break;
                }
            }
            $lettergrade = $this->resolve_letter_grade($rawpct, $courseletters);

            $isfailing = ((float) ($g->gradepass ?? 0) > 0)
                ? ((float) $g->finalgrade < (float) $g->gradepass)
                : ($percent < 50);

            if ($isfailing) {
                $gradeclass = 'text-danger';
                $gradebadgeclass = 'bg-danger text-danger border-danger';
                $failingcourses++;
            } else if ($percent >= 85) {
                $gradeclass = 'text-success';
                $gradebadgeclass = 'bg-success text-success border-success';
            } else if ($percent >= 70) {
                $gradeclass = 'text-primary';
                $gradebadgeclass = 'bg-primary text-primary border-primary';
            } else {
                $gradeclass = 'text-warning';
                $gradebadgeclass = 'bg-warning text-warning border-warning';
            }

            $graderawstr = rtrim(rtrim(number_format((float) $g->finalgrade, 2, '.', ''), '0'), '.');
            $grademaxstr = rtrim(rtrim(number_format((float) $g->grademax, 2, '.', ''), '0'), '.');

            $gradeentry = [
                'coursename' => \format_string($g->courseshortname, true, ['context' => $cctx]),
                'coursefullname' => \format_string($g->coursefullname, true, ['context' => $cctx]),
                'graderaw' => $graderawstr,
                'grademax' => $grademaxstr,
                'percent' => $percent,
                'lettergrade' => $lettergrade,
                'gradeclass' => $gradeclass,
                'gradebadgeclass' => $gradebadgeclass,
            ];
            $data->studentgrades[] = $gradeentry;
            $coursegradesbyid[$cid] = $gradeentry;

            $totalpercentage += $percent;
            $gradecount++;
        }
        $data->hasstudentgrades = !empty($data->studentgrades);
        $data->studentoverall = $gradecount > 0 ? round($totalpercentage / $gradecount) : null;
        $data->hasoverall = ($data->studentoverall !== null);
        $data->studentoverallclass = '';
        if ($data->hasoverall) {
            if ($data->studentoverall >= 80) {
                $data->studentoverallclass = 'text-success';
            } else if ($data->studentoverall >= 60) {
                $data->studentoverallclass = 'text-primary';
            } else if ($data->studentoverall >= 50) {
                $data->studentoverallclass = 'text-warning';
            } else {
                $data->studentoverallclass = 'text-danger';
            }
        }

        $rawcourses = \enrol_get_users_courses(
            $targetuserid,
            false,
            'id, fullname, shortname, summary, visible, category, startdate, enddate, enablecompletion'
        );
        if (!empty($rawcourses)) {
            \local_smartdashboard_preload_course_contexts(array_keys($rawcourses));
        }
        $studentcourses = [];
        foreach ($rawcourses as $cid => $cobj) {
            if (!$cobj->visible) {
                $ccontext = \context_course::instance($cobj->id, IGNORE_MISSING);
                if ($ccontext && !\has_capability('moodle/course:viewhiddencourses', $ccontext, $targetuserid)) {
                    continue;
                }
            }
            $studentcourses[$cid] = $cobj;
        }

        $data->studentcourses = [];
        $data->studentexpiredcourses = [];

        $showexpirysetting = \get_config('local_smartdashboard', 'showcourseexpiry');
        $showcourseexpiry = ($showexpirysetting === false || $showexpirysetting === null || $showexpirysetting == 1);

        $courseenrolments = [];
        $usergroupids = [0];
        $submittedassigns = [];
        $finishedquizzes = [];
        $courseevents = [];
        $useroverrideevents = [];
        $imagebyctx = [];
        $now = time();

        if (!empty($studentcourses)) {
            $courseids = array_keys($studentcourses);
            [$insql, $inparams] = $DB->get_in_or_equal($courseids, SQL_PARAMS_NAMED, 'cid');

            // Pre-fetch course overview image URLs in bulk (Zero N+1).
            $coursectxids = [];
            foreach ($courseids as $cid) {
                $cctx = \context_course::instance($cid, IGNORE_MISSING);
                if ($cctx) {
                    $coursectxids[] = (int) $cctx->id;
                }
            }
            if (!empty($coursectxids)) {
                foreach (array_chunk($coursectxids, 500) as $ctxchunk) {
                    [$fctxsql, $fctxparams] = $DB->get_in_or_equal($ctxchunk, SQL_PARAMS_NAMED, 'stimg');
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
            }

            $enrolsql = "SELECT ue.id, ue.enrolid, ue.timestart, ue.timeend, ue.status AS uestatus,
                                e.courseid, e.enrol, e.enrolperiod, e.expirythreshold, e.expirynotify, e.status AS estatus
                           FROM {user_enrolments} ue
                           JOIN {enrol} e ON e.id = ue.enrolid
                          WHERE ue.userid = :userid
                            AND e.courseid {$insql}";
            $enrolparams = array_merge(['userid' => $targetuserid], $inparams);
            $enrolrecords = $DB->get_records_sql($enrolsql, $enrolparams);
            foreach ($enrolrecords as $erec) {
                $courseenrolments[$erec->courseid][] = $erec;
            }

            $gmrecords = $DB->get_fieldset_select('groups_members', 'groupid', 'userid = :userid', ['userid' => $targetuserid]);
            if (!empty($gmrecords)) {
                foreach ($gmrecords as $gid) {
                    $usergroupids[] = (int) $gid;
                }
                $usergroupids = array_values(array_unique($usergroupids));
            }

            try {
                $assignids = $DB->get_fieldset_sql(
                    "SELECT DISTINCT s.assignment
                       FROM {assign_submission} s
                       JOIN {assign} a ON a.id = s.assignment
                      WHERE s.userid = :userid AND s.status = 'submitted' AND a.course {$insql}",
                    array_merge(['userid' => $targetuserid], $inparams)
                );
                foreach ($assignids as $aid) {
                    $submittedassigns[(int) $aid] = true;
                }
            } catch (\Exception $e) {
                unset($e);
            }

            try {
                $quizids = $DB->get_fieldset_sql(
                    "SELECT DISTINCT qa.quiz
                       FROM {quiz_attempts} qa
                       JOIN {quiz} q ON q.id = qa.quiz
                      WHERE qa.userid = :userid AND qa.state = 'finished' AND q.course {$insql}",
                    array_merge(['userid' => $targetuserid], $inparams)
                );
                foreach ($quizids as $qid) {
                    $finishedquizzes[(int) $qid] = true;
                }
            } catch (\Exception $e) {
                unset($e);
            }

            [$evcinsql, $evcinparams] = $DB->get_in_or_equal($courseids, SQL_PARAMS_NAMED, 'evcid');
            $eventsql = "SELECT e.id, e.name, e.timestart, e.courseid, e.modulename, e.instance,
                                e.eventtype, e.groupid, e.userid, e.visible
                           FROM {event} e
                          WHERE e.timestart > :now
                            AND e.visible = 1
                            AND e.eventtype IN ('due', 'close', 'expectcompletionon')
                            AND (e.courseid {$evcinsql} OR (e.courseid = 0 AND e.userid = :evuserid1))
                            AND e.userid IN (0, :evuserid2)
                       ORDER BY e.timestart ASC, e.id ASC";
            $evparams = array_merge([
                'now' => $now,
                'evuserid1' => $targetuserid,
                'evuserid2' => $targetuserid,
            ], $evcinparams);
            $allevents = $DB->get_records_sql($eventsql, $evparams);
            foreach ($allevents as $ev) {
                if ((int) $ev->courseid > 0) {
                    $courseevents[(int) $ev->courseid][] = $ev;
                } else {
                    $useroverrideevents[] = $ev;
                }
            }
        }

        $expiringcourses = [];

        foreach ($studentcourses as $sc) {
            $coursecontext = \context_course::instance($sc->id);
            $modinfo = \get_fast_modinfo($sc, $targetuserid);

            $completioninfo = new \completion_info($sc);
            $completionenabled = (bool) $completioninfo->is_enabled();
            $progresspercent = null;
            $completedactivities = 0;
            $totalactivities = 0;
            $hassectionprogress = false;
            $sectionprogresspercent = 0;
            $completedsections = 0;
            $totalsections = 0;
            $completedcmids = [];
            $wholecoursecached = false;

            if ($completionenabled) {
                $sectioninfos = $modinfo->get_section_info_all();
                $sectionsmap = $modinfo->get_sections();

                foreach ($sectioninfos as $secnum => $secinfo) {
                    if (!$secinfo->visible || empty($sectionsmap[$secnum])) {
                        continue;
                    }

                    $sectracked = 0;
                    $seccompleted = 0;

                    foreach ($sectionsmap[$secnum] as $cmid) {
                        if (empty($modinfo->cms[$cmid])) {
                            continue;
                        }
                        $cm = $modinfo->cms[$cmid];
                        if (!$cm->visible || !empty($cm->deletioninprogress)) {
                            continue;
                        }
                        if ($completioninfo->is_enabled($cm) == COMPLETION_TRACKING_NONE) {
                            continue;
                        }

                        $sectracked++;
                        $totalactivities++;

                        $cdata = $completioninfo->get_data($cm, !$wholecoursecached, $targetuserid);
                        $wholecoursecached = true;
                        $iscomplete = !empty($cdata) && (
                            $cdata->completionstate == COMPLETION_COMPLETE ||
                            $cdata->completionstate == COMPLETION_COMPLETE_PASS
                        );
                        if ($iscomplete) {
                            $seccompleted++;
                            $completedactivities++;
                            $completedcmids[(int) $cm->id] = true;
                        }
                    }

                    if ($sectracked > 0) {
                        $totalsections++;
                        if ($seccompleted === $sectracked) {
                            $completedsections++;
                        }
                    }
                }

                if ($totalactivities > 0) {
                    $progresspercent = (int) floor(($completedactivities / $totalactivities) * 100);
                } else {
                    $rawpct = \core_completion\progress::get_course_progress_percentage($sc, $targetuserid);
                    $progresspercent = $rawpct !== null ? (int) floor($rawpct) : 0;
                }

                $hassectionprogress = true;
                if ($totalsections > 0) {
                    $sectionprogresspercent = (int) floor(($completedsections / $totalsections) * 100);
                } else {
                    $sectionprogresspercent = $progresspercent ?? 0;
                }
            }

            $imageurl = $imagebyctx[(int) $coursecontext->id] ?? '';
            $hascustomimage = !empty($imageurl);
            if (empty($imageurl)) {
                if (method_exists($output, 'get_generated_image_for_id')) {
                    $imageurl = $output->get_generated_image_for_id($sc->id);
                } else {
                    $imageurl = $output->image_url('i/course')->out(false);
                }
            }

            $progressclass = 'bg-danger';
            $progresstextclass = 'text-danger';
            if ($progresspercent !== null && $progresspercent >= 70) {
                $progressclass = 'bg-success';
                $progresstextclass = 'text-success';
            } else if ($progresspercent !== null && $progresspercent >= 40) {
                $progressclass = 'bg-warning';
                $progresstextclass = 'text-warning';
            }

            $sectionprogressclass = 'bg-danger';
            $sectionprogresstextclass = 'text-danger';
            if ($hassectionprogress && $sectionprogresspercent >= 70) {
                $sectionprogressclass = 'bg-success';
                $sectionprogresstextclass = 'text-success';
            } else if ($hassectionprogress && $sectionprogresspercent >= 40) {
                $sectionprogressclass = 'bg-warning';
                $sectionprogresstextclass = 'text-warning';
            }

            // Resolve upcoming incomplete deadlines for this course.
            $rawcourseevs = array_merge($courseevents[(int) $sc->id] ?? [], $useroverrideevents);
            $besteventsbykey = [];

            foreach ($rawcourseevs as $ev) {
                if (!empty($ev->groupid) && !in_array((int) $ev->groupid, $usergroupids, true)) {
                    continue;
                }

                $activityurl = '';
                if (!empty($ev->modulename) && !empty($ev->instance)) {
                    if (empty($modinfo->instances[$ev->modulename][$ev->instance])) {
                        continue;
                    }
                    $cm = $modinfo->instances[$ev->modulename][$ev->instance];
                    if (!$cm->visible || !empty($cm->deletioninprogress)) {
                        continue;
                    }

                    if (!empty($completedcmids[(int) $cm->id])) {
                        continue;
                    }
                    if ($completionenabled && $completioninfo->is_enabled($cm) != COMPLETION_TRACKING_NONE) {
                        $cdata = $completioninfo->get_data($cm, !$wholecoursecached, $targetuserid);
                        $wholecoursecached = true;
                        if (
                            !empty($cdata)
                            && (
                                $cdata->completionstate == COMPLETION_COMPLETE
                                || $cdata->completionstate == COMPLETION_COMPLETE_PASS
                            )
                        ) {
                            continue;
                        }
                    }
                    if ($ev->modulename === 'assign' && !empty($submittedassigns[(int) $ev->instance])) {
                        continue;
                    }
                    if ($ev->modulename === 'quiz' && !empty($finishedquizzes[(int) $ev->instance])) {
                        continue;
                    }

                    if (!empty($cm->url)) {
                        $activityurl = $cm->url->out(false);
                    } else {
                        $activityurl = (new \moodle_url('/mod/' . $ev->modulename . '/view.php', ['id' => $cm->id]))->out(false);
                    }
                    $dedupkey = $ev->modulename . ':' . (int) $ev->instance;
                } else {
                    if ((int) $ev->courseid !== (int) $sc->id) {
                        continue;
                    }
                    $dedupkey = 'ev:' . (int) $ev->id;
                }

                $priority = ((int) $ev->userid === $targetuserid) ? 2 : (!empty($ev->groupid) ? 1 : 0);
                if (!isset($besteventsbykey[$dedupkey]) || $priority > $besteventsbykey[$dedupkey]['priority']) {
                    $besteventsbykey[$dedupkey] = [
                        'ev' => $ev,
                        'priority' => $priority,
                        'activityurl' => $activityurl,
                    ];
                }
            }

            $validcourseevents = array_values($besteventsbykey);
            usort($validcourseevents, function ($a, $b) {
                return ((int) $a['ev']->timestart <=> (int) $b['ev']->timestart);
            });

            $sevendaysahead = $now + (7 * DAYSECS);
            $within7days = [];
            $beyond7days = [];
            foreach ($validcourseevents as $item) {
                if ((int) $item['ev']->timestart <= $sevendaysahead) {
                    $within7days[] = $item;
                } else {
                    $beyond7days[] = $item;
                }
            }
            $selectedevents = !empty($within7days) ? $within7days : $beyond7days;
            $selectedevents = array_slice($selectedevents, 0, 50);

            $duedates = [];
            $nextduetext = '';
            foreach ($selectedevents as $idx => $item) {
                $ev = $item['ev'];
                $daysuntil = (int) ceil(($ev->timestart - $now) / DAYSECS);
                $formatteddate = \userdate($ev->timestart, \get_string('strftimedateshort', 'langconfig'));

                if ($daysuntil <= 0) {
                    $urgencyclass = 'danger';
                    $countdownlabel = \get_string('due_today', 'local_smartdashboard');
                } else if ($daysuntil === 1) {
                    $urgencyclass = 'danger';
                    $countdownlabel = '1 day left';
                } else if ($daysuntil <= 3) {
                    $urgencyclass = 'warning';
                    $countdownlabel = \get_string('student_due_soon', 'local_smartdashboard', $daysuntil);
                } else {
                    $urgencyclass = 'secondary';
                    $countdownlabel = $daysuntil . ' days left';
                }

                $evname = \format_string($ev->name, true, ['context' => $coursecontext]);
                if ($idx === 0) {
                    $nextduetext = $evname . ' - ' . $countdownlabel;
                }

                $ishidden = ($courseduelimit > 0 && $idx >= $courseduelimit);
                $duedates[] = [
                    'index' => $idx,
                    'name' => $evname,
                    'formatteddate' => $formatteddate,
                    'countdownlabel' => $countdownlabel,
                    'urgencyclass' => $urgencyclass,
                    'isurgent' => ($daysuntil <= 1),
                    'activityurl' => $item['activityurl'],
                    'hasurl' => !empty($item['activityurl']),
                    'ishidden' => $ishidden,
                ];
            }

            $totaldues = count($duedates);
            $visibledues = ($courseduelimit > 0) ? min($totaldues, $courseduelimit) : $totaldues;
            $moreduedatescount = max(0, $totaldues - $visibledues);
            $hasmoreduedates = ($moreduedatescount > 0);

            $cgrade = $coursegradesbyid[(int) $sc->id] ?? null;

            $hasactiveenrolment = false;
            $hasunlimited = false;
            $maxenrolend = null;
            $threshold = 14 * DAYSECS;

            if (!empty($courseenrolments[$sc->id])) {
                foreach ($courseenrolments[$sc->id] as $ue) {
                    $isenrolactive = ((int) $ue->uestatus === 0 && (int) $ue->estatus === 0);
                    $ueend = (int) $ue->timeend;
                    if ($ueend == 0 && !empty($ue->enrolperiod) && !empty($ue->timestart)) {
                        $ueend = (int) $ue->timestart + (int) $ue->enrolperiod;
                    }

                    if (!empty($ue->expirythreshold) && (int) $ue->expirythreshold > 0) {
                        $threshold = max($threshold, (int) $ue->expirythreshold);
                    }

                    if ($isenrolactive) {
                        if ($ueend == 0) {
                            $hasunlimited = true;
                            $hasactiveenrolment = true;
                        } else if ($ueend > $now) {
                            $hasactiveenrolment = true;
                            if ($maxenrolend === null || $ueend > $maxenrolend) {
                                $maxenrolend = $ueend;
                            }
                        } else {
                            if ($maxenrolend === null || $ueend > $maxenrolend) {
                                $maxenrolend = $ueend;
                            }
                        }
                    } else {
                        if ($maxenrolend === null || ($ueend > 0 && $ueend > $maxenrolend)) {
                            $maxenrolend = $ueend;
                        }
                    }
                }
            }

            $iscourseended = (!empty($sc->enddate) && (int) $sc->enddate > 0 && (int) $sc->enddate <= $now);
            $isexpired = ($iscourseended || !$hasactiveenrolment);

            $effectiveend = null;
            if (!$hasunlimited && $maxenrolend !== null) {
                $effectiveend = $maxenrolend;
            }
            if (!empty($sc->enddate) && (int) $sc->enddate > 0) {
                $courseend = (int) $sc->enddate;
                $effectiveend = ($effectiveend === null) ? $courseend : min($effectiveend, $courseend);
            }

            $hasenddate = false;
            $enddateformatted = '';
            $enddatetext = '';
            $daysleft = null;
            $dayslefttext = '';
            $isnearexpiry = false;

            if ($showcourseexpiry && $effectiveend !== null && $effectiveend > 0) {
                $hasenddate = true;
                $enddateformatted = \userdate($effectiveend, \get_string('strftimedate', 'langconfig'));
                $diff = $effectiveend - $now;
                $daysleft = ceil($diff / DAYSECS);
                $isnearexpiry = (!$isexpired && $diff > 0 && $diff <= $threshold);

                if ($isexpired) {
                    $enddatetext = \get_string('course_expired_on', 'local_smartdashboard', $enddateformatted);
                    $dayslefttext = '';
                } else if ($daysleft == 0) {
                    $enddatetext = \get_string('course_ends_today', 'local_smartdashboard', $enddateformatted);
                    $dayslefttext = \get_string('due_today', 'local_smartdashboard');
                } else if ($daysleft == 1) {
                    $enddatetext = \get_string('course_ends_one_day', 'local_smartdashboard', $enddateformatted);
                    $dayslefttext = '1 day left';
                } else {
                    $a = (object) [
                        'date' => $enddateformatted,
                        'days' => $daysleft,
                    ];
                    $enddatetext = \get_string('course_ends_countdown', 'local_smartdashboard', $a);
                    $dayslefttext = $daysleft . ' days left';
                }
            }

            $courseitem = [
                'id' => $sc->id,
                'fullname' => \format_string($sc->fullname, true, ['context' => $coursecontext]),
                'shortname' => \format_string($sc->shortname, true, ['context' => $coursecontext]),
                'viewurl' => (new \moodle_url('/course/view.php', ['id' => $sc->id]))->out(false),
                'imageurl' => $imageurl,
                'hascustomimage' => $hascustomimage,
                'hasprogress' => ($progresspercent !== null),
                'progresspercent' => $progresspercent ?? 0,
                'completedactivities' => $completedactivities,
                'totalactivities' => $totalactivities,
                'hasactivitycounts' => ($totalactivities > 0),
                'progressclass' => $progressclass,
                'progresstextclass' => $progresstextclass,
                'hassectionprogress' => $hassectionprogress,
                'sectionprogresspercent' => $sectionprogresspercent,
                'completedsections' => $completedsections,
                'totalsections' => $totalsections,
                'hassectioncounts' => ($totalsections > 0),
                'sectionprogressclass' => $sectionprogressclass,
                'sectionprogresstextclass' => $sectionprogresstextclass,
                'nextduetext' => $nextduetext,
                'hasnextdue' => !empty($nextduetext),
                'hasduedates' => !empty($duedates),
                'duedates' => $duedates,
                'totalduedates' => $totaldues,
                'hasmoreduedates' => $hasmoreduedates,
                'moreduedatescount' => $moreduedatescount,
                'hasgrade' => ($cgrade !== null),
                'graderaw' => $cgrade['graderaw'] ?? '',
                'grademax' => $cgrade['grademax'] ?? '',
                'gradepercent' => $cgrade['percent'] ?? 0,
                'lettergrade' => $cgrade['lettergrade'] ?? '',
                'gradeclass' => $cgrade['gradeclass'] ?? 'text-muted',
                'gradebadgeclass' => $cgrade['gradebadgeclass'] ?? 'bg-secondary text-secondary border-secondary',
                'hasenddate' => $hasenddate,
                'enddateformatted' => $enddateformatted,
                'enddatetext' => $enddatetext,
                'daysleft' => $daysleft,
                'dayslefttext' => $dayslefttext,
                'isnearexpiry' => $isnearexpiry,
                'isexpired' => $isexpired,
                'cardvariantclass' => 'border-secondary animate__animated animate__fadeInUp',
                'titlecolorclass' => 'smart-text-adaptive',
                'isexpiringcard' => false,
                'isexpiredcard' => false,
            ];

            if ($isexpired) {
                $courseitem['cardvariantclass'] = 'border-secondary opacity-75';
                $courseitem['titlecolorclass'] = 'text-muted';
                $courseitem['isexpiredcard'] = true;
                $courseitem['progresstextclass'] = 'text-muted';
                $courseitem['progressclass'] = 'bg-secondary';
                $courseitem['sectionprogresstextclass'] = 'text-muted';
                $courseitem['sectionprogressclass'] = 'bg-secondary';
                $data->studentexpiredcourses[] = $courseitem;
            } else {
                $data->studentcourses[] = $courseitem;
                if ($isnearexpiry) {
                    $expiringitem = $courseitem;
                    $expiringitem['cardvariantclass'] = 'border-warning animate__animated animate__fadeInUp';
                    $expiringitem['isexpiringcard'] = true;
                    $expiringitem['isnearexpiry'] = true;
                    $expiringcourses[] = $expiringitem;
                }
            }
        }

        $data->hasstudentcourses = !empty($data->studentcourses);
        $data->studentcoursescount = count($data->studentcourses);
        $data->hasstudentexpiredcourses = !empty($data->studentexpiredcourses);
        $data->studentexpiredcoursescount = count($data->studentexpiredcourses);
        $data->hasanystudentcourses = ($data->hasstudentcourses || $data->hasstudentexpiredcourses);

        $data->hasexpiringcourses = !empty($expiringcourses);
        $data->expiringcourses = $expiringcourses;
        $data->expiringcoursescount = count($expiringcourses);

        // Upcoming Deadlines overview list (next 14 days, max 7).
        $startofday = \usergetmidnight($now);
        $twoweeks = $now + (14 * DAYSECS);

        $sql = "SELECT e.id, e.name, e.timestart, e.courseid, e.modulename,
                       c.shortname AS courseshortname, c.fullname AS coursefullname
                  FROM {event} e
                  JOIN {course} c ON c.id = e.courseid
                 WHERE EXISTS (
                       SELECT 1
                         FROM {enrol} en
                         JOIN {user_enrolments} ue ON ue.enrolid = en.id
                        WHERE en.courseid = c.id
                          AND ue.userid = :userid
                          AND ue.status = 0
                          AND en.status = 0
                       )
                   AND e.visible = 1
                   AND (e.userid = 0 OR e.userid = :evuserid)
                   AND e.timestart >= :startofday
                   AND e.timestart < :twoweeks
                   AND e.eventtype IN ('due', 'close', 'expectcompletionon')
              ORDER BY e.timestart ASC";
        $events = $DB->get_records_sql($sql, [
            'userid' => $targetuserid,
            'evuserid' => $targetuserid,
            'startofday' => $startofday,
            'twoweeks' => $twoweeks,
        ], 0, 7);

        $data->studentdeadlines = [];
        foreach ($events as $ev) {
            $daysuntil = ceil(($ev->timestart - $now) / DAYSECS);

            if ($daysuntil <= 1) {
                $urgencyclass = 'danger';
                $urgencylabel = \get_string('due_today', 'local_smartdashboard');
            } else if ($daysuntil <= 3) {
                $urgencyclass = 'warning';
                $urgencylabel = \get_string('student_due_soon', 'local_smartdashboard', $daysuntil);
            } else {
                $urgencyclass = 'secondary';
                $urgencylabel = \userdate($ev->timestart, \get_string('strftimedateshort', 'langconfig'));
            }

            $data->studentdeadlines[] = [
                'name' => \format_string($ev->name),
                'coursename' => \format_string($ev->courseshortname),
                'urgencyclass' => $urgencyclass,
                'urgencylabel' => $urgencylabel,
                'daysuntil' => $daysuntil,
                'isurgent' => ($daysuntil <= 1),
                'formatteddate' => \userdate($ev->timestart, \get_string('strftimedateshort', 'langconfig')),
            ];
        }
        $data->hasstudentdeadlines = !empty($data->studentdeadlines);

        // Recent Feedback (max 4 items).
        $sql = "SELECT gg.id, gg.finalgrade, gg.feedback, gg.timemodified,
                       gi.itemname, gi.itemmodule, gi.grademax,
                       c.shortname AS courseshortname
                  FROM {grade_grades} gg
                  JOIN {grade_items} gi ON gi.id = gg.itemid
                  JOIN {course} c ON c.id = gi.courseid
                 WHERE gg.userid = :userid
                   AND gg.finalgrade IS NOT NULL
                   AND gi.hidden = 0
                   AND gg.hidden = 0
                   AND gi.itemtype = 'mod'
              ORDER BY gg.timemodified DESC";
        $recentfeedback = $DB->get_records_sql($sql, ['userid' => $targetuserid], 0, 4);

        $data->studentfeedback = [];
        foreach ($recentfeedback as $rf) {
            $itemname = !empty($rf->itemname) ? $rf->itemname : \get_string('modulename', $rf->itemmodule);
            $percent = ($rf->grademax > 0) ? round(($rf->finalgrade / $rf->grademax) * 100) : 0;

            $gradeclass = 'text-primary';
            if ($percent >= 80) {
                $gradeclass = 'text-success';
            } else if ($percent < 50) {
                $gradeclass = 'text-danger';
            }

            $feedbacktext = '';
            if (!empty(trim($rf->feedback ?? ''))) {
                $feedbacktext = \format_text(strip_tags($rf->feedback), FORMAT_PLAIN);
            }

            $data->studentfeedback[] = [
                'itemname' => \format_string($itemname),
                'coursename' => \format_string($rf->courseshortname),
                'percent' => $percent,
                'gradeclass' => $gradeclass,
                'hasfeedback' => !empty($feedbacktext),
                'feedback' => $feedbacktext,
            ];
        }
        $data->hasstudentfeedback = !empty($data->studentfeedback);

        // KPI Data for student overview.
        $data->studentkpicourses = count($data->studentcourses);
        $data->hasurgentdeadline = false;
        $data->urgentdeadlinetext = \get_string('student_none', 'local_smartdashboard');
        if (!empty($data->studentdeadlines)) {
            $firstdeadline = $data->studentdeadlines[0];
            $data->hasurgentdeadline = true;
            $data->urgentdeadlinetext = $firstdeadline['isurgent']
                ? \get_string('due_today', 'local_smartdashboard')
                : \get_string('student_due_soon', 'local_smartdashboard', $firstdeadline['daysuntil']);
        }

        // Grade Details metadata (lazy-loaded on tab open in JS).
        $data->userid = $targetuserid;
        $data->exporturl = (new \moodle_url('/local/smartdashboard/export.php'))->out(false);
        $data->sesskey = \sesskey();
        $data->inlinegrades = '';

        return $failingcourses;
    }

    /**
     * Resolve a Moodle letter grade from a percentage and preloaded lower-boundary map.
     *
     * @param float $rawpct Raw score percentage.
     * @param array $letters Map of lowerboundary => letter string.
     * @return string
     */
    private function resolve_letter_grade(float $rawpct, array $letters): string {
        if (empty($letters)) {
            return '-';
        }
        $clamped = max(0.0, min(100.0, $rawpct));
        krsort($letters, SORT_NUMERIC);
        foreach ($letters as $boundary => $letter) {
            if (round($clamped, 5) >= round((float) $boundary, 5)) {
                return (string) $letter;
            }
        }
        return (string) end($letters);
    }
}
