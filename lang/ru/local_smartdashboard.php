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
 * Russian language strings for Smart Dashboard.
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['pluginname'] = 'Интеллектуальная панель';
$string['smartdashboard:view'] = 'Просмотр интеллектуальной панели';
$string['mycourses'] = 'Мои курсы';
$string['nocourses'] = 'Вы пока не ведете ни одного курса.';
$string['gotocourse'] = 'Перейти к курсу';
$string['students'] = 'студенты';
$string['enrollments'] = 'Зачисления';
$string['activities'] = 'Активности';
$string['needsgrading'] = 'Работы, требующие проверки';
$string['section_overview'] = 'Обзор';
$string['section_grading'] = 'Оценивание';
$string['section_progress'] = 'Прогресс студентов';
$string['section_analytics'] = 'Аналитика';
$string['section_settings'] = 'Настройки';

// Student Dashboard Settings.
$string['student_icons_heading'] = 'Иконки панели студента';
$string['student_icons_desc'] = 'Настройте иконки, отображаемые на приветственном баннере панели студента.';
$string['icon_heading'] = 'Иконка {$a}';
$string['icon_name'] = 'Название иконки';
$string['icon_class'] = 'Класс иконки (FontAwesome)';
$string['icon_class_desc'] = 'например, "fa-book", "fa-graduation-cap"';
$string['icon_url'] = 'URL ссылки';
$string['welcomebackstudent'] = 'С возвращением, {$a}!';

// Dashboard Replacement Settings.
$string['redirect_heading'] = 'Замена личного кабинета';
$string['redirect_desc'] = 'Настройте, заменяет ли Интеллектуальная панель стандартный личный кабинет Moodle для определенных ролей.';
$string['enabledirect'] = 'Включить замену личного кабинета';
$string['enabledirect_desc'] = 'Если включено, пользователи с выбранными ролями при переходе в стандартный личный кабинет будут перенаправлены сюда.';
$string['redirectroles'] = 'Роли для перенаправления';
$string['redirectroles_desc'] = 'Выберите роли, которые следует перенаправлять на Интеллектуальную панель. Это повлияет на пользователей с ЛЮБОЙ из этих ролей в ЛЮБОМ контексте.';
$string['redirectadmins'] = 'Перенаправлять администраторов сайта';
$string['redirectadmins_desc'] = 'Следует ли также перенаправлять администраторов сайта?';

// Appearance Settings.
$string['appearance_heading'] = 'Внешний вид';
$string['appearance_desc'] = 'Настройте внешний вид Интеллектуальной панели.';
$string['thememode'] = 'Цветовая схема';
$string['thememode_desc'] = 'Выберите цветовую схему для панели. Используйте «Светлая», если ваша тема Moodle со светлым фоном, или «Темная» для сайтов с темной темой.';
$string['thememode_dark'] = 'Темная тема';
$string['thememode_light'] = 'Светлая тема';
$string['todays_agenda'] = 'План на сегодня';
$string['payment_calc_mode'] = 'Режим расчета платежей';
$string['payment_calc_mode_desc'] = 'Выберите, как аналитика платежей рассчитывает доход и количество студентов.';
$string['save_settings'] = 'Сохранить настройки';
$string['latest_announcements'] = 'Последние объявления';
$string['dont_show_again'] = 'Больше не показывать';
$string['close'] = 'Закрыть';
$string['magic_reports_title'] = 'Магические отчеты (Анализ ИИ)';
$string['magic_reports_desc'] = 'Задавайте вопросы о ваших данных на обычном языке, и искусственный интеллект сформирует отчет для вас.';
$string['saved_reports'] = 'Сохраненные отчеты';
$string['loading'] = 'Загрузка...';
$string['ask_a_question'] = 'Задайте вопрос';
$string['generate'] = 'Сгенерировать';
$string['result'] = 'Результат';
$string['save_report'] = 'Сохранить отчет';
$string['assignments_needing_grading'] = 'Задания, требующие проверки';
$string['student_welcome_sub'] = 'Здесь представлены ваши успехи и учебные материалы.';
$string['welcome_back'] = 'С возвращением!';
$string['teacher_welcome_sub'] = 'Здесь представлены курсы, которые вы ведете. Отслеживайте прогресс студентов, оценивание и данные об их активности.';
$string['parent_welcome_sub'] = 'Здесь вы можете отслеживать успеваемость и активность ваших подопечных.';
$string['parent_mentees_title'] = 'Ваши подопечные';
$string['parent_overall_performance'] = 'Общая успеваемость';
$string['parent_upcoming_deadlines'] = 'Ближайшие сроки сдачи';
$string['parent_recent_results'] = 'Последние результаты';
$string['parent_no_data'] = 'Нет данных';
$string['parent_view_calendar'] = 'Посмотреть календарь';
$string['parent_average_grade'] = 'Средняя оценка';
$string['saving'] = 'Сохранение...';
$string['filter_by_cat'] = 'Фильтр по категориям';
$string['select_category'] = 'Выберите категорию...';
$string['show_courses'] = 'Показать курсы';
$string['total_enrollments'] = 'Всего зачислений';
$string['direct_sum'] = 'Прямая сумма';
$string['unique_students'] = 'Уникальные студенты';
$string['subcategories'] = 'Подкатегории';
$string['courses'] = 'Курсы';
$string['select_category_to_view'] = 'Пожалуйста, выберите категорию и нажмите «Показать курсы» для просмотра данных.';
$string['select_category_to_filter'] = 'Выберите определенную категорию для фильтрации результатов.';
$string['no_courses_found'] = 'Не найдено курсов, соответствующих вашему выбору.';
$string['dashboard'] = 'Личный кабинет';
$string['overview'] = 'Обзор';
$string['risk'] = 'Информация о рисках';
$string['detailed'] = 'Подробно';
$string['grades_overview'] = 'Обзор оценок';
$string['payments'] = 'Платежи';
$string['magic_reports'] = 'Магические отчеты';
$string['payment_analytics'] = 'Аналитика платежей';
$string['time_range'] = 'Временной диапазон';
$string['all_time'] = 'За все время';
$string['today'] = 'Сегодня';
$string['past_7_days'] = 'За последние 7 дней';
$string['past_30_days'] = 'За последние 30 дней';
$string['past_year'] = 'За прошлый год';
$string['custom_range'] = 'Пользовательский диапазон';
$string['from'] = 'С';
$string['to'] = 'По';
$string['category'] = 'Категория';
$string['system_analytics'] = 'Системная аналитика';
$string['student_grades_will_appear'] = 'Здесь появятся оценки студента.';
$string['no_pending_tasks'] = 'У вас нет ожидающих задач или адаптивных планов обучения на сегодня.';
$string['caught_up'] = 'Все задания выполнены!';
$string['due_today'] = 'Срок сдачи сегодня';
$string['go_to_course'] = 'Перейти к курсу';
$string['role_student'] = 'Студент';
$string['role_teacher'] = 'Преподаватель';
$string['role_parent'] = 'Родитель';
$string['parent_terminology'] = 'Терминология роли родителя';
$string['parent_terminology_desc'] = 'Выберите слово, используемое для описания роли Родителя/Наставника на панели.';
$string['term_parent'] = 'Родитель';
$string['term_mentor'] = 'Наставник';
$string['term_partner'] = 'Партнер';
$string['term_supervisor'] = 'Академический куратор';
$string['term_guardian'] = 'Опекун';
$string['term_sponsor'] = 'Спонсор';

// Privacy API Strings — Reports table.
$string['privacy:metadata:reports'] = 'Сохраненные пользовательские отчеты, созданные с помощью ИИ.';
$string['privacy:metadata:reports:userid'] = 'Пользователь, создавший отчет.';
$string['privacy:metadata:reports:title'] = 'Название сохраненного отчета.';
$string['privacy:metadata:reports:description'] = 'Необязательное описание или исходный запрос к ИИ.';
$string['privacy:metadata:reports:sql_query'] = 'SQL-запрос, сгенерированный для отчета.';
$string['privacy:metadata:reports:timecreated'] = 'Время создания отчета.';
$string['privacy:metadata:reports:timemodified'] = 'Время последнего изменения отчета.';
$string['privacy:metadata:preference:dismissed_announcements'] = 'Хранит идентификаторы объявлений панели, которые пользователь скрыл.';

// Privacy API Strings — Risk table.
$string['privacy:metadata:risk'] = 'Снимки оценок студентов группы риска, рассчитываемые ежедневно механизмом анализа рисков.';
$string['privacy:metadata:risk:userid'] = 'Студент, чей риск оценивался.';
$string['privacy:metadata:risk:courseid'] = 'Контекст курса для оценки риска.';
$string['privacy:metadata:risk:riskscore'] = 'Рассчитанный показатель риска (0-100).';
$string['privacy:metadata:risk:risklevel'] = 'Классификация риска (низкий, средний или высокий).';
$string['privacy:metadata:risk:timecreated'] = 'Время расчета показателя риска.';

// Privacy API Strings — n8n external data link.
$string['privacy:metadata:n8n'] = 'Данные студентов группы риска могут отправляться во внешний вебхук n8n, настроенный администратором.';
$string['privacy:metadata:n8n:userid'] = 'ID пользователя студента группы риска.';
$string['privacy:metadata:n8n:courseid'] = 'ID курса, связанного с оповещением о риске.';
$string['privacy:metadata:n8n:riskscore'] = 'Показатель риска, отправленный во внешний вебхук.';

// Privacy API Strings — AI Grades table.
$string['privacy:metadata:ai_grades'] = 'История анализа ИИ и отзывы по оценкам студента.';
$string['privacy:metadata:ai_grades:userid'] = 'Студент, чьи оценки были проанализированы.';
$string['privacy:metadata:ai_grades:report_html'] = 'HTML-код рекомендаций и отзывов, сгенерированных ИИ.';
$string['privacy:metadata:ai_grades:timecreated'] = 'Временная метка генерации анализа.';

// At-Risk Student Alert System.
$string['task_calculate_risk'] = 'Расчет показателей студентов группы риска';
$string['risk_heading'] = 'Оповещения о студентах группы риска';
$string['risk_heading_desc'] = 'Настройте систему раннего предупреждения о студентах группы риска. Механизм анализа рисков запускается ежедневно и оценивает каждого студента на основе приведенных ниже взвешенных критериев. Преподаватели автоматически получают уведомления, когда риск студента становится высоким.';
$string['n8n_webhook_url'] = 'URL вебхука n8n';
$string['n8n_webhook_url_desc'] = 'URL-адрес вебхука рабочего процесса n8n для отправки данных студентов группы риска.';
$string['n8n_webhook_token'] = 'Токен вебхука n8n';
$string['n8n_webhook_token_desc'] = 'Необязательный токен Bearer для аутентификации в вебхуке n8n.';
$string['risk_max_inactive_days'] = 'Макс. дней неактивности';
$string['risk_max_inactive_days_desc'] = 'Количество дней неактивности, после которого показатель риска по входу достигает 100%. По умолчанию: 14 дней.';
$string['risk_weight_login'] = 'Вес: Свежесть входа';
$string['risk_weight_completion'] = 'Вес: Завершение курса';
$string['risk_weight_grade'] = 'Вес: Оценка за курс';
$string['risk_weight_overdue'] = 'Вес: Просроченные задания';
$string['risk_weight_adaptiveplan'] = 'Вес: Выполнение адаптивного плана';
$string['risk_weight_desc'] = 'Относительный вес для этого критерия (значения нормализуются до 100%). По умолчанию: 20.';
$string['risk_weight_adaptiveplan_desc'] = 'Относительный вес выполнения адаптивного плана. Автоматически перераспределяется, если mod_adaptiveplan не установлен. По умолчанию: 20.';
$string['risk_alert_subject'] = 'Оповещение о риске: {$a} требует внимания';
$string['risk_alert_body'] = 'Студент {$a->studentname} отмечен как входящий в группу риска в курсе "{$a->coursename}" с показателем риска {$a->riskscore}%.

Пожалуйста, проверьте успеваемость этого студента и рассмотрите возможность предложить ему помощь.

Перейдите в панель управления для получения подробной информации.';
$string['risk_alert_body_html'] = '<p><strong>Студент {$a->studentname}</strong> был отмечен как находящийся <span style="color:#dc3545;font-weight:bold;">в группе риска</span> в курсе "<strong>{$a->coursename}</strong>" с показателем риска <strong>{$a->riskscore}%</strong>.</p><p>Пожалуйста, проверьте успеваемость этого студента и рассмотрите возможность оказать ему поддержку.</p>';
$string['risk_alert_small'] = '{$a->studentname} в группе риска в {$a->coursename}';
$string['risk_level_low'] = 'В норме';
$string['risk_level_medium'] = 'На контроле';
$string['risk_level_high'] = 'В группе риска';
$string['risk_score'] = 'Показатель риска';
$string['risk_no_data'] = 'Данные о рисках пока недоступны. Система рассчитывает показатели риска ежедневно.';
$string['messageprovider:risk_alert'] = 'Уведомления о студентах группы риска';

// Subplugin definition strings
$string['subplugintype_smartdashboardrule'] = 'Правило риска интеллектуальной панели';
$string['subplugintype_smartdashboardrule_plural'] = 'Правила риска интеллектуальной панели';

// Mobile App Support.
$string['mobile_no_data'] = 'Нет данных. Потяните вниз, чтобы обновить.';
$string['at_risk_students'] = 'Студенты группы риска';
$string['risk_high'] = 'Высокий риск';
$string['risk_medium'] = 'Средний риск';
$string['risk_low'] = 'Низкий риск';
$string['grading_pending'] = 'Ожидает оценки';
$string['total_students'] = 'Всего студентов';
$string['total_courses'] = 'Всего курсов';
$string['due_date'] = 'Срок сдачи';

// Error messages (Issue 8: replacing hard-coded strings).
$string['error_access_denied'] = 'Доступ запрещен';
$string['error_webhook_not_configured'] = 'URL вебхука n8n не настроен.';
$string['error_invalid_json'] = 'Недопустимые данные JSON.';
$string['error_invalid_action'] = 'Недопустимое действие';
$string['error_n8n_error'] = 'Ошибка n8n: {$a}';
$string['success_data_sent'] = 'Данные успешно отправлены в n8n!';
$string['student_count_display'] = 'Отображение количества студентов';

// Strings for overview tooltips.
$string['direct_sum_tooltip'] = 'Сумма студентов во всех курсах (включает дубликаты)';
$string['unique_students_tooltip'] = 'Количество уникальных студентов (без дубликатов)';

// Strings for magic reports.
$string['magic_prompt_placeholder'] = 'напр., Покажи топ-5 курсов с самым низким уровнем завершения...';
$string['magic_ai_description'] = 'Использование ИИ для перевода естественного языка в SQL-запросы.';
$string['show_generated_sql'] = 'Показать сгенерированный SQL';

// Chart title strings for payment analytics.
$string['chart_revenue_distribution'] = 'Распределение доходов';
$string['chart_students_revenue_category'] = 'Студенты и доход по категориям';

// Student Overview strings.
$string['student_my_courses'] = 'Мои курсы';
$string['student_upcoming_deadlines'] = 'Ближайшие сроки сдачи';
$string['student_my_grades'] = 'Мои оценки';
$string['student_overall_average'] = 'Общий средний балл';
$string['student_complete'] = 'завершено';
$string['student_no_deadlines'] = 'Нет предстоящих сроков сдачи — вы все выполнили!';
$string['student_no_grades'] = 'Оценок пока нет.';
$string['student_no_courses'] = 'Вы не записаны ни на один курс.';
$string['student_no_progress'] = 'Не отслеживается';
$string['student_due_soon'] = 'Через {$a} дн.';
$string['student_view_course'] = 'Просмотреть курс';
$string['student_course_progress'] = 'Прогресс в курсе';
$string['student_active_courses'] = 'Активные курсы';
$string['student_next_deadline'] = 'Следующий срок сдачи';
$string['student_recent_feedback'] = 'Последние отзывы';
$string['student_no_feedback'] = 'Нет недавних отзывов.';
$string['student_none'] = 'Нет';
$string['student_my_badges'] = 'Мои последние значки';
$string['student_no_badges'] = 'Вы еще не получили ни одного значка. Продолжайте стараться!';

// Strings ported from report_studentgrades.
$string['studentgrades:view'] = 'Просмотр отчета об оценках студента по курсу';
$string['studentgrades:viewall'] = 'Просмотр отчетов об оценках по курсу всех пользователей';
$string['selectuser'] = 'Выберите пользователя';
$string['exporthtml'] = 'Экспорт в HTML';
$string['includedescription'] = 'Включить описание';
$string['nousers'] = 'Пользователи не найдены';
$string['student_nocourses'] = 'Студент не записан ни на один курс';
$string['user'] = 'Студент';
$string['reportdate'] = 'Дата отчета';
$string['coursename'] = 'Курс';
$string['gradeitem'] = 'Элемент оценивания';
$string['grade'] = 'Оценка';
$string['range'] = 'Диапазон';
$string['percentage'] = 'Процент';
$string['total'] = 'Итого';
$string['coursetotal'] = 'Итог по курсу';
$string['overallsummary'] = 'Общая сводка';
$string['totalcourses'] = 'Всего курсов';
$string['viewmygrades'] = 'Посмотреть мои оценки';
$string['exportmygrades'] = 'Экспортировать мои оценки';
// Added for marketplace compliance
$string['nocontenttoexport'] = 'Нет содержимого для экспорта.';
$string['filtergrades'] = 'Фильтровать оценки';
$string['allcourses'] = 'Все курсы';
$string['categorysearch'] = 'Категория / Поиск';
$string['typetofilter'] = 'Введите для фильтрации...';
$string['analyzeandemail'] = 'Проанализировать и отправить мне';
$string['dailylimitreached'] = 'Достигнут дневной лимит. Пожалуйста, подождите {$a} мин. перед генерацией нового анализа.';
$string['viewanalysisnow'] = 'Посмотреть анализ сейчас';
$string['generatinganalysis'] = 'Генерация анализа...';
$string['talkingtocoreai'] = 'Связь с Moodle AI...';
$string['aianalysisresult'] = 'Результат анализа ИИ';
$string['downloadpdf'] = 'Скачать PDF';
$string['communicationerror'] = 'Ошибка связи';
$string['analysishistory'] = 'История анализов';
$string['defaultprompt'] = 'Вы — образовательный ИИ-ассистент. Проанализируйте следующие данные об успеваемости студента. Данные включают описания курсов, активности, максимальные баллы, оценки студента и описания заданий. Предоставьте конструктивный анализ сильных сторон студента и областей, требующих улучшения, на основе этих данных.';
$string['privacy:metadata:userid'] = 'ID пользователя.';
$string['privacy:metadata:grades'] = 'Данные об оценках пользователя.';
$string['privacy:metadata:n8n_webhook_summary'] = 'Данные оценок отправляются в вебхук n8n для анализа ИИ.';
$string['permissiondenied'] = 'В доступе отказано. Вы вошли с ID пользователя: {$a->currentuserid}, но запросили данные для ID пользователя: {$a->userid}. Требуются соответствующие права или привязанная учетная запись родителя.';
$string['airesponsesuccessnocontent'] = 'Ответ ИИ успешен, но содержимое отсутствует. Необработанные данные: {$a}';
$string['aiprovidererror'] = 'Ошибка поставщика ИИ: {$a}';
$string['errorinitializingai'] = 'Ошибка инициализации действия ИИ: {$a}';
$string['aimockresponse'] = 'Ответ системы ИИ: Здравствуйте! Я получил ваше сообщение. (Классы Moodle Core AI не обнаружены, отображается тестовый ответ)';
$string['generalerror'] = 'Ошибка: {$a}';
$string['invalidaction'] = 'Недопустимое действие';
$string['success'] = 'Успешно';
$string['unknownerror'] = 'Произошла неизвестная ошибка';
$string['aiconfigmissing'] = 'Конфигурация ИИ (URL вебхука) не найдена в настройках отчета об оценках студентов.';
$string['analysisrequestsent'] = 'Запрос на анализ успешно отправлен!';
$string['failedtosenddata'] = 'Не удалось отправить данные. Код HTTP: {$a->code} Ответ: {$a->response}';
// Color Settings
$string['colorsettings'] = 'Настройки цветов';
$string['colorsettingsdesc'] = 'Настройте цвета, используемые в HTML-отчетах об оценках. Эти параметры позволяют соответствовать фирменному стилю учебного заведения и повысить доступность восприятия.';
// Header Colors
$string['headerprimarycolor'] = 'Основной цвет заголовка';
$string['headerprimarycolordesc'] = 'Основной цвет градиентного фона заголовка отчета';
$string['headersecondarycolor'] = 'Вторичный цвет заголовка';
$string['headersecondarycolordesc'] = 'Вторичный цвет градиентного фона заголовка отчета';
$string['headertextcolor'] = 'Цвет текста заголовка';
$string['headertextcolordesc'] = 'Цвет текста для заголовка отчета';
// Grade Performance Colors
$string['gradeexcellentcolor'] = 'Цвет отличной оценки';
$string['gradeexcellentcolordesc'] = 'Цвет индикатора отличной успеваемости';
$string['gradegoodcolor'] = 'Цвет хорошей оценки';
$string['gradegoodcolordesc'] = 'Цвет индикатора хорошей успеваемости';
$string['gradeaveragecolor'] = 'Цвет средней оценки';
$string['gradeaveragecolordesc'] = 'Цвет индикатора средней успеваемости';
$string['gradepoorcolor'] = 'Цвет неудовлетворительной оценки';
$string['gradepoorcolordesc'] = 'Цвет индикатора низкой успеваемости';
// Table Colors
$string['tablebordercolor'] = 'Цвет границ таблицы';
$string['tablebordercolordesc'] = 'Цвет границ таблицы и разделителей ячеек';
$string['rowalternatecolor'] = 'Цвет чередующихся строк';
$string['rowalternatecolordesc'] = 'Цвет фона для чередующихся строк таблицы';
$string['rowhovercolor'] = 'Цвет строки при наведении';
$string['rowhovercolordesc'] = 'Цвет фона при наведении курсора на строки таблицы';
// Category Colors
$string['categoryprimarycolor'] = 'Основной цвет категории';
$string['categoryprimarycolordesc'] = 'Основной цвет градиентного фона строки категории';
$string['categorysecondarycolor'] = 'Вторичный цвет категории';
$string['categorysecondarycolordesc'] = 'Вторичный цвет градиентного фона строки категории';
// Total Row Colors
$string['categorytotalprimarycolor'] = 'Основной цвет итога категории';
$string['categorytotalprimarycolordesc'] = 'Основной цвет градиентного фона строки итога категории';
$string['categorytotalsecondarycolor'] = 'Вторичный цвет итога категории';
$string['categorytotalsecondarycolordesc'] = 'Вторичный цвет градиентного фона строки итога категории';
$string['coursetotalprimarycolor'] = 'Основной цвет итога по курсу';
$string['coursetotalprimarycolordesc'] = 'Основной цвет градиентного фона строки итога по курсу';
$string['coursetotalsecondarycolor'] = 'Вторичный цвет итога по курсу';
$string['coursetotalsecondarycolordesc'] = 'Вторичный цвет градиентного фона строки итога по курсу';
// Grade Value Colors
$string['gradevaluecolor'] = 'Цвет текста значения оценки';
$string['gradevaluecolordesc'] = 'Цвет текста для значений оценок';
$string['gradevaluebgcolor'] = 'Цвет фона значения оценки';
$string['gradevaluebgcolordesc'] = 'Цвет фона для ячеек со значениями оценок';
$string['percentagecolor'] = 'Цвет текста процентов';
$string['percentagecolordesc'] = 'Цвет текста для процентных значений';
$string['percentagebgcolor'] = 'Цвет фона процентов';
$string['percentagebgcolordesc'] = 'Цвет фона для ячеек с процентами';
// AI Settings
$string['aisettings'] = 'Настройки анализа ИИ';
$string['aisettingsdesc'] = 'Настройте интеграцию с внешними сервисами ИИ через n8n.';
$string['enableemailanalysis'] = 'Включить анализ по электронной почте';
$string['enableemailanalysisdesc'] = 'Разрешить пользователям запрашивать отчет с анализом на их электронную почту.';
$string['enableinstantanalysis'] = 'Включить мгновенный анализ';
$string['enableinstantanalysisdesc'] = 'Разрешить пользователям мгновенно просматривать отчет с анализом во всплывающем окне.';
$string['webhookurl'] = 'URL вебхука n8n';
$string['webhookurldesc'] = 'URL-адрес вебхука n8n, который будет обрабатывать данные оценок студентов.';
$string['token'] = 'Токен вебхука n8n';
$string['tokendesc'] = 'Безопасный токен для аутентификации в вебхуке n8n (передается в заголовках).';
$string['aiprompt'] = 'Промпт анализа ИИ';
$string['aipromptdesc'] = 'Запрос, отправляемый в ИИ вместе с данными студента. Измените его, чтобы настроить тон или акценты анализа.';
$string['aicooldown'] = 'Интервал между анализами (в минутах)';
$string['aicooldowndesc'] = 'Минимальное время в минутах между запросами анализа для снижения нагрузки. Установите 0 для отключения.';
// Reset Information
$string['resetcolorsheading'] = 'Сброс цветов';
$string['resetcolorsdesc'] = 'Чтобы сбросить все цвета к значениям по умолчанию, очистите каждое поле цвета и сохраните настройки. Плагин автоматически применит цветовую схему по умолчанию.';

// Student sidebar widget sections.
$string['grades_summary'] = 'Сводка оценок';
$string['study_activity'] = 'Учебная активность';
$string['past_7_days_actions'] = 'За последние 7 дней (Учебные действия)';
$string['actions_count'] = '{$a} действий';
$string['day_streak'] = 'Серия: {$a} дн.';
$string['consecutive_days_active'] = '{$a} дн. подряд активности';

// Настройки пользовательских элементов боковой панели.
$string['custom_sidebar_heading'] = 'Пользовательские элементы боковой панели';
$string['custom_sidebar_desc'] = 'Добавьте пользовательские ссылки навигации на боковую панель Smart Dashboard над разделом «Настройки».';
$string['custom_sidebar_count'] = 'Количество пользовательских элементов';
$string['custom_sidebar_count_desc'] = 'Выберите, сколько слотов отображать ниже (от 0 до 20). Сохраните изменения, чтобы показать или скрыть слоты.';
$string['custom_sidebar_item_heading'] = 'Пользовательский элемент {$a}';
$string['custom_sidebar_enabled'] = 'Включить элемент';
$string['custom_sidebar_enabled_desc'] = 'Снимите флажок, чтобы временно скрыть элемент без потери настроек.';
$string['custom_sidebar_name'] = 'Название элемента';
$string['custom_sidebar_name_desc'] = 'Текст в боковом меню. Поддерживает мультиязычные фильтры Moodle; оставьте пустым, чтобы пропустить слот.';
$string['custom_sidebar_url'] = 'URL ссылки';
$string['custom_sidebar_url_desc'] = 'Полный URL (https://...) или относительный путь Moodle (/calendar/view.php). Доступные подстановки: {userid}, {username}, {role}, {targetuserid}.';
$string['custom_sidebar_icon'] = 'Класс иконки (FontAwesome)';
$string['custom_sidebar_icon_desc'] = 'напр. "fa-link", "fa-book", "fa-external-link"';
$string['custom_sidebar_newtab'] = 'Открывать в новой вкладке';
$string['custom_sidebar_newtab_desc'] = 'Если включено, ссылка будет открываться в новой вкладке браузера.';
$string['custom_sidebar_roles'] = 'Видимость для ролей';
$string['custom_sidebar_roles_desc'] = 'Выберите представления панели, для которых будет отображаться эта ссылка.';
$string['custom_sidebar_role_admin'] = 'Администратор / Менеджер';
$string['custom_sidebar_role_teacher'] = 'Преподаватель';
$string['custom_sidebar_role_student'] = 'Студент';


// Student Course Cards & Preferences.
$string['student_course_grade'] = 'Оценка за курс';
$string['student_no_grade_yet'] = 'Пока нет оценки';
$string['student_progress_activities'] = 'Элементы';
$string['student_progress_sections'] = 'Разделы';
$string['student_see_more_dates'] = 'Показать ещё';
$string['student_show_less_dates'] = 'Свернуть';
$string['student_no_upcoming_deadlines'] = 'Нет предстоящих сроков сдачи';
$string['student_preferences_heading'] = 'Предпочтения';
$string['student_preferences_desc'] = 'Настройте отображение ваших курсов и предстоящих сроков сдачи на панели.';
$string['pref_course_due_limit'] = 'Предстоящие сроки сдачи на карточке курса';
$string['pref_course_due_limit_desc'] = 'Выберите количество отображаемых сроков сдачи на карточке курса (1–50) или выберите «Все».';
$string['pref_course_due_count_label'] = 'Количество дат:';
$string['pref_course_due_all'] = 'Показать все предстоящие сроки сдачи';
$string['save_preferences'] = 'Сохранить предпочтения';
$string['privacy:metadata:preference:course_due_limit'] = 'Предпочитаемое пользователем количество сроков сдачи на карточке курса.';

// Phase 3 Sub-phase 4: Synchronized language pack strings.
$string['access_expires_soon'] = 'Скоро истекает';
$string['action_acknowledge'] = 'Подтвердить';
$string['action_approve'] = 'Одобрить';
$string['action_decline'] = 'Отклонить';
$string['action_reply'] = 'Ответить';
$string['active_label'] = 'Активные';
$string['ai_analysis_desc'] = 'Настройте мгновенный ИИ-анализ оценок, ограничения частоты и пользовательские инструкции.';
$string['ai_analysis_disabled'] = 'Мгновенный ИИ-анализ оценок отключён администратором сайта.';
$string['ai_not_configured'] = 'Провайдер ИИ не настроен. Включите Moodle Core AI (Администрирование -> ИИ) или установите SmartLearn AI Hub.';
$string['all_currencies'] = 'Все валюты';
$string['all_mentees_overview'] = 'Все подопечные (Обзор)';
$string['analytics_overview'] = 'Обзор аналитики';
$string['cachedef_catalog_courses'] = 'Версия каталога курсов и объявлений сайта';
$string['cachedef_payment_analytics'] = 'Агрегации аналитики платежей';
$string['cachedef_student_summary'] = 'Сводка сеанса и объявления панели учащегося';
$string['cachedef_system_analytics'] = 'Агрегации системной аналитики';
$string['cachedef_user_heatmap'] = 'Тепловая карта активности пользователя за 7 дней';
$string['catalog_all_categories'] = 'Все категории';
$string['catalog_all_programs'] = 'Все программы';
$string['catalog_all_subcategories'] = 'Все подкатегории';
$string['catalog_all_teachers'] = 'Все преподаватели';
$string['catalog_category_label'] = 'Категория';
$string['catalog_clear_filters'] = 'Сбросить фильтры';
$string['catalog_explore_courses'] = 'Обзор курсов';
$string['catalog_full_catalog'] = 'Полный каталог';
$string['catalog_heading'] = 'Каталог курсов';
$string['catalog_heading_desc'] = 'Настройка каталога курсов, отображаемого на панелях пользователей.';
$string['catalog_level2'] = 'Уровень 2';
$string['catalog_level3'] = 'Уровень 3';
$string['catalog_next_page'] = 'Далее';
$string['catalog_no_courses_available'] = 'На сайте сейчас нет доступных курсов.';
$string['catalog_no_results'] = 'Не найдено курсов, соответствующих вашим критериям';
$string['catalog_page_of'] = 'Страница {$a->page} из {$a->total}';
$string['catalog_pagination_aria'] = 'Навигация по страницам каталога курсов';
$string['catalog_prev_page'] = 'Назад';
$string['catalog_program_label'] = 'Программа';
$string['catalog_search_label'] = 'Поиск';
$string['catalog_search_placeholder'] = 'Найти курс...';
$string['catalog_showing_range'] = 'Показано {$a->from}–{$a->to} из {$a->total} курсов';
$string['catalog_teacher_label'] = 'Преподаватель';
$string['compact_page_header'] = 'Компактный заголовок страницы';
$string['compact_page_header_desc'] = 'Скрывать стандартный заголовок страницы Moodle на панели Smart Dashboard. Оставьте отключённым для полной совместимости с темами Boost, Moove, RemUI и mb2nl.';
$string['course'] = 'Курс';
$string['course_ends_countdown'] = 'Завершается: {$a->date} (осталось {$a->days} дн.)';
$string['course_ends_on'] = 'Завершается: {$a}';
$string['course_ends_one_day'] = 'Завершается: {$a} (остался 1 день)';
$string['course_ends_today'] = 'Завершается: {$a} (Сегодня)';
$string['course_enrolment_ended'] = 'Запись завершена';
$string['course_expired_on'] = 'Истёк {$a}';
$string['course_expiring_alert_desc'] = 'Срок действия некоторых записей на курсы подходит к концу. Завершите задания до окончания доступа.';
$string['course_expiring_alert_title'] = 'Доступ к курсу скоро истекает';
$string['course_status_expired'] = 'Истёк';
$string['courses_label'] = 'Курсы:';
$string['currency_filter'] = 'Валюта';
$string['date_range'] = 'Диапазон дат';
$string['days_label'] = 'дн.';
$string['delete_report_confirm'] = 'Вы уверены, что хотите удалить отчёт «{$a}»?';
$string['delete_report_title'] = 'Удалить сохранённый отчёт';
$string['details'] = 'Подробности';
$string['due_soon_48h'] = 'срок в течение 48 ч';
$string['exportcsv'] = 'Экспорт в CSV';
$string['failing_courses'] = 'Неуспешные курсы';
$string['filter_all'] = 'Все запросы';
$string['filter_pending'] = 'Только ожидающие';
$string['grade_avg'] = 'Средний балл:';
$string['grade_details'] = 'Подробности оценок';
$string['greeting_hi'] = 'Привет, {$a}';
$string['headermetrics_heading'] = 'Сводные показатели в заголовке';
$string['headermetrics_heading_desc'] = 'Настройте видимость верхних карточек показателей (Средний балл, Активные курсы и Серия).';
$string['interactions_7_days'] = 'Взаимодействия (7 дней)';
$string['loading_absence_notices'] = 'Загрузка уведомлений о пропусках...';
$string['loading_parent_inquiries'] = 'Загрузка обращений родителей...';
$string['mentee_grade_progression'] = 'Динамика оценок подопечного';
$string['mentee_grade_progression_desc'] = 'Средний балл успеваемости с течением времени.';
$string['mentee_performance_comparison'] = 'Сравнение успеваемости подопечных';
$string['mentees_enrolled'] = 'Записано подопечных';
$string['multicurrency_notice'] = 'Обнаружено несколько валют. Выберите одну валюту для точного сравнения долей дохода и графиков.';
$string['no_absences'] = 'Для ваших курсов не найдено заявок на пропуск.';
$string['no_inquiries'] = 'Обращений от родителей не найдено.';
$string['open_parentportal'] = 'Открыть полный портал для родителей';
$string['parent'] = 'Родитель';
$string['parent_no_mentees'] = 'К вашей учётной записи сейчас не привязаны активные подопечные.';
$string['parent_requests'] = 'Запросы родителей';
$string['parent_requests_heading'] = 'Запросы родителей и рассмотрение пропусков';
$string['partner_role_values'] = 'Значения роли партнёра';
$string['partner_role_values_desc'] = 'Разделённые запятыми значения поля профиля, сопоставляемые с режимом «Партнёр / Center-Partner».';
$string['payments_heading'] = 'Аналитика платежей и доходов';
$string['payments_heading_desc'] = 'Настройте отслеживание платежей и видимость вкладки доходов на панели.';
$string['pdf_report_subtitle'] = 'ИИ-анализ успеваемости';
$string['percent_of_total'] = '% от общего';
$string['privacy:metadata:ai_provider'] = 'Сводки по курсам и оценкам учащегося могут передаваться настроенному ИИ-провайдеру при запросе анализа оценок.';
$string['privacy:metadata:ai_provider:grades'] = 'Сводные данные об оценках курса, передаваемые для формирования отзыва ИИ.';
$string['privacy:metadata:ai_provider:userid'] = 'Идентификатор пользователя учащегося, чьи оценки анализируются.';
$string['privacy:metadata:preference:last_ai_request'] = 'Временная метка последнего запроса ИИ-анализа оценок для ограничения частоты запросов.';
$string['privacy:metadata:preference:last_streak_date'] = 'Последняя календарная дата, учтённая в серии непрерывного обучения пользователя.';
$string['privacy:metadata:preference:streak_count'] = 'Текущее количество последовательных активных дней пользователя.';
$string['privacy:metadata:preference:theme_mode'] = 'Выбранный пользователем режим оформления Smart Dashboard (auto, light или dark).';
$string['program_courses'] = 'Курсы программы';
$string['reason'] = 'Причина';
$string['reply_placeholder'] = 'Введите ваш ответ родителю...';
$string['reply_success'] = 'Ответ успешно отправлен.';
$string['report_deleted_info'] = 'Отчёт удалён.';
$string['report_programreport'] = 'Отчёт по программе';
$string['report_saved_success'] = 'Отчёт успешно сохранён!';
$string['report_studentgrades'] = 'Матрица оценок учащихся';
$string['request_success'] = 'Статус запроса успешно обновлён.';
$string['risk_high_threshold'] = 'Порог высокого риска (%)';
$string['risk_high_threshold_desc'] = 'Минимальный балл риска (0–100) для категории «Высокий риск» (В зоне риска). По умолчанию: 60.';
$string['risk_medium_threshold'] = 'Порог среднего риска (%)';
$string['risk_medium_threshold_desc'] = 'Минимальный балл риска (0–100) для категории «Средний риск» (Наблюдение). По умолчанию: 30.';
$string['role_adapter_desc'] = 'По умолчанию Smart Dashboard использует только стандартные роли и права Moodle. Настраивайте эти поля только при хранении подсказки роли в дополнительном поле профиля.';
$string['role_adapter_heading'] = 'Необязательный адаптер поля профиля роли';
$string['role_profile_field_shortname'] = 'Краткое имя поля профиля роли';
$string['role_profile_field_shortname_desc'] = 'Необязательное краткое имя дополнительного поля профиля (например, main_role). Оставьте пустым для отключения.';
$string['save_report_title'] = 'Сохранить отчёт Magic Report';
$string['save_report_title_label'] = 'Название отчёта';
$string['section_progress_desc'] = 'Обзор успеваемости учащихся, индикаторов риска и матриц результатов по вашим курсам.';
$string['send_reply'] = 'Отправить ответ';
$string['showcourseexpiry'] = 'Показывать дату окончания курса и предупреждения об истечении';
$string['showcourseexpiry_desc'] = 'Отображает дату истечения или окончания записи на карточках курсов и баннер предупреждения при приближении срока.';
$string['showheadermetrics'] = 'Показывать карточки показателей в заголовке';
$string['showheadermetrics_desc'] = 'Отображает сводные карточки показателей в верхнем баннере. При отключении карточки полностью скрываются.';
$string['showpayments'] = 'Показывать платежи в навигации панели';
$string['showpayments_desc'] = 'Отображает раздел «Платежи» на боковой панели для администраторов. Если отключено или нет активных платёжных аккаунтов, вкладка автоматически скрывается.';
$string['showsitecatalog'] = 'Показывать каталог курсов, если нет записей на курсы';
$string['showsitecatalog_desc'] = 'Если включено, не записанные ни на один курс учащиеся увидят каталог «Обзор курсов». Иначе будет показано сообщение об отсутствии курсов.';
$string['smartdashboard:manageparentrequests'] = 'Одобрять запросы родителей или отвечать на них';
$string['smartdashboard:managesettings'] = 'Управлять настройками Smart Dashboard';
$string['smartdashboard:triggerwebhooks'] = 'Запускать внешние вебхуки автоматизации';
$string['smartdashboard:usemagicreports'] = 'Использовать AI-отчёты Magic Reports';
$string['smartdashboard:viewallusers'] = 'Просматривать всех пользователей в Smart Dashboard';
$string['smartdashboard:viewparentrequests'] = 'Просматривать запросы родителей и уведомления о пропусках';
$string['status'] = 'Статус';
$string['status_acknowledged'] = 'Подтверждено';
$string['status_alert'] = 'Оповещение о статусе';
$string['status_approved'] = 'Одобрено';
$string['status_pending'] = 'Ожидает ответа';
$string['status_rejected'] = 'Отклонено';
$string['status_replied'] = 'Отвечено';
$string['status_submitted'] = 'На рассмотрении';
$string['streak_label'] = 'Серия:';
$string['student'] = 'Учащийся';
$string['student_expired_courses'] = 'Истёкшие';
$string['student_expiring_soon_courses'] = 'Скоро истекают';
$string['student_no_active_courses'] = 'Сейчас нет активных курсов.';
$string['student_no_courses_desc'] = 'Как только вы запишетесь на курс, он появится здесь на вашей панели.';
$string['student_no_expired_courses'] = 'Нет истёкших курсов.';
$string['student_no_expiring_courses'] = 'Нет курсов, срок которых скоро истекает.';
$string['subject_mastery'] = 'Освоение предметов';
$string['subject_mastery_desc'] = 'Сильные стороны по категориям.';
$string['tab_absences'] = 'Уведомления о пропусках';
$string['tab_inquiries'] = 'Обращения родителей';
$string['teacher_notes_prompt'] = 'Необязательное примечание для родителей (например, инструкции по отработке):';
$string['theme_mode_auto'] = 'Авто';
$string['theme_mode_dark'] = 'Тёмный';
$string['theme_mode_desc'] = 'Выберите, следует ли панель автоматически за темой Moodle или ОС, либо остаётся в светлом или тёмном режиме.';
$string['theme_mode_label'] = 'Режим оформления панели';
$string['theme_mode_light'] = 'Светлый';
$string['theme_mode_switcher_aria'] = 'Переключатель цветовой схемы панели';
$string['today_date'] = 'Сегодня: {$a}';
$string['total_revenue'] = 'Общий доход';
$string['unknown'] = 'Неизвестно';
$string['view_detailed_grades_report'] = 'Открыть полный отчёт об оценках';
$string['view_program_report'] = 'Открыть отчёт по программе';

// Teacher Performance Analytics.
$string['section_teacher_performance'] = 'Эффективность преподавателей';
$string['smartdashboard:viewteacherperformance'] = 'Просмотр аналитики эффективности преподавателей';
$string['messageprovider:teacher_perf_reminder'] = 'Напоминания об оценивании (эффективность преподавателей)';
$string['messageprovider:teacher_perf_admin_digest'] = 'Сводки эскалации по эффективности преподавателей для администраторов';
$string['task_calculate_teacher_performance'] = 'Расчёт снимков аналитики эффективности преподавателей';
$string['task_send_teacher_perf_alerts'] = 'Отправка напоминаний SLA и сводок эскалации по эффективности преподавателей';
$string['tperf_heading'] = 'Аналитика эффективности преподавателей';
$string['tperf_heading_desc'] = 'Настройте отслеживание активности преподавателей, SLA для задержек оценивания, расписание снимков (<a href="{$a}">Запланированные задачи</a>) и автоматические двухэтапные оповещения об эскалации.';
$string['tperf_enabled'] = 'Включить аналитику эффективности преподавателей';
$string['tperf_enabled_desc'] = 'Показывать раздел «Эффективность преподавателей» администраторам и менеджерам с соответствующими правами.';
$string['tperf_allow_teacher_self_view'] = 'Разрешить преподавателям просматривать собственную эффективность';
$string['tperf_allow_teacher_self_view_desc'] = 'Показывать преподавателям раздел «Моя эффективность», содержащий только их собственные курсы и показатели.';
$string['tperf_my_performance'] = 'Моя эффективность';
$string['tperf_empty_snapshot_self_desc'] = 'Администратор ещё не сформировал первоначальный снимок показателей эффективности.';
$string['tperf_data_mode'] = 'Режим расчёта данных';
$string['tperf_data_mode_desc'] = '«Сохранённый снимок» читает заранее рассчитанные метрики для мгновенной загрузки; «Прямой SQL» запрашивает свежие данные с кэшированием MUC.';
$string['tperf_data_mode_snapshot'] = 'Сохранённый снимок (рекомендуется)';
$string['tperf_data_mode_live'] = 'Пакетный прямой SQL + кэш MUC';
$string['tperf_schedule_frequency'] = 'Периодичность обновления снимков';
$string['tperf_schedule_frequency_desc'] = 'Как часто фоновая задача пересчитывает снимки эффективности преподавателей.';
$string['tperf_freq_hourly'] = 'Каждый час';
$string['tperf_freq_every6h'] = 'Каждые 6 часов';
$string['tperf_freq_daily'] = 'Ежедневно';
$string['tperf_freq_weekly'] = 'Еженедельно';
$string['tperf_schedule_hour'] = 'Час запуска расчёта снимка';
$string['tperf_schedule_hour_desc'] = 'Предпочтительный час суток (время сервера) для ежедневного/еженедельного запуска расчёта снимков.';
$string['tperf_max_log_lookback_days'] = 'Макс. глубина анализа журналов (дни)';
$string['tperf_max_log_lookback_days_desc'] = 'Верхний предел в днях для сканирования стандартных журналов при запросах за всё время.';
$string['tperf_teacher_roles'] = 'Отслеживаемые роли преподавателей';
$string['tperf_teacher_roles_desc'] = 'Выберите роли Moodle, которые включаются в аналитику эффективности преподавателей.';
$string['tperf_delay_mode'] = 'Правило задержки оценивания';
$string['tperf_delay_mode_desc'] = 'Выберите, как ожидающие неоценённые работы классифицируются как просроченные.';
$string['tperf_delay_mode_hybrid'] = 'Гибридный SLA (срок оценивания, если задан, иначе часы SLA)';
$string['tperf_delay_mode_fixed_sla'] = 'Фиксированные часы SLA с момента сдачи';
$string['tperf_delay_mode_duedate_only'] = 'Только сроки сдачи Moodle';
$string['tperf_sla_hours'] = 'Порог SLA оценивания (часы)';
$string['tperf_sla_hours_desc'] = 'Количество часов после отправки работы студентом, после которых неоценённая работа считается просроченной (по умолчанию: 72).';
$string['tperf_score_enabled'] = 'Включить взвешенную оценку эффективности (0–100)';
$string['tperf_score_enabled_desc'] = 'Отображать адаптивную оценку эффективности (0–100) с учётом прав роли рядом со значком статуса.';
$string['tperf_weight_grading'] = 'Вес оценки: SLA и своевременность оценивания';
$string['tperf_weight_grading_desc'] = 'Относительный вес для своевременности оценивания и соблюдения SLA.';
$string['tperf_weight_forum'] = 'Вес оценки: Активность на форумах';
$string['tperf_weight_forum_desc'] = 'Относительный вес для обсуждений и ответов на форумах.';
$string['tperf_weight_content'] = 'Вес оценки: Создание контента';
$string['tperf_weight_content_desc'] = 'Относительный вес для создания элементов и ресурсов курса (исключается для ассистентов без права редактирования).';
$string['tperf_weight_presence'] = 'Вес оценки: Присутствие преподавателя';
$string['tperf_weight_presence_desc'] = 'Относительный вес для количества активных дней в курсах.';
$string['tperf_weight_outcomes'] = 'Вес оценки: Результаты студентов';
$string['tperf_weight_outcomes_desc'] = 'Относительный вес для средних оценок и показателей завершения курсов студентами.';
$string['tperf_auto_remind_teachers'] = 'Автоматический этап 1: Напоминания преподавателям';
$string['tperf_auto_remind_teachers_desc'] = 'Автоматически уведомлять преподавателей при наличии просроченных работ на проверку.';
$string['tperf_auto_admin_digest'] = 'Автоматический этап 2: Сводка эскалации для администраторов';
$string['tperf_auto_admin_digest_desc'] = 'Отправлять сводку администраторам/менеджерам, если задержки оценивания не устранены по истечении льготного периода.';
$string['tperf_escalation_grace_hours'] = 'Льготный период эскалации администратору (часы)';
$string['tperf_escalation_grace_hours_desc'] = 'Время ожидания после напоминания преподавателю перед эскалацией неустранённых задержек администраторам (по умолчанию: 24).';
$string['tperf_reminder_cooldown_hours'] = 'Интервал между напоминаниями (часы)';
$string['tperf_reminder_cooldown_hours_desc'] = 'Минимальное количество часов между повторными уведомлениями по одной и той же очереди курса (по умолчанию: 48).';
$string['tperf_title'] = 'Аналитика эффективности преподавателей';
$string['tperf_recalculate_now'] = 'Пересчитать сейчас';
$string['tperf_export_csv'] = 'Экспорт CSV';
$string['tperf_empty_snapshot_title'] = 'Снимок показателей эффективности ещё не создан.';
$string['tperf_empty_snapshot_desc'] = 'Нажмите «Рассчитать сейчас», чтобы вычислить первоначальные показатели эффективности преподавателей.';
$string['tperf_calculate_now'] = 'Рассчитать сейчас';
$string['tperf_date_range'] = 'Диапазон дат';
$string['tperf_window_7d'] = 'Последние 7 дней';
$string['tperf_window_30d'] = 'Последние 30 дней';
$string['tperf_window_90d'] = 'Последние 90 дней';
$string['tperf_window_all'] = 'За всё время';
$string['tperf_window_custom'] = 'Произвольный диапазон';
$string['tperf_date_from'] = 'С';
$string['tperf_date_to'] = 'По';
$string['tperf_all_categories'] = 'Все категории';
$string['tperf_all_courses'] = 'Все курсы';
$string['tperf_status'] = 'Статус';
$string['tperf_status_all'] = 'Все статусы';
$string['tperf_status_on_track'] = 'По графику';
$string['tperf_status_needs_attention'] = 'Требует внимания';
$string['tperf_status_delayed'] = 'Задержка';
$string['tperf_search_teacher'] = 'Поиск преподавателя';
$string['tperf_search_placeholder'] = 'Имя или email...';
$string['tperf_active_courses_only'] = 'Только активные курсы';
$string['tperf_kpi_teachers'] = 'Преподаватели';
$string['tperf_kpi_graded'] = 'Оценено (Задания + Тесты)';
$string['tperf_kpi_pending'] = 'Ожидает проверки';
$string['tperf_kpi_delayed'] = 'Просрочено / С задержкой';
$string['tperf_kpi_turnaround'] = 'Ср. время проверки';
$string['tperf_chart_grading'] = 'Оценено / Ожидает и просрочено (Топ 10)';
$string['tperf_chart_mix'] = 'Структура активности преподавателей';
$string['tperf_chart_trend'] = 'Еженедельная динамика активности';
$string['tperf_col_teacher'] = 'Преподаватель';
$string['tperf_col_graded'] = 'Оценено';
$string['tperf_col_turnaround'] = 'Время проверки';
$string['tperf_col_backlog'] = 'Ожидает / Задержка';
$string['tperf_col_forums'] = 'Форумы (О/От)';
$string['tperf_col_created'] = 'Создано';
$string['tperf_col_presence'] = 'Присутствие';
$string['tperf_col_outcomes'] = 'Результаты';
$string['tperf_col_status'] = 'Статус / Оценка';
$string['tperf_col_actions'] = 'Действия';
$string['tperf_no_teachers'] = 'Нет преподавателей, соответствующих выбранным фильтрам.';
$string['tperf_last_updated'] = 'Последнее обновление';
$string['tperf_never_calculated'] = 'Ещё не рассчитывалось';
$string['tperf_recalculate_success'] = 'Снимки эффективности преподавателей пересчитаны.';
$string['tperf_recalculate_busy'] = 'Расчёт снимка уже выполняется. Пожалуйста, повторите попытку чуть позже.';
$string['tperf_detail_title'] = 'Подробные показатели преподавателя';
$string['tperf_course_breakdown'] = 'Разбивка по курсам';
$string['tperf_pending_items_list'] = 'Ожидающие и просроченные работы на проверку';
$string['tperf_no_pending_items'] = 'Для этого преподавателя не найдено работ, ожидающих проверки.';
$string['tperf_open_grading'] = 'Оценить';
$string['tperf_details'] = 'Подробнее';
$string['tperf_remind'] = 'Напомнить';
$string['tperf_remind_title'] = 'Отправить напоминание об оценивании';
$string['tperf_remind_subject'] = 'Тема';
$string['tperf_remind_message'] = 'Сообщение';
$string['tperf_send_reminder'] = 'Отправить напоминание';
$string['tperf_remind_default_subject'] = 'Напоминание об оценивании: просроченных работ — {$a}';
$string['tperf_remind_default_body'] = 'Здравствуйте, {$a->fullname}!

В настоящее время в ваших курсах ожидают проверки просроченные работы ({$a->count}). Пожалуйста, проверьте очередь оценивания при первой возможности.

Спасибо.';
$string['tperf_remind_sent'] = 'Напоминание отправлено преподавателю.';
$string['tperf_auto_reminder_subject'] = 'Требуется действие: просроченных работ — {$a}';
$string['tperf_auto_reminder_body'] = 'Здравствуйте, {$a->fullname}!

В настоящее время у вас есть просроченные работы ({$a->count}) в следующих курсах:
{$a->courses}

Пожалуйста, проверьте и оцените их здесь: {$a->url}';
$string['tperf_admin_digest_subject'] = 'Эскалация эффективности преподавателей: неустранённых очередей — {$a}';
$string['tperf_admin_digest_body'] = 'Следующие очереди курсов преподавателей ({$a->count}) остаются просроченными после истечения настроенного льготного периода:
{$a->items}

Открыть аналитику эффективности преподавателей: {$a->url}';

// Privacy metadata.
$string['privacy:metadata:tperf'] = 'Предварительно рассчитанные показатели эффективности преподавателей по курсам и периодам времени.';
$string['privacy:metadata:tperf:userid'] = 'Идентификатор преподавателя.';
$string['privacy:metadata:tperf:courseid'] = 'Идентификатор курса.';
$string['privacy:metadata:tperf:windowkey'] = 'Ключ временного периода (7d, 30d, 90d или all).';
$string['privacy:metadata:tperf:perf_score'] = 'Рассчитанная оценка эффективности (0-100).';
$string['privacy:metadata:tperf:health_status'] = 'Рассчитанный статус.';
$string['privacy:metadata:tperf:timecalculated'] = 'Временная метка расчёта снимка.';
$string['privacy:metadata:tpalert'] = 'Отслеживает уведомления с напоминаниями SLA и эскалации по задержкам оценивания.';
$string['privacy:metadata:tpalert:teacherid'] = 'Идентификатор преподавателя.';
$string['privacy:metadata:tpalert:courseid'] = 'Идентификатор курса.';
$string['privacy:metadata:tpalert:delayed_count'] = 'Количество обнаруженных просроченных работ.';
$string['privacy:metadata:tpalert:teacher_notified_at'] = 'Временная метка последнего уведомления преподавателя.';
$string['privacy:metadata:tpalert:admin_escalated_at'] = 'Временная метка эскалации задержки администраторам.';

// Additional security and privacy metadata strings.
$string['error_magic_report_failed'] = 'Не удалось выполнить отчёт. Проверьте запрос и повторите попытку.';
$string['error_webhook_https_required'] = 'URL вебхука должен использовать HTTPS, если настроен токен аутентификации.';
$string['privacy:metadata:n8n:fullname'] = 'Полное имя студента, включённое в оповещение вебхука.';
$string['privacy:metadata:n8n:email'] = 'Адрес электронной почты студента, включённый в оповещение вебхука.';
$string['privacy:metadata:n8n:username'] = 'Имя пользователя студента, включённое в экспорт вебхука.';
$string['privacy:metadata:n8n:grades'] = 'Данные об оценках по курсу, передаваемые для анализа или уведомлений.';
$string['privacy:metadata:n8n:triggered_by'] = 'Полное имя пользователя, запустившего ручную отправку вебхука.';
$string['privacy:metadata:ai_provider:fullname'] = 'Полное имя студента, включённое в запрос для анализа оценок.';
