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
 * Renderable output class for the Smart Dashboard Pro showcase page.
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_smartdashboard\output;

use renderable;
use renderer_base;
use stdClass;
use templatable;

/**
 * Exports template context for the admin-only Smart Dashboard Pro showcase page.
 */
class pro_page implements renderable, templatable {
    /**
     * Product landing page URL with referral query parameter.
     */
    public const PRO_URL = 'https://smartlearn.education/plugins/smartdashboard?ref=plugin_promopage';

    /**
     * Export Pro showcase data for Mustache rendering.
     *
     * @param renderer_base $output Moodle renderer instance.
     * @return stdClass
     */
    public function export_for_template(renderer_base $output): stdClass {
        unset($output);

        $data = new stdClass();
        $data->prourl = self::PRO_URL;

        return $data;
    }
}
