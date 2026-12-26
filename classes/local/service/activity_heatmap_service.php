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
 * Activity heatmap, study streak, header profile, and badges service for Smart Dashboard.
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_smartdashboard\local\service;

/**
 * Populates user profile header, timezone-safe study streak, 7-day heatmap, and badges.
 */
class activity_heatmap_service {
    /**
     * Populate header profile, streak, MUC-cached 7-day heatmap, and badge data on $data.
     *
     * @param \stdClass $data Dashboard template context object.
     * @param int $targetuserid Target user ID whose activity is rendered.
     * @param int $totalenrollments Fallback course count for non-student header metric.
     * @return void
     */
    public function populate(\stdClass $data, int $targetuserid, int $totalenrollments = 0): void {
        global $CFG, $DB, $PAGE, $USER;

        require_once($CFG->dirroot . '/local/smartdashboard/lib.php');
        require_once($CFG->libdir . '/badgeslib.php');

        // User profile header data (for all users).
        $targetuserobj = ($targetuserid !== (int) $USER->id)
            ? $DB->get_record(
                'user',
                ['id' => $targetuserid],
                'id, firstname, lastname, firstnamephonetic, lastnamephonetic, middlename, ' .
                'alternatename, picture, imagealt, email, timezone, lang, country, city'
            )
            : $USER;
        if (!$targetuserobj) {
            $targetuserobj = $USER;
        }
        $userpicture = new \user_picture($targetuserobj);
        $userpicture->size = 1;
        $data->studentfirstname = $targetuserobj->firstname;
        $data->studentprofileurl = $userpicture->get_url($PAGE)->out(false);

        $now = time();
        $usertz = \core_date::get_user_timezone($targetuserobj);
        $data->studentcurrentdate = \userdate($now, \get_string('strftimedatefullshort', 'langconfig'), $usertz);

        // Timezone-safe Streak and Gamification Data.
        $todaymidnight = \usergetmidnight($now, $usertz);
        $today = \userdate($todaymidnight, '%Y-%m-%d', $usertz);
        $yesterday = \userdate(\usergetmidnight($todaymidnight - DAYSECS + (12 * HOURSECS), $usertz), '%Y-%m-%d', $usertz);

        $laststreakdate = \get_user_preferences('local_smartdashboard_last_streak_date', '', $targetuserid);
        $streakcount = (int) \get_user_preferences('local_smartdashboard_streak_count', 0, $targetuserid);

        if ($targetuserid === (int) $USER->id) {
            if ($laststreakdate !== $today) {
                if ($laststreakdate === $yesterday) {
                    $streakcount++;
                } else {
                    $streakcount = 1;
                }
                \set_user_preference('local_smartdashboard_last_streak_date', $today);
                \set_user_preference('local_smartdashboard_streak_count', $streakcount);
            }
        } else if ($laststreakdate !== $today && $laststreakdate !== $yesterday) {
            // Read-only parent/mentor view must not fabricate a 1-day streak for an inactive mentee.
            $streakcount = 0;
        }

        $data->studentstreak = $streakcount;
        $data->studentstreaklabel = \get_string('day_streak', 'local_smartdashboard', $streakcount);
        $data->studentstreaktooltip = \get_string('consecutive_days_active', 'local_smartdashboard', $streakcount);

        // Generate 7-day heatmap data using SQL-side conditional aggregation cached via MUC.
        $daybounds = [];
        for ($i = 6; $i >= 0; $i--) {
            $anchor = $todaymidnight - ($i * DAYSECS) + (12 * HOURSECS);
            $daybounds[] = \usergetmidnight($anchor, $usertz);
        }
        $daybounds[] = \usergetmidnight($todaymidnight + DAYSECS + (12 * HOURSECS), $usertz);

        $activitycounts = [];
        for ($d = 0; $d < 7; $d++) {
            $datestr = trim((string) preg_replace('/\s+/', ' ', \userdate($daybounds[$d], '%b %e', $usertz)));
            $activitycounts[$d] = [
                'day_name' => \userdate($daybounds[$d], '%a', $usertz),
                'date_label' => $datestr,
                'count' => 0,
            ];
        }

        $heatmapcache = null;
        $heatmapkey = 'u_' . $targetuserid;
        $heatmaploaded = false;
        try {
            $heatmapcache = \cache::make('local_smartdashboard', 'user_heatmap');
            $cachedheatmap = $heatmapcache->get($heatmapkey);
            if (
                is_array($cachedheatmap)
                && ($cachedheatmap['today'] ?? '') === $today
                && ($cachedheatmap['tz'] ?? '') === (string) $usertz
                && isset($cachedheatmap['counts'])
                && is_array($cachedheatmap['counts'])
                && count($cachedheatmap['counts']) === 7
            ) {
                for ($d = 0; $d < 7; $d++) {
                    $activitycounts[$d]['count'] = (int) ($cachedheatmap['counts'][$d] ?? 0);
                }
                $heatmaploaded = true;
            }
        } catch (\Throwable $ce) {
            unset($ce);
            $heatmapcache = null;
        }

        if (!$heatmaploaded && $DB->get_manager()->table_exists('logstore_standard_log')) {
            $selectparts = [];
            $logparams = [
                'userid' => $targetuserid,
                'startts' => $daybounds[0],
                'endts' => $daybounds[7],
            ];
            for ($d = 0; $d < 7; $d++) {
                $selectparts[] = "SUM(CASE WHEN timecreated >= :ds{$d} AND timecreated < :de{$d} THEN 1 ELSE 0 END) AS d{$d}";
                $logparams["ds{$d}"] = $daybounds[$d];
                $logparams["de{$d}"] = $daybounds[$d + 1];
            }
            $logsql = "SELECT " . implode(', ', $selectparts) . "
                         FROM {logstore_standard_log}
                        WHERE userid = :userid
                          AND timecreated >= :startts
                          AND timecreated < :endts";
            try {
                $logrow = $DB->get_record_sql($logsql, $logparams);
                $countsforcache = [];
                if ($logrow) {
                    for ($d = 0; $d < 7; $d++) {
                        $col = 'd' . $d;
                        $cnt = (int) ($logrow->$col ?? 0);
                        $activitycounts[$d]['count'] = $cnt;
                        $countsforcache[$d] = $cnt;
                    }
                } else {
                    $countsforcache = array_fill(0, 7, 0);
                }
                if ($heatmapcache) {
                    try {
                        $heatmapcache->set($heatmapkey, [
                            'today' => $today,
                            'tz' => (string) $usertz,
                            'counts' => $countsforcache,
                        ]);
                    } catch (\Throwable $ce) {
                        unset($ce);
                    }
                }
            } catch (\Exception $e) {
                unset($e);
            }
        }

        $maxcount = 0;
        foreach ($activitycounts as $ac) {
            if ($ac['count'] > $maxcount) {
                $maxcount = $ac['count'];
            }
        }

        $data->studentheatmap = [];
        $totalinteractions = 0;

        foreach ($activitycounts as $ac) {
            $totalinteractions += $ac['count'];
            $count = $ac['count'];

            $textcolor = '#333';
            if ($count == 0) {
                $color = '#fffde7';
            } else {
                $ratio = $maxcount > 0 ? ($count / $maxcount) : 0;
                if ($ratio <= 0.25) {
                    $color = '#fff59d';
                } else if ($ratio <= 0.50) {
                    $color = '#ffb74d';
                } else if ($ratio <= 0.75) {
                    $color = '#ff7043';
                } else {
                    $color = '#d32f2f';
                    $textcolor = '#fff';
                }
            }

            $actlabel = ($count == 1) ? 'activity' : 'activities';
            $tooltip = "{$ac['day_name']} ({$ac['date_label']}): {$count} {$actlabel}";

            $data->studentheatmap[] = [
                'day' => $ac['day_name'],
                'date_label' => $ac['date_label'],
                'tooltip' => $tooltip,
                'color' => $color,
                'textcolor' => $textcolor,
                'count' => $count,
                'opacity' => 1,
            ];
        }
        $data->studenttotalinteractions = $totalinteractions;
        $data->studentactionslabel = \get_string('actions_count', 'local_smartdashboard', $totalinteractions);

        // Ensure studentkpicourses is initialized for non-students.
        if (!isset($data->studentkpicourses)) {
            $data->studentkpicourses = $totalenrollments;
        }

        // Header summary metric cards visibility (Grade Avg, Active Courses, Streak).
        $showmetricsconfig = \get_config('local_smartdashboard', 'showheadermetrics');
        $data->showheadermetrics = ($showmetricsconfig === false || $showmetricsconfig === '' || !empty($showmetricsconfig));

        // Gamification (Badges) for all users (capped at 6, contexts preloaded in bulk).
        $userbadges = \badges_get_user_badges($targetuserid);
        $data->studentbadges = [];
        $badgecount = 0;

        $badgecourseids = [];
        foreach (array_slice($userbadges, 0, 6) as $b) {
            if (!empty($b->courseid) && empty($b->badgecontextid) && empty($b->contextid)) {
                $badgecourseids[] = (int) $b->courseid;
            }
        }
        if (!empty($badgecourseids)) {
            local_smartdashboard_preload_course_contexts($badgecourseids);
        }

        foreach ($userbadges as $badge) {
            if ($badgecount >= 6) {
                break;
            }

            $badgeid = $badge->badgeid ?? ($badge->id ?? 0);
            $contextid = $badge->badgecontextid ?? ($badge->contextid ?? 0);
            if (!$contextid) {
                if (isset($badge->type) && $badge->type == 1) {
                    $contextid = \context_system::instance()->id;
                } else if (!empty($badge->courseid)) {
                    $cctx = \context_course::instance($badge->courseid, IGNORE_MISSING);
                    if ($cctx) {
                        $contextid = $cctx->id;
                    }
                }
            }

            $name = $badge->name ?? '';
            $dateissued = $badge->dateissued ?? time();

            $imageurl = '';
            if ($contextid && $badgeid) {
                $imageurl = \moodle_url::make_pluginfile_url(
                    $contextid,
                    'badges',
                    'badgeimage',
                    $badgeid,
                    '/',
                    'f1',
                    false
                )->out(false);
            }

            $data->studentbadges[] = [
                'name' => \format_string($name),
                'imageurl' => $imageurl,
                'dateissued' => \userdate($dateissued, \get_string('strftimedateshort', 'langconfig')),
            ];
            $badgecount++;
        }
        $data->hasstudentbadges = !empty($data->studentbadges);
    }
}
