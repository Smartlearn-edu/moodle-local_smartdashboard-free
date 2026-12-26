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
 * Language strings for Smart Dashboard.
 *
 * @package     local_smartdashboard
 * @copyright   2025 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['pluginname'] = 'Smart Dashboard';
$string['smartdashboard:view'] = 'View the Smart Dashboard';
$string['mycourses'] = 'My Courses';
$string['nocourses'] = 'You are not teaching any courses yet.';
$string['gotocourse'] = 'Go to Course';
$string['students'] = 'students';
$string['enrollments'] = 'Enrollments';
$string['activities'] = 'Activities';
$string['needsgrading'] = 'Submission(s) to grade';
$string['section_overview'] = 'Overview';
$string['section_grading'] = 'Grading';
$string['section_progress'] = 'Student Progress';
$string['section_analytics'] = 'Analytics';
$string['section_settings'] = 'Settings';

// Student Dashboard Settings.
$string['student_icons_heading'] = 'Student Dashboard Icons';
$string['student_icons_desc'] = 'Configure the icons displayed on the student dashboard welcome banner.';
$string['icon_heading'] = 'Icon {$a}';
$string['icon_name'] = 'Icon Name';
$string['icon_class'] = 'Icon Class (FontAwesome)';
$string['icon_class_desc'] = 'e.g. "fa-book", "fa-graduation-cap"';
$string['icon_url'] = 'Link URL';
$string['welcomebackstudent'] = 'Welcome back, {$a}!';

// Dashboard Replacement Settings.
$string['redirect_heading'] = 'Dashboard Replacement';
$string['redirect_desc'] = 'Configure whether the Smart Dashboard replaces the default Moodle dashboard for specific roles.';
$string['enabledirect'] = 'Enable Dashboard Replacement';
$string['enabledirect_desc'] = 'If enabled, users with selected roles visiting the default dashboard will be redirected here.';
$string['redirectroles'] = 'Roles to Redirect';
$string['redirectroles_desc'] = 'Select the roles that should be redirected to the Smart Dashboard. Users with ANY of these roles in ANY context will be affected.';
$string['redirectadmins'] = 'Redirect Site Administrators';
$string['redirectadmins_desc'] = 'Should Site Administrators also be redirected?';

// Appearance Settings.
$string['appearance_heading'] = 'Appearance';
$string['appearance_desc'] = 'Customize the visual appearance of the Smart Dashboard.';

// Course Catalog Settings.
$string['catalog_heading'] = 'Course Catalog';
$string['catalog_heading_desc'] = 'Configuration for the course catalog displayed on user dashboards.';
$string['showsitecatalog'] = 'Show course catalog when not enrolled';
$string['showsitecatalog_desc'] = 'If enabled, students who are not enrolled in any courses will see an "Explore Courses" catalog to browse and discover courses. If disabled, an empty state message will be displayed instead.';
$string['thememode'] = 'Color Mode';
$string['thememode_desc'] = 'Choose the color mode for the dashboard. Use "Light" if your Moodle theme has a light background, or "Dark" for dark-themed sites.';
$string['thememode_dark'] = 'Dark Mode';
$string['thememode_light'] = 'Light Mode';
$string['todays_agenda'] = 'Today\'s Agenda';
$string['payment_calc_mode'] = 'Payment Calculation Mode';
$string['payment_calc_mode_desc'] = 'Choose how the payment analytics calculates revenue and student counts.';
$string['save_settings'] = 'Save Settings';
$string['latest_announcements'] = 'Latest Announcements';
$string['dont_show_again'] = 'Don\'t show this again';
$string['close'] = 'Close';
$string['magic_reports_title'] = 'Magic Reports (AI Analysis)';
$string['magic_reports_desc'] = 'Ask questions about your data in plain English, and the AI will generate the report for you.';
$string['saved_reports'] = 'Saved Reports';
$string['loading'] = 'Loading...';
$string['ask_a_question'] = 'Ask a question';
$string['generate'] = 'Generate';
$string['result'] = 'Result';
$string['save_report'] = 'Save Report';
$string['assignments_needing_grading'] = 'Assignments Needing Grading';
$string['student_welcome_sub'] = 'Here is your progress and resources.';
$string['welcome_back'] = 'Welcome back!';
$string['teacher_welcome_sub'] = 'Here are the courses you are teaching. Track student progress, grading, and engagement insights.';
$string['parent_welcome_sub'] = 'Here you can monitor your mentees\' progress and activities.';
$string['parent_mentees_title'] = 'Your Mentees';
$string['parent_overall_performance'] = 'Overall Performance';
$string['parent_upcoming_deadlines'] = 'Upcoming Deadlines';
$string['parent_recent_results'] = 'Recent Results';
$string['parent_no_data'] = 'No data available';
$string['parent_no_mentees'] = 'No active mentees are currently linked to your account.';
$string['parent_view_calendar'] = 'View Calendar';
$string['parent_average_grade'] = 'Average Grade';
$string['saving'] = 'Saving...';
$string['filter_by_cat'] = 'Filter by Category';
$string['select_category'] = 'Select a category...';
$string['show_courses'] = 'Show Courses';
$string['total_enrollments'] = 'Total Enrollments';
$string['direct_sum'] = 'Direct Sum';
$string['unique_students'] = 'Unique Students';
$string['subcategories'] = 'Subcategories';
$string['courses'] = 'Courses';
$string['select_category_to_view'] = 'Please select a category and click "Show Courses" to view data.';
$string['select_category_to_filter'] = 'Select a specific category to filter results.';
$string['no_courses_found'] = 'No courses found matching your selection.';
$string['dashboard'] = 'Dashboard';
$string['overview'] = 'Overview';
$string['risk'] = 'Risk Details';
$string['detailed'] = 'Detailed';
$string['grades_overview'] = 'Grades Overview';
$string['payments'] = 'Payments';
$string['magic_reports'] = 'Magic Reports';
$string['payment_analytics'] = 'Payment Analytics';
$string['time_range'] = 'Time Range';
$string['all_time'] = 'All Time';
$string['today'] = 'Today';
$string['past_7_days'] = 'Past 7 Days';
$string['past_30_days'] = 'Past 30 Days';
$string['past_year'] = 'Past Year';
$string['custom_range'] = 'Custom Range';
$string['from'] = 'From';
$string['to'] = 'To';
$string['category'] = 'Category';
$string['system_analytics'] = 'System Analytics';
$string['student_grades_will_appear'] = 'Student grades will appear here.';
$string['no_pending_tasks'] = 'You have no pending tasks or adaptive study plans for today.';
$string['caught_up'] = 'You\'re all caught up!';
$string['due_today'] = 'Due Today';
$string['go_to_course'] = 'Go to Course';
$string['role_student'] = 'Student';
$string['role_teacher'] = 'Teacher';
$string['role_parent'] = 'Parent';
$string['parent_terminology'] = 'Parent Terminology';
$string['parent_terminology_desc'] = 'Select the word used to describe the Parent/Mentor role in the dashboard.';
$string['term_parent'] = 'Parent';
$string['term_mentor'] = 'Mentor';
$string['term_partner'] = 'Partner';
$string['term_supervisor'] = 'Academic Supervisor';
$string['term_guardian'] = 'Guardian';
$string['term_sponsor'] = 'Sponsor';
// Privacy API Strings — Reports table.
$string['privacy:metadata:reports'] = 'Saved custom AI-generated reports created by the user.';
$string['privacy:metadata:reports:userid'] = 'The user who created the report.';
$string['privacy:metadata:reports:title'] = 'The name of the saved report.';
$string['privacy:metadata:reports:description'] = 'Optional description or the original AI prompt.';
$string['privacy:metadata:reports:sql_query'] = 'The SQL query generated for the report.';
$string['privacy:metadata:reports:timecreated'] = 'The time the report was created.';
$string['privacy:metadata:reports:timemodified'] = 'The time the report was last modified.';
$string['privacy:metadata:preference:dismissed_announcements'] = 'Stores the IDs of dashboard announcements that the user has dismissed.';

// Privacy API Strings — Risk table.
$string['privacy:metadata:risk'] = 'At-risk student score snapshots calculated daily by the risk engine.';
$string['privacy:metadata:risk:userid'] = 'The student whose risk was evaluated.';
$string['privacy:metadata:risk:courseid'] = 'The course context for the risk evaluation.';
$string['privacy:metadata:risk:riskscore'] = 'The calculated risk score (0-100).';
$string['privacy:metadata:risk:risklevel'] = 'The risk classification (low, medium, or high).';
$string['privacy:metadata:risk:timecreated'] = 'The time the risk snapshot was calculated.';

// Privacy API Strings — n8n external data link.
$string['privacy:metadata:n8n'] = 'At-risk student data may be sent to an external n8n workflow webhook configured by the administrator.';
$string['privacy:metadata:n8n:userid'] = 'The user ID of the at-risk student.';
$string['privacy:metadata:n8n:courseid'] = 'The course ID related to the risk alert.';
$string['privacy:metadata:n8n:riskscore'] = 'The risk score sent to the external webhook.';

// Privacy API Strings — AI Grades table.
$string['privacy:metadata:ai_grades'] = 'Historical AI analysis and feedback for student grades.';
$string['privacy:metadata:ai_grades:userid'] = 'The student whose grades were analyzed.';
$string['privacy:metadata:ai_grades:report_html'] = 'The AI-generated feedback and recommendations HTML.';
$string['privacy:metadata:ai_grades:timecreated'] = 'The timestamp when the analysis was generated.';

// At-Risk Student Alert System.
$string['task_calculate_risk'] = 'Calculate at-risk student scores';
$string['risk_heading'] = 'At-Risk Student Alerts';
$string['risk_heading_desc'] = 'Configure the at-risk student early warning system. The risk engine runs daily and scores each student based on the weighted criteria below. Teachers are automatically notified when a student becomes high-risk.';
$string['n8n_webhook_url'] = 'n8n Webhook URL';
$string['n8n_webhook_url_desc'] = 'The URL to your n8n workflow webhook for sending at-risk student data.';
$string['n8n_webhook_token'] = 'n8n Webhook Token';
$string['n8n_webhook_token_desc'] = 'Optional Bearer token for authenticating with your n8n webhook.';
$string['risk_max_inactive_days'] = 'Max inactive days';
$string['risk_max_inactive_days_desc'] = 'Number of days of inactivity before the login risk score reaches 100%. Default: 14 days.';
$string['risk_weight_login'] = 'Weight: Login recency';
$string['risk_weight_completion'] = 'Weight: Course completion';
$string['risk_weight_grade'] = 'Weight: Course grade';
$string['risk_weight_overdue'] = 'Weight: Overdue activities';
$string['risk_weight_adaptiveplan'] = 'Weight: Adaptive plan compliance';
$string['risk_weight_desc'] = 'Relative weight for this criterion (values are normalized to 100%). Default: 20.';
$string['risk_weight_adaptiveplan_desc'] = 'Relative weight for adaptive plan compliance. Automatically redistributed if mod_adaptiveplan is not installed. Default: 20.';
$string['risk_alert_subject'] = 'At-Risk Alert: {$a} needs attention';
$string['risk_alert_body'] = 'Student {$a->studentname} has been flagged as at-risk in the course "{$a->coursename}" with a risk score of {$a->riskscore}%.

Please check on this student\'s progress and consider reaching out to offer support.

View the dashboard for more details.';
$string['risk_alert_body_html'] = '<p><strong>Student {$a->studentname}</strong> has been flagged as <span style="color:#dc3545;font-weight:bold;">at-risk</span> in the course "<strong>{$a->coursename}</strong>" with a risk score of <strong>{$a->riskscore}%</strong>.</p><p>Please check on this student\'s progress and consider reaching out to offer support.</p>';
$string['risk_alert_small'] = '{$a->studentname} is at-risk in {$a->coursename}';
$string['risk_level_low'] = 'On Track';
$string['risk_level_medium'] = 'Monitor';
$string['risk_level_high'] = 'At Risk';
$string['risk_score'] = 'Risk Score';
$string['risk_no_data'] = 'Risk data not yet available. The system calculates risk scores daily.';
$string['messageprovider:risk_alert'] = 'At-risk student notifications';

// Subplugin definition strings.
$string['subplugintype_smartdashboardrule'] = 'Smart Dashboard Risk Rule';
$string['subplugintype_smartdashboardrule_plural'] = 'Smart Dashboard Risk Rules';

// Mobile App Support.
$string['mobile_no_data'] = 'No data available. Pull down to refresh.';
$string['at_risk_students'] = 'At-Risk Students';
$string['risk_high'] = 'High Risk';
$string['risk_medium'] = 'Medium Risk';
$string['risk_low'] = 'Low Risk';
$string['grading_pending'] = 'Grading Pending';
$string['total_students'] = 'Total Students';
$string['total_courses'] = 'Total Courses';
$string['due_date'] = 'Due';

// Error messages (Issue 8: replacing hard-coded strings).
$string['error_access_denied'] = 'Access denied';
$string['error_webhook_not_configured'] = 'n8n Webhook URL is not configured.';
$string['error_invalid_json'] = 'Invalid JSON payload.';
$string['error_invalid_action'] = 'Invalid action';
$string['error_n8n_error'] = 'n8n Error: {$a}';
$string['success_data_sent'] = 'Data successfully sent to n8n!';
$string['student_count_display'] = 'Student count display';

// Strings for overview tooltips.
$string['direct_sum_tooltip'] = 'Sum of students in all courses (includes duplicates)';
$string['unique_students_tooltip'] = 'Count of unique students (no duplicates)';

// Strings for magic reports.
$string['magic_prompt_placeholder'] = 'e.g. Show me the top 5 courses with lowest completion rates...';
$string['magic_ai_description'] = 'Using AI to translate natural language into SQL queries.';
$string['show_generated_sql'] = 'Show generated SQL';

// Chart title strings for payment analytics.
$string['chart_revenue_distribution'] = 'Revenue Distribution';
$string['chart_students_revenue_category'] = 'Students & Revenue per Category';

// Student Overview strings.
$string['student_my_courses'] = 'My Courses';
$string['student_upcoming_deadlines'] = 'Upcoming Deadlines';
$string['student_my_grades'] = 'My Grades';
$string['student_overall_average'] = 'Overall Average';
$string['student_complete'] = 'complete';
$string['student_no_deadlines'] = 'No upcoming deadlines — you\'re all caught up!';
$string['student_no_grades'] = 'No grades available yet.';
$string['student_no_courses'] = 'You are not enrolled in any courses.';
$string['student_no_courses_desc'] = 'Once you are enrolled in a course, it will appear here on your dashboard.';
$string['student_no_progress'] = 'Not tracked';
$string['student_due_soon'] = 'In {$a} days';
$string['student_view_course'] = 'View Course';
$string['student_course_progress'] = 'Course Progress';
$string['student_active_courses'] = 'Active';
$string['student_next_deadline'] = 'Next Deadline';
$string['student_recent_feedback'] = 'Recent Feedback';
$string['student_no_feedback'] = 'No recent feedback available.';
$string['student_none'] = 'None';
$string['student_my_badges'] = 'My Latest Badges';
$string['student_no_badges'] = 'You haven\'t earned any badges yet. Keep up the good work!';

// Course expiry and enrollment strings.
$string['showcourseexpiry'] = 'Show course end date and expiration alerts';
$string['showcourseexpiry_desc'] = 'Display course enrolment expiration / end date on student course cards and show an alert banner when courses are near expiration.';
$string['course_ends_on'] = 'Ends: {$a}';
$string['course_ends_countdown'] = 'Ends: {$a->date} ({$a->days} days left)';
$string['course_ends_today'] = 'Ends: {$a} (Today)';
$string['course_ends_one_day'] = 'Ends: {$a} (1 day left)';
$string['course_expiring_alert_title'] = 'Course Access Expiring Soon';
$string['course_expiring_alert_desc'] = 'You have course enrolments approaching expiration. Please complete your coursework before access ends.';
$string['access_expires_soon'] = 'Expiring soon';
$string['student_expired_courses'] = 'Expired';
$string['student_no_expired_courses'] = 'No expired courses.';
$string['student_no_active_courses'] = 'No active courses currently enrolled.';
$string['course_expired_on'] = 'Expired on {$a}';
$string['course_enrolment_ended'] = 'Enrolment ended';
$string['course_status_expired'] = 'Expired';
$string['student_expiring_soon_courses'] = 'Expiring Soon';
$string['student_no_expiring_courses'] = 'No courses expiring soon.';

// Payments navigation settings.
$string['payments_heading'] = 'Payment & Revenue Analytics';
$string['payments_heading_desc'] = 'Configure payment tracking and visibility of the revenue analytics tab in the dashboard.';
$string['showpayments'] = 'Show payments in dashboard navigation';
$string['showpayments_desc'] = 'Display the Payments section in the dashboard sidebar navigation for site administrators. When disabled, or when no active payment accounts are configured on the site, the Payments tab will be automatically hidden.';

// Header metrics settings and labels.
$string['headermetrics_heading'] = 'Header Summary Metrics';
$string['headermetrics_heading_desc'] = 'Configure the visibility of top banner metric cards (Grade Avg, Active Courses, and Streak).';
$string['showheadermetrics'] = 'Show header metric cards';
$string['showheadermetrics_desc'] = 'Display the summary metric cards (Grade Average, Active Courses, and Study Streak) in the top dashboard banner. When disabled, these cards will be completely hidden.';
$string['grade_avg'] = 'Grade Avg:';
$string['courses_label'] = 'Courses:';
$string['active_label'] = 'Active';
$string['streak_label'] = 'Streak:';
$string['days_label'] = 'days';



// Strings ported from report_studentgrades.
$string['studentgrades:view'] = 'View student course grades report';
$string['studentgrades:viewall'] = 'View all users\' course grades reports';
$string['selectuser'] = 'Select user';
$string['exporthtml'] = 'Export as HTML';
$string['includedescription'] = 'Include Description';
$string['nousers'] = 'No users found';
$string['student_nocourses'] = 'Student is not enrolled in any courses';
$string['user'] = 'Student';
$string['reportdate'] = 'Report date';
$string['coursename'] = 'Course';
$string['gradeitem'] = 'Grade item';
$string['grade'] = 'Grade';
$string['range'] = 'Range';
$string['percentage'] = 'Percentage';
$string['total'] = 'Total';
$string['coursetotal'] = 'Course Total';
$string['overallsummary'] = 'Overall Summary';
$string['totalcourses'] = 'Total Courses';
$string['viewmygrades'] = 'View My Grades';
$string['exportmygrades'] = 'Export My Grades';
// Added for marketplace compliance.
$string['nocontenttoexport'] = 'No content to export.';
$string['filtergrades'] = 'Filter Grades';
$string['allcourses'] = 'All Courses';
$string['categorysearch'] = 'Category / Search';
$string['typetofilter'] = 'Type to filter...';
$string['analyzeandemail'] = 'Analyze & Email Me';
$string['dailylimitreached'] = 'Daily limit reached. Please wait {$a} minute(s) before generating a new analysis.';
$string['viewanalysisnow'] = 'View Analysis Now';
$string['generatinganalysis'] = 'Generating Analysis...';
$string['talkingtocoreai'] = 'Talking to Moodle AI...';
$string['aianalysisresult'] = 'AI Analysis Result';
$string['downloadpdf'] = 'Download PDF';
$string['communicationerror'] = 'Communication Error';
$string['analysishistory'] = 'Analysis History';
$string['defaultprompt'] = "You are an educational AI assistant. Analyze the following student performance data. The data includes course descriptions, activities, max grades, student grades, and activity descriptions. Provide a constructive analysis of the student\'s strengths and areas for improvement based on this data.";
$string['privacy:metadata:userid'] = 'The user ID.';
$string['privacy:metadata:grades'] = 'The user\'s grades data.';
$string['privacy:metadata:n8n_webhook_summary'] = 'Grades data is sent to the n8n webhook for AI analysis.';
$string['permissiondenied'] = 'Permission Denied. You are logged in as User ID: {$a->currentuserid} but requested data for User ID: {$a->userid}. Appropriate capability or linked parent account required.';
$string['airesponsesuccessnocontent'] = 'AI Response success but no content. Raw data: {$a}';
$string['aiprovidererror'] = 'AI Provider Error: {$a}';
$string['errorinitializingai'] = 'Error initializing AI action: {$a}';
$string['aimockresponse'] = 'AI System Response: Hello! I received your message. (Moodle Core AI classes not detected, showing mock response)';
$string['generalerror'] = 'Error: {$a}';
$string['invalidaction'] = 'Invalid action';
$string['success'] = 'Success';
$string['unknownerror'] = 'Unknown error occurred';
$string['aiconfigmissing'] = 'AI Configuration (Webhook URL) not found in Student Grades Report settings.';
$string['analysisrequestsent'] = 'Analysis request sent successfully!';
$string['failedtosenddata'] = 'Failed to send data. HTTP Code: {$a->code} Response: {$a->response}';
// Color Settings.
$string['colorsettings'] = 'Color Settings';
$string['colorsettingsdesc'] = 'Customize the colors used in the HTML export grade reports. These settings allow you to match your institution\'s branding and improve visual accessibility.';
// Header Colors.
$string['headerprimarycolor'] = 'Header Primary Color';
$string['headerprimarycolordesc'] = 'Primary color for the report header gradient background';
$string['headersecondarycolor'] = 'Header Secondary Color';
$string['headersecondarycolordesc'] = 'Secondary color for the report header gradient background';
$string['headertextcolor'] = 'Header Text Color';
$string['headertextcolordesc'] = 'Text color for the report header';
// Grade Performance Colors.
$string['gradeexcellentcolor'] = 'Excellent Grade Color';
$string['gradeexcellentcolordesc'] = 'Color for excellent grade performance indicators';
$string['gradegoodcolor'] = 'Good Grade Color';
$string['gradegoodcolordesc'] = 'Color for good grade performance indicators';
$string['gradeaveragecolor'] = 'Average Grade Color';
$string['gradeaveragecolordesc'] = 'Color for average grade performance indicators';
$string['gradepoorcolor'] = 'Poor Grade Color';
$string['gradepoorcolordesc'] = 'Color for poor grade performance indicators';
// Table Colors.
$string['tablebordercolor'] = 'Table Border Color';
$string['tablebordercolordesc'] = 'Color for table borders and cell separators';
$string['rowalternatecolor'] = 'Row Alternate Color';
$string['rowalternatecolordesc'] = 'Background color for alternating table rows';
$string['rowhovercolor'] = 'Row Hover Color';
$string['rowhovercolordesc'] = 'Background color when hovering over table rows';
// Category Colors.
$string['categoryprimarycolor'] = 'Category Primary Color';
$string['categoryprimarycolordesc'] = 'Primary color for category row gradient background';
$string['categorysecondarycolor'] = 'Category Secondary Color';
$string['categorysecondarycolordesc'] = 'Secondary color for category row gradient background';
// Total Row Colors.
$string['categorytotalprimarycolor'] = 'Category Total Primary Color';
$string['categorytotalprimarycolordesc'] = 'Primary color for category total row gradient background';
$string['categorytotalsecondarycolor'] = 'Category Total Secondary Color';
$string['categorytotalsecondarycolordesc'] = 'Secondary color for category total row gradient background';
$string['coursetotalprimarycolor'] = 'Course Total Primary Color';
$string['coursetotalprimarycolordesc'] = 'Primary color for course total row gradient background';
$string['coursetotalsecondarycolor'] = 'Course Total Secondary Color';
$string['coursetotalsecondarycolordesc'] = 'Secondary color for course total row gradient background';
// Grade Value Colors.
$string['gradevaluecolor'] = 'Grade Value Text Color';
$string['gradevaluecolordesc'] = 'Text color for grade values';
$string['gradevaluebgcolor'] = 'Grade Value Background Color';
$string['gradevaluebgcolordesc'] = 'Background color for grade value cells';
$string['percentagecolor'] = 'Percentage Text Color';
$string['percentagecolordesc'] = 'Text color for percentage values';
$string['percentagebgcolor'] = 'Percentage Background Color';
$string['percentagebgcolordesc'] = 'Background color for percentage cells';
// AI Settings.
$string['aisettings'] = 'AI Analysis Settings';
$string['aisettingsdesc'] = 'Configure the integration with external AI services via n8n.';
$string['enableemailanalysis'] = 'Enable Analysis via Email';
$string['enableemailanalysisdesc'] = 'Allow users to request an analysis report sent to their email.';
$string['enableinstantanalysis'] = 'Enable Instant Analysis';
$string['enableinstantanalysisdesc'] = 'Allow users to view an analysis report instantly in a modal window.';
$string['webhookurl'] = 'n8n Webhook URL';
$string['webhookurldesc'] = 'The URL of the n8n webhook that will process the student grade data.';
$string['token'] = 'n8n Webhook Token';
$string['tokendesc'] = 'Secure token for authentication with the n8n webhook (sent in headers).';
$string['aiprompt'] = 'AI Analysis Prompt';
$string['aipromptdesc'] = 'The prompt sent to the AI along with the student data. Customize this to change the tone or focus of the analysis.';
$string['aicooldown'] = 'Analysis Cooldown (Minutes)';
$string['aicooldowndesc'] = 'Minimum time in minutes between analysis requests for critical data saving. Set to 0 to disable.';
// Reset Information.
$string['resetcolorsheading'] = 'Reset Colors';
$string['resetcolorsdesc'] = 'To reset all colors to their default values, clear each color field and save the settings. The plugin will automatically use the default color scheme.';

// Parent Requests & Parent Portal Integration.
$string['parent_requests'] = 'Parent Requests';
$string['parent_requests_heading'] = 'Parent Requests & Absence Reviews';
$string['tab_absences'] = 'Absence Notices';
$string['tab_inquiries'] = 'Parent Inquiries';
$string['filter_all'] = 'All Requests';
$string['filter_pending'] = 'Pending Only';
$string['action_approve'] = 'Approve';
$string['action_acknowledge'] = 'Acknowledge';
$string['action_decline'] = 'Decline';
$string['action_reply'] = 'Reply';
$string['send_reply'] = 'Send Reply';
$string['reply_placeholder'] = 'Type your response to the parent here...';
$string['no_absences'] = 'No absence requests found for your courses.';
$string['no_inquiries'] = 'No parent inquiries found.';
$string['student'] = 'Student';
$string['parent'] = 'Parent';
$string['course'] = 'Course';
$string['date_range'] = 'Date Range';
$string['reason'] = 'Reason';
$string['details'] = 'Details';
$string['status'] = 'Status';
$string['status_submitted'] = 'Under Review';
$string['status_approved'] = 'Approved';
$string['status_acknowledged'] = 'Acknowledged';
$string['status_rejected'] = 'Declined';
$string['status_pending'] = 'Pending Reply';
$string['status_replied'] = 'Replied';
$string['request_success'] = 'Request status updated successfully.';
$string['reply_success'] = 'Reply sent successfully.';
$string['teacher_notes_prompt'] = 'Optional note to parent (e.g. makeup work instructions):';
$string['open_parentportal'] = 'Open Full Parent Portal';

// Student sidebar widget sections.
$string['grades_summary'] = 'Grades Summary';
$string['study_activity'] = 'Study Activity';
$string['past_7_days_actions'] = 'Past 7 Days (Learning Actions)';
$string['actions_count'] = '{$a} actions';
$string['day_streak'] = '{$a} Day Streak';
$string['consecutive_days_active'] = '{$a} consecutive days active';

// Custom Sidebar Items Settings.
$string['custom_sidebar_heading'] = 'Custom Sidebar Items';
$string['custom_sidebar_desc'] = 'Add custom navigation links to the Smart Dashboard sidebar above Settings.';
$string['custom_sidebar_count'] = 'Number of custom sidebar items';
$string['custom_sidebar_count_desc'] = 'Choose how many custom sidebar slots to display below (0 to 20). Save changes after adjusting to reveal or hide slots.';
$string['custom_sidebar_item_heading'] = 'Custom Sidebar Item {$a}';
$string['custom_sidebar_enabled'] = 'Enable item';
$string['custom_sidebar_enabled_desc'] = 'Uncheck to temporarily hide this item without losing its configuration.';
$string['custom_sidebar_name'] = 'Item Label';
$string['custom_sidebar_name_desc'] = 'Text shown in the sidebar navigation. Supports Moodle multilang filters; leave blank to skip this slot.';
$string['custom_sidebar_url'] = 'Link URL';
$string['custom_sidebar_url_desc'] = 'Full URL (https://...) or relative Moodle path (/calendar/view.php). Optional placeholders: {userid}, {username}, {role}, {targetuserid}.';
$string['custom_sidebar_icon'] = 'Icon Class (FontAwesome)';
$string['custom_sidebar_icon_desc'] = 'e.g. "fa-link", "fa-book", "fa-external-link"';
$string['custom_sidebar_newtab'] = 'Open in new tab';
$string['custom_sidebar_newtab_desc'] = 'If enabled, clicking this link opens the destination in a new browser tab.';
$string['custom_sidebar_roles'] = 'Visible Views';
$string['custom_sidebar_roles_desc'] = 'Select which dashboard views can see this custom sidebar link.';
$string['custom_sidebar_role_admin'] = 'Admin / Manager';
$string['custom_sidebar_role_teacher'] = 'Teacher';
$string['custom_sidebar_role_student'] = 'Student';

// Student Course Cards & Preferences.
$string['student_course_grade'] = 'Course Grade';
$string['student_no_grade_yet'] = 'No grade yet';
$string['student_progress_activities'] = 'Activities';
$string['student_progress_sections'] = 'Sections';
$string['student_see_more_dates'] = 'See more';
$string['student_show_less_dates'] = 'Show less';
$string['student_no_upcoming_deadlines'] = 'No upcoming deadlines';
$string['student_preferences_heading'] = 'Preferences';
$string['student_preferences_desc'] = 'Customize how your courses and upcoming deadlines are displayed on the dashboard.';
$string['pref_course_due_limit'] = 'Upcoming Due Dates per Course Card';
$string['pref_course_due_limit_desc'] = 'Choose how many upcoming due dates to display directly on each course card (1–50), or select "All" to show all upcoming deadlines.';
$string['pref_course_due_count_label'] = 'Dates to show:';
$string['pref_course_due_all'] = 'Show all upcoming due dates';
$string['save_preferences'] = 'Save Preferences';
$string['privacy:metadata:preference:course_due_limit'] = 'The user\'s preferred number of upcoming due dates to display on each course card.';

// Companion Reports Integration.
$string['report_studentgrades'] = 'Student Grades Matrix';
$string['report_programreport'] = 'Program Report';
$string['view_detailed_grades_report'] = 'View Full Grades Report';
$string['view_program_report'] = 'View Program Report';
$string['section_progress_desc'] = 'Overview of student academic progress, risk indicators, and performance matrices across your courses.';

// Security capabilities & Privacy API additions.
$string['smartdashboard:viewallusers'] = 'View all users in Smart Dashboard';
$string['smartdashboard:viewparentrequests'] = 'View parent requests and absence notices';
$string['smartdashboard:manageparentrequests'] = 'Approve or reply to parent requests';
$string['smartdashboard:managesettings'] = 'Manage Smart Dashboard settings';
$string['smartdashboard:usemagicreports'] = 'Use AI Magic Reports';
$string['smartdashboard:triggerwebhooks'] = 'Trigger external automation webhooks';
$string['privacy:metadata:ai_provider'] = 'Student course and grade summaries may be sent to an external or configured AI provider when grade analysis is requested.';
$string['privacy:metadata:ai_provider:userid'] = 'The user ID of the student whose grades are analyzed.';
$string['privacy:metadata:ai_provider:grades'] = 'Course grade summary data sent for AI feedback generation.';
$string['privacy:metadata:preference:last_ai_request'] = 'Timestamp of the user\'s last AI grade analysis request for rate limiting.';
$string['privacy:metadata:preference:last_streak_date'] = 'The most recent calendar date counted toward the user\'s study streak.';
$string['privacy:metadata:preference:streak_count'] = 'The user\'s current consecutive active-days streak count.';

// Phase 2 strings: exports, multi-currency payments, AI status, risk thresholds, mobile & modals.
$string['exportcsv'] = 'Export as CSV';
$string['total_revenue'] = 'Total Revenue';
$string['percent_of_total'] = '% of Total';
$string['currency_filter'] = 'Currency';
$string['all_currencies'] = 'All Currencies';
$string['multicurrency_notice'] = 'Multiple currencies detected. Select a single currency filter to compare revenue shares and charts accurately.';
$string['ai_analysis_desc'] = 'Configure instant AI grade analysis generation, cooldown limits, and custom prompt instructions.';
$string['ai_not_configured'] = 'No AI provider is configured. Please enable Moodle Core AI (Site administration -> AI) or install SmartLearn AI Hub.';
$string['ai_analysis_disabled'] = 'Instant AI grade analysis is disabled by your site administrator.';
$string['pdf_report_subtitle'] = 'AI Performance Analysis';
$string['unknown'] = 'Unknown';
$string['due_soon_48h'] = 'due in 48h';
$string['risk_medium_threshold'] = 'Medium Risk Threshold (%)';
$string['risk_medium_threshold_desc'] = 'Minimum risk score (0–100) to classify a student as Medium Risk (Monitor). Default: 30.';
$string['risk_high_threshold'] = 'High Risk Threshold (%)';
$string['risk_high_threshold_desc'] = 'Minimum risk score (0–100) to classify a student as High Risk (At Risk). Default: 60.';
$string['save_report_title'] = 'Save Magic Report';
$string['save_report_title_label'] = 'Report Title';
$string['delete_report_title'] = 'Delete Saved Report';
$string['delete_report_confirm'] = 'Are you sure you want to delete the report "{$a}"?';
$string['report_saved_success'] = 'Report saved successfully!';
$string['report_deleted_info'] = 'Report deleted.';

// Phase 3 Sub-phase 1: MUC cache definition descriptions.
$string['cachedef_user_heatmap'] = 'User 7-day activity heatmap';
$string['cachedef_system_analytics'] = 'System analytics aggregations';
$string['cachedef_payment_analytics'] = 'Payment analytics aggregations';
$string['cachedef_catalog_courses'] = 'Site course catalog and announcements revision';
$string['cachedef_student_summary'] = 'Student dashboard session summary and announcements';

// Phase 3 Sub-phase 2: Paginated site catalog UI.
$string['catalog_explore_courses'] = 'Explore Courses';
$string['catalog_search_label'] = 'Search';
$string['catalog_search_placeholder'] = 'Find a course...';
$string['catalog_category_label'] = 'Category';
$string['catalog_all_categories'] = 'All Categories';
$string['catalog_level2'] = 'Level 2';
$string['catalog_level3'] = 'Level 3';
$string['catalog_all_subcategories'] = 'All Subcategories';
$string['catalog_teacher_label'] = 'Teacher';
$string['catalog_all_teachers'] = 'All Teachers';
$string['catalog_program_label'] = 'Program';
$string['catalog_all_programs'] = 'All Programs';
$string['catalog_full_catalog'] = 'Full Catalog';
$string['catalog_no_courses_available'] = 'No courses are currently available on the site.';
$string['catalog_no_results'] = 'No courses found matching your criteria';
$string['catalog_clear_filters'] = 'Clear Filters';
$string['catalog_pagination_aria'] = 'Course catalog pagination';
$string['catalog_showing_range'] = 'Showing {$a->from}–{$a->to} of {$a->total} courses';
$string['catalog_prev_page'] = 'Previous';
$string['catalog_next_page'] = 'Next';
$string['catalog_page_of'] = 'Page {$a->page} of {$a->total}';

// Phase 3 Sub-phase 3: Theme independence, standalone theme mode & role adapter.
$string['compact_page_header'] = 'Compact page header';
$string['compact_page_header_desc'] = 'Hide Moodle\'s native page header on Smart Dashboard. Keep disabled for full compatibility with Boost, Moove, RemUI, and New Learning (mb2nl) headers.';
$string['role_adapter_heading'] = 'Optional Role Profile Field Adapter';
$string['role_adapter_desc'] = 'By default, Smart Dashboard relies purely on standard Moodle roles and capabilities. Configure these fields only if your site stores a role hint in a custom user profile field.';
$string['role_profile_field_shortname'] = 'Role profile field shortname';
$string['role_profile_field_shortname_desc'] = 'Optional custom user profile field shortname (for example, main_role). Leave blank to disable custom profile field lookups.';
$string['partner_role_values'] = 'Partner role values';
$string['partner_role_values_desc'] = 'Comma-separated profile field values mapped to the Partner / Center-Partner view when a custom profile field is configured.';
$string['theme_mode_label'] = 'Dashboard Appearance Mode';
$string['theme_mode_desc'] = 'Choose whether Smart Dashboard follows your Moodle theme or OS setting automatically, or stays in Light or Dark mode.';
$string['theme_mode_auto'] = 'Auto';
$string['theme_mode_light'] = 'Light';
$string['theme_mode_dark'] = 'Dark';
$string['theme_mode_switcher_aria'] = 'Dashboard color scheme switcher';
$string['privacy:metadata:preference:theme_mode'] = 'The user\'s selected Smart Dashboard appearance mode (auto, light, or dark).';

// Phase 3 Sub-phase 4: Complete template I18n strings.
$string['greeting_hi'] = 'Hi, {$a}';
$string['today_date'] = 'Today: {$a}';
$string['all_mentees_overview'] = 'All Mentees (Overview)';
$string['analytics_overview'] = 'Analytics Overview';
$string['mentees_enrolled'] = 'Mentees Enrolled';
$string['program_courses'] = 'Program Courses';
$string['mentee_performance_comparison'] = 'Mentee Performance Comparison';
$string['status_alert'] = 'Status Alert';
$string['failing_courses'] = 'Failing Courses';
$string['interactions_7_days'] = 'Interactions (7 Days)';
$string['mentee_grade_progression'] = 'Mentee Grade Progression';
$string['mentee_grade_progression_desc'] = 'Average grade performance over time.';
$string['subject_mastery'] = 'Subject Mastery';
$string['subject_mastery_desc'] = 'Strengths across categories.';
$string['grade_details'] = 'Grade Details';
$string['loading_absence_notices'] = 'Loading absence notices...';
$string['loading_parent_inquiries'] = 'Loading parent inquiries...';

// Teacher Performance Analytics.
$string['section_teacher_performance'] = 'Teacher Performance';
$string['smartdashboard:viewteacherperformance'] = 'View Teacher Performance Analytics';
$string['messageprovider:teacher_perf_reminder'] = 'Teacher performance grading reminders';
$string['messageprovider:teacher_perf_admin_digest'] = 'Admin teacher performance escalation digests';
$string['task_calculate_teacher_performance'] = 'Calculate Teacher Performance Analytics snapshots';
$string['task_send_teacher_perf_alerts'] = 'Send Teacher Performance SLA reminders & escalation digests';

// Settings.
$string['tperf_heading'] = 'Teacher Performance Analytics';
$string['tperf_heading_desc'] = 'Configure teacher activity tracking, delayed grading SLAs, snapshot scheduling (<a href="{$a}">Scheduled tasks</a>), and automated 2-stage escalation alerts.';
$string['tperf_enabled'] = 'Enable Teacher Performance Analytics';
$string['tperf_enabled_desc'] = 'Show the Teacher Performance section to admins and scoped managers.';
$string['tperf_allow_teacher_self_view'] = 'Allow teachers to view their own performance';
$string['tperf_allow_teacher_self_view_desc'] = 'Show a "My Performance" view to teachers containing only their own courses and metrics.';
$string['tperf_my_performance'] = 'My Performance';
$string['tperf_empty_snapshot_self_desc'] = 'Your administrator has not generated the initial performance snapshot yet.';
$string['tperf_data_mode'] = 'Data Calculation Mode';
$string['tperf_data_mode_desc'] = 'Stored Snapshot reads pre-calculated metrics for instant loading; Live SQL queries fresh data with MUC caching.';
$string['tperf_data_mode_snapshot'] = 'Stored Snapshot (Recommended)';
$string['tperf_data_mode_live'] = 'Live Batched SQL + MUC Cache';
$string['tperf_schedule_frequency'] = 'Snapshot Schedule Frequency';
$string['tperf_schedule_frequency_desc'] = 'How often the background task recalculates teacher performance snapshots.';
$string['tperf_freq_hourly'] = 'Hourly';
$string['tperf_freq_every6h'] = 'Every 6 hours';
$string['tperf_freq_daily'] = 'Daily';
$string['tperf_freq_weekly'] = 'Weekly';
$string['tperf_schedule_hour'] = 'Snapshot Run Hour';
$string['tperf_schedule_hour_desc'] = 'Preferred hour of day (server time) for Daily/Weekly snapshot runs.';
$string['tperf_max_log_lookback_days'] = 'Max Log Lookback (Days)';
$string['tperf_max_log_lookback_days_desc'] = 'Upper bound in days for scanning standard logs on All-Time queries.';
$string['tperf_teacher_roles'] = 'Teacher Roles to Track';
$string['tperf_teacher_roles_desc'] = 'Select which Moodle roles are included in Teacher Performance Analytics.';
$string['tperf_delay_mode'] = 'Delayed Grading Rule';
$string['tperf_delay_mode_desc'] = 'Choose how pending ungraded submissions are classified as delayed.';
$string['tperf_delay_mode_hybrid'] = 'Hybrid SLA (Grading due date if set, otherwise SLA hours)';
$string['tperf_delay_mode_fixed_sla'] = 'Fixed SLA hours since submission';
$string['tperf_delay_mode_duedate_only'] = 'Moodle due dates only';
$string['tperf_sla_hours'] = 'Grading SLA Threshold (Hours)';
$string['tperf_sla_hours_desc'] = 'Number of hours after student submission before ungraded work is marked delayed (default: 72).';
$string['tperf_score_enabled'] = 'Enable Weighted Performance Score (0–100)';
$string['tperf_score_enabled_desc'] = 'Display an adaptive capability-aware 0–100 performance score alongside the health status badge.';
$string['tperf_weight_grading'] = 'Score Weight: Grading SLA & Timeliness';
$string['tperf_weight_grading_desc'] = 'Relative weight for grading timeliness and SLA compliance.';
$string['tperf_weight_forum'] = 'Score Weight: Forum Engagement';
$string['tperf_weight_forum_desc'] = 'Relative weight for forum discussions and replies.';
$string['tperf_weight_content'] = 'Score Weight: Content Creation';
$string['tperf_weight_content_desc'] = 'Relative weight for creating course activities and resources (excluded for non-editing teachers).';
$string['tperf_weight_presence'] = 'Score Weight: Teacher Presence';
$string['tperf_weight_presence_desc'] = 'Relative weight for active days in courses.';
$string['tperf_weight_outcomes'] = 'Score Weight: Student Outcomes';
$string['tperf_weight_outcomes_desc'] = 'Relative weight for student average grades and completion rates.';
$string['tperf_auto_remind_teachers'] = 'Automated Stage 1: Teacher Reminders';
$string['tperf_auto_remind_teachers_desc'] = 'Automatically notify teachers when they have delayed grading items.';
$string['tperf_auto_admin_digest'] = 'Automated Stage 2: Admin Escalation Digest';
$string['tperf_auto_admin_digest_desc'] = 'Send a consolidated digest to admins/managers if delayed grading remains unresolved after the grace period.';
$string['tperf_escalation_grace_hours'] = 'Admin Escalation Grace Period (Hours)';
$string['tperf_escalation_grace_hours_desc'] = 'Hours to wait after reminding a teacher before escalating unresolved delays to admins (default: 24).';
$string['tperf_reminder_cooldown_hours'] = 'Reminder Cooldown (Hours)';
$string['tperf_reminder_cooldown_hours_desc'] = 'Minimum hours between repeat notifications for the same course backlog (default: 48).';

// UI Strings.
$string['tperf_title'] = 'Teacher Performance Analytics';
$string['tperf_recalculate_now'] = 'Recalculate Now';
$string['tperf_export_csv'] = 'Export CSV';
$string['tperf_empty_snapshot_title'] = 'No performance snapshot has been generated yet.';
$string['tperf_empty_snapshot_desc'] = 'Click Calculate Now to compute initial teacher performance metrics.';
$string['tperf_calculate_now'] = 'Calculate Now';
$string['tperf_date_range'] = 'Date Range';
$string['tperf_window_7d'] = 'Last 7 Days';
$string['tperf_window_30d'] = 'Last 30 Days';
$string['tperf_window_90d'] = 'Last 90 Days';
$string['tperf_window_all'] = 'All Time';
$string['tperf_window_custom'] = 'Custom Range';
$string['tperf_date_from'] = 'From';
$string['tperf_date_to'] = 'To';
$string['tperf_all_categories'] = 'All Categories';
$string['tperf_all_courses'] = 'All Courses';
$string['tperf_status'] = 'Health Status';
$string['tperf_status_all'] = 'All Statuses';
$string['tperf_status_on_track'] = 'On Track';
$string['tperf_status_needs_attention'] = 'Needs Attention';
$string['tperf_status_delayed'] = 'Delayed';
$string['tperf_search_teacher'] = 'Search Teacher';
$string['tperf_search_placeholder'] = 'Name or email...';
$string['tperf_active_courses_only'] = 'Active courses only';
$string['tperf_kpi_teachers'] = 'Teachers';
$string['tperf_kpi_graded'] = 'Graded (Assign + Quiz)';
$string['tperf_kpi_pending'] = 'Pending Backlog';
$string['tperf_kpi_delayed'] = 'Delayed / Overdue';
$string['tperf_kpi_turnaround'] = 'Avg Turnaround';
$string['tperf_chart_grading'] = 'Graded vs. Pending & Delayed (Top 10)';
$string['tperf_chart_mix'] = 'Teacher Activity Mix';
$string['tperf_chart_trend'] = 'Weekly Activity Trend';
$string['tperf_col_teacher'] = 'Teacher';
$string['tperf_col_graded'] = 'Graded';
$string['tperf_col_turnaround'] = 'Turnaround';
$string['tperf_col_backlog'] = 'Pending / Delayed';
$string['tperf_col_forums'] = 'Forums (D/R)';
$string['tperf_col_created'] = 'Created';
$string['tperf_col_presence'] = 'Presence';
$string['tperf_col_outcomes'] = 'Outcomes';
$string['tperf_col_status'] = 'Status / Score';
$string['tperf_col_actions'] = 'Actions';
$string['tperf_no_teachers'] = 'No teachers match the selected filters.';
$string['tperf_last_updated'] = 'Last updated';
$string['tperf_never_calculated'] = 'Not calculated yet';
$string['tperf_recalculate_success'] = 'Teacher performance snapshots recalculated.';
$string['tperf_recalculate_busy'] = 'A snapshot calculation is already in progress. Please try again shortly.';
$string['tperf_detail_title'] = 'Teacher Performance Details';
$string['tperf_course_breakdown'] = 'Course-by-Course Breakdown';
$string['tperf_pending_items_list'] = 'Pending & Delayed Grading Items';
$string['tperf_no_pending_items'] = 'No pending grading items found for this teacher.';
$string['tperf_open_grading'] = 'Grade';
$string['tperf_details'] = 'Details';
$string['tperf_remind'] = 'Remind';
$string['tperf_remind_title'] = 'Send Grading Reminder';
$string['tperf_remind_subject'] = 'Subject';
$string['tperf_remind_message'] = 'Message';
$string['tperf_send_reminder'] = 'Send Reminder';
$string['tperf_remind_default_subject'] = 'Grading Reminder: {$a} Delayed Item(s)';
$string['tperf_remind_default_body'] = 'Hello {$a->fullname},

You currently have {$a->count} delayed grading item(s) waiting for review in your courses. Please check your grading queue at your earliest convenience.

Thank you.';
$string['tperf_remind_sent'] = 'Reminder notification sent to the teacher.';
$string['tperf_auto_reminder_subject'] = 'Action Needed: {$a} Delayed Grading Item(s)';
$string['tperf_auto_reminder_body'] = 'Hello {$a->fullname},

You currently have {$a->count} delayed grading item(s) across the following courses:
{$a->courses}

Please review and grade them here: {$a->url}';
$string['tperf_admin_digest_subject'] = 'Teacher Performance Escalation: {$a} Unresolved Delayed Queue(s)';
$string['tperf_admin_digest_body'] = 'The following {$a->count} teacher course queue(s) remain delayed past the configured grace period:
{$a->items}

View Teacher Performance Analytics: {$a->url}';

// Privacy Metadata.
$string['privacy:metadata:tperf'] = 'Pre-calculated teacher performance metrics per course and time window.';
$string['privacy:metadata:tperf:userid'] = 'The ID of the teacher.';
$string['privacy:metadata:tperf:courseid'] = 'The ID of the course.';
$string['privacy:metadata:tperf:windowkey'] = 'The time window key (7d, 30d, 90d, or all).';
$string['privacy:metadata:tperf:perf_score'] = 'Calculated performance score (0-100).';
$string['privacy:metadata:tperf:health_status'] = 'Calculated health status.';
$string['privacy:metadata:tperf:timecalculated'] = 'Timestamp when snapshot was calculated.';
$string['privacy:metadata:tpalert'] = 'Tracks SLA reminder notifications and escalations for delayed grading.';
$string['privacy:metadata:tpalert:teacherid'] = 'The ID of the teacher.';
$string['privacy:metadata:tpalert:courseid'] = 'The ID of the course.';
$string['privacy:metadata:tpalert:delayed_count'] = 'Number of delayed items detected.';
$string['privacy:metadata:tpalert:teacher_notified_at'] = 'Timestamp when the teacher was last notified.';
$string['privacy:metadata:tpalert:admin_escalated_at'] = 'Timestamp when the delay was escalated to admins.';

// Additional security and privacy metadata strings.
$string['error_magic_report_failed'] = 'Unable to run the report. Please review your request and try again.';
$string['error_webhook_https_required'] = 'Webhook URL must use HTTPS when an authentication token is configured.';
$string['privacy:metadata:n8n:fullname'] = 'The full name of the student included in the webhook alert.';
$string['privacy:metadata:n8n:email'] = 'The email address of the student included in the webhook alert.';
$string['privacy:metadata:n8n:username'] = 'The username of the student included in the webhook export.';
$string['privacy:metadata:n8n:grades'] = 'Course grade data transmitted for analysis or notification.';
$string['privacy:metadata:n8n:triggered_by'] = 'The full name of the user who triggered the manual webhook push.';
$string['privacy:metadata:ai_provider:fullname'] = 'The full name of the student included in the grade analysis prompt.';

// Admin settings & Pro showcase strings.
$string['settings_general'] = 'General settings';
$string['pro_menu_item'] = 'Smart Dashboard Pro';
$string['pro_hero_title'] = 'Do more with Smart Dashboard Pro';
$string['pro_hero_subtitle'] = 'Unlock proactive student retention, teacher performance SLA tracking, AI-powered SQL insights, revenue analytics, and the Parent & Mentor 360° portal with a seamless in-place upgrade.';
$string['pro_cta_primary'] = 'Explore Smart Dashboard Pro';
$string['pro_cta_bottom'] = 'Get Smart Dashboard Pro';
$string['pro_cat_retention_eyebrow'] = 'Retention & Early Warning';
$string['pro_cat_retention_title'] = 'Identify struggling learners before they drop out';
$string['pro_feat_risk_title'] = 'At-Risk Student Alert System.';
$string['pro_feat_risk_desc'] = 'Score learners daily using 6 modular risk rules covering login recency, stalled completion, low grades, safety-net thresholds, overdue work, and study plan pace.';
$string['pro_feat_n8n_title'] = 'n8n Webhook Automation.';
$string['pro_feat_n8n_desc'] = 'Trigger external SMS, email, or Slack workflows automatically when student risk crosses configured thresholds.';
$string['pro_cat_quality_eyebrow'] = 'Academic Quality & Oversight';
$string['pro_cat_quality_title'] = 'Monitor grading turnaround and teaching engagement';
$string['pro_feat_tperf_title'] = 'Teacher Performance Analytics.';
$string['pro_feat_tperf_desc'] = 'Track grading turnaround time, forum responsiveness, course activity creation, and active teaching days across configurable time windows.';
$string['pro_feat_sla_title'] = '2-Stage SLA Reminders & Escalation.';
$string['pro_feat_sla_desc'] = 'Automatically remind teachers about delayed grading queues and escalate unresolved backlogs to administrators.';
$string['pro_cat_ai_eyebrow'] = 'AI & Business Intelligence';
$string['pro_cat_ai_title'] = 'Turn plain questions into live charts and feedback';
$string['pro_feat_magic_title'] = 'AI Magic Reports (Natural Language to SQL).';
$string['pro_feat_magic_desc'] = 'Generate custom SQL queries from plain-language prompts, visualize results as charts, and save reusable executive reports.';
$string['pro_feat_aigrades_title'] = 'Instant AI Grade Analysis & PDF Export.';
$string['pro_feat_aigrades_desc'] = 'Provide students with AI-generated performance summaries, analysis history, and formatted PDF downloads.';
$string['pro_cat_ecosystem_eyebrow'] = 'Revenue, Stakeholders & Ecosystem';
$string['pro_cat_ecosystem_title'] = 'Connect finance, families, and companion plugins';
$string['pro_feat_payments_title'] = 'Payment & Revenue Analytics.';
$string['pro_feat_payments_desc'] = 'Compare actual payment gateway transactions against estimated course revenue with category ROI filters and CSV export.';
$string['pro_feat_parent_title'] = 'Parent & Mentor 360° Portal.';
$string['pro_feat_parent_desc'] = 'Equip parents, mentors, or partners with mentee switchers, customizable role labels, program comparisons, and absence excuse workflows.';
$string['pro_feat_sidebar_title'] = 'Custom Sidebar Navigation Builder.';
$string['pro_feat_sidebar_desc'] = 'Add up to 20 role-targeted sidebar links with dynamic user and role URL placeholders.';
$string['pro_feat_integrations_title'] = 'Companion Plugin Integrations.';
$string['pro_feat_integrations_desc'] = 'Integrate natively with Moodle Adaptive Study Plans, Parent Portal, Enrollment Programs, and Wallet Revenue.';
$string['pro_and_more'] = 'And more…';
$string['pro_credit'] = 'Built by SmartLearn Education — your Free settings and preferences upgrade in place with zero data loss.';
