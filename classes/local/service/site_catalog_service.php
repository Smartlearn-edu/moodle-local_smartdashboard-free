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
 * MUC-cached, server-paginated site course catalog service for Smart Dashboard.
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_smartdashboard\local\service;

/**
 * Provides paginated, searchable, MUC-cached visible course catalog metadata and cards.
 */
class site_catalog_service {
    /** @var int Default courses per catalog page. */
    public const DEFAULT_PERPAGE = 12;

    /** @var int Hard maximum courses per catalog page. */
    public const MAX_PERPAGE = 48;

    /**
     * Check whether the 0-course site catalog feature is enabled in plugin settings.
     *
     * @return bool
     */
    public function is_catalog_enabled(): bool {
        $showcatalogsetting = \get_config('local_smartdashboard', 'showsitecatalog');
        return ($showcatalogsetting === false || $showcatalogsetting === null || $showcatalogsetting == 1);
    }

    /**
     * Retrieve cached category hierarchy, site teacher dropdown options, and program options.
     *
     * @return array Pure scalar/array structure suitable for MUC simpledata caching.
     */
    public function get_filter_metadata(): array {
        global $DB;

        $lang = \current_language();
        $cachekey = 'cat_filters_' . md5((string) $lang);
        $cache = null;
        try {
            $cache = \cache::make('local_smartdashboard', 'catalog_courses');
            $cached = $cache->get($cachekey);
            if (is_array($cached) && isset($cached['categories'], $cached['siteteachers'], $cached['siteprograms'])) {
                return $cached;
            }
        } catch (\Throwable $ce) {
            unset($ce);
            $cache = null;
        }

        $syscontext = \context_system::instance();
        $allcategories = $DB->get_records('course_categories', ['visible' => 1], 'sortorder ASC', 'id, name, parent');

        $catpaths = [];
        foreach ($allcategories as $cat) {
            $path = '/' . $cat->id . '/';
            $current = $cat;
            while ((int) $current->parent !== 0 && isset($allcategories[$current->parent])) {
                $current = $allcategories[$current->parent];
                $path = '/' . $current->id . $path;
            }
            $catpaths[(int) $cat->id] = $path;
        }

        $topcategories = [];
        $categories = [];
        $catnames = [];
        foreach ($allcategories as $cat) {
            $cid = (int) $cat->id;
            $formattedname = \format_string($cat->name, true, ['context' => $syscontext]);
            $catnames[$cid] = $formattedname;
            if ((int) $cat->parent === 0) {
                $topcategories[] = ['id' => $cid, 'name' => $formattedname];
            }
            $categories[] = [
                'id' => $cid,
                'name' => $formattedname,
                'parent' => (int) $cat->parent,
            ];
        }

        // Single query for all teachers assigned on visible non-site courses.
        $teacherssql = "SELECT DISTINCT u.id, u.firstname, u.lastname, u.firstnamephonetic,
                                        u.lastnamephonetic, u.middlename, u.alternatename
                          FROM {user} u
                          JOIN {role_assignments} ra ON ra.userid = u.id
                          JOIN {role} r ON r.id = ra.roleid
                          JOIN {context} ctx ON ctx.id = ra.contextid
                          JOIN {course} c ON c.id = ctx.instanceid
                         WHERE ctx.contextlevel = :ctxlevel
                           AND r.archetype IN ('editingteacher', 'teacher')
                           AND c.id <> :siteid
                           AND c.visible = 1
                           AND u.deleted = 0
                           AND u.suspended = 0";
        $teacherrecs = $DB->get_records_sql($teacherssql, [
            'ctxlevel' => CONTEXT_COURSE,
            'siteid' => SITEID,
        ]);
        $siteteachers = [];
        foreach ($teacherrecs as $tr) {
            $siteteachers[] = [
                'id' => (int) $tr->id,
                'name' => \fullname($tr),
            ];
        }
        usort($siteteachers, static function ($a, $b) {
            return strcmp($a['name'], $b['name']);
        });

        // Single query for programs linked to visible courses (if tool_muprog is installed).
        $siteprograms = [];
        $dbman = $DB->get_manager();
        if ($dbman->table_exists('tool_muprog_program') && $dbman->table_exists('tool_muprog_item')) {
            try {
                $progsql = "SELECT DISTINCT p.id, p.fullname
                              FROM {tool_muprog_program} p
                              JOIN {tool_muprog_item} pi ON pi.programid = p.id
                              JOIN {course} c ON c.id = pi.courseid
                             WHERE pi.type = 'course'
                               AND p.archived = 0
                               AND c.id <> :siteid
                               AND c.visible = 1";
                $progrecs = $DB->get_records_sql($progsql, ['siteid' => SITEID]);
                foreach ($progrecs as $pr) {
                    $siteprograms[] = [
                        'id' => (int) $pr->id,
                        'name' => \format_string($pr->fullname, true, ['context' => $syscontext]),
                    ];
                }
                usort($siteprograms, static function ($a, $b) {
                    return strcmp($a['name'], $b['name']);
                });
            } catch (\Throwable $e) {
                unset($e);
                $siteprograms = [];
            }
        }

        $meta = [
            'topcategories' => $topcategories,
            'categories' => $categories,
            'catpaths' => $catpaths,
            'catnames' => $catnames,
            'siteteachers' => $siteteachers,
            'siteprograms' => $siteprograms,
            'hasprograms' => !empty($siteprograms),
        ];

        if ($cache) {
            try {
                $cache->set($cachekey, $meta);
            } catch (\Throwable $ce) {
                unset($ce);
            }
        }

        return $meta;
    }

    /**
     * Search and paginate visible site courses using MUC caching and bulk hydration (Zero N+1).
     *
     * @param int $page 0-indexed page number.
     * @param int $perpage Courses per page (1..MAX_PERPAGE).
     * @param int $categoryid Category ID filter (0 = all).
     * @param int $teacherid Teacher user ID filter (0 = all).
     * @param int $programid Program ID filter (0 = all).
     * @param string $query Free-text search query.
     * @param \renderer_base|null $output Renderer instance for fallback image URL.
     * @return array Paginated course cards and pagination metadata.
     */
    public function search_catalog(
        int $page = 0,
        int $perpage = self::DEFAULT_PERPAGE,
        int $categoryid = 0,
        int $teacherid = 0,
        int $programid = 0,
        string $query = '',
        ?\renderer_base $output = null
    ): array {
        global $CFG, $DB, $OUTPUT, $PAGE;

        require_once($CFG->dirroot . '/local/smartdashboard/lib.php');

        $page = max(0, $page);
        $perpage = max(1, min(self::MAX_PERPAGE, $perpage));
        $categoryid = max(0, $categoryid);
        $teacherid = max(0, $teacherid);
        $programid = max(0, $programid);
        $query = trim($query);
        $lang = (string) \current_language();

        $cachekey = 'cat_p_' . md5(json_encode([
            $page,
            $perpage,
            $categoryid,
            $teacherid,
            $programid,
            \core_text::strtolower($query),
            $lang,
        ]));
        $cache = null;
        try {
            $cache = \cache::make('local_smartdashboard', 'catalog_courses');
            $cached = $cache->get($cachekey);
            if (is_array($cached) && isset($cached['courses'], $cached['totalcount'])) {
                return $cached;
            }
        } catch (\Throwable $ce) {
            unset($ce);
            $cache = null;
        }

        $emptyresult = [
            'courses' => [],
            'totalcount' => 0,
            'page' => $page,
            'perpage' => $perpage,
            'totalpages' => 0,
            'hasmore' => false,
        ];

        $meta = $this->get_filter_metadata();
        $dbman = $DB->get_manager();

        $wheres = ['c.id <> :siteid', 'c.visible = 1'];
        $params = ['siteid' => SITEID];

        if ($categoryid > 0) {
            $matchingcatids = [];
            $needle = '/' . $categoryid . '/';
            foreach ($meta['catpaths'] as $cid => $path) {
                if (strpos($path, $needle) !== false) {
                    $matchingcatids[] = (int) $cid;
                }
            }
            if (empty($matchingcatids)) {
                if ($cache) {
                    try {
                        $cache->set($cachekey, $emptyresult);
                    } catch (\Throwable $ce) {
                        unset($ce);
                    }
                }
                return $emptyresult;
            }
            [$catinsql, $catinparams] = $DB->get_in_or_equal($matchingcatids, SQL_PARAMS_NAMED, 'catf');
            $wheres[] = "c.category {$catinsql}";
            $params = array_merge($params, $catinparams);
        }

        if ($query !== '') {
            $like = '%' . $DB->sql_like_escape($query) . '%';
            $wheres[] = '(' . $DB->sql_like('c.fullname', ':qname', false, false)
                . ' OR ' . $DB->sql_like('c.shortname', ':qshort', false, false)
                . ' OR ' . $DB->sql_like('c.summary', ':qsum', false, false) . ')';
            $params['qname'] = $like;
            $params['qshort'] = $like;
            $params['qsum'] = $like;
        }

        if ($teacherid > 0) {
            $wheres[] = "EXISTS (
                SELECT 1
                  FROM {context} tctx
                  JOIN {role_assignments} tra ON tra.contextid = tctx.id
                  JOIN {role} tr ON tr.id = tra.roleid
                 WHERE tctx.contextlevel = :tctxlevel
                   AND tctx.instanceid = c.id
                   AND tra.userid = :teacherid
                   AND tr.archetype IN ('editingteacher', 'teacher')
            )";
            $params['tctxlevel'] = CONTEXT_COURSE;
            $params['teacherid'] = $teacherid;
        }

        $hasmuprog = $dbman->table_exists('tool_muprog_program') && $dbman->table_exists('tool_muprog_item');
        if ($programid > 0) {
            if (!$hasmuprog) {
                if ($cache) {
                    try {
                        $cache->set($cachekey, $emptyresult);
                    } catch (\Throwable $ce) {
                        unset($ce);
                    }
                }
                return $emptyresult;
            }
            $wheres[] = "EXISTS (
                SELECT 1
                  FROM {tool_muprog_item} pi
                  JOIN {tool_muprog_program} pp ON pp.id = pi.programid
                 WHERE pi.courseid = c.id
                   AND pi.programid = :programid
                   AND pi.type = 'course'
                   AND pp.archived = 0
            )";
            $params['programid'] = $programid;
        }

        $whereclause = implode(' AND ', $wheres);
        $totalcount = (int) $DB->count_records_sql("SELECT COUNT(c.id) FROM {course} c WHERE {$whereclause}", $params);
        $totalpages = ($totalcount > 0) ? (int) ceil($totalcount / $perpage) : 0;

        if ($totalcount === 0) {
            if ($cache) {
                try {
                    $cache->set($cachekey, $emptyresult);
                } catch (\Throwable $ce) {
                    unset($ce);
                }
            }
            return $emptyresult;
        }

        $offset = $page * $perpage;
        $courses = $DB->get_records_sql(
            "SELECT c.*
               FROM {course} c
              WHERE {$whereclause}
           ORDER BY c.timemodified DESC, c.id DESC",
            $params,
            $offset,
            $perpage
        );

        if (empty($courses)) {
            $result = [
                'courses' => [],
                'totalcount' => $totalcount,
                'page' => $page,
                'perpage' => $perpage,
                'totalpages' => $totalpages,
                'hasmore' => false,
            ];
            if ($cache) {
                try {
                    $cache->set($cachekey, $result);
                } catch (\Throwable $ce) {
                    unset($ce);
                }
            }
            return $result;
        }

        $pagecourseids = array_values(array_map('intval', array_keys($courses)));
        \local_smartdashboard_preload_course_contexts($pagecourseids);

        $coursecontexts = [];
        $pagecontextids = [];
        foreach ($pagecourseids as $cid) {
            $cctx = \context_course::instance($cid, IGNORE_MISSING);
            if ($cctx) {
                $coursecontexts[$cid] = $cctx;
                $pagecontextids[] = (int) $cctx->id;
            }
        }

        // 1. Bulk-fetch course overview image URLs across returned page courses.
        $imagebyctx = [];
        if (!empty($pagecontextids)) {
            [$fctxsql, $fctxparams] = $DB->get_in_or_equal($pagecontextids, SQL_PARAMS_NAMED, 'catimg');
            $files = $DB->get_records_sql(
                "SELECT id, contextid, component, filearea, itemid, filepath, filename, mimetype
                   FROM {files}
                  WHERE component = 'course'
                    AND filearea = 'overviewfiles'
                    AND filename <> '.'
                    AND contextid {$fctxsql}
                  ORDER BY contextid ASC, sortorder ASC, itemid ASC, filepath ASC, filename ASC",
                $fctxparams
            );
            foreach ($files as $f) {
                $ctxid = (int) $f->contextid;
                if (!isset($imagebyctx[$ctxid]) && strpos((string) $f->mimetype, 'image/') === 0) {
                    $imagebyctx[$ctxid] = \moodle_url::make_pluginfile_url(
                        $f->contextid,
                        $f->component,
                        $f->filearea,
                        null,
                        $f->filepath,
                        $f->filename
                    )->out(false);
                }
            }
        }

        // 2. Bulk-fetch enrolled counts for returned page courses.
        [$ecsql, $ecparams] = $DB->get_in_or_equal($pagecourseids, SQL_PARAMS_NAMED, 'catenr');
        $enrolledcountsbycourse = [];
        $ecrows = $DB->get_records_sql_menu(
            "SELECT e.courseid, COUNT(DISTINCT ue.userid) AS cnt
               FROM {enrol} e
               JOIN {user_enrolments} ue ON ue.enrolid = e.id AND ue.status = 0
               JOIN {user} u ON u.id = ue.userid AND u.deleted = 0
              WHERE e.status = 0
                AND e.courseid {$ecsql}
              GROUP BY e.courseid",
            $ecparams
        );
        foreach ($ecrows as $cid => $cnt) {
            $enrolledcountsbycourse[(int) $cid] = (int) $cnt;
        }

        // 3. Bulk-fetch visible activity counts for returned page courses.
        $hasdeletion = $dbman->field_exists('course_modules', 'deletioninprogress');
        $deletionfilter = $hasdeletion ? ' AND cm.deletioninprogress = 0' : '';
        [$acsql, $acparams] = $DB->get_in_or_equal($pagecourseids, SQL_PARAMS_NAMED, 'catact');
        $activitycountsbycourse = [];
        $acrows = $DB->get_records_sql_menu(
            "SELECT cm.course, COUNT(cm.id) AS cnt
               FROM {course_modules} cm
              WHERE cm.course {$acsql}
                AND cm.visible = 1 {$deletionfilter}
              GROUP BY cm.course",
            $acparams
        );
        foreach ($acrows as $cid => $cnt) {
            $activitycountsbycourse[(int) $cid] = (int) $cnt;
        }

        // 4. Bulk-fetch up to 3 teachers per course context with full user_picture columns.
        $teachersbyctx = [];
        if (!empty($pagecontextids)) {
            $tuidconcat = $DB->sql_concat('ra.contextid', "'-'", 'u.id');
            [$ctxsql, $ctxparams] = $DB->get_in_or_equal($pagecontextids, SQL_PARAMS_NAMED, 'cattch');
            $trows = $DB->get_records_sql(
                "SELECT {$tuidconcat} AS uniqueid, ra.contextid,
                        u.id, u.picture, u.imagealt, u.firstnamephonetic, u.lastnamephonetic,
                        u.middlename, u.alternatename, u.firstname, u.lastname, u.email
                   FROM {role_assignments} ra
                   JOIN {role} r ON r.id = ra.roleid
                   JOIN {user} u ON u.id = ra.userid
                  WHERE ra.contextid {$ctxsql}
                    AND r.archetype IN ('editingteacher', 'teacher')
                    AND u.deleted = 0
                    AND u.suspended = 0
                  ORDER BY ra.contextid ASC, r.sortorder ASC, u.lastname ASC, u.firstname ASC",
                $ctxparams
            );
            foreach ($trows as $tr) {
                $ctxid = (int) $tr->contextid;
                if (!isset($teachersbyctx[$ctxid])) {
                    $teachersbyctx[$ctxid] = [];
                }
                if (count($teachersbyctx[$ctxid]) < 3) {
                    $teachersbyctx[$ctxid][] = $tr;
                }
            }
        }

        // 5. Bulk-fetch program links for returned page courses.
        $programsbycourse = [];
        if ($hasmuprog) {
            try {
                $progconcat = $DB->sql_concat('pi.courseid', "'-'", 'p.id');
                [$pcsql, $pcparams] = $DB->get_in_or_equal($pagecourseids, SQL_PARAMS_NAMED, 'catprg');
                $prows = $DB->get_records_sql(
                    "SELECT DISTINCT {$progconcat} AS uniqueid, pi.courseid, p.id
                       FROM {tool_muprog_program} p
                       JOIN {tool_muprog_item} pi ON pi.programid = p.id
                      WHERE pi.type = 'course'
                        AND pi.courseid {$pcsql}
                        AND p.archived = 0",
                    $pcparams
                );
                foreach ($prows as $cp) {
                    $programsbycourse[(int) $cp->courseid][] = (int) $cp->id;
                }
            } catch (\Throwable $e) {
                unset($e);
            }
        }

        // 6. Bulk-fetch course custom field skills/objectives in 1 SQL query (replaces core_customfield N+1).
        $skillsbycourse = [];
        $hascustomfields = $dbman->table_exists('customfield_data')
            && $dbman->table_exists('customfield_field')
            && $dbman->table_exists('customfield_category');
        if ($hascustomfields) {
            try {
                [$cfsql, $cfparams] = $DB->get_in_or_equal($pagecourseids, SQL_PARAMS_NAMED, 'catcf');
                $cfparams['cfcomp'] = 'core_course';
                $cfparams['cfarea'] = 'course';
                $cfrows = $DB->get_records_sql(
                    "SELECT cd.id, cd.instanceid, cd.value, cd.charvalue, cf.shortname
                       FROM {customfield_data} cd
                       JOIN {customfield_field} cf ON cf.id = cd.fieldid
                       JOIN {customfield_category} cc ON cc.id = cf.categoryid
                      WHERE cc.component = :cfcomp
                        AND cc.area = :cfarea
                        AND cd.instanceid {$cfsql}
                   ORDER BY cf.sortorder ASC, cd.id ASC",
                    $cfparams
                );
                foreach ($cfrows as $cf) {
                    $cid = (int) $cf->instanceid;
                    if (!empty($skillsbycourse[$cid])) {
                        continue;
                    }
                    $shortname = strtolower((string) $cf->shortname);
                    if (
                        strpos($shortname, 'skill') === false
                        && strpos($shortname, 'learn') === false
                        && strpos($shortname, 'objective') === false
                    ) {
                        continue;
                    }
                    $rawval = ($cf->value !== null && $cf->value !== '')
                        ? (string) $cf->value
                        : (string) ($cf->charvalue ?? '');
                    if (trim(strip_tags($rawval)) === '') {
                        continue;
                    }
                    $parsed = $this->parse_skill_items($rawval);
                    if (!empty($parsed)) {
                        $skillsbycourse[$cid] = $parsed;
                    }
                }
            } catch (\Throwable $e) {
                unset($e);
            }
        }

        $renderer = $output ?? $OUTPUT;
        $fallbackurl = $renderer->image_url('i/course')->out(false);
        $syscontext = \context_system::instance();

        $catalogcourses = [];
        foreach ($courses as $course) {
            $cid = (int) $course->id;
            $coursecontext = $coursecontexts[$cid] ?? $syscontext;
            $ctxid = (int) $coursecontext->id;

            $imageurl = $imagebyctx[$ctxid] ?? '';
            $isfallback = false;
            if ($imageurl === '') {
                $imageurl = $fallbackurl;
                $isfallback = true;
            }

            $categoryidval = !empty($course->category) ? (int) $course->category : 0;
            $categorypath = ($categoryidval > 0 && isset($meta['catpaths'][$categoryidval]))
                ? $meta['catpaths'][$categoryidval] : '';
            $categoryname = ($categoryidval > 0 && isset($meta['catnames'][$categoryidval]))
                ? $meta['catnames'][$categoryidval] : '';

            $skillitems = $skillsbycourse[$cid] ?? [];
            $hasskills = !empty($skillitems);
            $description = \format_text((string) $course->summary, FORMAT_HTML, ['context' => $coursecontext]);
            $popupcontent = $hasskills ? '' : $description;

            $courseteachers = [];
            $teacherids = [];
            foreach ($teachersbyctx[$ctxid] ?? [] as $tr) {
                $upic = new \user_picture($tr);
                $upic->size = 100;
                $courseteachers[] = [
                    'id' => (int) $tr->id,
                    'name' => \fullname($tr),
                    'imageurl' => $upic->get_url($PAGE)->out(false),
                ];
                $teacherids[] = (int) $tr->id;
            }

            $programids = $programsbycourse[$cid] ?? [];

            $catalogcourses[] = [
                'id' => $cid,
                'name' => \format_string($course->fullname, true, ['context' => $coursecontext]),
                'description' => $description,
                'imageurl' => $imageurl,
                'teacherids' => implode(',', $teacherids),
                'programids' => implode(',', $programids),
                'isfallback' => $isfallback,
                'enrolledcount' => $enrolledcountsbycourse[$cid] ?? 0,
                'lastupdated' => \userdate($course->timemodified, '%d %b %Y'),
                'activitycount' => $activitycountsbycourse[$cid] ?? 0,
                'categoryid' => $categoryidval,
                'categorypath' => $categorypath,
                'categoryname' => $categoryname,
                'hasskills' => $hasskills,
                'skillitems' => $skillitems,
                'popupcontent' => $popupcontent,
                'teachers' => $courseteachers,
            ];
        }

        $result = [
            'courses' => $catalogcourses,
            'totalcount' => $totalcount,
            'page' => $page,
            'perpage' => $perpage,
            'totalpages' => $totalpages,
            'hasmore' => ($page + 1) < $totalpages,
        ];

        if ($cache) {
            try {
                $cache->set($cachekey, $result);
            } catch (\Throwable $ce) {
                unset($ce);
            }
        }

        return $result;
    }

    /**
     * Populate initial page 1 catalog context variables on $data for unenrolled students.
     *
     * @param \stdClass $data Dashboard template context object.
     * @param \renderer_base $output Moodle core/theme renderer instance.
     * @return void
     */
    public function populate_initial_catalog(\stdClass $data, \renderer_base $output): void {
        if (!$this->is_catalog_enabled()) {
            $data->showsitecatalog = false;
            return;
        }

        $data->showsitecatalog = true;
        $meta = $this->get_filter_metadata();
        $result = $this->search_catalog(0, self::DEFAULT_PERPAGE, 0, 0, 0, '', $output);

        $data->topcategories = $meta['topcategories'];
        $data->categories_json = json_encode(
            $meta['categories'],
            JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        );
        $data->siteteachers = $meta['siteteachers'];
        $data->siteprograms = $meta['siteprograms'];
        $data->hasprograms = $meta['hasprograms'];

        $data->sitecatalog = $result['courses'];
        $data->hassitecatalog = !empty($result['courses']);

        $data->catalogtotal = $result['totalcount'];
        $data->catalogpage = $result['page'];
        $data->catalogperpage = $result['perpage'];
        $data->catalogtotalpages = $result['totalpages'];
        $data->cataloghasmore = $result['hasmore'];
        $data->catalogshowpagination = ($result['totalpages'] > 1);
        $data->catalogfrom = ($result['totalcount'] > 0) ? 1 : 0;
        $data->catalogto = count($result['courses']);
    }

    /**
     * Extract bullet items from a custom field HTML or plain-text value.
     *
     * @param string $rawhtml Raw custom field value.
     * @return array List of ['text' => string] items.
     */
    private function parse_skill_items(string $rawhtml): array {
        $skillitems = [];
        if (preg_match_all('/<li[^>]*>(.*?)<\/li>/si', $rawhtml, $matches)) {
            foreach ($matches[1] as $item) {
                $clean = trim(strip_tags($item));
                if ($clean !== '') {
                    $skillitems[] = ['text' => $clean];
                }
            }
        } else {
            $lines = preg_split('/(<br\s*\/?>|\n|\r\n)/', strip_tags($rawhtml, '<br>'), -1, PREG_SPLIT_NO_EMPTY);
            foreach ($lines as $line) {
                $clean = trim(strip_tags($line));
                $clean = ltrim($clean, "•·\\-*– ");
                $clean = trim($clean);
                if ($clean !== '') {
                    $skillitems[] = ['text' => $clean];
                }
            }
        }
        return $skillitems;
    }
}
