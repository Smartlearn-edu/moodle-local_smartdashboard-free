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
 * Simplified Chinese language strings for Smart Dashboard.
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['pluginname'] = '智能仪表盘';
$string['smartdashboard:view'] = '查看智能仪表盘';
$string['mycourses'] = '我的课程';
$string['nocourses'] = '您尚未教授任何课程。';
$string['gotocourse'] = '进入课程';
$string['students'] = '名学生';
$string['enrollments'] = '选课人次';
$string['activities'] = '活动';
$string['needsgrading'] = '待批改的提交';
$string['section_overview'] = '概览';
$string['section_grading'] = '评分';
$string['section_progress'] = '学生进度';
$string['section_analytics'] = '分析';
$string['section_settings'] = '设置';

// Student Dashboard Settings.
$string['student_icons_heading'] = '学生仪表盘图标';
$string['student_icons_desc'] = '配置学生仪表盘欢迎横幅上显示的图标。';
$string['icon_heading'] = '图标 {$a}';
$string['icon_name'] = '图标名称';
$string['icon_class'] = '图标类名 (FontAwesome)';
$string['icon_class_desc'] = '例如："fa-book"、"fa-graduation-cap"';
$string['icon_url'] = '链接网址';
$string['welcomebackstudent'] = '欢迎回来，{$a}！';

// Dashboard Replacement Settings.
$string['redirect_heading'] = '替换仪表盘';
$string['redirect_desc'] = '配置智能仪表盘是否为特定角色替换 Moodle 默认仪表盘。';
$string['enabledirect'] = '启用仪表盘替换';
$string['enabledirect_desc'] = '如果启用，分配了选定角色的用户在访问默认仪表盘时将被重定向至此处。';
$string['redirectroles'] = '需要重定向的角色';
$string['redirectroles_desc'] = '选择应重定向到智能仪表盘的角色。在任何上下文中拥有这些角色之一的用户都将受到影响。';
$string['redirectadmins'] = '重定向网站管理员';
$string['redirectadmins_desc'] = '网站管理员是否也应该被重定向？';

// Appearance Settings.
$string['appearance_heading'] = '外观';
$string['appearance_desc'] = '自定义智能仪表盘的外观样式。';
$string['thememode'] = '颜色模式';
$string['thememode_desc'] = '选择仪表盘的颜色模式。如果您的 Moodle 主题为浅色背景，请选择“浅色”；若为深色主题站点，请选择“深色”。';
$string['thememode_dark'] = '深色模式';
$string['thememode_light'] = '浅色模式';
$string['todays_agenda'] = '今日日程';
$string['payment_calc_mode'] = '支付计算模式';
$string['payment_calc_mode_desc'] = '选择支付分析如何计算收入和学生人数。';
$string['save_settings'] = '保存设置';
$string['latest_announcements'] = '最新公告';
$string['dont_show_again'] = '不再显示此内容';
$string['close'] = '关闭';
$string['magic_reports_title'] = '魔法报告 (AI 分析)';
$string['magic_reports_desc'] = '用自然语言就您的数据提问，AI 将为您生成相应报告。';
$string['saved_reports'] = '已保存的报告';
$string['loading'] = '正在加载...';
$string['ask_a_question'] = '提出问题';
$string['generate'] = '生成';
$string['result'] = '结果';
$string['save_report'] = '保存报告';
$string['assignments_needing_grading'] = '待批改的作业';
$string['student_welcome_sub'] = '这里是您的学习进度与资源。';
$string['welcome_back'] = '欢迎回来！';
$string['teacher_welcome_sub'] = '这里是您教授的课程。跟踪学生学习进度、成绩批改及参与度分析。';
$string['parent_welcome_sub'] = '在这里您可以监督您辅导对象的学习进度和活动。';
$string['parent_mentees_title'] = '您的辅导对象';
$string['parent_overall_performance'] = '总体表现';
$string['parent_upcoming_deadlines'] = '即将截止的任务';
$string['parent_recent_results'] = '近期成绩';
$string['parent_no_data'] = '暂无数据';
$string['parent_view_calendar'] = '查看日历';
$string['parent_average_grade'] = '平均成绩';
$string['saving'] = '正在保存...';
$string['filter_by_cat'] = '按类别筛选';
$string['select_category'] = '选择一个类别...';
$string['show_courses'] = '显示课程';
$string['total_enrollments'] = '总选课人次';
$string['direct_sum'] = '直接累加';
$string['unique_students'] = '独立学生数';
$string['subcategories'] = '子类别';
$string['courses'] = '课程';
$string['select_category_to_view'] = '请选择一个类别并点击“显示课程”以查看数据。';
$string['select_category_to_filter'] = '选择特定类别以筛选结果。';
$string['no_courses_found'] = '未找到符合您选择的课程。';
$string['dashboard'] = '仪表盘';
$string['overview'] = '概览';
$string['risk'] = '风险详情';
$string['detailed'] = '详细';
$string['grades_overview'] = '成绩概览';
$string['payments'] = '支付';
$string['magic_reports'] = '魔法报告';
$string['payment_analytics'] = '支付分析';
$string['time_range'] = '时间范围';
$string['all_time'] = '全部时间';
$string['today'] = '今日';
$string['past_7_days'] = '过去 7 天';
$string['past_30_days'] = '过去 30 天';
$string['past_year'] = '过去一年';
$string['custom_range'] = '自定义范围';
$string['from'] = '起始';
$string['to'] = '截止';
$string['category'] = '类别';
$string['system_analytics'] = '系统分析';
$string['student_grades_will_appear'] = '学生成绩将显示在此处。';
$string['no_pending_tasks'] = '您今天没有待处理的任务或自适应学习计划。';
$string['caught_up'] = '您已完成所有待办事项！';
$string['due_today'] = '今日截止';
$string['go_to_course'] = '进入课程';
$string['role_student'] = '学生';
$string['role_teacher'] = '教师';
$string['role_parent'] = '家长';
$string['parent_terminology'] = '家长角色称谓';
$string['parent_terminology_desc'] = '选择在仪表盘中用于描述家长/导师角色的词语。';
$string['term_parent'] = '家长';
$string['term_mentor'] = '导师';
$string['term_partner'] = '伙伴';
$string['term_supervisor'] = '学业督导';
$string['term_guardian'] = '监护人';
$string['term_sponsor'] = '赞助人';

// Privacy API Strings — Reports table.
$string['privacy:metadata:reports'] = '用户创建并保存的由 AI 生成的自定义报告。';
$string['privacy:metadata:reports:userid'] = '创建该报告的用户。';
$string['privacy:metadata:reports:title'] = '已保存报告的名称。';
$string['privacy:metadata:reports:description'] = '可选描述或原始 AI 提示词。';
$string['privacy:metadata:reports:sql_query'] = '为该报告生成的 SQL 查询。';
$string['privacy:metadata:reports:timecreated'] = '报告创建的时间。';
$string['privacy:metadata:reports:timemodified'] = '报告最后修改的时间。';
$string['privacy:metadata:preference:dismissed_announcements'] = '存储用户已关闭的仪表盘公告的 ID。';

// Privacy API Strings — Risk table.
$string['privacy:metadata:risk'] = '由风险评估引擎每日计算的学生学业预警分数快照。';
$string['privacy:metadata:risk:userid'] = '被评估学业风险的学生。';
$string['privacy:metadata:risk:courseid'] = '风险评估所在的课程上下文。';
$string['privacy:metadata:risk:riskscore'] = '计算得出的风险分值 (0-100)。';
$string['privacy:metadata:risk:risklevel'] = '风险等级分类（低、中或高）。';
$string['privacy:metadata:risk:timecreated'] = '风险快照计算的时间。';

// Privacy API Strings — n8n external data link.
$string['privacy:metadata:n8n'] = '学业预警学生的数据可能会发送到管理员配置的外部 n8n 工作流 Webhook。';
$string['privacy:metadata:n8n:userid'] = '处于预警状态学生的唯一个人 ID。';
$string['privacy:metadata:n8n:courseid'] = '与风险预警相关的课程 ID。';
$string['privacy:metadata:n8n:riskscore'] = '发送到外部 Webhook 的风险分值。';

// Privacy API Strings — AI Grades table.
$string['privacy:metadata:ai_grades'] = '学生成绩的历史 AI 分析与反馈记录。';
$string['privacy:metadata:ai_grades:userid'] = '成绩被分析的学生。';
$string['privacy:metadata:ai_grades:report_html'] = '由 AI 生成的反馈与建议 HTML 内容。';
$string['privacy:metadata:ai_grades:timecreated'] = '生成分析时的时间戳。';

// At-Risk Student Alert System.
$string['task_calculate_risk'] = '计算学业预警学生的分值';
$string['risk_heading'] = '学业预警学生提醒';
$string['risk_heading_desc'] = '配置学业预警早期提醒系统。风险评估引擎每日运行，根据以下加权标准为每位学生评分。当学生变为高风险状态时，将自动通知教师。';
$string['n8n_webhook_url'] = 'n8n Webhook 网址';
$string['n8n_webhook_url_desc'] = '用于发送学业预警学生数据的 n8n 工作流 Webhook 网址。';
$string['n8n_webhook_token'] = 'n8n Webhook 令牌';
$string['n8n_webhook_token_desc'] = '用于在 n8n Webhook 进行身份验证的可选 Bearer 令牌。';
$string['risk_max_inactive_days'] = '最大未活跃天数';
$string['risk_max_inactive_days_desc'] = '登录风险分数达到 100% 前允许的不活跃天数。默认值：14 天。';
$string['risk_weight_login'] = '权重：登录新鲜度';
$string['risk_weight_completion'] = '权重：课程完成度';
$string['risk_weight_grade'] = '权重：课程成绩';
$string['risk_weight_overdue'] = '权重：逾期活动';
$string['risk_weight_adaptiveplan'] = '权重：自适应计划依从度';
$string['risk_weight_desc'] = '此标准的相对权重（数值将归一化至 100%）。默认值：20。';
$string['risk_weight_adaptiveplan_desc'] = '自适应计划依从度的相对权重。如果未安装 mod_adaptiveplan，将自动重新分配。默认值：20。';
$string['risk_alert_subject'] = '学业预警提醒：{$a} 需要关注';
$string['risk_alert_body'] = '学生 {$a->studentname} 在课程“{$a->coursename}”中已被标记为有学业预警风险，风险分值为 {$a->riskscore}%。

请检查该学生的学习进度，并考虑主动联系以提供支持。

查看仪表盘以了解更多详情。';
$string['risk_alert_body_html'] = '<p><strong>学生 {$a->studentname}</strong> 在课程“<strong>{$a->coursename}</strong>”中已被标记为<span style="color:#dc3545;font-weight:bold;">学业预警</span>状态，风险分值为 <strong>{$a->riskscore}%</strong>。</p><p>请检查该学生的学习进度，并考虑主动联系以提供支持。</p>';
$string['risk_alert_small'] = '{$a->studentname} 在 {$a->coursename} 处于预警状态';
$string['risk_level_low'] = '正常跟踪';
$string['risk_level_medium'] = '需要关注';
$string['risk_level_high'] = '学业预警';
$string['risk_score'] = '风险分值';
$string['risk_no_data'] = '暂无风险数据。系统每日计算风险分值。';
$string['messageprovider:risk_alert'] = '学业预警学生通知';

// Subplugin definition strings
$string['subplugintype_smartdashboardrule'] = '智能仪表盘风险规则';
$string['subplugintype_smartdashboardrule_plural'] = '智能仪表盘风险规则';

// Mobile App Support.
$string['mobile_no_data'] = '暂无数据。下拉可刷新。';
$string['at_risk_students'] = '预警学生';
$string['risk_high'] = '高风险';
$string['risk_medium'] = '中风险';
$string['risk_low'] = '低风险';
$string['grading_pending'] = '待批改';
$string['total_students'] = '学生总数';
$string['total_courses'] = '课程总数';
$string['due_date'] = '截止日期';

// Error messages (Issue 8: replacing hard-coded strings).
$string['error_access_denied'] = '访问被拒绝';
$string['error_webhook_not_configured'] = 'n8n Webhook 网址尚未配置。';
$string['error_invalid_json'] = '无效的 JSON 数据载荷。';
$string['error_invalid_action'] = '无效的操作';
$string['error_n8n_error'] = 'n8n 错误：{$a}';
$string['success_data_sent'] = '数据已成功发送至 n8n！';
$string['student_count_display'] = '学生人数显示方式';

// Strings for overview tooltips.
$string['direct_sum_tooltip'] = '所有课程中的学生总人次（包含重复计入）';
$string['unique_students_tooltip'] = '独立学生人数（去重）';

// Strings for magic reports.
$string['magic_prompt_placeholder'] = '例如：显示完成率最低的前 5 门课程...';
$string['magic_ai_description'] = '利用 AI 将自然语言转换为 SQL 查询。';
$string['show_generated_sql'] = '显示生成的 SQL';

// Chart title strings for payment analytics.
$string['chart_revenue_distribution'] = '收入分布';
$string['chart_students_revenue_category'] = '各类别学生数与收入';

// Student Overview strings.
$string['student_my_courses'] = '我的课程';
$string['student_upcoming_deadlines'] = '即将截止的任务';
$string['student_my_grades'] = '我的成绩';
$string['student_overall_average'] = '总体平均分';
$string['student_complete'] = '已完成';
$string['student_no_deadlines'] = '没有即将截止的任务 — 您已处理完所有事项！';
$string['student_no_grades'] = '暂无可用成绩。';
$string['student_no_courses'] = '您尚未加入任何课程。';
$string['student_no_progress'] = '未跟踪';
$string['student_due_soon'] = '还有 {$a} 天';
$string['student_view_course'] = '查看课程';
$string['student_course_progress'] = '课程进度';
$string['student_active_courses'] = '活跃课程';
$string['student_next_deadline'] = '下一个截止时间';
$string['student_recent_feedback'] = '近期反馈';
$string['student_no_feedback'] = '暂无最新反馈。';
$string['student_none'] = '无';
$string['student_my_badges'] = '我的最新勋章';
$string['student_no_badges'] = '您尚未获得任何勋章。继续加油！';

// Strings ported from report_studentgrades.
$string['studentgrades:view'] = '查看学生课程成绩报告';
$string['studentgrades:viewall'] = '查看所有用户的课程成绩报告';
$string['selectuser'] = '选择用户';
$string['exporthtml'] = '导出为 HTML';
$string['includedescription'] = '包含描述';
$string['nousers'] = '未找到用户';
$string['student_nocourses'] = '该学生未选修任何课程';
$string['user'] = '学生';
$string['reportdate'] = '报告日期';
$string['coursename'] = '课程';
$string['gradeitem'] = '成绩项';
$string['grade'] = '成绩';
$string['range'] = '范围';
$string['percentage'] = '百分比';
$string['total'] = '总计';
$string['coursetotal'] = '课程总分';
$string['overallsummary'] = '总体概括';
$string['totalcourses'] = '课程总数';
$string['viewmygrades'] = '查看我的成绩';
$string['exportmygrades'] = '导出我的成绩';
// Added for marketplace compliance
$string['nocontenttoexport'] = '没有可导出的内容。';
$string['filtergrades'] = '筛选成绩';
$string['allcourses'] = '全部课程';
$string['categorysearch'] = '类别 / 搜索';
$string['typetofilter'] = '输入以筛选...';
$string['analyzeandemail'] = '分析并通过邮件发送给我';
$string['dailylimitreached'] = '已达每日上限。请等待 {$a} 分钟后再生成新的分析。';
$string['viewanalysisnow'] = '立即查看分析';
$string['generatinganalysis'] = '正在生成分析...';
$string['talkingtocoreai'] = '正在与 Moodle AI 通信...';
$string['aianalysisresult'] = 'AI 分析结果';
$string['downloadpdf'] = '下载 PDF';
$string['communicationerror'] = '通信错误';
$string['analysishistory'] = '分析历史';
$string['defaultprompt'] = '您是一名教育 AI 助手。请分析以下学生的学业表现数据。数据包括课程描述、活动、最高成绩、学生成绩和活动说明。请根据这些数据，对学生的优势和需要改进的方面提供建设性的分析。';
$string['privacy:metadata:userid'] = '用户 ID。';
$string['privacy:metadata:grades'] = '用户的成绩数据。';
$string['privacy:metadata:n8n_webhook_summary'] = '成绩数据将发送至 n8n Webhook 以进行 AI 分析。';
$string['permissiondenied'] = '权限被拒绝。您当前以用户 ID: {$a->currentuserid} 登录，但请求了用户 ID: {$a->userid} 的数据。需要相应的权限或关联的家长账户。';
$string['airesponsesuccessnocontent'] = 'AI 响应成功但无内容。原始数据：{$a}';
$string['aiprovidererror'] = 'AI 服务商错误：{$a}';
$string['errorinitializingai'] = '初始化 AI 操作时出错：{$a}';
$string['aimockresponse'] = 'AI 系统响应：您好！我已收到您的消息。（未检测到 Moodle 核心 AI 类，显示模拟响应）';
$string['generalerror'] = '错误：{$a}';
$string['invalidaction'] = '无效的操作';
$string['success'] = '成功';
$string['unknownerror'] = '发生未知错误';
$string['aiconfigmissing'] = '在学生成绩报告设置中未找到 AI 配置（Webhook 网址）。';
$string['analysisrequestsent'] = '分析请求已成功发送！';
$string['failedtosenddata'] = '发送数据失败。HTTP 代码：{$a->code} 响应：{$a->response}';
// Color Settings
$string['colorsettings'] = '颜色设置';
$string['colorsettingsdesc'] = '自定义 HTML 导出成绩报告中所使用的颜色。这些设置可让您契合机构的品牌形象并提升视觉可读性。';
// Header Colors
$string['headerprimarycolor'] = '页眉主颜色';
$string['headerprimarycolordesc'] = '报告页眉渐变背景的主颜色';
$string['headersecondarycolor'] = '页眉次要颜色';
$string['headersecondarycolordesc'] = '报告页眉渐变背景的次要颜色';
$string['headertextcolor'] = '页眉文本颜色';
$string['headertextcolordesc'] = '报告页眉的文本颜色';
// Grade Performance Colors
$string['gradeexcellentcolor'] = '优秀成绩颜色';
$string['gradeexcellentcolordesc'] = '优秀成绩表现指标的颜色';
$string['gradegoodcolor'] = '良好成绩颜色';
$string['gradegoodcolordesc'] = '良好成绩表现指标的颜色';
$string['gradeaveragecolor'] = '一般成绩颜色';
$string['gradeaveragecolordesc'] = '一般/中等成绩表现指标的颜色';
$string['gradepoorcolor'] = '较差成绩颜色';
$string['gradepoorcolordesc'] = '较差成绩表现指标的颜色';
// Table Colors
$string['tablebordercolor'] = '表格边框颜色';
$string['tablebordercolordesc'] = '表格边框和单元格分隔线的颜色';
$string['rowalternatecolor'] = '隔行交替颜色';
$string['rowalternatecolordesc'] = '表格交替行的背景颜色';
$string['rowhovercolor'] = '行悬停颜色';
$string['rowhovercolordesc'] = '鼠标悬停在表格行时的背景颜色';
// Category Colors
$string['categoryprimarycolor'] = '类别主颜色';
$string['categoryprimarycolordesc'] = '类别行渐变背景的主颜色';
$string['categorysecondarycolor'] = '类别次要颜色';
$string['categorysecondarycolordesc'] = '类别行渐变背景的次要颜色';
// Total Row Colors
$string['categorytotalprimarycolor'] = '类别总计行主颜色';
$string['categorytotalprimarycolordesc'] = '类别总计行渐变背景的主颜色';
$string['categorytotalsecondarycolor'] = '类别总计行次要颜色';
$string['categorytotalsecondarycolordesc'] = '类别总计行渐变背景的次要颜色';
$string['coursetotalprimarycolor'] = '课程总计行主颜色';
$string['coursetotalprimarycolordesc'] = '课程总计行渐变背景的主颜色';
$string['coursetotalsecondarycolor'] = '课程总计行次要颜色';
$string['coursetotalsecondarycolordesc'] = '课程总计行渐变背景的次要颜色';
// Grade Value Colors
$string['gradevaluecolor'] = '成绩数值文本颜色';
$string['gradevaluecolordesc'] = '成绩数值的文本颜色';
$string['gradevaluebgcolor'] = '成绩数值背景颜色';
$string['gradevaluebgcolordesc'] = '成绩数值单元格的背景颜色';
$string['percentagecolor'] = '百分比文本颜色';
$string['percentagecolordesc'] = '百分比数值的文本颜色';
$string['percentagebgcolor'] = '百分比背景颜色';
$string['percentagebgcolordesc'] = '百分比单元格的背景颜色';
// AI Settings
$string['aisettings'] = 'AI 分析设置';
$string['aisettingsdesc'] = '配置通过 n8n 与外部 AI 服务的集成。';
$string['enableemailanalysis'] = '启用通过邮件发送分析';
$string['enableemailanalysisdesc'] = '允许用户请求将分析报告发送到其电子邮箱。';
$string['enableinstantanalysis'] = '启用即时分析';
$string['enableinstantanalysisdesc'] = '允许用户在模态弹窗中即时查看分析报告。';
$string['webhookurl'] = 'n8n Webhook 网址';
$string['webhookurldesc'] = '用于处理学生成绩数据的 n8n Webhook 网址。';
$string['token'] = 'n8n Webhook 令牌';
$string['tokendesc'] = '用于在 n8n Webhook 身份验证的安全令牌（在标头中发送）。';
$string['aiprompt'] = 'AI 分析提示词';
$string['aipromptdesc'] = '与学生数据一起发送给 AI 的提示词。自定义此项以调整分析的语气或重点。';
$string['aicooldown'] = '分析冷却时间（分钟）';
$string['aicooldowndesc'] = '分析请求之间的最短时间间隔（分钟），以节省关键数据资源。设为 0 则禁用。';
// Reset Information
$string['resetcolorsheading'] = '重置颜色';
$string['resetcolorsdesc'] = '若要将所有颜色重置为默认值，请清空每个颜色字段并保存设置。插件将自动采用默认配色方案。';

// Student sidebar widget sections.
$string['grades_summary'] = '成绩摘要';
$string['study_activity'] = '学习活动';
$string['past_7_days_actions'] = '过去 7 天（学习活动）';
$string['actions_count'] = '{$a} 次活动';
$string['day_streak'] = '连续学习 {$a} 天';
$string['consecutive_days_active'] = '连续活跃 {$a} 天';

// 自定义侧边栏项目设置。
$string['custom_sidebar_heading'] = '自定义侧边栏项目';
$string['custom_sidebar_desc'] = '在Smart Dashboard侧边栏的“设置”上方添加自定义导航链接。';
$string['custom_sidebar_count'] = '自定义侧边栏项目数量';
$string['custom_sidebar_count_desc'] = '选择下方显示的自定义槽位数量（0到20）。调整后请保存更改以显示或隐藏槽位。';
$string['custom_sidebar_item_heading'] = '自定义侧边栏项目 {$a}';
$string['custom_sidebar_enabled'] = '启用此项目';
$string['custom_sidebar_enabled_desc'] = '取消勾选可暂时隐藏此项目而不丢失配置。';
$string['custom_sidebar_name'] = '项目名称';
$string['custom_sidebar_name_desc'] = '侧边栏导航中显示的文本。支持Moodle多语言过滤器；留空则跳过此槽位。';
$string['custom_sidebar_url'] = '链接地址';
$string['custom_sidebar_url_desc'] = '完整URL（https://...）或Moodle相对路径（/calendar/view.php）。可选占位符：{userid}、{username}、{role}、{targetuserid}。';
$string['custom_sidebar_icon'] = '图标类名 (FontAwesome)';
$string['custom_sidebar_icon_desc'] = '例如 "fa-link"、"fa-book"、"fa-external-link"';
$string['custom_sidebar_newtab'] = '在新标签页中打开';
$string['custom_sidebar_newtab_desc'] = '启用后，点击此链接将在新的浏览器标签页中打开。';
$string['custom_sidebar_roles'] = '可见视图';
$string['custom_sidebar_roles_desc'] = '选择哪些仪表板视图可以看到此自定义侧边栏链接。';
$string['custom_sidebar_role_admin'] = '管理员 / 经理';
$string['custom_sidebar_role_teacher'] = '教师';
$string['custom_sidebar_role_student'] = '学生';


// Student Course Cards & Preferences.
$string['student_course_grade'] = '课程成绩';
$string['student_no_grade_yet'] = '暂无成绩';
$string['student_progress_activities'] = '活动';
$string['student_progress_sections'] = '章节';
$string['student_see_more_dates'] = '查看更多';
$string['student_show_less_dates'] = '收起';
$string['student_no_upcoming_deadlines'] = '暂无即将到期的截止日期';
$string['student_preferences_heading'] = '偏好设置';
$string['student_preferences_desc'] = '自定义控制面板上课程与即将到期任务的显示方式。';
$string['pref_course_due_limit'] = '每张课程卡片显示的截止日期数量';
$string['pref_course_due_limit_desc'] = '选择每张课程卡片上直接显示的即将到期日期数量（1–50），或勾选“显示全部”。';
$string['pref_course_due_count_label'] = '显示数量：';
$string['pref_course_due_all'] = '显示所有即将到期的截止日期';
$string['save_preferences'] = '保存偏好设置';
$string['privacy:metadata:preference:course_due_limit'] = '用户偏好在每张课程卡片上显示的即将到期截止日期数量。';

// Phase 3 Sub-phase 4: Synchronized language pack strings.
$string['access_expires_soon'] = '即将到期';
$string['action_acknowledge'] = '知悉';
$string['action_approve'] = '批准';
$string['action_decline'] = '拒绝';
$string['action_reply'] = '回复';
$string['active_label'] = '门在修';
$string['ai_analysis_desc'] = '配置即时 AI 成绩分析生成、冷却时间限制和自定义提示词说明。';
$string['ai_analysis_disabled'] = '站点管理员已禁用即时 AI 成绩分析。';
$string['ai_not_configured'] = '未配置 AI 提供商。请启用 Moodle Core AI（网站管理 -> AI）或安装 SmartLearn AI Hub。';
$string['all_currencies'] = '所有货币';
$string['all_mentees_overview'] = '所有学员（概览）';
$string['analytics_overview'] = '分析概览';
$string['cachedef_catalog_courses'] = '站点课程目录与公告版本';
$string['cachedef_payment_analytics'] = '支付分析聚合数据';
$string['cachedef_student_summary'] = '学生仪表板会话摘要与公告';
$string['cachedef_system_analytics'] = '系统分析聚合数据';
$string['cachedef_user_heatmap'] = '用户 7 天学习活动热力图';
$string['catalog_all_categories'] = '全部分类';
$string['catalog_all_programs'] = '全部项目';
$string['catalog_all_subcategories'] = '所有子分类';
$string['catalog_all_teachers'] = '全部教师';
$string['catalog_category_label'] = '分类';
$string['catalog_clear_filters'] = '清除筛选';
$string['catalog_explore_courses'] = '探索课程';
$string['catalog_full_catalog'] = '完整目录';
$string['catalog_heading'] = '课程目录';
$string['catalog_heading_desc'] = '用户仪表板上显示的课程目录配置。';
$string['catalog_level2'] = '第 2 级';
$string['catalog_level3'] = '第 3 级';
$string['catalog_next_page'] = '下一页';
$string['catalog_no_courses_available'] = '站点当前没有可用的课程。';
$string['catalog_no_results'] = '未找到符合条件的课程';
$string['catalog_page_of'] = '第 {$a->page} 页，共 {$a->total} 页';
$string['catalog_pagination_aria'] = '课程目录分页';
$string['catalog_prev_page'] = '上一页';
$string['catalog_program_label'] = '项目';
$string['catalog_search_label'] = '搜索';
$string['catalog_search_placeholder'] = '查找课程...';
$string['catalog_showing_range'] = '显示第 {$a->from}–{$a->to} 门课程，共 {$a->total} 门';
$string['catalog_teacher_label'] = '教师';
$string['compact_page_header'] = '紧凑型页面标题栏';
$string['compact_page_header_desc'] = '在智能仪表板上隐藏 Moodle 原生页面标题栏。保持禁用可完全兼容 Boost、Moove、RemUI 和 mb2nl 主题。';
$string['course'] = '课程';
$string['course_ends_countdown'] = '结束时间：{$a->date}（剩余 {$a->days} 天）';
$string['course_ends_on'] = '结束时间：{$a}';
$string['course_ends_one_day'] = '结束时间：{$a}（剩余 1 天）';
$string['course_ends_today'] = '结束时间：{$a}（今天）';
$string['course_enrolment_ended'] = '选课已结束';
$string['course_expired_on'] = '已于 {$a} 到期';
$string['course_expiring_alert_desc'] = '您有即将到期的课程注册。请在访问结束前完成课程作业。';
$string['course_expiring_alert_title'] = '课程访问即将到期';
$string['course_status_expired'] = '已过期';
$string['courses_label'] = '课程：';
$string['currency_filter'] = '货币';
$string['date_range'] = '日期范围';
$string['days_label'] = '天';
$string['delete_report_confirm'] = '确定要删除报告“{$a}”吗？';
$string['delete_report_title'] = '删除已保存的报告';
$string['details'] = '详情';
$string['due_soon_48h'] = '48小时内截止';
$string['exportcsv'] = '导出为 CSV';
$string['failing_courses'] = '不及格课程';
$string['filter_all'] = '全部请求';
$string['filter_pending'] = '仅待处理';
$string['grade_avg'] = '平均分：';
$string['grade_details'] = '成绩详情';
$string['greeting_hi'] = '你好，{$a}';
$string['headermetrics_heading'] = '顶部摘要指标';
$string['headermetrics_heading_desc'] = '配置顶部横幅指标卡片（平均成绩、活跃课程和连续学习）的可见性。';
$string['interactions_7_days'] = '互动次数（7天）';
$string['loading_absence_notices'] = '正在加载请假通知...';
$string['loading_parent_inquiries'] = '正在加载家长咨询...';
$string['mentee_grade_progression'] = '学员成绩变化趋势';
$string['mentee_grade_progression_desc'] = '随时间变化的平均成绩表现。';
$string['mentee_performance_comparison'] = '学员表现对比';
$string['mentees_enrolled'] = '已注册学员';
$string['multicurrency_notice'] = '检测到多种货币。请选择单一货币以准确对比营收占比和图表。';
$string['no_absences'] = '未找到您课程的请假申请。';
$string['no_inquiries'] = '未找到家长咨询。';
$string['open_parentportal'] = '打开完整家长门户';
$string['parent'] = '家长';
$string['parent_no_mentees'] = '您的账户目前没有关联的活动学员。';
$string['parent_requests'] = '家长请求';
$string['parent_requests_heading'] = '家长请求与请假审核';
$string['partner_role_values'] = '合作伙伴角色值';
$string['partner_role_values_desc'] = '配置自定义资料字段后，映射到合作伙伴 / Center-Partner 视图的逗号分隔值。';
$string['payments_heading'] = '支付与营收分析';
$string['payments_heading_desc'] = '配置仪表板中的支付跟踪和营收分析选项卡的可见性。';
$string['pdf_report_subtitle'] = 'AI 表现分析';
$string['percent_of_total'] = '占总计百分比';
$string['privacy:metadata:ai_provider'] = '请求成绩分析时，学生的课程和成绩摘要可能会发送至已配置的 AI 提供商。';
$string['privacy:metadata:ai_provider:grades'] = '用于生成 AI 反馈的课程成绩摘要数据。';
$string['privacy:metadata:ai_provider:userid'] = '正在分析成绩的学生用户 ID。';
$string['privacy:metadata:preference:last_ai_request'] = '用于限流的用户上次 AI 成绩分析请求的时间戳。';
$string['privacy:metadata:preference:last_streak_date'] = '计入用户连续学习记录的最近日历日期。';
$string['privacy:metadata:preference:streak_count'] = '用户当前的连续活跃天数。';
$string['privacy:metadata:preference:theme_mode'] = '用户选择的智能仪表板外观模式（auto、light 或 dark）。';
$string['program_courses'] = '项目课程';
$string['reason'] = '原因';
$string['reply_placeholder'] = '在此输入给家长的回复...';
$string['reply_success'] = '回复发送成功。';
$string['report_deleted_info'] = '报告已删除。';
$string['report_programreport'] = '项目报告';
$string['report_saved_success'] = '报告保存成功！';
$string['report_studentgrades'] = '学生成绩矩阵';
$string['request_success'] = '请求状态更新成功。';
$string['risk_high_threshold'] = '高风险阈值 (%)';
$string['risk_high_threshold_desc'] = '将学生归类为高风险（处于风险中）的最低风险分（0–100）。默认：60。';
$string['risk_medium_threshold'] = '中等风险阈值 (%)';
$string['risk_medium_threshold_desc'] = '将学生归类为中等风险（需关注）的最低风险分（0–100）。默认：30。';
$string['role_adapter_desc'] = '默认情况下，智能仪表板仅依赖 Moodle 标准角色和权限。仅当您的站点在自定义用户资料字段中存储角色提示时才配置这些字段。';
$string['role_adapter_heading'] = '可选角色个人资料字段适配器';
$string['role_profile_field_shortname'] = '角色资料字段简称';
$string['role_profile_field_shortname_desc'] = '可选的自定义用户资料字段简称（例如 main_role）。留空以禁用查找。';
$string['save_report_title'] = '保存魔法报告';
$string['save_report_title_label'] = '报告标题';
$string['section_progress_desc'] = '查看您所有课程的学生学业进度、风险指标和成绩矩阵概览。';
$string['send_reply'] = '发送回复';
$string['showcourseexpiry'] = '显示课程结束日期和到期提醒';
$string['showcourseexpiry_desc'] = '在学生课程卡片上显示选课到期/结束日期，并在即将到期时显示提醒横幅。';
$string['showheadermetrics'] = '显示顶部指标卡片';
$string['showheadermetrics_desc'] = '在顶部仪表板横幅中显示摘要指标卡片。禁用后将完全隐藏。';
$string['showpayments'] = '在仪表板导航中显示支付';
$string['showpayments_desc'] = '在网站管理员的侧边栏导航中显示“支付”部分。禁用或未配置有效收款账户时，将自动隐藏。';
$string['showsitecatalog'] = '未选课时显示课程目录';
$string['showsitecatalog_desc'] = '启用后，未选修任何课程的学生将看到“探索课程”目录；禁用后将显示空状态提示。';
$string['smartdashboard:manageparentrequests'] = '批准或回复家长请求';
$string['smartdashboard:managesettings'] = '管理智能仪表板设置';
$string['smartdashboard:triggerwebhooks'] = '触发外部自动化 Webhook';
$string['smartdashboard:usemagicreports'] = '使用 AI 智能魔法报告';
$string['smartdashboard:viewallusers'] = '在智能仪表板中查看所有用户';
$string['smartdashboard:viewparentrequests'] = '查看家长请求和请假通知';
$string['status'] = '状态';
$string['status_acknowledged'] = '已知悉';
$string['status_alert'] = '状态提醒';
$string['status_approved'] = '已批准';
$string['status_pending'] = '待回复';
$string['status_rejected'] = '已拒绝';
$string['status_replied'] = '已回复';
$string['status_submitted'] = '审核中';
$string['streak_label'] = '连续学习：';
$string['student'] = '学生';
$string['student_expired_courses'] = '已过期';
$string['student_expiring_soon_courses'] = '即将到期';
$string['student_no_active_courses'] = '当前没有在修的活动课程。';
$string['student_no_courses_desc'] = '一旦您选修了课程，它将显示在您的仪表板上。';
$string['student_no_expired_courses'] = '没有已过期的课程。';
$string['student_no_expiring_courses'] = '没有即将到期的课程。';
$string['subject_mastery'] = '学科掌握度';
$string['subject_mastery_desc'] = '各分类下的优势表现。';
$string['tab_absences'] = '请假通知';
$string['tab_inquiries'] = '家长咨询';
$string['teacher_notes_prompt'] = '给家长的可选备注（例如补课说明）：';
$string['theme_mode_auto'] = '自动';
$string['theme_mode_dark'] = '深色';
$string['theme_mode_desc'] = '选择智能仪表板是自动跟随 Moodle 主题或系统设置，还是固定为浅色或深色模式。';
$string['theme_mode_label'] = '仪表板外观模式';
$string['theme_mode_light'] = '浅色';
$string['theme_mode_switcher_aria'] = '仪表板配色方案切换器';
$string['today_date'] = '今天：{$a}';
$string['total_revenue'] = '总营收';
$string['unknown'] = '未知';
$string['view_detailed_grades_report'] = '查看完整成绩报告';
$string['view_program_report'] = '查看项目报告';

// Teacher performance analytics.
$string['section_teacher_performance'] = '教师绩效';
$string['smartdashboard:viewteacherperformance'] = '查看教师绩效分析';
$string['messageprovider:teacher_perf_reminder'] = '教师绩效批改提醒';
$string['messageprovider:teacher_perf_admin_digest'] = '管理员教师绩效升级摘要';
$string['task_calculate_teacher_performance'] = '计算教师绩效分析快照';
$string['task_send_teacher_perf_alerts'] = '发送教师绩效 SLA 提醒与升级摘要';
$string['tperf_heading'] = '教师绩效分析';
$string['tperf_heading_desc'] = '配置教师活动跟踪、延迟批改 SLA、快照计划（<a href="{$a}">计划任务</a>）以及自动两阶段升级提醒。';
$string['tperf_enabled'] = '启用教师绩效分析';
$string['tperf_enabled_desc'] = '向管理员和权限范围内的经理显示教师绩效部分。';
$string['tperf_allow_teacher_self_view'] = '允许教师查看自身绩效';
$string['tperf_allow_teacher_self_view_desc'] = '向教师显示仅包含其本人课程和指标的“我的绩效”视图。';
$string['tperf_my_performance'] = '我的绩效';
$string['tperf_empty_snapshot_self_desc'] = '管理员尚未生成初始绩效快照。';
$string['tperf_data_mode'] = '数据计算模式';
$string['tperf_data_mode_desc'] = '“已存快照”读取预计算指标以实现即时加载；“实时 SQL”结合 MUC 缓存查询最新数据。';
$string['tperf_data_mode_snapshot'] = '已存快照（推荐）';
$string['tperf_data_mode_live'] = '实时批量 SQL + MUC 缓存';
$string['tperf_schedule_frequency'] = '快照计划频率';
$string['tperf_schedule_frequency_desc'] = '后台任务重新计算教师绩效快照的频率。';
$string['tperf_freq_hourly'] = '每小时';
$string['tperf_freq_every6h'] = '每 6 小时';
$string['tperf_freq_daily'] = '每天';
$string['tperf_freq_weekly'] = '每周';
$string['tperf_schedule_hour'] = '快照运行时间';
$string['tperf_schedule_hour_desc'] = '每日/每周快照运行的首选时间（服务器时间）。';
$string['tperf_max_log_lookback_days'] = '最大日志回溯天数（天）';
$string['tperf_max_log_lookback_days_desc'] = '在“全部时间”查询中扫描标准日志的天数上限。';
$string['tperf_teacher_roles'] = '要跟踪的教师角色';
$string['tperf_teacher_roles_desc'] = '选择要纳入教师绩效分析的 Moodle 角色。';
$string['tperf_delay_mode'] = '延迟批改规则';
$string['tperf_delay_mode_desc'] = '选择如何将待批改的提交归类为延迟。';
$string['tperf_delay_mode_hybrid'] = '混合 SLA（若已设置批改截止日期则按截止日期，否则按 SLA 小时数）';
$string['tperf_delay_mode_fixed_sla'] = '提交后的固定 SLA 小时数';
$string['tperf_delay_mode_duedate_only'] = '仅使用 Moodle 截止日期';
$string['tperf_sla_hours'] = '批改 SLA 阈值（小时）';
$string['tperf_sla_hours_desc'] = '学生提交后未批改作业被标记为延迟的小时数（默认：72）。';
$string['tperf_score_enabled'] = '启用加权绩效评分（0–100）';
$string['tperf_score_enabled_desc'] = '在健康状态徽章旁显示基于权限自适应的 0–100 绩效评分。';
$string['tperf_weight_grading'] = '评分权重：批改 SLA 与及时性';
$string['tperf_weight_grading_desc'] = '批改及时性和 SLA 达成率的相对权重。';
$string['tperf_weight_forum'] = '评分权重：讨论区参与度';
$string['tperf_weight_forum_desc'] = '讨论区发帖与回复的相对权重。';
$string['tperf_weight_content'] = '评分权重：内容创建';
$string['tperf_weight_content_desc'] = '创建课程活动与资源的相对权重（非编辑教师不计入）。';
$string['tperf_weight_presence'] = '评分权重：教师活跃度';
$string['tperf_weight_presence_desc'] = '在课程中活跃天数的相对权重。';
$string['tperf_weight_outcomes'] = '评分权重：学生成效';
$string['tperf_weight_outcomes_desc'] = '学生平均成绩与完成率的相对权重。';
$string['tperf_auto_remind_teachers'] = '自动阶段 1：教师提醒';
$string['tperf_auto_remind_teachers_desc'] = '当教师存在延迟批改项目时自动发送通知。';
$string['tperf_auto_admin_digest'] = '自动阶段 2：管理员升级摘要';
$string['tperf_auto_admin_digest_desc'] = '如果延迟批改在宽限期后仍未处理，则向管理员/经理发送汇总摘要。';
$string['tperf_escalation_grace_hours'] = '管理员升级宽限期（小时）';
$string['tperf_escalation_grace_hours_desc'] = '提醒教师后，在将未解决的延迟升级至管理员之前等待的小时数（默认：24）。';
$string['tperf_reminder_cooldown_hours'] = '提醒冷却时间（小时）';
$string['tperf_reminder_cooldown_hours_desc'] = '针对同一课程积压项目的重复通知之间的最小间隔小时数（默认：48）。';
$string['tperf_title'] = '教师绩效分析';
$string['tperf_recalculate_now'] = '立即重新计算';
$string['tperf_export_csv'] = '导出 CSV';
$string['tperf_empty_snapshot_title'] = '尚未生成绩效快照。';
$string['tperf_empty_snapshot_desc'] = '点击“立即计算”以生成初始教师绩效指标。';
$string['tperf_calculate_now'] = '立即计算';
$string['tperf_date_range'] = '日期范围';
$string['tperf_window_7d'] = '最近 7 天';
$string['tperf_window_30d'] = '最近 30 天';
$string['tperf_window_90d'] = '最近 90 天';
$string['tperf_window_all'] = '全部时间';
$string['tperf_window_custom'] = '自定义范围';
$string['tperf_date_from'] = '开始日期';
$string['tperf_date_to'] = '结束日期';
$string['tperf_all_categories'] = '全部分类';
$string['tperf_all_courses'] = '全部课程';
$string['tperf_status'] = '健康状态';
$string['tperf_status_all'] = '全部状态';
$string['tperf_status_on_track'] = '正常';
$string['tperf_status_needs_attention'] = '需关注';
$string['tperf_status_delayed'] = '已延迟';
$string['tperf_search_teacher'] = '搜索教师';
$string['tperf_search_placeholder'] = '姓名或电子邮箱...';
$string['tperf_active_courses_only'] = '仅显示活跃课程';
$string['tperf_kpi_teachers'] = '教师';
$string['tperf_kpi_graded'] = '已批改（作业 + 测验）';
$string['tperf_kpi_pending'] = '待批改积压';
$string['tperf_kpi_delayed'] = '延迟 / 逾期';
$string['tperf_kpi_turnaround'] = '平均处理时长';
$string['tperf_chart_grading'] = '已批改 vs. 待批改与延迟（前 10 名）';
$string['tperf_chart_mix'] = '教师活动构成';
$string['tperf_chart_trend'] = '每周活动趋势';
$string['tperf_col_teacher'] = '教师';
$string['tperf_col_graded'] = '已批改';
$string['tperf_col_turnaround'] = '处理时长';
$string['tperf_col_backlog'] = '待批改 / 延迟';
$string['tperf_col_forums'] = '讨论区（主题/回复）';
$string['tperf_col_created'] = '已创建';
$string['tperf_col_presence'] = '活跃度';
$string['tperf_col_outcomes'] = '成效';
$string['tperf_col_status'] = '状态 / 评分';
$string['tperf_col_actions'] = '操作';
$string['tperf_no_teachers'] = '没有符合所选筛选条件的教师。';
$string['tperf_last_updated'] = '最后更新';
$string['tperf_never_calculated'] = '尚未计算';
$string['tperf_recalculate_success'] = '教师绩效快照已重新计算。';
$string['tperf_recalculate_busy'] = '快照计算正在进行中，请稍后再试。';
$string['tperf_detail_title'] = '教师绩效详情';
$string['tperf_course_breakdown'] = '按课程明细';
$string['tperf_pending_items_list'] = '待批改与延迟项目';
$string['tperf_no_pending_items'] = '未找到该教师的待批改项目。';
$string['tperf_open_grading'] = '批改';
$string['tperf_details'] = '详情';
$string['tperf_remind'] = '提醒';
$string['tperf_remind_title'] = '发送批改提醒';
$string['tperf_remind_subject'] = '主题';
$string['tperf_remind_message'] = '内容';
$string['tperf_send_reminder'] = '发送提醒';
$string['tperf_remind_default_subject'] = '批改提醒：{$a} 个延迟项目';
$string['tperf_remind_default_body'] = '您好，{$a->fullname}：

您目前的课程中有 {$a->count} 个延迟批改项目等待审阅。请尽快查看您的批改队列。

谢谢。';
$string['tperf_remind_sent'] = '已向教师发送提醒通知。';
$string['tperf_auto_reminder_subject'] = '需要处理：{$a} 个延迟批改项目';
$string['tperf_auto_reminder_body'] = '您好，{$a->fullname}：

您目前在以下课程中共有 {$a->count} 个延迟批改项目：
{$a->courses}

请前往此处查看并批改：{$a->url}';
$string['tperf_admin_digest_subject'] = '教师绩效升级：{$a} 个未解决的延迟队列';
$string['tperf_admin_digest_body'] = '以下 {$a->count} 个教师课程队列在配置的宽限期后仍处于延迟状态：
{$a->items}

查看教师绩效分析：{$a->url}';

// Privacy metadata for teacher performance analytics.
$string['privacy:metadata:tperf'] = '按课程和时间窗口预计算的教师绩效指标。';
$string['privacy:metadata:tperf:userid'] = '教师的用户 ID。';
$string['privacy:metadata:tperf:courseid'] = '课程的 ID。';
$string['privacy:metadata:tperf:windowkey'] = '时间窗口键（7d、30d、90d 或 all）。';
$string['privacy:metadata:tperf:perf_score'] = '计算出的绩效评分（0-100）。';
$string['privacy:metadata:tperf:health_status'] = '计算出的健康状态。';
$string['privacy:metadata:tperf:timecalculated'] = '快照计算的时间戳。';
$string['privacy:metadata:tpalert'] = '跟踪针对延迟批改的 SLA 提醒通知和升级记录。';
$string['privacy:metadata:tpalert:teacherid'] = '教师的用户 ID。';
$string['privacy:metadata:tpalert:courseid'] = '课程的 ID。';
$string['privacy:metadata:tpalert:delayed_count'] = '检测到的延迟项目数量。';
$string['privacy:metadata:tpalert:teacher_notified_at'] = '上次通知教师的时间戳。';
$string['privacy:metadata:tpalert:admin_escalated_at'] = '延迟升级至管理员的时间戳。';

// Additional security and privacy metadata strings.
$string['error_magic_report_failed'] = '无法运行报告，请检查您的请求并重试。';
$string['error_webhook_https_required'] = '当配置了身份验证令牌时，Webhook 网址必须使用 HTTPS。';
$string['privacy:metadata:n8n:fullname'] = '包含在 Webhook 预警中的学生全名。';
$string['privacy:metadata:n8n:email'] = '包含在 Webhook 预警中的学生电子邮箱地址。';
$string['privacy:metadata:n8n:username'] = '包含在 Webhook 导出中的学生用户名。';
$string['privacy:metadata:n8n:grades'] = '用于分析或通知而传输的课程成绩数据。';
$string['privacy:metadata:n8n:triggered_by'] = '触发手动 Webhook 推送的用户全名。';
$string['privacy:metadata:ai_provider:fullname'] = '包含在成绩分析提示词中的学生全名。';
