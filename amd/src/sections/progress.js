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
 * Student progress tracking section module.
 *
 * @module      local_smartdashboard/sections/progress
 * @copyright   2025 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import $ from 'jquery';
import Ajax from 'core/ajax';
import Notification from 'core/notification';
import Utils from 'local_smartdashboard/core/utils';

const MATRIX_COURSE_LIMIT = 12;
const STAT_CARD_COURSE_LIMIT = 6;
const EXPORT_ROW_LIMIT = 500;

const ProgressTracker = {
        init: function() {
            this.container = $('#section-progress');
            this.selectedStudents = new Set();
            this.courses = [];
            this.courseMap = {};
            this.currentPage = 0;
            this.perPage = 25;
            this.totalStudents = 0;
            this.totalPages = 0;
            this.filtersRendered = false;
            this.lastSummary = null;
            this.requestSeq = 0;
            this.searchTimer = null;
            this.detailedSearchTimer = null;

            this.loadData();
        },

        ensureWrappers: function() {
            if (this.container.find('#progress-filters-wrapper').length === 0) {
                this.container.append('<div id="progress-filters-wrapper"></div>');
            }
            if (this.container.find('#dashboard-content-wrapper').length === 0) {
                this.container.append('<div id="dashboard-content-wrapper"></div>');
            }
        },

        loadData: function() {
            var self = this;
            this.ensureWrappers();

            this.container.find('#dashboard-content-wrapper').html(
                '<div class="text-center p-5"><i class="fa fa-spinner fa-spin fa-3x"></i></div>'
            );

            var seq = ++this.requestSeq;
            return Ajax.call([{
                methodname: 'local_smartdashboard_get_cross_course_progress',
                args: {
                    page: 0,
                    perpage: this.perPage,
                    includecourses: true,
                    includesummary: true
                }
            }])[0].done(function(response) {
                if (seq !== self.requestSeq) {
                    return;
                }

                self.courses = (response && response.courses) ? response.courses : [];
                self.courseMap = {};
                self.courses.forEach(function(c) {
                    self.courseMap[String(c.id)] = c;
                });

                self.currentPage = (response && response.page !== undefined) ? response.page : 0;
                self.perPage = (response && response.perpage !== undefined) ? response.perpage : self.perPage;
                self.totalStudents = (response && response.totalstudents !== undefined)
                    ? response.totalstudents
                    : ((response && response.students) ? response.students.length : 0);
                self.totalPages = (response && response.totalpages !== undefined) ? response.totalpages : 0;
                self.lastSummary = {
                    completedallcount: (response && response.completedallcount !== undefined)
                        ? response.completedallcount : 0,
                    coursestats: (response && response.coursestats) ? response.coursestats : []
                };
                self.lastFilteredData = response;
                self.selectedStudents.clear();

                try {
                    self.renderFilters();
                    self.render(response);
                } catch (e) {
                    self.container.find('#dashboard-content-wrapper').empty().append(
                        $('<div class="alert alert-danger"></div>').text('Render Error: ' + e.message)
                    );
                }
            }).fail(function(ex) {
                if (seq !== self.requestSeq) {
                    return;
                }
                self.container.find('#dashboard-content-wrapper').empty().append(
                    $('<div class="alert alert-danger"></div>').text('Error loading data: ' + ex.message)
                );
                Notification.exception(ex);
            });
        },

        getFilterArgs: function(page, perPage, includeCourses, includeSummary) {
            var $filters = this.container.find('#progress-filters-wrapper');
            var courseId = $filters.find('#filter-course').val() || '';
            var catId = $filters.find('#filter-category').val() || '';
            var status = $filters.find('#filter-status').val() || '';
            var search = $.trim($filters.find('#filter-search').val() || '');
            var includeSubcats = $filters.find('#include-subcats').is(':checked');

            var subcatIds = [];
            if (catId && includeSubcats) {
                $filters.find('.subcat-custom-checkbox:checked').each(function() {
                    var val = parseInt($(this).val(), 10);
                    if (!isNaN(val) && val > 0) {
                        subcatIds.push(val);
                    }
                });
            }

            return {
                courseid: courseId ? parseInt(courseId, 10) : 0,
                categoryid: catId ? parseInt(catId, 10) : 0,
                subcatids: subcatIds,
                status: status,
                search: search,
                page: page,
                perpage: perPage,
                includecourses: !!includeCourses,
                includesummary: !!includeSummary
            };
        },

        fetchPage: function(resetPage, includeSummary) {
            var self = this;
            this.ensureWrappers();
            if (resetPage) {
                this.currentPage = 0;
            }

            this.container.find('#dashboard-content-wrapper').html(
                '<div class="text-center p-5"><i class="fa fa-spinner fa-spin fa-3x"></i></div>'
            );

            var seq = ++this.requestSeq;
            var args = this.getFilterArgs(this.currentPage, this.perPage, false, includeSummary);

            return Ajax.call([{
                methodname: 'local_smartdashboard_get_cross_course_progress',
                args: args
            }])[0].done(function(response) {
                if (seq !== self.requestSeq) {
                    return;
                }

                response.courses = self.courses;
                self.currentPage = (response.page !== undefined) ? response.page : self.currentPage;
                self.perPage = (response.perpage !== undefined) ? response.perpage : self.perPage;
                self.totalStudents = (response.totalstudents !== undefined)
                    ? response.totalstudents
                    : (response.students ? response.students.length : 0);
                self.totalPages = (response.totalpages !== undefined) ? response.totalpages : 0;

                if (includeSummary && response.completedallcount !== undefined) {
                    self.lastSummary = {
                        completedallcount: response.completedallcount || 0,
                        coursestats: response.coursestats || []
                    };
                } else if (self.lastSummary) {
                    response.completedallcount = self.lastSummary.completedallcount;
                    response.coursestats = self.lastSummary.coursestats;
                }

                self.lastFilteredData = response;
                self.render(response);
            }).fail(function(ex) {
                if (seq !== self.requestSeq) {
                    return;
                }
                self.container.find('#dashboard-content-wrapper').empty().append(
                    $('<div class="alert alert-danger"></div>').text('Error loading data: ' + ex.message)
                );
                Notification.exception(ex);
            });
        },

        /**
         * Render filter controls once and bind namespaced event listeners.
         */
        renderFilters: function() {
            var self = this;
            this.ensureWrappers();
            var courses = this.courses || [];

            var categories = {};
            courses.forEach(function(c) {
                if (c.category && c.categoryname) {
                    categories[c.category] = c.categoryname;
                }
            });

            var $filtersWrapper = this.container.find('#progress-filters-wrapper');

            var html = '<div class="row g-2 mb-3 animate__animated animate__fadeIn">';

            html += '<div class="col-md-6 col-lg-3">';
            html += '<select id="filter-course" class="form-select border-0 shadow-sm">';
            html += '<option value="">All Courses</option>';
            courses.forEach(function(c) {
                html += '<option value="' + Utils.escapeHtml(c.id) + '">' + Utils.escapeHtml(c.name) + '</option>';
            });
            html += '</select></div>';

            html += '<div class="col-md-6 col-lg-3">';
            html += '<select id="filter-category" class="form-select border-0 shadow-sm">';
            html += '<option value="">All Categories</option>';
            for (var catId in categories) {
                html += '<option value="' + Utils.escapeHtml(catId) + '">' +
                    Utils.escapeHtml(categories[catId]) + '</option>';
            }
            html += '</select></div>';

            html += '<div class="col-md-6 col-lg-2">';
            html += '<select id="filter-status" class="form-select border-0 shadow-sm">';
            html += '<option value="">All Statuses</option>';
            html += '<option value="not_completed">Not Completed</option>';
            html += '<option value="completed">Completed</option>';
            html += '<option value="enrolled">Enrolled</option>';
            html += '</select></div>';

            html += '<div class="col-md-6 col-lg-4">';
            html += '<input type="text" id="filter-search" class="form-control border-0 shadow-sm" ';
            html += 'placeholder="Search name or email...">';
            html += '</div>';

            html += '<div id="subcategory-options" class="col-12 mt-2 text-muted small" style="display:none;">';
            html += '<div class="form-check form-switch">';
            html += '<input class="form-check-input" type="checkbox" id="include-subcats">';
            html += '<label class="form-check-label" for="include-subcats">Include sub-categories</label>';
            html += '</div>';
            html += '<div id="subcategory-list" class="mt-2 ms-3 border-start ps-2" style="display:none;">';
            html += '</div></div>';

            html += '</div>';

            // Bulk action bar (shown when students are selected).
            html += '<div id="bulk-action-bar" ';
            html += 'class="alert alert-primary d-flex align-items-center justify-content-between py-2 px-3 mb-3 d-none">';
            html += '<span><strong id="selected-count">0</strong> students selected</span>';
            html += '<button type="button" id="btn-bulk-message" class="btn btn-sm btn-primary">';
            html += '<i class="fa fa-envelope me-1"></i> Message Selected</button>';
            html += '</div>';

            $filtersWrapper.html(html);
            this.filtersRendered = true;

            // Unbind previous namespaced listeners before attaching.
            this.container.off('.progress');
            $('body').off('.progress');

            this.container.on('change.progress', '#filter-course, #filter-status',
                function() {
                    self.applyFilters();
                });

            this.container.on('change.progress', '#filter-category', function() {
                self.updateSubCategories();
                self.applyFilters();
            });

            this.container.on('change.progress', '#include-subcats', function() {
                self.container.find('#subcategory-list').toggle(this.checked);
                self.applyFilters();
            });

            this.container.on('change.progress', '.subcat-custom-checkbox', function() {
                self.applyFilters();
            });

            this.container.on('input.progress', '#filter-search', function() {
                clearTimeout(self.searchTimer);
                self.searchTimer = setTimeout(function() {
                    self.applyFilters();
                }, 300);
            });

            this.container.on('click.progress', '#btn-export-csv', function() {
                self.exportToCSV();
            });

            this.container.on('click.progress', '.progress-page-link', function(e) {
                e.preventDefault();
                var targetPage = parseInt($(this).attr('data-page'), 10);
                if (!isNaN(targetPage) && targetPage >= 0 && targetPage !== self.currentPage) {
                    self.currentPage = targetPage;
                    self.fetchPage(false, false);
                }
            });

            this.container.on('change.progress', '#progress-perpage', function() {
                var newPerPage = parseInt($(this).val(), 10);
                if (!isNaN(newPerPage) && newPerPage > 0) {
                    self.perPage = newPerPage;
                    self.fetchPage(true, false);
                }
            });

            $('body').on('input.progress', '#bulk-message-body', function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });

            this.container.on('change.progress', '#select-all-students', function() {
                var isChecked = $(this).is(':checked');
                var visibleCheckboxes = self.container.find('.student-select-checkbox');

                visibleCheckboxes.prop('checked', isChecked);
                visibleCheckboxes.each(function() {
                    var val = $(this).val();
                    if (isChecked) {
                        self.selectedStudents.add(val);
                    } else {
                        self.selectedStudents.delete(val);
                    }
                });
                self.updateActionBar();
            });

            this.container.on('change.progress', '.student-select-checkbox', function() {
                var studentId = $(this).val();
                if ($(this).is(':checked')) {
                    self.selectedStudents.add(studentId);
                } else {
                    self.selectedStudents.delete(studentId);
                }
                self.syncSelectAllCheckbox();
                self.updateActionBar();
            });

            this.container.on('click.progress', '#btn-bulk-message', function() {
                self.openMessageModal();
            });
        },

        syncSelectAllCheckbox: function() {
            var $boxes = this.container.find('.student-select-checkbox');
            var total = $boxes.length;
            var checked = $boxes.filter(':checked').length;
            this.container.find('#select-all-students').prop('checked', total > 0 && checked === total);
        },

        updateSubCategories: function() {
            var selectedCatId = this.container.find('#filter-category').val();
            var $subOpts = this.container.find('#subcategory-options');
            var $subList = this.container.find('#subcategory-list');

            if (!selectedCatId) {
                $subOpts.hide();
                $subList.empty();
                return;
            }

            var subCats = {};
            var hasSubCats = false;

            this.courses.forEach(function(c) {
                if (c.categorypath && c.category != selectedCatId &&
                    c.categorypath.indexOf('/' + selectedCatId + '/') !== -1) {
                    subCats[c.category] = c.categoryname;
                    hasSubCats = true;
                }
            });

            if (hasSubCats) {
                $subOpts.show();
                var listHtml = '<h6 class="mb-1">Select Sub-categories:</h6>';
                for (var id in subCats) {
                    var safeSubId = Utils.escapeHtml(id);
                    listHtml += '<div class="form-check">';
                    listHtml += '<input class="form-check-input subcat-custom-checkbox" type="checkbox" ';
                    listHtml += 'value="' + safeSubId + '" id="subcat-' + safeSubId + '" checked>';
                    listHtml += '<label class="form-check-label" for="subcat-' + safeSubId + '">' +
                        Utils.escapeHtml(subCats[id]) + '</label>';
                    listHtml += '</div>';
                }
                $subList.html(listHtml);

                var isChecked = this.container.find('#include-subcats').is(':checked');
                $subList.toggle(isChecked);
            } else {
                $subOpts.hide();
                $subList.empty();
            }
        },

        applyFilters: function() {
            this.selectedStudents.clear();
            this.updateActionBar();
            this.fetchPage(true, true);
        },

        getVisibleCourses: function(data) {
            var self = this;
            if (data && Array.isArray(data.activecourseids)) {
                var list = [];
                data.activecourseids.forEach(function(cid) {
                    var course = self.courseMap[String(cid)];
                    if (course) {
                        list.push(course);
                    }
                });
                return list;
            }
            return (data && data.courses) ? data.courses : this.courses;
        },

        buildCompletionMap: function(student) {
            var map = {};
            if (student && student.completions) {
                student.completions.forEach(function(c) {
                    map[String(c.courseid)] = c;
                });
            }
            return map;
        },

        exportToCSV: function() {
            var self = this;
            var data = this.lastFilteredData;
            var visibleCourses = this.getVisibleCourses(data);
            if (!data || !visibleCourses || visibleCourses.length === 0) {
                Notification.alert('No Data', 'There is no data to export.');
                return;
            }

            var currentCount = data.students ? data.students.length : 0;
            if (this.totalStudents <= currentCount && currentCount > 0) {
                this.buildAndDownloadCSV(data);
                return;
            }

            var $btn = this.container.find('#btn-export-csv');
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Exporting...');

            var args = this.getFilterArgs(0, EXPORT_ROW_LIMIT, false, false);
            Ajax.call([{
                methodname: 'local_smartdashboard_get_cross_course_progress',
                args: args
            }])[0].done(function(response) {
                response.courses = self.courses;
                if (response.totalstudents > EXPORT_ROW_LIMIT) {
                    Notification.addNotification({
                        message: 'CSV export is capped at the first ' + EXPORT_ROW_LIMIT +
                            ' matching students. Narrow your filters to export a specific cohort.',
                        type: 'info'
                    });
                }
                self.buildAndDownloadCSV(response);
            }).fail(function(ex) {
                Notification.exception(ex);
            }).always(function() {
                $btn.prop('disabled', false).html('<i class="fa fa-download me-1"></i> Export Data to CSV');
            });
        },

        buildAndDownloadCSV: function(data) {
            var self = this;
            var visibleCourses = this.getVisibleCourses(data);
            var students = (data && data.students) ? data.students : [];
            if (!visibleCourses || visibleCourses.length === 0 || students.length === 0) {
                Notification.alert('No Data', 'There is no data to export.');
                return;
            }

            var csv = [];
            var showMatrix = visibleCourses.length <= MATRIX_COURSE_LIMIT;
            var escapeCsv = function(val) {
                return '"' + String(val || '').replace(/"/g, '""') + '"';
            };

            if (showMatrix) {
                var header = ['Student Name', 'Email'];
                visibleCourses.forEach(function(c) {
                    header.push(escapeCsv('Course: ' + (c.name || '')));
                });
                header.push('Completed Count');
                header.push('Enrolled Count');
                csv.push(header.join(','));

                students.forEach(function(student) {
                    var compMap = self.buildCompletionMap(student);
                    var row = [escapeCsv(student.name), escapeCsv(student.email)];
                    var completedCount = 0;
                    var enrolledCount = 0;

                    visibleCourses.forEach(function(course) {
                        var comp = compMap[String(course.id)];
                        if (comp && comp.enrolled) {
                            enrolledCount++;
                            if (comp.completed) {
                                completedCount++;
                                row.push('Completed');
                            } else {
                                row.push('Enrolled');
                            }
                        } else {
                            row.push('Not Enrolled');
                        }
                    });

                    row.push(completedCount);
                    row.push(enrolledCount);
                    csv.push(row.join(','));
                });
            } else {
                csv.push([
                    'Student Name',
                    'Email',
                    'Engagement Score',
                    'Enrolled Courses',
                    'Completed Courses',
                    'Completed Count',
                    'Enrolled Count'
                ].join(','));

                students.forEach(function(student) {
                    var enrolledNames = [];
                    var completedNames = [];
                    var completedCount = 0;
                    var enrolledCount = 0;

                    if (student.completions) {
                        student.completions.forEach(function(comp) {
                            if (comp.enrolled) {
                                enrolledCount++;
                                var course = self.courseMap[String(comp.courseid)];
                                var cname = course ? course.name : ('Course #' + comp.courseid);
                                enrolledNames.push(cname);
                                if (comp.completed) {
                                    completedCount++;
                                    completedNames.push(cname);
                                }
                            }
                        });
                    }

                    var eScore = (student.engagement_score !== undefined) ? student.engagement_score : 0;

                    csv.push([
                        escapeCsv(student.name),
                        escapeCsv(student.email),
                        eScore,
                        escapeCsv(enrolledNames.join('; ')),
                        escapeCsv(completedNames.join('; ')),
                        completedCount,
                        enrolledCount
                    ].join(','));
                });
            }

            var csvString = csv.join('\n');
            var blob = new Blob([csvString], {type: 'text/csv;charset=utf-8;'});
            var url = URL.createObjectURL(blob);
            var link = document.createElement('a');
            link.setAttribute('href', url);
            link.setAttribute('download', 'student_progress_export.csv');
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            setTimeout(function() {
                URL.revokeObjectURL(url);
            }, 1000);
        },

        render: function(data) {
            try {
                this.ensureWrappers();
                var $wrapper = this.container.find('#dashboard-content-wrapper');

                if (!data || !data.students || data.students.length === 0) {
                    $wrapper.html('<div class="alert alert-info">No progress data available.</div>');
                    return;
                }

                var self = this;
                var visibleCourses = this.getVisibleCourses(data);
                var totalStudents = (data.totalstudents !== undefined) ? data.totalstudents : data.students.length;
                var allCompletedCount = (data.completedallcount !== undefined) ? data.completedallcount : 0;

                var courseStatsMap = {};
                if (data.coursestats) {
                    data.coursestats.forEach(function(cs) {
                        courseStatsMap[String(cs.courseid)] = cs;
                    });
                }

                var html = '<div id="dashboard-content" class="animate__animated animate__fadeIn">';

                // 1. KPI Summary Cards.
                html += '<div class="row mb-4">';
                html += this.renderStatCard('Total Students', totalStudents, 'users', 'bg-dark text-white');

                if (visibleCourses.length > 0 && visibleCourses.length <= STAT_CARD_COURSE_LIMIT) {
                    visibleCourses.forEach(function(course) {
                        var stats = courseStatsMap[String(course.id)] || {completedcount: 0, enrolledcount: 0};
                        html += self.renderStatCard(
                            Utils.escapeHtml(course.name),
                            stats.completedcount + ' / ' + stats.enrolledcount +
                                ' <span class="fs-6 fw-normal">completed</span>',
                            'check-circle',
                            'bg-primary text-white'
                        );
                    });
                } else if (visibleCourses.length > STAT_CARD_COURSE_LIMIT) {
                    html += this.renderStatCard(
                        'Courses in Scope',
                        visibleCourses.length,
                        'book',
                        'bg-primary text-white'
                    );
                }

                var pc = allCompletedCount + ' (' +
                    (totalStudents > 0 ? ((allCompletedCount / totalStudents) * 100).toFixed(1) : '0.0') + '%)';
                html += this.renderStatCard('Program Complete', pc, 'trophy', 'bg-success text-white');
                html += '</div>';

                // 2. Main Table (Course matrix for <= 12 courses, compact summary badges otherwise).
                var showMatrix = visibleCourses.length > 0 && visibleCourses.length <= MATRIX_COURSE_LIMIT;
                if (!showMatrix && visibleCourses.length > MATRIX_COURSE_LIMIT) {
                    html += '<div class="alert alert-light border small text-muted py-2 mb-3">';
                    html += '<i class="fa fa-info-circle me-1 text-primary"></i> ';
                    html += 'Showing summary across <strong>' + visibleCourses.length + '</strong> courses. ';
                    html += 'Filter by Category or Course (' + MATRIX_COURSE_LIMIT +
                        ' or fewer) for the course-by-course matrix.';
                    html += '</div>';
                }

                html += '<div class="card shadow-sm border-0 animate__animated animate__fadeInUp">';
                html += '<div class="card-body p-0">';
                html += '<div class="table-responsive">';
                html += '<table class="table table-hover align-middle mb-0">';

                html += '<thead class="bg-light"><tr>';
                html += '<th class="border-0 px-4 py-3" style="width: 40px;">';
                html += '<div class="form-check">';
                html += '<input class="form-check-input" type="checkbox" id="select-all-students">';
                html += '</div></th>';
                html += '<th class="border-0 px-4 py-3">Student Name</th>';
                html += '<th class="text-center border-0 px-4 py-3">Engagement</th>';

                if (showMatrix) {
                    visibleCourses.forEach(function(course) {
                        var displayName = course.name || 'Course';
                        if (displayName.length > 20) {
                            displayName = displayName.substring(0, 20) + '...';
                        }
                        html += '<th class="text-center border-0 px-4 py-3" title="' +
                            Utils.escapeHtml(course.name) + '">' + Utils.escapeHtml(displayName) + '</th>';
                    });
                } else {
                    html += '<th class="border-0 px-4 py-3">Enrolled Courses</th>';
                }

                html += '<th class="text-center border-0 px-4 py-3">Progress</th>';
                html += '</tr></thead>';

                html += '<tbody>';
                data.students.forEach(function(student) {
                    var compMap = self.buildCompletionMap(student);
                    var isSelected = self.selectedStudents.has(String(student.id)) ? 'checked' : '';
                    var rowHtml = '<tr>';

                    rowHtml += '<td class="px-4 py-3">';
                    rowHtml += '<div class="form-check">';
                    rowHtml += '<input class="form-check-input student-select-checkbox" type="checkbox" ';
                    rowHtml += 'value="' + Utils.escapeHtml(student.id) + '" ' + isSelected + '>';
                    rowHtml += '</div></td>';

                    rowHtml += '<td class="px-4 py-3">';
                    rowHtml += '<div class="fw-bold text-dark">' + Utils.escapeHtml(student.name || 'Unknown') + '</div>';
                    rowHtml += '<div class="small text-muted">' + Utils.escapeHtml(student.email || '') + '</div>';
                    rowHtml += '</td>';

                    // Engagement Score Column.
                    var score = student.engagement_score !== undefined ? student.engagement_score : 0;
                    var badgeClass = 'bg-danger';
                    if (score >= 70) {
                        badgeClass = 'bg-success';
                    } else if (score >= 40) {
                        badgeClass = 'bg-warning text-dark';
                    }
                    rowHtml += '<td class="text-center px-4 py-3">';
                    rowHtml += '<span class="badge rounded-pill ' + badgeClass + '">' + score + '</span></td>';

                    // Course Status Columns or Compact Summary Badges.
                    var enrolledCount = (student.enrolledcount !== undefined) ? student.enrolledcount : 0;
                    var completedCount = (student.completedcount !== undefined) ? student.completedcount : 0;

                    if (showMatrix) {
                        var matrixEnrolled = 0;
                        var matrixCompleted = 0;
                        visibleCourses.forEach(function(course) {
                            var comp = compMap[String(course.id)];
                            if (comp && comp.enrolled) {
                                matrixEnrolled++;
                                if (comp.completed) {
                                    matrixCompleted++;
                                    rowHtml += '<td class="text-center"><i class="fa fa-check-circle ' +
                                        'text-success fa-lg" title="Completed"></i></td>';
                                } else {
                                    rowHtml += '<td class="text-center"><i class="fa fa-circle text-muted ' +
                                        'opacity-75" title="Enrolled, Not Completed"></i></td>';
                                }
                            } else {
                                rowHtml += '<td class="text-center"><i class="fa fa-circle-thin text-muted ' +
                                    'opacity-75" title="Not Enrolled"></i></td>';
                            }
                        });
                        if (student.enrolledcount === undefined) {
                            enrolledCount = matrixEnrolled;
                            completedCount = matrixCompleted;
                        }
                    } else {
                        rowHtml += '<td class="px-4 py-3">';
                        var sparse = student.completions || [];
                        if (sparse.length === 0) {
                            rowHtml += '<span class="text-muted small">None</span>';
                        } else {
                            var maxBadges = 5;
                            var shown = 0;
                            var hiddenNames = [];
                            sparse.forEach(function(comp) {
                                var course = self.courseMap[String(comp.courseid)];
                                var cname = course ? course.name : ('Course #' + comp.courseid);
                                if (shown < maxBadges) {
                                    var shortName = cname.length > 22 ? cname.substring(0, 22) + '...' : cname;
                                    var pillClass = comp.completed
                                        ? 'bg-success text-white'
                                        : 'bg-light text-dark border';
                                    var iconHtml = comp.completed
                                        ? '<i class="fa fa-check me-1"></i>' : '';
                                    rowHtml += '<span class="badge ' + pillClass + ' me-1 mb-1" title="' +
                                        Utils.escapeHtml(cname) + '">' + iconHtml +
                                        Utils.escapeHtml(shortName) + '</span>';
                                    shown++;
                                } else {
                                    hiddenNames.push(cname + (comp.completed ? ' (Completed)' : ''));
                                }
                            });
                            if (hiddenNames.length > 0) {
                                rowHtml += '<span class="badge bg-secondary mb-1" title="' +
                                    Utils.escapeHtml(hiddenNames.join(', ')) + '">+' +
                                    hiddenNames.length + ' more</span>';
                            }
                        }
                        rowHtml += '</td>';
                    }

                    // Progress Bar.
                    var percentage = enrolledCount > 0 ? (completedCount / enrolledCount) * 100 : 0;
                    var colorClass = 'bg-warning';
                    if (percentage === 100) {
                        colorClass = 'bg-success';
                    } else if (percentage > 50) {
                        colorClass = 'bg-info';
                    }

                    rowHtml += '<td class="px-4 py-3" style="min-width: 150px">';
                    rowHtml += '<div class="d-flex align-items-center">';
                    rowHtml += '<div class="progress flex-grow-1" style="height: 6px;">';
                    rowHtml += '<div class="progress-bar ' + colorClass + '" role="progressbar" style="width: ' +
                        percentage + '%"></div></div>';
                    rowHtml += '<span class="ms-2 small fw-bold text-muted">' + completedCount + '/' +
                        enrolledCount + '</span>';
                    rowHtml += '</div></td></tr>';

                    html += rowHtml;
                });
                html += '</tbody></table></div></div></div>';

                // 3. Pagination & Export Bar.
                html += this.renderPaginationBar(data.students.length, totalStudents);
                html += '</div>';

                $wrapper.html(html);
                this.syncSelectAllCheckbox();
            } catch (e) {
                this.ensureWrappers();
                this.container.find('#dashboard-content-wrapper')
                    .html('<div class="alert alert-danger">Error rendering student progress: ' +
                        Utils.escapeHtml(e.message) + '</div>');
            }
        },

        renderPaginationBar: function(pageCount, totalStudents) {
            var start = (totalStudents > 0) ? (this.currentPage * this.perPage) + 1 : 0;
            var end = Math.min(start + pageCount - 1, totalStudents);
            var totalPages = this.totalPages || (totalStudents > 0 ? Math.ceil(totalStudents / this.perPage) : 0);

            var html = '<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3 mb-4">';

            html += '<div class="d-flex align-items-center gap-2 small text-muted">';
            html += '<span>Showing <strong>' + start + '–' + end + '</strong> of <strong>' +
                totalStudents + '</strong> students</span>';
            html += '<select id="progress-perpage" class="form-select form-select-sm w-auto">';
            [25, 50, 100].forEach(function(size) {
                var sel = (this.perPage === size) ? ' selected' : '';
                html += '<option value="' + size + '"' + sel + '>' + size + ' / page</option>';
            }, this);
            html += '</select></div>';

            if (totalPages > 1) {
                html += '<nav aria-label="Student progress pagination"><ul class="pagination pagination-sm mb-0">';
                var prevDisabled = (this.currentPage <= 0) ? ' disabled' : '';
                html += '<li class="page-item' + prevDisabled + '">';
                html += '<a class="page-link progress-page-link" href="#" data-page="' +
                    Math.max(0, this.currentPage - 1) + '">Previous</a></li>';

                var pagesToShow = this.getPageWindow(this.currentPage, totalPages);
                pagesToShow.forEach(function(p) {
                    if (p === '...') {
                        html += '<li class="page-item disabled"><span class="page-link">&hellip;</span></li>';
                    } else {
                        var active = (p === this.currentPage) ? ' active' : '';
                        html += '<li class="page-item' + active + '">';
                        html += '<a class="page-link progress-page-link" href="#" data-page="' + p + '">' +
                            (p + 1) + '</a></li>';
                    }
                }, this);

                var nextDisabled = (this.currentPage >= totalPages - 1) ? ' disabled' : '';
                html += '<li class="page-item' + nextDisabled + '">';
                html += '<a class="page-link progress-page-link" href="#" data-page="' +
                    Math.min(totalPages - 1, this.currentPage + 1) + '">Next</a></li>';
                html += '</ul></nav>';
            }

            html += '<button id="btn-export-csv" class="btn btn-outline-secondary btn-sm">';
            html += '<i class="fa fa-download me-1"></i> Export Data to CSV</button>';
            html += '</div>';

            return html;
        },

        getPageWindow: function(currentPage, totalPages) {
            if (totalPages <= 7) {
                var all = [];
                for (var i = 0; i < totalPages; i++) {
                    all.push(i);
                }
                return all;
            }
            var pages = [0];
            var start = Math.max(1, currentPage - 1);
            var end = Math.min(totalPages - 2, currentPage + 1);
            if (start > 1) {
                pages.push('...');
            }
            for (var p = start; p <= end; p++) {
                pages.push(p);
            }
            if (end < totalPages - 2) {
                pages.push('...');
            }
            pages.push(totalPages - 1);
            return pages;
        },

        renderStatCard: function(title, value, icon, bgClass) {
            return '<div class="col-6 col-md-3 mb-3">' +
                '<div class="card border-0 shadow-sm h-100 ' + bgClass + '">' +
                '<div class="card-body">' +
                '<div class="d-flex justify-content-between align-items-center">' +
                '<div><h6 class="text-uppercase small opacity-75 mb-1">' + title + '</h6>' +
                '<div class="fs-4 fw-bold">' + value + '</div></div>' +
                '<i class="fa fa-' + icon + ' fa-2x opacity-50"></i>' +
                '</div></div></div></div>';
        },

        updateActionBar: function() {
            var count = this.selectedStudents.size;
            var $bar = $('#bulk-action-bar');
            var $countSpan = $('#selected-count');

            $countSpan.text(count);

            if (count > 0) {
                $bar.removeClass('d-none');
            } else {
                $bar.addClass('d-none');
            }
        },

        openMessageModal: function() {
            var self = this;
            var count = this.selectedStudents.size;

            if (count === 0) {
                return;
            }

            $('#smartdashboard-bulk-modal').remove();

            var html = '<div class="modal fade" id="smartdashboard-bulk-modal" tabindex="-1">' +
                '<div class="modal-dialog">' +
                '<div class="modal-content">' +
                '<div class="modal-header">' +
                '<h5 class="modal-title">Message ' + count + ' Students</h5>' +
                '<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>' +
                '</div>' +
                '<div class="modal-body">' +
                '<div class="mb-3">' +
                '<label for="bulk-message-body" class="form-label">Message</label>' +
                '<textarea class="form-control" id="bulk-message-body" rows="4" ' +
                'placeholder="Type your message here..."></textarea>' +
                '</div>' +
                '<div class="alert alert-info small"><i class="fa fa-info-circle me-1"></i> ' +
                'Messages will be sent individually.</div>' +
                '</div>' +
                '<div class="modal-footer">' +
                '<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>' +
                '<button type="button" class="btn btn-primary" id="btn-bulk-send">Send</button>' +
                '</div></div></div></div>';

            $('body').append(html);

            var modalEl = document.getElementById('smartdashboard-bulk-modal');
            var modal = new window.bootstrap.Modal(modalEl);

            $('#btn-bulk-send').on('click', function() {
                var messageText = $('#bulk-message-body').val();
                if (!messageText.trim()) {
                    Notification.alert('Error', 'Please enter a message.', 'OK');
                    return;
                }
                self.sendBulkMessage(messageText, modal);
            });

            modal.show();
        },

        sendBulkMessage: function(text, modal) {
            var self = this;
            var recipientIds = Array.from(this.selectedStudents);
            var messages = recipientIds.map(function(id) {
                return {
                    touserid: id,
                    text: text,
                    textformat: 1
                };
            });

            Ajax.call([{
                methodname: 'core_message_send_instant_messages',
                args: {messages: messages}
            }])[0].done(function() {
                modal.hide();
                Notification.addNotification({
                    message: 'Successfully sent messages to ' + recipientIds.length + ' students.',
                    type: 'success'
                });

                self.selectedStudents.clear();
                self.updateActionBar();
                self.render(self.lastFilteredData);
            }).fail(function(ex) {
                modal.hide();
                Notification.exception(ex);
            });
        },

        /**
         * DETAILED PROGRESS SECTION
         */
        initDetailed: function() {
            var self = this;
            this.detailedContainer = $('#section-progress-detailed');
            this.detailedContent = $('#detailed-progress-content');

            var $controls = this.detailedContainer.find('#detailed-progress-controls');
            if ($controls.find('#detailed-student-search').length === 0) {
                $controls.find('#detailed-student-select').before(
                    '<input type="text" id="detailed-student-search" ' +
                    'class="form-control mb-2" placeholder="Search student by name or email...">'
                );
            }

            if (this.lastFilteredData && this.lastFilteredData.students && this.lastFilteredData.students.length > 0) {
                this.populateStudentSelect(this.lastFilteredData.students);
            } else {
                this.loadDetailedStudentOptions('');
            }

            this.detailedContainer.off('.progressDetailed');

            this.detailedContainer.on('input.progressDetailed', '#detailed-student-search', function() {
                var query = $.trim($(this).val() || '');
                clearTimeout(self.detailedSearchTimer);
                self.detailedSearchTimer = setTimeout(function() {
                    self.loadDetailedStudentOptions(query);
                }, 300);
            });

            this.detailedContainer.on('change.progressDetailed', '#detailed-student-select', function() {
                var studentId = $(this).val();
                if (studentId) {
                    self.loadDetailedData(studentId);
                } else {
                    self.detailedContent.html(
                        '<p class="text-muted text-center py-5">Select a student to view details.</p>'
                    );
                }
            });

            this.detailedContainer.on('change.progressDetailed', '#detailed-activity-filter', function() {
                self.renderDetailed();
            });
        },

        loadDetailedStudentOptions: function(query) {
            var self = this;
            Ajax.call([{
                methodname: 'local_smartdashboard_get_cross_course_progress',
                args: {
                    search: query || '',
                    page: 0,
                    perpage: 50,
                    includecourses: false,
                    includesummary: false
                }
            }])[0].done(function(response) {
                self.populateStudentSelect((response && response.students) ? response.students : []);
            }).fail(function(ex) {
                Notification.exception(ex);
            });
        },

        populateStudentSelect: function(students) {
            var $select = this.detailedContainer.find('#detailed-student-select');
            $select.empty();
            $select.append('<option value="">Choose a student...</option>');

            var sorted = students.slice().sort(function(a, b) {
                return (a.name || '').localeCompare(b.name || '');
            });

            sorted.forEach(function(s) {
                $select.append('<option value="' + Utils.escapeHtml(s.id) + '">' +
                    Utils.escapeHtml(s.name) + '</option>');
            });
        },

        loadDetailedData: function(studentId) {
            var self = this;
            this.detailedContent.html('<div class="text-center p-5"><i class="fa fa-spinner fa-spin fa-3x"></i></div>');

            Ajax.call([{
                methodname: 'local_smartdashboard_get_student_detailed_progress',
                args: {studentid: studentId}
            }])[0].done(function(response) {
                self.detailedData = response;
                self.renderDetailed();
            }).fail(function(ex) {
                self.detailedContent.empty().append(
                    $('<div class="alert alert-danger"></div>').text('Error: ' + ex.message)
                );
            });
        },

        renderDetailed: function() {
            if (!this.detailedData) {
                return;
            }
            var data = this.detailedData;
            var filterType = this.detailedContainer.find('#detailed-activity-filter').val();

            var html = '';

            if (data.courses.length === 0) {
                html = '<div class="alert alert-warning">No shared courses found for this student.</div>';
                this.detailedContent.html(html);
                return;
            }

            var hasActivities = false;

            data.courses.forEach(function(course) {
                var activities = course.activities;
                if (filterType) {
                    activities = activities.filter(function(a) {
                        return a.type === filterType;
                    });
                }

                if (activities.length === 0) {
                    return;
                }
                hasActivities = true;

                html += '<div class="card mb-4 shadow-sm animate__animated animate__fadeIn">';
                html += '<div class="card-header bg-light fw-bold">' + Utils.escapeHtml(course.fullname) + '</div>';
                html += '<div class="card-body p-0 table-responsive">';
                html += '<table class="table table-hover mb-0">';
                html += '<thead class="bg-light"><tr><th>Activity</th><th>Type</th>' +
                    '<th>Status</th><th>Grade</th></tr></thead>';
                html += '<tbody>';

                activities.forEach(function(act) {
                    var statusBadge = '';
                    if (act.status === 'Completed') {
                        statusBadge = '<span class="badge bg-success">Completed</span>';
                    } else if (act.status === 'Passed') {
                        statusBadge = '<span class="badge bg-success">Passed</span>';
                    } else if (act.status === 'Failed') {
                        statusBadge = '<span class="badge bg-danger">Failed</span>';
                    } else if (act.status === 'Pending') {
                        statusBadge = '<span class="badge bg-warning text-dark">Pending</span>';
                    } else {
                        statusBadge = '<span class="badge bg-secondary text-white">' +
                            Utils.escapeHtml(act.status) + '</span>';
                    }

                    html += '<tr>';
                    html += '<td class="fw-bold">' + Utils.escapeHtml(act.name) + '</td>';
                    html += '<td><small class="text-muted">' + Utils.escapeHtml(act.type) + '</small></td>';
                    html += '<td>' + statusBadge + '</td>';
                    html += '<td>' + (act.grade ? Utils.escapeHtml(act.grade) : '-') + '</td>';
                    html += '</tr>';
                });

                html += '</tbody></table></div></div>';
            });

            if (!hasActivities) {
                html = '<div class="alert alert-info">No activities found matching the filter.</div>';
            }

            this.detailedContent.html(html);
        }
    };

export const init = (...args) => ProgressTracker.init(...args);
export const initDetailed = (...args) => ProgressTracker.initDetailed(...args);
export default ProgressTracker;
