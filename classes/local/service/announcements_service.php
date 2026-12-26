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
 * Announcements aggregation and caching service for Smart Dashboard.
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_smartdashboard\local\service;

/**
 * Fetches site and course news announcements using MUC session cache and dismissal preferences.
 */
class announcements_service {
    /**
     * Populate announcements context properties on $data.
     *
     * @param \stdClass $data Dashboard template context object.
     * @param int $targetuserid Target user ID whose enrolled courses determine visible news.
     * @param array $coursesinput Preloaded teaching/visible courses for the current user.
     * @return void
     */
    public function populate(\stdClass $data, int $targetuserid, array $coursesinput): void {
        global $DB;

        $activeannouncements = [];
        $data->hasannouncements = false;

        $courseids = [SITEID];
        $usercourses = \enrol_get_users_courses($targetuserid, true);
        if ($usercourses) {
            foreach ($usercourses as $c) {
                $courseids[] = $c->id;
            }
        }
        if (!empty($coursesinput)) {
            foreach ($coursesinput as $c) {
                $courseids[] = $c->id;
            }
        }
        $courseids = array_values(array_unique(array_map('intval', $courseids)));
        sort($courseids, SORT_NUMERIC);

        if (!empty($courseids)) {
            try {
                $dismissedpref = \get_user_preferences('local_smartdashboard_dismissed_announcements', '');
                $dismissedids = $dismissedpref ? explode(',', $dismissedpref) : [];
                $data->dismissed_pref = $dismissedpref;

                $rev = \local_smartdashboard\local\observer\cache_invalidator::get_announcements_revision();
                $annkey = 'ann_' . $targetuserid . '_' . md5(implode('_', $courseids)) . '_' . $rev;
                $anncache = null;
                $rawannouncements = false;
                try {
                    $anncache = \cache::make('local_smartdashboard', 'student_summary');
                    $rawannouncements = $anncache->get($annkey);
                } catch (\Throwable $ce) {
                    unset($ce);
                    $anncache = null;
                    $rawannouncements = false;
                }

                if (!is_array($rawannouncements)) {
                    [$insql, $params] = $DB->get_in_or_equal($courseids);

                    // Get past 30 days to exclude outdated discussions.
                    $recent = time() - (30 * DAYSECS);
                    $params[] = $recent;

                    $sql = "SELECT d.id, d.name AS discussion_name, d.course, p.created, p.message,
                                   c.fullname AS coursename, f.id AS forumid
                              FROM {forum_discussions} d
                              JOIN {forum} f ON f.id = d.forum
                              JOIN {forum_posts} p ON p.discussion = d.id
                              JOIN {course} c ON c.id = d.course
                             WHERE f.type = 'news'
                               AND d.course {$insql}
                               AND p.parent = 0
                               AND p.created > ?
                          ORDER BY p.created DESC";

                    $records = $DB->get_records_sql($sql, $params);
                    $rawannouncements = [];
                    foreach ($records as $ann) {
                        $rawannouncements[] = [
                            'id' => (int) $ann->id,
                            'discussion_name' => (string) $ann->discussion_name,
                            'course' => (int) $ann->course,
                            'created' => (int) $ann->created,
                            'message' => (string) $ann->message,
                            'coursename' => (string) $ann->coursename,
                            'forumid' => (int) $ann->forumid,
                        ];
                    }

                    if ($anncache) {
                        try {
                            $anncache->set($annkey, $rawannouncements);
                        } catch (\Throwable $ce) {
                            unset($ce);
                        }
                    }
                }

                $dateformat = \get_string('strftimedate', 'langconfig');
                foreach ($rawannouncements as $rawann) {
                    if (!in_array((string) $rawann['id'], $dismissedids, false)) {
                        $annobj = (object) $rawann;
                        $annobj->formatteddate = \userdate($annobj->created, $dateformat);
                        $annobj->message = \format_text($annobj->message, FORMAT_HTML);
                        $activeannouncements[] = $annobj;
                    }
                }
            } catch (\Throwable $e) {
                \debugging('Error fetching announcements: ' . $e->getMessage());
            }
        }

        $data->announcements = array_values($activeannouncements);
        $data->hasannouncements = !empty($activeannouncements);
    }
}
