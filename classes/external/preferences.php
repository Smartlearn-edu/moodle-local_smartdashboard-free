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
 * External functions for Smart Dashboard admin settings and student preferences (Free edition).
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_smartdashboard\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;

/**
 * External API for saving/reading dashboard configuration and user preferences.
 */
class preferences extends external_api {
    /**
     * Parameters for save_dashboard_settings.
     *
     * @return external_function_parameters
     */
    public static function save_dashboard_settings_parameters() {
        return new external_function_parameters([
            'show_header_metrics' => new external_value(\PARAM_BOOL, 'Show header summary metric cards', \VALUE_DEFAULT, true),
        ]);
    }

    /**
     * Save dashboard settings.
     *
     * @param bool $showheadermetrics Whether to show header summary metrics.
     * @return array
     */
    public static function save_dashboard_settings($showheadermetrics = true) {
        $params = self::validate_parameters(self::save_dashboard_settings_parameters(), [
            'show_header_metrics' => $showheadermetrics,
        ]);

        $context = \context_system::instance();
        self::validate_context($context);
        \require_capability('local/smartdashboard:view', $context);
        if (
            !\has_capability('local/smartdashboard:managesettings', $context)
            && !\has_capability('moodle/site:config', $context)
            && !\is_siteadmin()
        ) {
            throw new \moodle_exception('nopermissions', 'error', '', 'save dashboard settings');
        }

        \set_config('showheadermetrics', $params['show_header_metrics'] ? 1 : 0, 'local_smartdashboard');

        return [
            'success' => true,
            'show_header_metrics' => (bool) $params['show_header_metrics'],
        ];
    }

    /**
     * Returns description for save_dashboard_settings.
     *
     * @return external_single_structure
     */
    public static function save_dashboard_settings_returns() {
        return new external_single_structure([
            'success' => new external_value(\PARAM_BOOL, 'Whether save was successful'),
            'show_header_metrics' => new external_value(\PARAM_BOOL, 'Whether header metrics are shown', \VALUE_OPTIONAL),
        ]);
    }

    /**
     * Parameters for get_dashboard_settings.
     *
     * @return external_function_parameters
     */
    public static function get_dashboard_settings_parameters() {
        return new external_function_parameters([]);
    }

    /**
     * Get dashboard settings.
     *
     * @return array
     */
    public static function get_dashboard_settings() {
        self::validate_parameters(self::get_dashboard_settings_parameters(), []);
        $context = \context_system::instance();
        self::validate_context($context);
        \require_capability('local/smartdashboard:view', $context);
        if (
            !\has_capability('local/smartdashboard:managesettings', $context)
            && !\has_capability('moodle/site:config', $context)
            && !\has_capability('moodle/course:create', $context)
            && !\is_siteadmin()
        ) {
            throw new \moodle_exception('nopermissions', 'error', '', 'get dashboard settings');
        }

        $showmetricsconfig = \get_config('local_smartdashboard', 'showheadermetrics');
        $showheadermetrics = ($showmetricsconfig === false || $showmetricsconfig === '' || !empty($showmetricsconfig));

        return [
            'show_header_metrics' => $showheadermetrics,
        ];
    }

    /**
     * Returns description for get_dashboard_settings.
     *
     * @return external_single_structure
     */
    public static function get_dashboard_settings_returns() {
        return new external_single_structure([
            'show_header_metrics' => new external_value(\PARAM_BOOL, 'Whether header metrics are shown', \VALUE_OPTIONAL),
        ]);
    }

    /**
     * Parameters for saving student dashboard preferences.
     *
     * @return external_function_parameters
     */
    public static function save_student_preferences_parameters() {
        return new external_function_parameters([
            'course_due_limit' => new external_value(
                \PARAM_INT,
                'Maximum number of due dates to display per course card (1-50, or 0 for all)',
                \VALUE_DEFAULT,
                5
            ),
        ]);
    }

    /**
     * Save student dashboard preferences for the logged-in user.
     *
     * @param int $courseduelimit Maximum number of due dates per course card (0 = all, 1-50 = limit).
     * @return array
     */
    public static function save_student_preferences($courseduelimit = 5) {
        global $USER;

        $params = self::validate_parameters(self::save_student_preferences_parameters(), [
            'course_due_limit' => $courseduelimit,
        ]);

        $context = \context_system::instance();
        self::validate_context($context);
        \require_capability('local/smartdashboard:view', $context);

        $limit = (int) $params['course_due_limit'];
        if ($limit < 0) {
            $limit = 5;
        } else if ($limit > 50) {
            $limit = 50;
        }

        \set_user_preference('local_smartdashboard_course_due_limit', $limit, $USER->id);

        return [
            'success' => true,
            'course_due_limit' => $limit,
        ];
    }

    /**
     * Returns description for save_student_preferences.
     *
     * @return external_single_structure
     */
    public static function save_student_preferences_returns() {
        return new external_single_structure([
            'success' => new external_value(\PARAM_BOOL, 'Whether save was successful'),
            'course_due_limit' => new external_value(\PARAM_INT, 'The saved course due date limit'),
        ]);
    }

    /**
     * Parameters for save_theme_mode.
     *
     * @return external_function_parameters
     */
    public static function save_theme_mode_parameters() {
        return new external_function_parameters([
            'theme_mode' => new external_value(\PARAM_ALPHA, 'Theme mode: auto, light, or dark', \VALUE_DEFAULT, 'auto'),
        ]);
    }

    /**
     * Persist user's preferred dashboard theme mode ('auto', 'light', or 'dark').
     *
     * @param string $thememode Preferred mode ('auto', 'light', or 'dark').
     * @return array
     */
    public static function save_theme_mode($thememode = 'auto') {
        global $USER;

        $params = self::validate_parameters(self::save_theme_mode_parameters(), [
            'theme_mode' => $thememode,
        ]);

        $context = \context_system::instance();
        self::validate_context($context);
        \require_capability('local/smartdashboard:view', $context);

        $mode = strtolower(trim((string) $params['theme_mode']));
        if (!in_array($mode, ['auto', 'light', 'dark'], true)) {
            throw new \invalid_parameter_exception('Invalid theme mode');
        }

        \set_user_preference('local_smartdashboard_theme_mode', $mode, $USER->id);

        return [
            'success' => true,
            'theme_mode' => $mode,
        ];
    }

    /**
     * Returns description for save_theme_mode.
     *
     * @return external_single_structure
     */
    public static function save_theme_mode_returns() {
        return new external_single_structure([
            'success' => new external_value(\PARAM_BOOL, 'Whether save was successful'),
            'theme_mode' => new external_value(\PARAM_ALPHA, 'Saved theme mode'),
        ]);
    }
}
