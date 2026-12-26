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
 * AMD module for student grade details (Free edition).
 *
 * @module     local_smartdashboard/grade_details
 * @copyright  2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import $ from 'jquery';
import Ajax from 'core/ajax';
import Str from 'core/str';
import Utils from 'local_smartdashboard/core/utils';

let initialized = false;

const GradeDetailsModule = {
    init: function() {
        if (initialized) {
            return;
        }
        initialized = true;

        var unknownErrorText = 'Unknown error occurred';
        var commErrorText = 'Communication Error';
        var loadingGradesText = 'Loading...';

        var stringPromise = Str.get_strings([
            {key: 'communicationerror', component: 'local_smartdashboard'},
            {key: 'unknownerror', component: 'local_smartdashboard'},
            {key: 'loading', component: 'local_smartdashboard'}
        ]);

        var loadGradeDetails = function() {
            var $section = $('#section-grade-details');
            var $gradesContainer = $('#inline-grades-container');
            var userid = parseInt($section.attr('data-userid'), 10) || 0;

            if ($gradesContainer.length) {
                $gradesContainer.html(
                    '<div class="text-center p-5 text-muted">' +
                    '<i class="fa fa-spinner fa-spin fa-2x mb-2"></i>' +
                    '<div>' + Utils.escapeHtml(loadingGradesText) + '</div></div>'
                );
            }

            Ajax.call([{
                methodname: 'local_smartdashboard_get_student_grade_details',
                args: {userid: userid}
            }])[0].done(function(response) {
                if ($gradesContainer.length) {
                    $gradesContainer.html(response.inlinegrades || '');
                }
            }).fail(function(ex) {
                var msg = (ex && (ex.message || ex.error)) ? (ex.message || ex.error) : unknownErrorText;
                if ($gradesContainer.length) {
                    $gradesContainer.empty().append(
                        $('<div class="alert alert-danger"></div>').text(commErrorText + ': ' + msg)
                    );
                }
            });
        };

        stringPromise.done(function(strings) {
            commErrorText = strings[0];
            unknownErrorText = strings[1];
            loadingGradesText = strings[2];
        }).fail(function() {
            // Fall back to default labels when string loading fails.
        }).always(function() {
            loadGradeDetails();
        });
    }
};

export const init = (...args) => GradeDetailsModule.init(...args);
export default GradeDetailsModule;
