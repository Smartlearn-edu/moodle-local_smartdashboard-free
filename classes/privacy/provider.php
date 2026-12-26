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

namespace local_smartdashboard\privacy;

use core_privacy\local\metadata\collection;

/**
 * Privacy API implementation for Smart Dashboard (Free edition).
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\user_preference_provider {
    /**
     * Returns metadata about this plugin.
     *
     * @param collection $collection The initialised collection to add items to.
     * @return collection A listing of user data stored through this system.
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_user_preference(
            'local_smartdashboard_dismissed_announcements',
            'privacy:metadata:preference:dismissed_announcements'
        );

        $collection->add_user_preference(
            'local_smartdashboard_course_due_limit',
            'privacy:metadata:preference:course_due_limit'
        );

        $collection->add_user_preference(
            'local_smartdashboard_last_streak_date',
            'privacy:metadata:preference:last_streak_date'
        );

        $collection->add_user_preference(
            'local_smartdashboard_streak_count',
            'privacy:metadata:preference:streak_count'
        );

        $collection->add_user_preference(
            'local_smartdashboard_theme_mode',
            'privacy:metadata:preference:theme_mode'
        );

        return $collection;
    }

    /**
     * Export all user preferences for the plugin.
     *
     * @param int $userid The userid of the user whose data is to be exported.
     */
    public static function export_user_preferences(int $userid) {
        $preferences = [
            'local_smartdashboard_dismissed_announcements' => 'privacy:metadata:preference:dismissed_announcements',
            'local_smartdashboard_course_due_limit' => 'privacy:metadata:preference:course_due_limit',
            'local_smartdashboard_last_streak_date' => 'privacy:metadata:preference:last_streak_date',
            'local_smartdashboard_streak_count' => 'privacy:metadata:preference:streak_count',
            'local_smartdashboard_theme_mode' => 'privacy:metadata:preference:theme_mode',
        ];

        $syscontext = \context_system::instance();
        foreach ($preferences as $name => $langkey) {
            $value = get_user_preferences($name, null, $userid);
            if ($value !== null) {
                \core_privacy\local\request\writer::with_context($syscontext)
                    ->export_user_preference(
                        'local_smartdashboard',
                        $name,
                        $value,
                        get_string($langkey, 'local_smartdashboard')
                    );
            }
        }
    }
}
