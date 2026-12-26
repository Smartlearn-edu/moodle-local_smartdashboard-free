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
 * Event observers for Smart Dashboard MUC cache invalidation.
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_smartdashboard\local\observer;

/**
 * Invalidates Smart Dashboard MUC caches cleanly on Moodle core domain events.
 */
class cache_invalidator {
    /**
     * Safely instantiate a plugin cache area, returning null if unavailable during early upgrade.
     *
     * @param string $area Cache definition name.
     * @return \cache|null
     */
    private static function safe_make(string $area): ?\cache {
        try {
            return \cache::make('local_smartdashboard', $area);
        } catch (\Throwable $e) {
            debugging('local_smartdashboard: Cache area unavailable (' . $area . '): ' . $e->getMessage(), DEBUG_DEVELOPER);
            return null;
        }
    }

    /**
     * Invalidate user heatmap and active session summary when activity completion or grades change.
     *
     * @param \core\event\base $event
     */
    public static function on_user_completion_or_grade(\core\event\base $event): void {
        global $USER;

        $userid = (int) ($event->relateduserid ?: $event->userid);
        if ($userid > 0) {
            $cache = self::safe_make('user_heatmap');
            if ($cache) {
                $cache->delete('u_' . $userid);
            }
            if ($userid === (int) ($USER->id ?? 0)) {
                self::purge_user_session_summary();
            }
        }
    }

    /**
     * Invalidate heatmap, analytics, catalog, and active session summary when enrolments change.
     *
     * @param \core\event\base $event
     */
    public static function on_enrolment_changed(\core\event\base $event): void {
        global $USER;

        $userid = (int) ($event->relateduserid ?: $event->userid);
        if ($userid > 0) {
            $heatmap = self::safe_make('user_heatmap');
            if ($heatmap) {
                $heatmap->delete('u_' . $userid);
            }
        }

        foreach (['system_analytics', 'catalog_courses'] as $area) {
            $cache = self::safe_make($area);
            if ($cache) {
                $cache->purge();
            }
        }

        if ($userid > 0 && $userid === (int) ($USER->id ?? 0)) {
            self::purge_user_session_summary();
        }
    }

    /**
     * Invalidate system analytics and catalog caches on course changes.
     *
     * @param \core\event\base $event
     */
    public static function on_course_changed(\core\event\base $event): void {
        foreach (['system_analytics', 'catalog_courses'] as $area) {
            $cache = self::safe_make($area);
            if ($cache) {
                $cache->purge();
            }
        }
    }

    /**
     * Bump shared announcements revision so all user session announcement caches invalidate in O(1).
     *
     * @param \core\event\base $event
     */
    public static function on_forum_discussion_created(\core\event\base $event): void {
        $catalog = self::safe_make('catalog_courses');
        if ($catalog) {
            $catalog->set('announcements_rev', (string) time() . '_' . mt_rand(100, 999));
        }
        self::purge_user_session_summary();
    }

    /**
     * Purge current user's session summary cache (e.g. when dismissing announcements).
     */
    public static function purge_user_session_summary(): void {
        $cache = self::safe_make('student_summary');
        if ($cache) {
            $cache->purge();
        }
    }

    /**
     * Get the current shared announcements cache revision token.
     *
     * @return string
     */
    public static function get_announcements_revision(): string {
        $catalog = self::safe_make('catalog_courses');
        if (!$catalog) {
            return '0';
        }
        $rev = $catalog->get('announcements_rev');
        return ($rev !== false && $rev !== '') ? (string) $rev : '0';
    }
}
