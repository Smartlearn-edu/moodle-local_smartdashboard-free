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
 * Settings for Smart Dashboard (Free edition).
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $ADMIN->add('localplugins', new admin_category(
        'local_smartdashboard_category',
        get_string('pluginname', 'local_smartdashboard')
    ));

    $settings = new admin_settingpage(
        'local_smartdashboard',
        get_string('settings_general', 'local_smartdashboard')
    );
    $ADMIN->add('local_smartdashboard_category', $settings);

    // Dashboard replacement redirect settings.
    $settings->add(new admin_setting_heading(
        'local_smartdashboard/redirect_heading',
        get_string('redirect_heading', 'local_smartdashboard'),
        get_string('redirect_desc', 'local_smartdashboard')
    ));

    $settings->add(new admin_setting_configcheckbox(
        'local_smartdashboard/enabledirect',
        get_string('enabledirect', 'local_smartdashboard'),
        get_string('enabledirect_desc', 'local_smartdashboard'),
        0
    ));

    $roleoptions = [];
    $allroles = role_get_names();
    if ($allroles) {
        foreach ($allroles as $role) {
            $roleoptions[$role->id] = $role->localname;
        }
    }

    $settings->add(new admin_setting_configmultiselect(
        'local_smartdashboard/redirectroles',
        get_string('redirectroles', 'local_smartdashboard'),
        get_string('redirectroles_desc', 'local_smartdashboard'),
        [],
        $roleoptions
    ));

    $settings->add(new admin_setting_configcheckbox(
        'local_smartdashboard/redirectadmins',
        get_string('redirectadmins', 'local_smartdashboard'),
        get_string('redirectadmins_desc', 'local_smartdashboard'),
        0
    ));

    // Appearance settings.
    $settings->add(new admin_setting_heading(
        'local_smartdashboard/appearance_heading',
        get_string('appearance_heading', 'local_smartdashboard'),
        get_string('appearance_desc', 'local_smartdashboard')
    ));

    $settings->add(new admin_setting_configcheckbox(
        'local_smartdashboard/showheadermetrics',
        get_string('showheadermetrics', 'local_smartdashboard'),
        get_string('showheadermetrics_desc', 'local_smartdashboard'),
        1
    ));

    $settings->add(new admin_setting_configcheckbox(
        'local_smartdashboard/compact_page_header',
        get_string('compact_page_header', 'local_smartdashboard'),
        get_string('compact_page_header_desc', 'local_smartdashboard'),
        0
    ));

    // Course catalog & expiry settings.
    $settings->add(new admin_setting_heading(
        'local_smartdashboard/catalog_heading',
        get_string('catalog_heading', 'local_smartdashboard'),
        get_string('catalog_heading_desc', 'local_smartdashboard')
    ));

    $settings->add(new admin_setting_configcheckbox(
        'local_smartdashboard/showsitecatalog',
        get_string('showsitecatalog', 'local_smartdashboard'),
        get_string('showsitecatalog_desc', 'local_smartdashboard'),
        1
    ));

    $settings->add(new admin_setting_configcheckbox(
        'local_smartdashboard/showcourseexpiry',
        get_string('showcourseexpiry', 'local_smartdashboard'),
        get_string('showcourseexpiry_desc', 'local_smartdashboard'),
        1
    ));

    // Student shortcut icons.
    $settings->add(new admin_setting_heading(
        'local_smartdashboard/student_icons_heading',
        get_string('student_icons_heading', 'local_smartdashboard'),
        get_string('student_icons_desc', 'local_smartdashboard')
    ));

    for ($i = 1; $i <= 10; $i++) {
        $settings->add(new admin_setting_heading(
            'local_smartdashboard/icon_heading_' . $i,
            get_string('icon_heading', 'local_smartdashboard', $i),
            ''
        ));

        $settings->add(new admin_setting_configtext(
            'local_smartdashboard/icon_name_' . $i,
            get_string('icon_name', 'local_smartdashboard'),
            '',
            '',
            PARAM_TEXT
        ));

        $settings->add(new admin_setting_configtext(
            'local_smartdashboard/icon_class_' . $i,
            get_string('icon_class', 'local_smartdashboard'),
            get_string('icon_class_desc', 'local_smartdashboard'),
            'fa-star',
            PARAM_TEXT
        ));

        $settings->add(new admin_setting_configtext(
            'local_smartdashboard/icon_url_' . $i,
            get_string('icon_url', 'local_smartdashboard'),
            '',
            '#',
            PARAM_URL
        ));
    }

    // Pro showcase page (last item in plugin admin category).
    $ADMIN->add('local_smartdashboard_category', new admin_externalpage(
        'local_smartdashboard_pro',
        '⭐ ' . get_string('pro_menu_item', 'local_smartdashboard'),
        new moodle_url('/local/smartdashboard/pro.php'),
        'moodle/site:config'
    ));
}
