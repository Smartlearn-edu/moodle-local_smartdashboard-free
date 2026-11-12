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
 * Dashboard settings section module.
 *
 * @module      local_smartdashboard/sections/settings
 * @copyright   2025 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define(['jquery', 'core/ajax', 'core/notification'], function($, Ajax, Notification) {
    var DashboardSettings = {
        paymentMode: 'actual', // Default
        hideCurrency: false, // Default

        init: function() {
            var self = this;
            this.container = $('#section-settings');

            // Student / User Preferences controls
            this.container.find('#pref-course-due-all').on('change', function() {
                var isAll = $(this).is(':checked');
                self.container.find('#pref-course-due-limit').prop('disabled', isAll);
            });

            this.container.find('#btn-save-student-preferences').on('click', function() {
                self.saveStudentPreferences();
            });

            // Only initialize & fetch admin dashboard settings if admin controls exist in the DOM
            if (this.container.find('#btn-save-settings').length === 0) {
                return;
            }

            // Show/hide estimated options based on radio selection
            this.container.find('input[name="payment_mode"]').on('change', function() {
                if ($(this).val() === 'estimated') {
                    self.container.find('#estimated-options').show();
                } else {
                    self.container.find('#estimated-options').hide();
                }
            });

            // Load saved settings from server
            Ajax.call([{
                methodname: 'local_smartdashboard_get_dashboard_settings',
                args: {}
            }])[0].done(function(response) {
                self.paymentMode = response.payment_mode || 'actual';
                self.hideCurrency = !!response.hide_currency;
                // Set the radio button
                self.container.find('input[name="payment_mode"][value="' + self.paymentMode + '"]').prop('checked', true);
                // Set the checkbox
                self.container.find('#setting-hide-currency').prop('checked', self.hideCurrency);
                // Show/hide estimated options
                if (self.paymentMode === 'estimated') {
                    self.container.find('#estimated-options').show();
                } else {
                    self.container.find('#estimated-options').hide();
                }
            }).fail(function() {
                // Use defaults if loading fails
                self.paymentMode = 'actual';
                self.hideCurrency = false;
                self.container.find('#estimated-options').hide();
            });

            // Save button
            this.container.find('#btn-save-settings').on('click', function() {
                self.save();
            });
        },

        saveStudentPreferences: function() {
            var self = this;
            var isAll = this.container.find('#pref-course-due-all').is(':checked');
            var rawVal = parseInt(this.container.find('#pref-course-due-limit').val(), 10);
            if (isNaN(rawVal) || rawVal < 1) {
                rawVal = 5;
            } else if (rawVal > 50) {
                rawVal = 50;
            }
            if (!isAll) {
                this.container.find('#pref-course-due-limit').val(rawVal);
            }
            var limitToSave = isAll ? 0 : rawVal;

            var $btn = this.container.find('#btn-save-student-preferences');
            var $status = this.container.find('#student-prefs-save-status');
            var originalBtnHtml = $btn.html();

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
                var $wrap = $(this);
                var $items = $wrap.find('.sd-duedate-item');
                var total = $items.length;

                $items.each(function() {
                    var $item = $(this);
                    var idx = parseInt($item.attr('data-due-index') || '0', 10);
                    if (limit > 0 && idx >= limit) {
                        $item.addClass('sd-duedate-extra d-none');
                    } else {
                        $item.removeClass('sd-duedate-extra d-none');
                    }
                });

                var $toggleBtn = $wrap.find('.sd-toggle-due-dates');
                if ($toggleBtn.length) {
                    var moreCount = (limit > 0) ? Math.max(0, total - limit) : 0;
                    var seeMoreLabel = $toggleBtn.attr('data-see-more-label') || 'See more';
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
            var self = this;
            var mode = this.container.find('input[name="payment_mode"]:checked').val() || 'actual';
            var hideCurr = this.container.find('#setting-hide-currency').is(':checked');
            var $status = this.container.find('#settings-save-status');
            var $btn = this.container.find('#btn-save-settings');

            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Saving...');
            $status.text('');

            Ajax.call([{
                methodname: 'local_smartdashboard_save_dashboard_settings',
                args: {
                    payment_mode: mode,
                    hide_currency: hideCurr
                }
            }])[0].done(function(response) {
                self.paymentMode = response.payment_mode;
                self.hideCurrency = !!response.hide_currency;
                $btn.prop('disabled', false).html('<i class="fa fa-save me-1"></i> Save Settings');
                $status.html('<i class="fa fa-check text-success me-1"></i> Settings saved!');
                $status.removeClass('text-danger').addClass('text-success');

                // Reset PaymentAnalytics loaded state so it re-fetches with new mode
                $('#section-payments').data('loaded', false);

                setTimeout(function() {
                    $status.text('');
                }, 3000);
            }).fail(function(ex) {
                $btn.prop('disabled', false).html('<i class="fa fa-save me-1"></i> Save Settings');
                $status.html('<i class="fa fa-times text-danger me-1"></i> Failed to save.');
                $status.removeClass('text-success').addClass('text-danger');
                Notification.exception(ex);
            });
        },

        getPaymentMode: function() {
            return this.paymentMode;
        },

        getHideCurrency: function() {
            return this.paymentMode === 'estimated' && this.hideCurrency;
        }
    };


    return DashboardSettings;
});