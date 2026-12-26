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
 * Grading overview AMD module for Smart Dashboard.
 *
 * @module      local_smartdashboard/sections/grading
 * @copyright   2025 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import $ from 'jquery';
import Ajax from 'core/ajax';
import Notification from 'core/notification';
import Utils from 'local_smartdashboard/core/utils';

const GradingTracker = {
    init: function() {
        this.container = $('#section-grading');
        this.content = $('#grading-content');
        this.loadData();
    },

    loadData: function() {
        const self = this;
        this.content.html('<div class="text-center p-5"><i class="fa fa-spinner fa-spin fa-3x"></i></div>');

        return Ajax.call([{
            methodname: 'local_smartdashboard_get_grading_overview',
            args: {}
        }])[0].done(function(response) {
            self.allData = response;
            self.courses = response.courses || [];
            self.renderFilters();
            self.render(self.courses);
        }).fail(function(ex) {
            self.content.empty().append(
                $('<div class="alert alert-danger"></div>').text('Error loading grading data: ' + ex.message)
            );
            Notification.exception(ex);
        });
    },

    renderFilters: function() {
        const self = this;
        // Remove existing filters if any.
        this.container.find('.grading-filters').remove();

        let html = '<div class="row mb-4 grading-filters animate__animated animate__fadeIn">';
        html += '<div class="col-md-4">';
        html += '<select id="grading-filter-course" class="form-select border-0 shadow-sm">';
        html += '<option value="">All Courses</option>';

        // Collect unique courses from the data.
        this.courses.forEach(function(c) {
            html += '<option value="' + Utils.escapeHtml(c.id) + '">' + Utils.escapeHtml(c.fullname) + '</option>';
        });

        html += '</select></div></div>';

        this.container.find('.card-body').prepend(html);

        this.container.find('#grading-filter-course').off('change').on('change', function() {
            self.applyFilters();
        });
    },

    applyFilters: function() {
        const courseId = this.container.find('#grading-filter-course').val();
        let filtered = this.courses;

        if (courseId) {
            filtered = this.courses.filter(function(c) {
                return c.id == courseId;
            });
        }
        this.render(filtered);
    },

    render: function(courses) {
        if (!courses || courses.length === 0) {
            if (this.courses && this.courses.length > 0) {
                this.content.html('<div class="alert alert-info">No assignments found for this filter.</div>');
            } else {
                this.content.html('<div class="alert alert-success">No assignments need grading!</div>');
            }
            return;
        }

        let html = '';

        courses.forEach(function(course) {
            html += '<div class="card mb-3 border-0 shadow-sm animate__animated animate__fadeIn">';
            html += '<div class="card-header bg-transparent fw-bold border-bottom-0">';
            html += '<i class="fa fa-graduation-cap me-2 text-primary"></i>' + Utils.escapeHtml(course.fullname) + '</div>';
            html += '<div class="card-body p-0">';
            html += '<div class="list-group list-group-flush">';

            const assignments = course.assignments;
            if (assignments && assignments.length > 0) {
                assignments.forEach(function(assign) {
                    const gradeUrl = M.cfg.wwwroot + '/mod/assign/view.php?id=' +
                        encodeURIComponent(assign.cmid) + '&action=grading';

                    html += '<div class="list-group-item d-flex justify-content-between align-items-center p-3">';
                    html += '<div>';
                    html += '<h6 class="mb-1"><a href="' + Utils.escapeHtml(gradeUrl) +
                        '" class="text-decoration-none fw-bold">';
                    html += Utils.escapeHtml(assign.name) + '</a></h6>';
                    html += '<small class="text-muted"><i class="fa fa-clock-o me-1"></i> ';
                    html += 'Due: ' + Utils.escapeHtml(assign.duedatestr) + '</small>';
                    html += '</div>';
                    html += '<div class="text-end">';
                    html += '<span class="badge bg-danger rounded-pill fs-6 mb-1">';
                    html += assign.needsgrading + ' to grade</span><br>';
                    html += '<a href="' + gradeUrl + '" class="btn btn-sm btn-outline-primary mt-1">';
                    html += 'Grade Now <i class="fa fa-arrow-right ms-1"></i></a>';

                    // AI Review Drafts button (only if pending reviews exist).
                    if (assign.pendingaireviews > 0) {
                        const trackUrl = M.cfg.wwwroot + '/local/smartgradeai/track.php?id=' + assign.id;
                        html += '<a href="' + trackUrl + '" class="btn btn-sm btn-outline-info mt-1 ms-1">';
                        html += '<i class="fa fa-robot me-1"></i>';
                        html += assign.pendingaireviews + ' AI Review';
                        if (assign.pendingaireviews > 1) {
                            html += 's';
                        }
                        html += ' <i class="fa fa-arrow-right ms-1"></i></a>';
                    }

                    html += '</div>';
                    html += '</div>';
                });
            } else {
                html += '<div class="p-3 text-muted small">No assignments to grade.</div>';
            }

            html += '</div></div></div>';
        });

        this.content.html(html);
    }
};

export const init = (...args) => GradingTracker.init(...args);
export default GradingTracker;
