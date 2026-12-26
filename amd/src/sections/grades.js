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
 * Cross-course grades overview section module.
 *
 * @module      local_smartdashboard/sections/grades
 * @copyright   2025 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import $ from 'jquery';
import Ajax from 'core/ajax';
import Notification from 'core/notification';
import Utils from 'local_smartdashboard/core/utils';

const MATRIX_COURSE_LIMIT = 12;
const EXPORT_ROW_LIMIT = 500;

const GradesTracker = {
        init: function() {
            this.container = $('#section-progress-grades');
            this.courses = [];
            this.courseMap = {};
            this.currentPage = 0;
            this.perPage = 25;
            this.totalStudents = 0;
            this.totalPages = 0;
            this.requestSeq = 0;
            this.searchTimer = null;

            this.loadData();
        },

        formatError: function(ex) {
            return (ex && (ex.message || ex.error || ex.errorcode || ex.statusText)) || 'Unexpected server error';
        },

        ensureWrappers: function() {
            if (this.container.find('#grades-filters-wrapper').length === 0) {
                this.container.append('<div id="grades-filters-wrapper"></div>');
            }
            if (this.container.find('#dashboard-grades-wrapper').length === 0) {
                this.container.append('<div id="dashboard-grades-wrapper"></div>');
            }
        },

        loadData: function() {
            var self = this;
            this.ensureWrappers();
            this.container.find('#dashboard-grades-wrapper').html(
                '<div class="text-center p-5"><i class="fa fa-spinner fa-spin fa-3x"></i></div>'
            );

            var seq = ++this.requestSeq;
            return Ajax.call([{
                methodname: 'local_smartdashboard_get_cross_course_grades',
                args: {
                    page: 0,
                    perpage: this.perPage,
                    includecourses: true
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
                self.lastFilteredData = response;

                try {
                    self.renderFilters();
                    self.render(response);
                } catch (e) {
                    self.container.find('#dashboard-grades-wrapper').empty().append(
                        $('<div class="alert alert-danger"></div>').text('Render Error: ' + e.message)
                    );
                }
            }).fail(function(ex) {
                if (seq !== self.requestSeq) {
                    return;
                }
                self.container.find('#dashboard-grades-wrapper').empty().append(
                    $('<div class="alert alert-danger"></div>').text('Error loading data: ' + self.formatError(ex))
                );
                Notification.exception(ex);
            });
        },

        getFilterArgs: function(page, perPage, includeCourses) {
            var $filters = this.container.find('#grades-filters-wrapper');
            var courseId = $filters.find('#grades-filter-course').val() || '';
            var catId = $filters.find('#grades-filter-category').val() || '';
            var status = $filters.find('#grades-filter-status').val() || '';
            var search = $.trim($filters.find('#grades-filter-search').val() || '');

            return {
                courseid: courseId ? parseInt(courseId, 10) : 0,
                categoryid: catId ? parseInt(catId, 10) : 0,
                status: status,
                search: search,
                page: page,
                perpage: perPage,
                includecourses: !!includeCourses
            };
        },

        fetchPage: function(resetPage) {
            var self = this;
            this.ensureWrappers();
            if (resetPage) {
                this.currentPage = 0;
            }

            this.container.find('#dashboard-grades-wrapper').html(
                '<div class="text-center p-5"><i class="fa fa-spinner fa-spin fa-3x"></i></div>'
            );

            var seq = ++this.requestSeq;
            var args = this.getFilterArgs(this.currentPage, this.perPage, false);

            return Ajax.call([{
                methodname: 'local_smartdashboard_get_cross_course_grades',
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
                self.lastFilteredData = response;

                self.render(response);
            }).fail(function(ex) {
                if (seq !== self.requestSeq) {
                    return;
                }
                self.container.find('#dashboard-grades-wrapper').empty().append(
                    $('<div class="alert alert-danger"></div>').text('Error loading data: ' + self.formatError(ex))
                );
                Notification.exception(ex);
            });
        },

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

            var html = '<div class="row g-2 mb-3 animate__animated animate__fadeIn">';

            html += '<div class="col-md-6 col-lg-3">';
            html += '<select id="grades-filter-course" class="form-select border-0 shadow-sm">';
            html += '<option value="">All Courses</option>';
            courses.forEach(function(c) {
                html += '<option value="' + Utils.escapeHtml(c.id) + '">' + Utils.escapeHtml(c.name) + '</option>';
            });
            html += '</select></div>';

            html += '<div class="col-md-6 col-lg-3">';
            html += '<select id="grades-filter-category" class="form-select border-0 shadow-sm">';
            html += '<option value="">All Categories</option>';
            for (var catId in categories) {
                html += '<option value="' + Utils.escapeHtml(catId) + '">' +
                    Utils.escapeHtml(categories[catId]) + '</option>';
            }
            html += '</select></div>';

            html += '<div class="col-md-6 col-lg-2">';
            html += '<select id="grades-filter-status" class="form-select border-0 shadow-sm">';
            html += '<option value="">All Statuses</option>';
            html += '<option value="enrolled" selected>Enrolled</option>';
            html += '</select></div>';

            html += '<div class="col-md-6 col-lg-4">';
            html += '<input type="text" id="grades-filter-search" class="form-control border-0 shadow-sm" ';
            html += 'placeholder="Search name or email...">';
            html += '</div>';

            html += '</div>';

            this.container.find('#grades-filters-wrapper').html(html);
            this.container.off('.grades');

            this.container.on('change.grades', '#grades-filter-course, #grades-filter-category, #grades-filter-status',
                function() {
                    self.applyFilters();
                });

            this.container.on('input.grades', '#grades-filter-search', function() {
                clearTimeout(self.searchTimer);
                self.searchTimer = setTimeout(function() {
                    self.applyFilters();
                }, 300);
            });

            this.container.on('click.grades', '#btn-grades-export-csv', function() {
                self.exportToCSV();
            });

            this.container.on('click.grades', '.grades-page-link', function(e) {
                e.preventDefault();
                var targetPage = parseInt($(this).attr('data-page'), 10);
                if (!isNaN(targetPage) && targetPage >= 0 && targetPage !== self.currentPage) {
                    self.currentPage = targetPage;
                    self.fetchPage(false);
                }
            });

            this.container.on('change.grades', '#grades-perpage', function() {
                var newPerPage = parseInt($(this).val(), 10);
                if (!isNaN(newPerPage) && newPerPage > 0) {
                    self.perPage = newPerPage;
                    self.fetchPage(true);
                }
            });
        },

        applyFilters: function() {
            this.fetchPage(true);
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

        buildGradeMap: function(student) {
            var map = {};
            if (student && student.grades) {
                student.grades.forEach(function(g) {
                    map[String(g.courseid)] = g;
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

            var $btn = this.container.find('#btn-grades-export-csv');
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Exporting...');

            var args = this.getFilterArgs(0, EXPORT_ROW_LIMIT, false);
            Ajax.call([{
                methodname: 'local_smartdashboard_get_cross_course_grades',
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
                csv.push(header.join(','));

                students.forEach(function(student) {
                    var gradeMap = self.buildGradeMap(student);
                    var row = [escapeCsv(student.name), escapeCsv(student.email)];

                    visibleCourses.forEach(function(course) {
                        var gradeInfo = gradeMap[String(course.id)];
                        if (gradeInfo && gradeInfo.enrolled) {
                            row.push(escapeCsv(gradeInfo.grade !== '-' ? gradeInfo.grade : 'No Grade'));
                        } else {
                            row.push('Not Enrolled');
                        }
                    });
                    csv.push(row.join(','));
                });
            } else {
                csv.push(['Student Name', 'Email', 'Graded Courses', 'Enrolled Courses', 'Course Grades'].join(','));

                students.forEach(function(student) {
                    var courseGrades = [];
                    var gradedCount = 0;
                    var enrolledCount = 0;

                    if (student.grades) {
                        student.grades.forEach(function(g) {
                            if (g.enrolled) {
                                enrolledCount++;
                            }
                            var course = self.courseMap[String(g.courseid)];
                            var cname = course ? course.name : ('Course #' + g.courseid);
                            if (g.grade && g.grade !== '-') {
                                gradedCount++;
                                courseGrades.push(cname + ': ' + g.grade);
                            } else if (g.enrolled) {
                                courseGrades.push(cname + ': No Grade');
                            }
                        });
                    }

                    csv.push([
                        escapeCsv(student.name),
                        escapeCsv(student.email),
                        gradedCount,
                        enrolledCount,
                        escapeCsv(courseGrades.join('; '))
                    ].join(','));
                });
            }

            var csvString = csv.join('\n');
            var blob = new Blob([csvString], {type: 'text/csv;charset=utf-8;'});
            var url = URL.createObjectURL(blob);
            var link = document.createElement('a');
            link.setAttribute('href', url);
            link.setAttribute('download', 'student_grades_export.csv');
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
                var $wrapper = this.container.find('#dashboard-grades-wrapper');

                if (!data || !data.students || data.students.length === 0) {
                    $wrapper.html('<div class="alert alert-info">No grades data available.</div>');
                    return;
                }

                var self = this;
                var visibleCourses = this.getVisibleCourses(data);
                var totalStudents = (data.totalstudents !== undefined) ? data.totalstudents : data.students.length;
                var showMatrix = visibleCourses.length > 0 && visibleCourses.length <= MATRIX_COURSE_LIMIT;

                var html = '<div id="dashboard-grades-content" class="animate__animated animate__fadeIn">';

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
                html += '<th class="border-0 px-4 py-3">Student Name</th>';

                if (showMatrix) {
                    visibleCourses.forEach(function(course) {
                        var rawName = course.name || 'Course';
                        var displayName = rawName.length > 20 ? rawName.substring(0, 20) + '...' : rawName;
                        html += '<th class="text-center border-0 px-4 py-3" title="' +
                            Utils.escapeHtml(rawName) + '">' + Utils.escapeHtml(displayName) + '</th>';
                    });
                } else {
                    html += '<th class="border-0 px-4 py-3">Course Grades</th>';
                }

                html += '</tr></thead><tbody>';

                data.students.forEach(function(student) {
                    var gradeMap = self.buildGradeMap(student);
                    var rowHtml = '<tr>';
                    rowHtml += '<td class="px-4 py-3">';
                    rowHtml += '<div class="fw-bold text-dark">' + Utils.escapeHtml(student.name || 'Unknown') + '</div>';
                    rowHtml += '<div class="small text-muted">' + Utils.escapeHtml(student.email || '') + '</div>';
                    rowHtml += '</td>';

                    if (showMatrix) {
                        visibleCourses.forEach(function(course) {
                            var gradeInfo = gradeMap[String(course.id)];
                            if (gradeInfo && (gradeInfo.enrolled || (gradeInfo.grade && gradeInfo.grade !== '-'))) {
                                if (gradeInfo.grade === '-') {
                                    rowHtml += '<td class="text-center text-muted">-</td>';
                                } else {
                                    rowHtml += '<td class="text-center fw-bold">' +
                                        Utils.escapeHtml(gradeInfo.grade) + '</td>';
                                }
                            } else {
                                rowHtml += '<td class="text-center"><i class="fa fa-circle-thin text-muted ' +
                                    'opacity-75" title="Not Enrolled"></i></td>';
                            }
                        });
                    } else {
                        rowHtml += '<td class="px-4 py-3">';
                        var sparse = student.grades || [];
                        if (sparse.length === 0) {
                            rowHtml += '<span class="text-muted small">None</span>';
                        } else {
                            var maxBadges = 5;
                            var shown = 0;
                            var hiddenItems = [];
                            sparse.forEach(function(g) {
                                var course = self.courseMap[String(g.courseid)];
                                var cname = course ? course.name : ('Course #' + g.courseid);
                                var hasGrade = g.grade && g.grade !== '-';
                                if (shown < maxBadges) {
                                    var shortName = cname.length > 18 ? cname.substring(0, 18) + '...' : cname;
                                    var pillClass = hasGrade
                                        ? 'bg-primary text-white'
                                        : 'bg-light text-dark border';
                                    rowHtml += '<span class="badge ' + pillClass + ' me-1 mb-1" title="' +
                                        Utils.escapeHtml(cname + ': ' + g.grade) + '">' +
                                        Utils.escapeHtml(shortName + ': ' + g.grade) + '</span>';
                                    shown++;
                                } else {
                                    hiddenItems.push(cname + ': ' + g.grade);
                                }
                            });
                            if (hiddenItems.length > 0) {
                                rowHtml += '<span class="badge bg-secondary mb-1" title="' +
                                    Utils.escapeHtml(hiddenItems.join(', ')) + '">+' +
                                    hiddenItems.length + ' more</span>';
                            }
                        }
                        rowHtml += '</td>';
                    }

                    rowHtml += '</tr>';
                    html += rowHtml;
                });

                html += '</tbody></table></div></div></div>';
                html += this.renderPaginationBar(data.students.length, totalStudents);
                html += '</div>';

                $wrapper.html(html);
            } catch (e) {
                this.ensureWrappers();
                this.container.find('#dashboard-grades-wrapper')
                    .html('<div class="alert alert-danger">Error rendering grades: ' +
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
            html += '<select id="grades-perpage" class="form-select form-select-sm w-auto">';
            [25, 50, 100].forEach(function(size) {
                var sel = (this.perPage === size) ? ' selected' : '';
                html += '<option value="' + size + '"' + sel + '>' + size + ' / page</option>';
            }, this);
            html += '</select></div>';

            if (totalPages > 1) {
                html += '<nav aria-label="Grades pagination"><ul class="pagination pagination-sm mb-0">';
                var prevDisabled = (this.currentPage <= 0) ? ' disabled' : '';
                html += '<li class="page-item' + prevDisabled + '">';
                html += '<a class="page-link grades-page-link" href="#" data-page="' +
                    Math.max(0, this.currentPage - 1) + '">Previous</a></li>';

                var pagesToShow = this.getPageWindow(this.currentPage, totalPages);
                pagesToShow.forEach(function(p) {
                    if (p === '...') {
                        html += '<li class="page-item disabled"><span class="page-link">&hellip;</span></li>';
                    } else {
                        var active = (p === this.currentPage) ? ' active' : '';
                        html += '<li class="page-item' + active + '">';
                        html += '<a class="page-link grades-page-link" href="#" data-page="' + p + '">' +
                            (p + 1) + '</a></li>';
                    }
                }, this);

                var nextDisabled = (this.currentPage >= totalPages - 1) ? ' disabled' : '';
                html += '<li class="page-item' + nextDisabled + '">';
                html += '<a class="page-link grades-page-link" href="#" data-page="' +
                    Math.min(totalPages - 1, this.currentPage + 1) + '">Next</a></li>';
                html += '</ul></nav>';
            }

            html += '<button id="btn-grades-export-csv" class="btn btn-outline-secondary btn-sm">';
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
        }
    };

export const init = (...args) => GradesTracker.init(...args);
export default GradesTracker;
