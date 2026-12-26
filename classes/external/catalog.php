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
 * External API for paginated, MUC-cached site catalog search.
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_smartdashboard\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_multiple_structure;
use core_external\external_single_structure;
use core_external\external_value;
use local_smartdashboard\local\service\site_catalog_service;

/**
 * External endpoint for searching and paginating visible site courses on the 0-course catalog.
 */
class catalog extends external_api {
    /**
     * Parameters for search_catalog.
     *
     * @return external_function_parameters
     */
    public static function search_catalog_parameters() {
        return new external_function_parameters([
            'page' => new external_value(\PARAM_INT, '0-indexed page number', \VALUE_DEFAULT, 0),
            'perpage' => new external_value(\PARAM_INT, 'Courses per page (1-48)', \VALUE_DEFAULT, site_catalog_service::DEFAULT_PERPAGE),
            'categoryid' => new external_value(\PARAM_INT, 'Optional category ID filter (0 = all)', \VALUE_DEFAULT, 0),
            'teacherid' => new external_value(\PARAM_INT, 'Optional teacher user ID filter (0 = all)', \VALUE_DEFAULT, 0),
            'programid' => new external_value(\PARAM_INT, 'Optional program ID filter (0 = all)', \VALUE_DEFAULT, 0),
            'query' => new external_value(\PARAM_TEXT, 'Optional search query string', \VALUE_DEFAULT, ''),
        ]);
    }

    /**
     * Search and paginate visible site catalog courses.
     *
     * @param int $page 0-indexed page number.
     * @param int $perpage Courses per page.
     * @param int $categoryid Category ID filter.
     * @param int $teacherid Teacher user ID filter.
     * @param int $programid Program ID filter.
     * @param string $query Free-text search query.
     * @return array
     */
    public static function search_catalog(
        $page = 0,
        $perpage = site_catalog_service::DEFAULT_PERPAGE,
        $categoryid = 0,
        $teacherid = 0,
        $programid = 0,
        $query = ''
    ) {
        $params = self::validate_parameters(self::search_catalog_parameters(), [
            'page' => $page,
            'perpage' => $perpage,
            'categoryid' => $categoryid,
            'teacherid' => $teacherid,
            'programid' => $programid,
            'query' => $query,
        ]);

        $context = \context_system::instance();
        self::validate_context($context);
        \require_capability('local/smartdashboard:view', $context);

        $page = max(0, (int) $params['page']);
        $perpage = max(1, min(site_catalog_service::MAX_PERPAGE, (int) $params['perpage']));

        $service = new site_catalog_service();
        if (!$service->is_catalog_enabled()) {
            return [
                'courses' => [],
                'totalcount' => 0,
                'page' => $page,
                'perpage' => $perpage,
                'totalpages' => 0,
                'hasmore' => false,
            ];
        }

        return $service->search_catalog(
            $page,
            $perpage,
            max(0, (int) $params['categoryid']),
            max(0, (int) $params['teacherid']),
            max(0, (int) $params['programid']),
            (string) $params['query']
        );
    }

    /**
     * Returns description for search_catalog.
     *
     * @return external_single_structure
     */
    public static function search_catalog_returns() {
        return new external_single_structure([
            'courses' => new external_multiple_structure(
                new external_single_structure([
                    'id' => new external_value(\PARAM_INT, 'Course ID'),
                    'name' => new external_value(\PARAM_TEXT, 'Formatted course name'),
                    'description' => new external_value(\PARAM_RAW, 'Formatted course summary HTML'),
                    'imageurl' => new external_value(\PARAM_RAW, 'Course overview or fallback image URL'),
                    'teacherids' => new external_value(\PARAM_TEXT, 'Comma-separated teacher IDs'),
                    'programids' => new external_value(\PARAM_TEXT, 'Comma-separated program IDs'),
                    'isfallback' => new external_value(\PARAM_BOOL, 'Whether course image is the fallback icon'),
                    'enrolledcount' => new external_value(\PARAM_INT, 'Active enrolled users count'),
                    'lastupdated' => new external_value(\PARAM_TEXT, 'Formatted last updated date'),
                    'activitycount' => new external_value(\PARAM_INT, 'Visible course modules count'),
                    'categoryid' => new external_value(\PARAM_INT, 'Course category ID'),
                    'categorypath' => new external_value(\PARAM_TEXT, 'Category ancestry path'),
                    'categoryname' => new external_value(\PARAM_TEXT, 'Formatted category name'),
                    'hasskills' => new external_value(\PARAM_BOOL, 'Whether course has learning skills/objectives'),
                    'skillitems' => new external_multiple_structure(
                        new external_single_structure([
                            'text' => new external_value(\PARAM_TEXT, 'Skill or learning outcome text'),
                        ])
                    ),
                    'popupcontent' => new external_value(\PARAM_RAW, 'Fallback popup HTML when hasskills is false'),
                    'teachers' => new external_multiple_structure(
                        new external_single_structure([
                            'id' => new external_value(\PARAM_INT, 'Teacher user ID'),
                            'name' => new external_value(\PARAM_TEXT, 'Teacher full name'),
                            'imageurl' => new external_value(\PARAM_RAW, 'Teacher profile picture URL'),
                        ])
                    ),
                ])
            ),
            'totalcount' => new external_value(\PARAM_INT, 'Total matching visible courses'),
            'page' => new external_value(\PARAM_INT, 'Current 0-indexed page'),
            'perpage' => new external_value(\PARAM_INT, 'Courses per page'),
            'totalpages' => new external_value(\PARAM_INT, 'Total pages'),
            'hasmore' => new external_value(\PARAM_BOOL, 'Whether another page follows'),
        ]);
    }
}
