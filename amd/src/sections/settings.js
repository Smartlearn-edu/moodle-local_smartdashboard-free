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
 * Dashboard settings section module (Free edition).
 *
 * @module      local_smartdashboard/sections/settings
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import $ from 'jquery';
import Ajax from 'core/ajax';
import Notification from 'core/notification';

const DashboardSettings = {
    showHeaderMetrics: true,

    init: function() {
        const self = this;
        this.container = $('#section-settings');

        // Student / User Preferences controls.
        this.container.find('#pref-course-due-all').on('change', function() {
            const isAll = $(this).is(':checked');
            self.container.find('#pref-course-due-limit').prop('disabled', isAll);
        });

        this.container.find('#btn-save-student-preferences').on('click', function() {
            self.saveStudentPreferences();
        });

        // Only initialize & fetch admin dashboard settings if admin controls exist in the DOM.
        if (this.container.find('#btn-save-settings').length === 0) {
            return;
        }

        // Load saved settings from server.
        Ajax.call([{
            methodname: 'local_smartdashboard_get_dashboard_settings',
            args: {}
        }])[0].done(function(response) {
            self.showHeaderMetrics = (response.show_header_metrics !== undefined)
                ? !!response.show_header_metrics
                : true;

            self.container.find('#setting-show-header-metrics').prop('checked', self.showHeaderMetrics);
        }).fail(function() {
            self.showHeaderMetrics = true;
        });

        // Save button.
        this.container.find('#btn-save-settings').on('click', function() {
            self.save();
        });
    },

    saveStudentPreferences: function() {
        const self = this;
        const isAll = this.container.find('#pref-course-due-all').is(':checked');
        let rawVal = parseInt(this.container.find('#pref-course-due-limit').val(), 10);
        if (isNaN(rawVal) || rawVal < 1) {
            rawVal = 5;
        } else if (rawVal > 50) {
            rawVal = 50;
        }
        if (!isAll) {
            this.container.find('#pref-course-due-limit').val(rawVal);
        }
        const limitToSave = isAll ? 0 : rawVal;

        const $btn = this.container.find('#btn-save-student-preferences');
        const $status = this.container.find('#student-prefs-save-status');
        const originalBtnHtml = $btn.html();

        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Saving...');
        $status.text('');

        Ajax.call([{
            methodname: 'local_smartdashboard_save_student_preferences',
            args: {
                course_due_limit: limitToSave
            }
        }])[0].done(function(response) {
            $btn.prop('disabled', false).html(originalBtnHtml);
            $status.html('<i class="fa fa-check text-success me-1"></i> Preferences saved!');
            $status.removeClass('text-danger').addClass('text-success');

            self.applyDueLimitToDOM(response.course_due_limit);

            setTimeout(function() {
                $status.text('');
            }, 3000);
        }).fail(function(ex) {
            $btn.prop('disabled', false).html(originalBtnHtml);
            $status.html('<i class="fa fa-times text-danger me-1"></i> Failed to save.');
            $status.removeClass('text-success').addClass('text-danger');
            Notification.exception(ex);
        });
    },

    applyDueLimitToDOM: function(limit) {
        $('.sd-course-duedates').each(function() {
            const $wrap = $(this);
            const $items = $wrap.find('.sd-duedate-item');
            const total = $items.length;

            $items.each(function() {
                const $item = $(this);
                const idx = parseInt($item.attr('data-due-index') || '0', 10);
                if (limit > 0 && idx >= limit) {
                    $item.addClass('sd-duedate-extra d-none');
                } else {
                    $item.removeClass('sd-duedate-extra d-none');
                }
            });

            const $toggleBtn = $wrap.find('.sd-toggle-due-dates');
            if ($toggleBtn.length) {
                const moreCount = (limit > 0) ? Math.max(0, total - limit) : 0;
                const seeMoreLabel = $toggleBtn.attr('data-see-more-label') || 'See more';
                $toggleBtn.attr('data-expanded', '0');
                $toggleBtn.attr('data-more-count', moreCount);
                $toggleBtn.find('.sd-toggle-due-icon').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                $toggleBtn.find('.sd-toggle-due-text').text(seeMoreLabel + ' (' + moreCount + ')');
                if (moreCount > 0) {
                    $toggleBtn.removeClass('d-none');
                } else {
                    $toggleBtn.addClass('d-none');
                }
            }
        });
    },

    save: function() {
        const self = this;
        const showMetrics = this.container.find('#setting-show-header-metrics').is(':checked');
        const $status = this.container.find('#settings-save-status');
        const $btn = this.container.find('#btn-save-settings');

        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Saving...');
        $status.text('');

        Ajax.call([{
            methodname: 'local_smartdashboard_save_dashboard_settings',
            args: {
                show_header_metrics: showMetrics
            }
        }])[0].done(function(response) {
            self.showHeaderMetrics = (response.show_header_metrics !== undefined)
                ? !!response.show_header_metrics
                : showMetrics;
            $btn.prop('disabled', false).html('<i class="fa fa-save me-1"></i> Save Settings');
            $status.html('<i class="fa fa-check text-success me-1"></i> Settings saved!');
            $status.removeClass('text-danger').addClass('text-success');

            if (self.showHeaderMetrics) {
                $('#header-metric-cards').show();
            } else {
                $('#header-metric-cards').hide();
            }

            setTimeout(function() {
                $status.text('');
            }, 3000);
        }).fail(function(ex) {
            $btn.prop('disabled', false).html('<i class="fa fa-save me-1"></i> Save Settings');
            $status.html('<i class="fa fa-times text-danger me-1"></i> Failed to save.');
            $status.removeClass('text-success').addClass('text-danger');
            Notification.exception(ex);
        });
    }
};

export const init = (...args) => DashboardSettings.init(...args);
export default DashboardSettings;
