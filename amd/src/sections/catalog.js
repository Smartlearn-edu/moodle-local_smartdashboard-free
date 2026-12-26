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
 * Paginated site course catalog section for unenrolled users.
 *
 * @module      local_smartdashboard/sections/catalog
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import $ from 'jquery';
import Ajax from 'core/ajax';
import Templates from 'core/templates';
import Notification from 'core/notification';
import Str from 'core/str';

const SEARCH_DEBOUNCE_MS = 300;

const CatalogModule = {
        /**
         * Initialize catalog filters, cascading categories, and server pagination.
         */
        init: function() {
            var $root = $('#sd-site-catalog-root');
            if (!$root.length || $root.data('sd-catalog-init')) {
                return;
            }
            $root.data('sd-catalog-init', true);

            var state = {
                total: parseInt($root.attr('data-total') || '0', 10) || 0,
                page: parseInt($root.attr('data-page') || '0', 10) || 0,
                perpage: parseInt($root.attr('data-perpage') || '12', 10) || 12,
                totalpages: parseInt($root.attr('data-totalpages') || '0', 10) || 0,
                hasFiltered: false,
                requestSeq: 0,
                debounceTimer: null
            };

            var labels = {
                allSubcategories: 'All Subcategories',
                prevPage: 'Previous',
                nextPage: 'Next',
                showingRange: 'Showing __FROM__–__TO__ of __TOTAL__ courses'
            };

            var categories = [];
            var rawJson = document.getElementById('sd-catalog-categories-data');
            if (rawJson && rawJson.textContent) {
                try {
                    categories = JSON.parse(rawJson.textContent) || [];
                } catch (err) {
                    categories = [];
                }
            }

            /**
             * Parse positive integer filter value or 0 for 'all'.
             *
             * @param {string} val Select value.
             * @return {number}
             */
            function parseId(val) {
                if (!val || val === 'all') {
                    return 0;
                }
                var parsed = parseInt(val, 10);
                return isNaN(parsed) ? 0 : parsed;
            }

            /**
             * Read active deepest selected category ID.
             *
             * @return {number}
             */
            function getActiveCategoryId() {
                var subsub = parseId($('#sd-course-subsubcategory').val());
                if (subsub > 0) {
                    return subsub;
                }
                var sub = parseId($('#sd-course-subcategory').val());
                if (sub > 0) {
                    return sub;
                }
                return parseId($('#sd-course-category').val());
            }

            /**
             * Populate cascading subcategory select safely using DOM nodes.
             *
             * @param {jQuery} $select Target select element.
             * @param {string} parentVal Selected parent category ID or 'all'.
             * @return {boolean} True when child categories exist.
             */
            function populateDropdown($select, parentVal) {
                $select.empty();
                $select.append($('<option>').val('all').text(labels.allSubcategories));
                var parentId = parseId(parentVal);
                if (parentId === 0) {
                    return false;
                }
                var children = categories.filter(function(c) {
                    return parseInt(c.parent, 10) === parentId;
                });
                children.forEach(function(c) {
                    $select.append($('<option>').val(c.id).text(c.name));
                });
                return children.length > 0;
            }

            /**
             * Update catalog range summary text.
             *
             * @param {number} countOnPage Rendered cards count.
             */
            function renderSummary(countOnPage) {
                var $summary = $('#sd-catalog-summary');
                if (!$summary.length) {
                    return;
                }
                if (state.total <= 0 || countOnPage <= 0) {
                    $summary.text('');
                    return;
                }
                var from = (state.page * state.perpage) + 1;
                var to = Math.min(state.total, from + countOnPage - 1);
                var text = labels.showingRange
                    .replace('__FROM__', String(from))
                    .replace('__TO__', String(to))
                    .replace('__TOTAL__', String(state.total));
                $summary.text(text);
            }

            /**
             * Create a Bootstrap pagination list item.
             *
             * @param {string} text Button text.
             * @param {number} targetPage Zero-indexed page.
             * @param {boolean} disabled Whether item is disabled.
             * @param {boolean} active Whether item is current page.
             * @return {jQuery}
             */
            function buildPageItem(text, targetPage, disabled, active) {
                var $li = $('<li>').addClass('page-item');
                if (disabled) {
                    $li.addClass('disabled');
                }
                if (active) {
                    $li.addClass('active');
                }
                var $btn = $('<button>')
                    .attr('type', 'button')
                    .addClass('page-link')
                    .attr('data-page', String(targetPage))
                    .prop('disabled', disabled)
                    .text(text);
                if (active) {
                    $btn.attr('aria-current', 'page');
                }
                $li.append($btn);
                return $li;
            }

            /**
             * Render windowed Bootstrap 5 pagination links.
             */
            function renderPagination() {
                var $wrap = $('#sd-catalog-pagination-wrap');
                var $list = $('#sd-catalog-pagination');
                if (!$wrap.length || !$list.length) {
                    return;
                }
                $list.empty();
                if (state.totalpages <= 1) {
                    $wrap.addClass('d-none');
                    return;
                }
                $wrap.removeClass('d-none');

                var current = state.page;
                var last = state.totalpages - 1;

                $list.append(buildPageItem(labels.prevPage, Math.max(0, current - 1), current <= 0, false));

                var start = Math.max(0, current - 2);
                var end = Math.min(last, current + 2);

                if (start > 0) {
                    $list.append(buildPageItem('1', 0, false, current === 0));
                    if (start > 1) {
                        $list.append(buildPageItem('...', current, true, false));
                    }
                }
                for (var p = start; p <= end; p++) {
                    $list.append(buildPageItem(String(p + 1), p, false, p === current));
                }
                if (end < last) {
                    if (end < last - 1) {
                        $list.append(buildPageItem('...', current, true, false));
                    }
                    $list.append(buildPageItem(String(last + 1), last, false, current === last));
                }

                $list.append(buildPageItem(labels.nextPage, Math.min(last, current + 1), current >= last, false));
            }

            /**
             * Fetch a paginated catalog slice from Moodle and re-render cards.
             *
             * @param {number} targetPage Zero-indexed page number.
             */
            function fetchCatalog(targetPage) {
                state.hasFiltered = true;
                var reqId = ++state.requestSeq;
                var query = ($('#sd-course-search').val() || '').toString().trim();
                var categoryid = getActiveCategoryId();
                var teacherid = $('#sd-course-teacher').length ? parseId($('#sd-course-teacher').val()) : 0;
                var programid = $('#sd-course-program').length ? parseId($('#sd-course-program').val()) : 0;

                $('#sd-catalog-loading').removeClass('d-none');

                Ajax.call([{
                    methodname: 'local_smartdashboard_search_catalog',
                    args: {
                        page: targetPage,
                        perpage: state.perpage,
                        categoryid: categoryid,
                        teacherid: teacherid,
                        programid: programid,
                        query: query
                    }
                }])[0].done(function(resp) {
                    if (reqId !== state.requestSeq) {
                        return;
                    }
                    state.total = parseInt(resp.totalcount, 10) || 0;
                    state.page = parseInt(resp.page, 10) || 0;
                    state.totalpages = parseInt(resp.totalpages, 10) || 0;

                    var courses = Array.isArray(resp.courses) ? resp.courses : [];
                    var $grid = $('#sd-catalog-grid');
                    $('#sd-catalog-empty-msg').removeClass('d-block').addClass('d-none');

                    if (courses.length === 0) {
                        $grid.empty();
                        $('#sd-no-results-msg').removeClass('d-none');
                        renderSummary(0);
                        renderPagination();
                        $('#sd-catalog-loading').addClass('d-none');
                        return;
                    }

                    $('#sd-no-results-msg').addClass('d-none');
                    Templates.render('local_smartdashboard/sections/catalog_course_card', {
                        sitecatalog: courses,
                        config: {wwwroot: M.cfg.wwwroot}
                    }).then(function(html, js) {
                        if (reqId !== state.requestSeq) {
                            return null;
                        }
                        Templates.replaceNodeContents($grid, html, js);
                        renderSummary(courses.length);
                        renderPagination();
                        $('#sd-catalog-loading').addClass('d-none');
                        return true;
                    }).catch(function(err) {
                        $('#sd-catalog-loading').addClass('d-none');
                        Notification.exception(err);
                    });
                }).fail(function(err) {
                    if (reqId === state.requestSeq) {
                        $('#sd-catalog-loading').addClass('d-none');
                    }
                    Notification.exception(err);
                });
            }

            // Load localized pagination/filter strings, then render initial summary & pager.
            Str.get_strings([
                {key: 'catalog_all_subcategories', component: 'local_smartdashboard'},
                {key: 'catalog_prev_page', component: 'local_smartdashboard'},
                {key: 'catalog_next_page', component: 'local_smartdashboard'},
                {
                    key: 'catalog_showing_range',
                    component: 'local_smartdashboard',
                    param: {from: '__FROM__', to: '__TO__', total: '__TOTAL__'}
                }
            ]).then(function(strs) {
                labels.allSubcategories = strs[0] || labels.allSubcategories;
                labels.prevPage = strs[1] || labels.prevPage;
                labels.nextPage = strs[2] || labels.nextPage;
                labels.showingRange = strs[3] || labels.showingRange;
                if (!state.hasFiltered) {
                    renderSummary($('#sd-catalog-grid .sc-catalog-col').length);
                    renderPagination();
                }
                return true;
            }).catch(function() {
                if (!state.hasFiltered) {
                    renderSummary($('#sd-catalog-grid .sc-catalog-col').length);
                    renderPagination();
                }
            });

            // Cascading Category Level 1 -> Level 2 -> Level 3.
            $('#sd-course-category').on('change', function() {
                var parentVal = $(this).val();
                var hasChildren = populateDropdown($('#sd-course-subcategory'), parentVal);
                $('#sd-subcategory-container').toggle(hasChildren);
                $('#sd-subsubcategory-container').hide();
                $('#sd-course-subcategory').val('all');
                $('#sd-course-subsubcategory').val('all');
                fetchCatalog(0);
            });

            $('#sd-course-subcategory').on('change', function() {
                var parentVal = $(this).val();
                var hasChildren = populateDropdown($('#sd-course-subsubcategory'), parentVal);
                $('#sd-subsubcategory-container').toggle(hasChildren);
                $('#sd-course-subsubcategory').val('all');
                fetchCatalog(0);
            });

            $('#sd-course-subsubcategory').on('change', function() {
                fetchCatalog(0);
            });

            if ($('#sd-course-teacher').length) {
                $('#sd-course-teacher').on('change', function() {
                    fetchCatalog(0);
                });
            }

            if ($('#sd-course-program').length) {
                $('#sd-course-program').on('change', function() {
                    fetchCatalog(0);
                });
            }

            $('#sd-course-search').on('input', function() {
                clearTimeout(state.debounceTimer);
                state.debounceTimer = setTimeout(function() {
                    fetchCatalog(0);
                }, SEARCH_DEBOUNCE_MS);
            });

            $('#sd-catalog-clear-btn').on('click', function() {
                clearTimeout(state.debounceTimer);
                $('#sd-course-search').val('');
                $('#sd-course-category').val('all');
                $('#sd-subcategory-container').hide();
                $('#sd-subsubcategory-container').hide();
                $('#sd-course-subcategory').val('all');
                $('#sd-course-subsubcategory').val('all');
                if ($('#sd-course-teacher').length) {
                    $('#sd-course-teacher').val('all');
                }
                if ($('#sd-course-program').length) {
                    $('#sd-course-program').val('all');
                }
                fetchCatalog(0);
            });

            $('#sd-catalog-pagination').on('click', 'button.page-link', function() {
                var $btn = $(this);
                if ($btn.prop('disabled') || $btn.closest('.page-item').hasClass('active')) {
                    return;
                }
                var targetPage = parseInt($btn.attr('data-page') || '0', 10);
                if (!isNaN(targetPage) && targetPage >= 0) {
                    fetchCatalog(targetPage);
                }
            });
        }
};

export const init = (...args) => CatalogModule.init(...args);
export default CatalogModule;
