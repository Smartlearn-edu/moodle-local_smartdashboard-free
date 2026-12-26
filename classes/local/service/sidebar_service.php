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
 * Sidebar visibility and theme mode service for Smart Dashboard (Free edition).
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_smartdashboard\local\service;

/**
 * Resolves sidebar section visibility flags and standalone theme mode.
 */
class sidebar_service {
    /** @var string[] Valid dashboard theme preference modes. */
    public const VALID_THEME_MODES = ['auto', 'light', 'dark'];

    /**
     * Populate sidebar visibility flags and theme mode metadata on $data.
     *
     * @param \stdClass $data Dashboard template context object.
     * @param string $activerole Active dashboard role ('student' or 'teacher').
     * @param bool $isprivileged Whether current user has Admin/Manager privileges.
     * @param int $targetuserid Target user ID for the dashboard view.
     * @return void
     */
    public function populate(
        \stdClass $data,
        string $activerole,
        bool $isprivileged,
        int $targetuserid
    ): void {
        global $CFG, $USER;

        require_once($CFG->dirroot . '/local/smartdashboard/lib.php');

        $data->showsidebar = true;
        $data->showgradedetails = false;

        if ($activerole === 'teacher' && $isprivileged) {
            $data->showoverview = true;
            $data->showprogress = true;
            $data->showgrading = true;
            $data->showanalytics = true;
            $data->showsettings = true;
        } else if ($activerole === 'teacher') {
            $iseditingteacher = false;
            if (!empty($data->courses)) {
                $cids = array_values(array_map(static function ($c) {
                    return (int) $c['id'];
                }, $data->courses));
                local_smartdashboard_preload_course_contexts($cids);
                foreach ($data->courses as $c) {
                    if (\has_capability('moodle/course:update', \context_course::instance($c['id']))) {
                        $iseditingteacher = true;
                        break;
                    }
                }
            }

            if ($iseditingteacher || empty($data->courses)) {
                $data->showoverview = true;
                $data->showprogress = true;
                $data->showgrading = true;
                $data->showanalytics = true;
                $data->showsettings = true;
            } else {
                $data->showoverview = true;
                $data->showprogress = true;
                $data->showgrading = true;
                $data->showanalytics = false;
                $data->showsettings = false;
            }
        } else {
            $data->showoverview = true;
            $data->showprogress = false;
            $data->showgrading = false;
            $data->showanalytics = false;
            $data->showsettings = true;
            $data->showgradedetails = !empty($data->isstudent);
        }

        $systemctx = \context_system::instance();
        $data->showadminsettings = ($isprivileged || \has_capability('moodle/site:config', $systemctx) || \is_siteadmin());
        $data->showstudentpreferences = true;
        if (!isset($data->courseduelimit)) {
            $viewerprefid = !empty($USER->id) ? (int) $USER->id : $targetuserid;
            $preflimit = (int) \get_user_preferences('local_smartdashboard_course_due_limit', 5, $viewerprefid);
            if ($preflimit < 0) {
                $preflimit = 5;
            } else if ($preflimit > 50) {
                $preflimit = 50;
            }
            $data->courseduelimit = ($preflimit > 0) ? $preflimit : 5;
            $data->isduelimitall = ($preflimit === 0);
        }
        $data->showsettings = ($data->showstudentpreferences || $data->showadminsettings);

        // Student sidebar widget sections (Upcoming Deadlines, Grades Summary, Study Activity).
        $data->showstudentwidgets = (!empty($data->isstudent) && !empty($data->hasanystudentcourses));

        // Resolve standalone Auto / Light / Dark dashboard theme mode.
        $thememeta = self::resolve_theme_mode(!empty($USER->id) ? (int) $USER->id : 0);
        $data->theme_mode = $thememeta['theme_mode'];
        $data->initial_theme_class = $thememeta['initial_theme_class'];
        $data->initial_bs_theme = $thememeta['initial_bs_theme'];
        $data->theme_mode_auto = $thememeta['theme_mode_auto'];
        $data->theme_mode_light = $thememeta['theme_mode_light'];
        $data->theme_mode_dark = $thememeta['theme_mode_dark'];
    }

    /**
     * Resolve standalone user theme preference ('auto', 'light', or 'dark') and initial classes.
     *
     * @param int $userid Target user ID (0 resolves current session user).
     * @return array{
     *     theme_mode: string,
     *     initial_theme_class: string,
     *     initial_bs_theme: string,
     *     theme_mode_auto: bool,
     *     theme_mode_light: bool,
     *     theme_mode_dark: bool
     * }
     */
    public static function resolve_theme_mode(int $userid = 0): array {
        $pref = \get_user_preferences('local_smartdashboard_theme_mode', 'auto', $userid > 0 ? $userid : null);
        $mode = strtolower(trim((string) ($pref === false ? 'auto' : $pref)));
        if (!in_array($mode, self::VALID_THEME_MODES, true)) {
            $mode = 'auto';
        }

        if ($mode === 'dark') {
            $isdark = true;
        } else if ($mode === 'light') {
            $isdark = false;
        } else {
            // Optional soft host hint when in 'auto' mode; JS refines via data-bs-theme / prefers-color-scheme.
            $hostpref = \get_user_preferences('theme_smartlearn_mode', '', $userid > 0 ? $userid : null);
            if (empty($hostpref) && isset($_COOKIE['theme_smartlearn_mode'])) {
                $hostpref = \clean_param($_COOKIE['theme_smartlearn_mode'], PARAM_ALPHA);
            }
            $isdark = (strtolower((string) $hostpref) === 'dark');
        }

        return [
            'theme_mode' => $mode,
            'initial_theme_class' => $isdark ? 'smartdashboard-dark' : 'smartdashboard-light',
            'initial_bs_theme' => $isdark ? 'dark' : 'light',
            'theme_mode_auto' => ($mode === 'auto'),
            'theme_mode_light' => ($mode === 'light'),
            'theme_mode_dark' => ($mode === 'dark'),
        ];
    }
}
