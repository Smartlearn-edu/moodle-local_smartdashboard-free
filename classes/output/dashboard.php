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
 * Dashboard output orchestrator class (Free edition).
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_smartdashboard\output;

use local_smartdashboard\local\service\activity_heatmap_service;
use local_smartdashboard\local\service\announcements_service;
use local_smartdashboard\local\service\sidebar_service;
use local_smartdashboard\local\service\site_catalog_service;
use local_smartdashboard\local\service\student_overview_service;
use local_smartdashboard\local\service\teacher_overview_service;
use moodle_url;
use renderable;
use renderer_base;
use stdClass;
use templatable;

/**
 * Lean renderable/templatable orchestrator composing domain services for Smart Dashboard.
 */
class dashboard implements renderable, templatable {
    /** @var array $coursesinput List of courses data. */
    protected $coursesinput;

    /** @var bool $isprivileged Whether user is Admin/Manager. */
    protected $isprivileged;

    /** @var array $categories List of all categories for filter. */
    protected $categories;

    /** @var int $selectedcategory Selected category ID. */
    protected $selectedcategory;

    /** @var bool $showclicked Whether the show button was clicked. */
    protected $showclicked;

    /** @var int $totalenrollments Total enrollments (sum of all students in courses). */
    protected $totalenrollments;

    /** @var int $uniquestudents Unique students count. */
    protected $uniquestudents;

    /** @var array $subcategories List of direct subcategories with stats. */
    protected $subcategories;

    /** @var int $targetuserid Target user ID for the dashboard view. */
    protected $targetuserid;

    /** @var string $activerole Active role ('student' or 'teacher'). */
    protected $activerole;

    /** @var array $availableroles List of available roles for switcher. */
    protected $availableroles;

    /**
     * Constructor.
     *
     * @param array $courses Raw course objects.
     * @param bool $isprivileged Whether user is Admin/Manager.
     * @param array $categories List of categories (for admins).
     * @param int $selectedcategory Selected category ID.
     * @param bool $showclicked Whether the show button was clicked.
     * @param int $totalenrollments Total enrolments count.
     * @param int $uniquestudents Unique students count.
     * @param array $subcategories Direct subcategories with stats.
     * @param int|null $targetuserid Target user ID (defaults to current user).
     * @param string $activerole Active dashboard role.
     * @param array $availableroles Available roles list.
     */
    public function __construct(
        $courses,
        $isprivileged = false,
        $categories = [],
        $selectedcategory = 0,
        $showclicked = false,
        $totalenrollments = 0,
        $uniquestudents = 0,
        $subcategories = [],
        $targetuserid = null,
        $activerole = 'student',
        $availableroles = []
    ) {
        global $USER;

        $this->coursesinput = $courses;
        $this->isprivileged = $isprivileged;
        $this->categories = $categories;
        $this->selectedcategory = $selectedcategory;
        $this->showclicked = $showclicked;
        $this->totalenrollments = $totalenrollments;
        $this->uniquestudents = $uniquestudents;
        $this->subcategories = $subcategories;
        $this->activerole = $activerole;
        $this->availableroles = $availableroles;
        $this->targetuserid = $targetuserid ? (int) $targetuserid : (int) $USER->id;
    }

    /**
     * Export dashboard template data by composing focused domain services.
     *
     * @param renderer_base $output
     * @return stdClass
     */
    public function export_for_template(renderer_base $output) {
        global $USER;

        $data = new stdClass();
        $data->courses = [];
        $data->isprivileged = $this->isprivileged;
        $data->categories = isset($this->categories) ? array_values($this->categories) : [];
        $data->selectedcategory = $this->selectedcategory;
        $data->showclicked = $this->showclicked;

        // Admin/category overview KPIs.
        $data->totalenrollments = $this->totalenrollments;
        $data->uniquestudents = $this->uniquestudents;
        $data->hasstats = ($this->totalenrollments > 0);
        $data->subcategories = array_values($this->subcategories);
        $data->hassubcategories = !empty($this->subcategories);

        $data->userfullname = \fullname($USER);
        $data->activerole = $this->activerole;
        $data->hasmultipleroles = count($this->availableroles) > 1;

        if ($data->hasmultipleroles) {
            $data->roleswitcher = [];
            foreach (['student', 'teacher'] as $r) {
                if (in_array($r, $this->availableroles, true)) {
                    $rolename = \get_string('role_' . $r, 'local_smartdashboard') ?: ucfirst($r);
                    $data->roleswitcher[] = [
                        'role' => $r,
                        'name' => $rolename,
                        'isactive' => ($r === $this->activerole),
                        'url' => (new moodle_url('/local/smartdashboard/index.php', ['role' => $r]))->out(false),
                    ];
                }
            }
        }

        $data->isstudent = ($this->activerole === 'student');
        $data->isparent = false;
        $data->isteacher = ($this->activerole === 'teacher');
        $data->dashboardurl = (new moodle_url('/local/smartdashboard/index.php'))->out(false);
        $data->showadmincategoryfilter = ($data->isteacher && (bool) $this->isprivileged);
        $data->showteachercoursegrid = $data->isteacher;

        // 1. Site & Course News Announcements (MUC-cached).
        $announcementsservice = new announcements_service();
        $announcementsservice->populate($data, $this->targetuserid, $this->coursesinput);

        // 2. Student Overview & Paginated 0-Course Site Catalog.
        if ($data->isstudent) {
            $studentservice = new student_overview_service();
            $studentservice->populate($data, $this->targetuserid, $output);

            if (empty($data->hasanystudentcourses)) {
                $catalogservice = new site_catalog_service();
                $catalogservice->populate_initial_catalog($data, $output);
            } else {
                $data->showsitecatalog = false;
            }
        } else {
            $data->showsitecatalog = false;
        }

        // 3. Activity Heatmap, Timezone-Safe Streak & Badges.
        $heatmapservice = new activity_heatmap_service();
        $heatmapservice->populate($data, $this->targetuserid, (int) ($this->totalenrollments ?? 0));

        // 4. Teacher & Admin Course Cards.
        if ($data->isteacher) {
            $teacherservice = new teacher_overview_service();
            $teacherservice->populate($data, $this->coursesinput);
        }

        // 5. Sidebar Visibility Flags & Theme Mode.
        $sidebarservice = new sidebar_service();
        $sidebarservice->populate(
            $data,
            (string) $this->activerole,
            (bool) $this->isprivileged,
            $this->targetuserid
        );

        // 6. Moodle Content Region Blocks.
        $data->blocks_main = $output->blocks_for_region('content');

        return $data;
    }
}
