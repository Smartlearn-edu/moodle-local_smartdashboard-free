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
 * Events definitions for Smart Dashboard.
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$observers = [
    [
        'eventname' => '\core\event\course_module_completion_updated',
        'callback' => '\local_smartdashboard\local\observer\cache_invalidator::on_user_completion_or_grade',
    ],
    [
        'eventname' => '\core\event\user_graded',
        'callback' => '\local_smartdashboard\local\observer\cache_invalidator::on_user_completion_or_grade',
    ],
    [
        'eventname' => '\core\event\user_enrolment_created',
        'callback' => '\local_smartdashboard\local\observer\cache_invalidator::on_enrolment_changed',
    ],
    [
        'eventname' => '\core\event\user_enrolment_deleted',
        'callback' => '\local_smartdashboard\local\observer\cache_invalidator::on_enrolment_changed',
    ],
    [
        'eventname' => '\core\event\course_created',
        'callback' => '\local_smartdashboard\local\observer\cache_invalidator::on_course_changed',
    ],
    [
        'eventname' => '\core\event\course_updated',
        'callback' => '\local_smartdashboard\local\observer\cache_invalidator::on_course_changed',
    ],
    [
        'eventname' => '\mod_forum\event\discussion_created',
        'callback' => '\local_smartdashboard\local\observer\cache_invalidator::on_forum_discussion_created',
    ],
];
