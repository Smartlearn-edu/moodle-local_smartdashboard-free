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
 * Library functions for Smart Dashboard.
 *
 * @package     local_smartdashboard
 * @copyright   2025 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Adds the Smart Dashboard link to Moodle's navigation.
 *
 * Adds both a navigation drawer entry and injects JS to add
 * a link to the primary navigation bar in Moodle 4.x Boost themes.
 *
 * Only visible to users with the local/smartdashboard:view capability
 * (teachers, managers) or site admins.
 *
 * @param global_navigation $navigation The global navigation object.
 */
function local_smartdashboard_extend_navigation(global_navigation $navigation) {
    global $PAGE;

    if (!isloggedin() || isguestuser()) {
        return;
    }

    $url = new moodle_url('/local/smartdashboard/index.php');
    $dashboardurl = $url->out(false);

    // 1. Rewrite existing dashboard links if user should be redirected.
    if (local_smartdashboard_should_redirect()) {
        try {
            $PAGE->requires->js_call_amd('local_smartdashboard/redirect', 'init', [$dashboardurl]);
        } catch (Exception $e) {
            debugging(get_string('error_access_denied', 'local_smartdashboard') . ': ' . $e->getMessage());
        }
    }

    $context = context_system::instance();

    // Only show the dedicated Smart Dashboard menu link to admins, managers, and teachers.
    if (!is_siteadmin() && !has_capability('local/smartdashboard:view', $context)) {
        return;
    }

    // 1. Add to navigation drawer.
    $navigation->add(
        get_string('pluginname', 'local_smartdashboard'),
        $url,
        navigation_node::TYPE_CUSTOM,
        null,
        'local_smartdashboard',
        new pix_icon('i/report', '')
    );
}


/**
 * Checks if the current user qualifies for dashboard redirection and caches the result.
 *
 * @return bool
 */
function local_smartdashboard_should_redirect() {
    global $USER, $DB, $SESSION, $CFG;

    if (!isloggedin() || isguestuser()) {
        return false;
    }

    // Session caching removed to allow immediate testing of settings changes.

    $redirect = false;
    if (get_config('local_smartdashboard', 'enabledirect')) {
        if (is_siteadmin()) {
            if (get_config('local_smartdashboard', 'redirectadmins')) {
                $redirect = true;
            }
        } else {
            $roles = get_config('local_smartdashboard', 'redirectroles');
            if (!empty($roles)) {
                $roleids = explode(',', $roles);

                // FIX: Moodle's "Authenticated user" role is virtual and not physically in role_assignments table.
                if (!empty($CFG->defaultuserroleid) && in_array($CFG->defaultuserroleid, $roleids)) {
                    $redirect = true;
                } else {
                    [$insql, $params] = $DB->get_in_or_equal($roleids);
                    $params[] = $USER->id;

                    $sql = "SELECT id FROM {role_assignments} WHERE roleid $insql AND userid = ?";
                    if ($DB->record_exists_sql($sql, $params)) {
                        $redirect = true;
                    }
                }
            }
        }
    }

    return $redirect;
}

/**
 * Checks if the current user has access to view the grades/dashboard data of another user.
 *
 * Strictly enforces ownership, system admin/manager capability, linked parent/mentor
 * relationships, or shared course teaching permissions (never inherited system view cap).
 *
 * @param int $userid The user ID whose data is being accessed.
 * @param int|null $currentuserid The user ID attempting access (defaults to $USER->id).
 * @return bool True if access is allowed, false otherwise.
 */
function local_smartdashboard_can_access_user($userid, $currentuserid = null) {
    global $USER, $DB;

    $userid = (int) $userid;
    $currentuserid = empty($currentuserid) ? (int) $USER->id : (int) $currentuserid;

    if ($userid <= 0 || $currentuserid <= 0) {
        return false;
    }

    // Reject deleted or guest target users.
    $targetuser = $DB->get_record('user', ['id' => $userid, 'deleted' => 0], 'id');
    if (!$targetuser || isguestuser($userid)) {
        return false;
    }

    // 1. User can access their own data.
    if ($userid === $currentuserid) {
        return true;
    }

    // 2. Site admin or Manager with explicit global user-view or site-config capability.
    $sysctx = context_system::instance();
    if (
        is_siteadmin($currentuserid)
        || has_capability('local/smartdashboard:viewallusers', $sysctx, $currentuserid)
        || has_capability('moodle/site:config', $sysctx, $currentuserid)
    ) {
        return true;
    }

    // 3. Check if the current user is assigned in the target user's CONTEXT_USER
    // with view details capability.
    $usercontext = context_user::instance($userid, IGNORE_MISSING);
    if ($usercontext && has_capability('moodle/user:viewdetails', $usercontext, $currentuserid)) {
        return true;
    }

    // 4. Check if the current user teaches a course in which the target user is actively enrolled.
    $targetcourses = enrol_get_users_courses($userid, true, 'id');
    if (!empty($targetcourses)) {
        local_smartdashboard_preload_course_contexts(array_keys($targetcourses));
    }
    foreach ($targetcourses as $course) {
        $coursecontext = context_course::instance($course->id, IGNORE_MISSING);
        if ($coursecontext && has_capability('moodle/grade:viewall', $coursecontext, $currentuserid)) {
            return true;
        }
    }

    return false;
}

/**
 * Preload course contexts in chunks of 500 to eliminate N+1 context lookups.
 *
 * @param int[] $courseids List of course IDs.
 */
function local_smartdashboard_preload_course_contexts(array $courseids): void {
    global $DB;

    $courseids = array_values(array_unique(array_filter(array_map('intval', $courseids))));
    if (empty($courseids)) {
        return;
    }

    $ctxfields = \context_helper::get_preload_record_columns_sql('ctx');
    foreach (array_chunk($courseids, 500) as $chunk) {
        [$cinsql, $cinparams] = $DB->get_in_or_equal($chunk, SQL_PARAMS_NAMED, 'ctx');
        $sql = "SELECT {$ctxfields}
                  FROM {context} ctx
                 WHERE ctx.contextlevel = :ctxlevel
                   AND ctx.instanceid {$cinsql}";
        $cinparams['ctxlevel'] = CONTEXT_COURSE;
        $records = $DB->get_records_sql($sql, $cinparams);
        foreach ($records as $record) {
            \context_helper::preload_from_record($record);
        }
    }
}
