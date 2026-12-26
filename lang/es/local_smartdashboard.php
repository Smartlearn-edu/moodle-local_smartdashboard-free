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
 * Spanish language strings for Smart Dashboard.
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['pluginname'] = 'Panel Inteligente';
$string['smartdashboard:view'] = 'Ver el Panel Inteligente';
$string['mycourses'] = 'Mis Cursos';
$string['nocourses'] = 'Aún no estás impartiendo ningún curso.';
$string['gotocourse'] = 'Ir al Curso';
$string['students'] = 'estudiantes';
$string['enrollments'] = 'Inscripciones';
$string['activities'] = 'Actividades';
$string['needsgrading'] = 'Entrega(s) por calificar';
$string['section_overview'] = 'Visión General';
$string['section_grading'] = 'Calificaciones';
$string['section_progress'] = 'Progreso del Estudiante';
$string['section_analytics'] = 'Analítica';
$string['section_settings'] = 'Configuración';

// Student Dashboard Settings.
$string['student_icons_heading'] = 'Iconos del Panel del Estudiante';
$string['student_icons_desc'] = 'Configure los iconos que se muestran en el banner de bienvenida del panel del estudiante.';
$string['icon_heading'] = 'Icono {$a}';
$string['icon_name'] = 'Nombre del Icono';
$string['icon_class'] = 'Clase de Icono (FontAwesome)';
$string['icon_class_desc'] = 'p. ej. "fa-book", "fa-graduation-cap"';
$string['icon_url'] = 'URL del enlace';
$string['welcomebackstudent'] = '¡Bienvenido de nuevo, {$a}!';

// Dashboard Replacement Settings.
$string['redirect_heading'] = 'Reemplazo del Panel';
$string['redirect_desc'] = 'Configura si el Panel Inteligente reemplaza el panel predeterminado de Moodle para roles específicos.';
$string['enabledirect'] = 'Habilitar Reemplazo del Panel';
$string['enabledirect_desc'] = 'Si está habilitado, los usuarios con los roles seleccionados que visiten el panel predeterminado serán redirigidos aquí.';
$string['redirectroles'] = 'Roles a Redirigir';
$string['redirectroles_desc'] = 'Selecciona los roles que deben ser redirigidos al Panel Inteligente. Los usuarios con CUALQUIERA de estos roles en CUALQUIER contexto se verán afectados.';
$string['redirectadmins'] = 'Redirigir a Administradores del Sitio';
$string['redirectadmins_desc'] = '¿Deberían redirigirse también los Administradores del Sitio?';

// Appearance Settings.
$string['appearance_heading'] = 'Apariencia';
$string['appearance_desc'] = 'Personaliza la apariencia visual del Panel Inteligente.';
$string['thememode'] = 'Modo de Color';
$string['thememode_desc'] = 'Elige el modo de color para el panel. Usa "Claro" si tu tema de Moodle tiene un fondo claro, o "Oscuro" para sitios con tema oscuro.';
$string['thememode_dark'] = 'Modo Oscuro';
$string['thememode_light'] = 'Modo Claro';
$string['todays_agenda'] = 'Agenda de Hoy';
$string['payment_calc_mode'] = 'Modo de Cálculo de Pagos';
$string['payment_calc_mode_desc'] = 'Elige cómo la analítica de pagos calcula los ingresos y el recuento de estudiantes.';
$string['save_settings'] = 'Guardar Configuración';
$string['latest_announcements'] = 'Últimos Anuncios';
$string['dont_show_again'] = 'No volver a mostrar esto';
$string['close'] = 'Cerrar';
$string['magic_reports_title'] = 'Informes Mágicos (Análisis con IA)';
$string['magic_reports_desc'] = 'Haz preguntas sobre tus datos en lenguaje natural y la IA generará el informe por ti.';
$string['saved_reports'] = 'Informes Guardados';
$string['loading'] = 'Cargando...';
$string['ask_a_question'] = 'Haz una pregunta';
$string['generate'] = 'Generar';
$string['result'] = 'Resultado';
$string['save_report'] = 'Guardar Informe';
$string['assignments_needing_grading'] = 'Tareas por Calificar';
$string['student_welcome_sub'] = 'Aquí está tu progreso y tus recursos.';
$string['welcome_back'] = '¡Bienvenido de nuevo!';
$string['teacher_welcome_sub'] = 'Aquí están los cursos que estás impartiendo. Da seguimiento al progreso de los estudiantes, calificaciones y estadísticas de participación.';
$string['parent_welcome_sub'] = 'Aquí puedes monitorear el progreso y las actividades de tus tutorados.';
$string['parent_mentees_title'] = 'Tus Tutorados';
$string['parent_overall_performance'] = 'Rendimiento General';
$string['parent_upcoming_deadlines'] = 'Próximas Fechas Límite';
$string['parent_recent_results'] = 'Resultados Recientes';
$string['parent_no_data'] = 'No hay datos disponibles';
$string['parent_view_calendar'] = 'Ver Calendario';
$string['parent_average_grade'] = 'Calificación Promedio';
$string['saving'] = 'Guardando...';
$string['filter_by_cat'] = 'Filtrar por Categoría';
$string['select_category'] = 'Selecciona una categoría...';
$string['show_courses'] = 'Mostrar Cursos';
$string['total_enrollments'] = 'Total de Inscripciones';
$string['direct_sum'] = 'Suma Directa';
$string['unique_students'] = 'Estudiantes Únicos';
$string['subcategories'] = 'Subcategorías';
$string['courses'] = 'Cursos';
$string['select_category_to_view'] = 'Por favor selecciona una categoría y haz clic en "Mostrar Cursos" para ver los datos.';
$string['select_category_to_filter'] = 'Selecciona una categoría específica para filtrar los resultados.';
$string['no_courses_found'] = 'No se encontraron cursos que coincidan con tu selección.';
$string['dashboard'] = 'Panel';
$string['overview'] = 'Visión General';
$string['risk'] = 'Detalles de Riesgo';
$string['detailed'] = 'Detallado';
$string['grades_overview'] = 'Resumen de Calificaciones';
$string['payments'] = 'Pagos';
$string['magic_reports'] = 'Informes Mágicos';
$string['payment_analytics'] = 'Analítica de Pagos';
$string['time_range'] = 'Rango de Tiempo';
$string['all_time'] = 'Todo el Tiempo';
$string['today'] = 'Hoy';
$string['past_7_days'] = 'Últimos 7 Días';
$string['past_30_days'] = 'Últimos 30 Días';
$string['past_year'] = 'Último Año';
$string['custom_range'] = 'Rango Personalizado';
$string['from'] = 'Desde';
$string['to'] = 'Hasta';
$string['category'] = 'Categoría';
$string['system_analytics'] = 'Analítica del Sistema';
$string['student_grades_will_appear'] = 'Las calificaciones de los estudiantes aparecerán aquí.';
$string['no_pending_tasks'] = 'No tienes tareas pendientes ni planes de estudio adaptativos para hoy.';
$string['caught_up'] = '¡Estás al día!';
$string['due_today'] = 'Vence Hoy';
$string['go_to_course'] = 'Ir al Curso';
$string['role_student'] = 'Estudiante';
$string['role_teacher'] = 'Profesor';
$string['role_parent'] = 'Padre/Tutor';
$string['parent_terminology'] = 'Terminología de Padres/Tutores';
$string['parent_terminology_desc'] = 'Selecciona la palabra utilizada para describir el rol de Padre/Mentor en el panel.';
$string['term_parent'] = 'Padre/Madre';
$string['term_mentor'] = 'Mentor';
$string['term_partner'] = 'Socio';
$string['term_supervisor'] = 'Supervisor Académico';
$string['term_guardian'] = 'Tutor Legal';
$string['term_sponsor'] = 'Patrocinador';

// Privacy API Strings — Reports table.
$string['privacy:metadata:reports'] = 'Informes personalizados generados por IA guardados y creados por el usuario.';
$string['privacy:metadata:reports:userid'] = 'El usuario que creó el informe.';
$string['privacy:metadata:reports:title'] = 'El nombre del informe guardado.';
$string['privacy:metadata:reports:description'] = 'Descripción opcional o la instrucción original de IA.';
$string['privacy:metadata:reports:sql_query'] = 'La consulta SQL generada para el informe.';
$string['privacy:metadata:reports:timecreated'] = 'La fecha y hora en que se creó el informe.';
$string['privacy:metadata:reports:timemodified'] = 'La fecha y hora en que se modificó el informe por última vez.';
$string['privacy:metadata:preference:dismissed_announcements'] = 'Almacena los IDs de los anuncios del panel que el usuario ha descartado.';

// Privacy API Strings — Risk table.
$string['privacy:metadata:risk'] = 'Instantáneas de puntuación de estudiantes en riesgo calculadas diariamente por el motor de riesgo.';
$string['privacy:metadata:risk:userid'] = 'El estudiante cuyo riesgo fue evaluado.';
$string['privacy:metadata:risk:courseid'] = 'El contexto del curso para la evaluación de riesgo.';
$string['privacy:metadata:risk:riskscore'] = 'La puntuación de riesgo calculada (0-100).';
$string['privacy:metadata:risk:risklevel'] = 'La clasificación de riesgo (bajo, medio o alto).';
$string['privacy:metadata:risk:timecreated'] = 'La fecha y hora en que se calculó la instantánea de riesgo.';

// Privacy API Strings — n8n external data link.
$string['privacy:metadata:n8n'] = 'Los datos de los estudiantes en riesgo pueden enviarse a un webhook de flujo de trabajo n8n externo configurado por el administrador.';
$string['privacy:metadata:n8n:userid'] = 'El ID de usuario del estudiante en riesgo.';
$string['privacy:metadata:n8n:courseid'] = 'El ID del curso relacionado con la alerta de riesgo.';
$string['privacy:metadata:n8n:riskscore'] = 'La puntuación de riesgo enviada al webhook externo.';

// Privacy API Strings — AI Grades table.
$string['privacy:metadata:ai_grades'] = 'Historial de análisis y comentarios de IA para las calificaciones de los estudiantes.';
$string['privacy:metadata:ai_grades:userid'] = 'El estudiante cuyas calificaciones fueron analizadas.';
$string['privacy:metadata:ai_grades:report_html'] = 'El HTML de recomendaciones y retroalimentación generado por IA.';
$string['privacy:metadata:ai_grades:timecreated'] = 'La marca de tiempo de cuándo se generó el análisis.';

// At-Risk Student Alert System.
$string['task_calculate_risk'] = 'Calcular puntuaciones de estudiantes en riesgo';
$string['risk_heading'] = 'Alertas de Estudiantes en Riesgo';
$string['risk_heading_desc'] = 'Configura el sistema de alerta temprana para estudiantes en riesgo. El motor de riesgo se ejecuta diariamente y evalúa a cada estudiante según los criterios ponderados que se indican a continuación. Se notifica automáticamente a los profesores cuando un estudiante pasa a ser de alto riesgo.';
$string['n8n_webhook_url'] = 'URL del Webhook de n8n';
$string['n8n_webhook_url_desc'] = 'La URL del webhook de flujo de trabajo de n8n para enviar datos de estudiantes en riesgo.';
$string['n8n_webhook_token'] = 'Token del Webhook de n8n';
$string['n8n_webhook_token_desc'] = 'Token Bearer opcional para autenticarse con tu webhook de n8n.';
$string['risk_max_inactive_days'] = 'Días máximos de inactividad';
$string['risk_max_inactive_days_desc'] = 'Número de días de inactividad antes de que la puntuación de riesgo de inicio de sesión alcance el 100%. Por defecto: 14 días.';
$string['risk_weight_login'] = 'Ponderación: Recencia de inicio de sesión';
$string['risk_weight_completion'] = 'Ponderación: Finalización del curso';
$string['risk_weight_grade'] = 'Ponderación: Calificación del curso';
$string['risk_weight_overdue'] = 'Ponderación: Actividades atrasadas';
$string['risk_weight_adaptiveplan'] = 'Ponderación: Cumplimiento del plan adaptativo';
$string['risk_weight_desc'] = 'Ponderación relativa para este criterio (los valores se normalizan al 100%). Por defecto: 20.';
$string['risk_weight_adaptiveplan_desc'] = 'Ponderación relativa para el cumplimiento del plan adaptativo. Se redistribuye automáticamente si mod_adaptiveplan no está instalado. Por defecto: 20.';
$string['risk_alert_subject'] = 'Alerta de Riesgo: {$a} necesita atención';
$string['risk_alert_body'] = 'El estudiante {$a->studentname} ha sido marcado como en riesgo en el curso "{$a->coursename}" con una puntuación de riesgo del {$a->riskscore}%.

Por favor, revisa el progreso de este estudiante y considera ponerte en contacto para ofrecerle apoyo.

Consulta el panel para más detalles.';
$string['risk_alert_body_html'] = '<p><strong>El estudiante {$a->studentname}</strong> ha sido marcado como <span style="color:#dc3545;font-weight:bold;">en riesgo</span> en el curso "<strong>{$a->coursename}</strong>" con una puntuación de riesgo de <strong>{$a->riskscore}%</strong>.</p><p>Por favor, revisa el progreso de este estudiante y considera ponerte en contacto para ofrecerle apoyo.</p>';
$string['risk_alert_small'] = '{$a->studentname} está en riesgo en {$a->coursename}';
$string['risk_level_low'] = 'En Buen Camino';
$string['risk_level_medium'] = 'En Observación';
$string['risk_level_high'] = 'En Riesgo';
$string['risk_score'] = 'Puntuación de Riesgo';
$string['risk_no_data'] = 'Los datos de riesgo aún no están disponibles. El sistema calcula las puntuaciones de riesgo diariamente.';
$string['messageprovider:risk_alert'] = 'Notificaciones de estudiantes en riesgo';

// Subplugin definition strings
$string['subplugintype_smartdashboardrule'] = 'Regla de Riesgo del Panel Inteligente';
$string['subplugintype_smartdashboardrule_plural'] = 'Reglas de Riesgo del Panel Inteligente';

// Mobile App Support.
$string['mobile_no_data'] = 'No hay datos disponibles. Desliza hacia abajo para actualizar.';
$string['at_risk_students'] = 'Estudiantes en Riesgo';
$string['risk_high'] = 'Riesgo Alto';
$string['risk_medium'] = 'Riesgo Medio';
$string['risk_low'] = 'Riesgo Bajo';
$string['grading_pending'] = 'Calificación Pendiente';
$string['total_students'] = 'Total de Estudiantes';
$string['total_courses'] = 'Total de Cursos';
$string['due_date'] = 'Vencimiento';

// Error messages (Issue 8: replacing hard-coded strings).
$string['error_access_denied'] = 'Acceso denegado';
$string['error_webhook_not_configured'] = 'La URL del webhook de n8n no está configurada.';
$string['error_invalid_json'] = 'Carga útil JSON no válida.';
$string['error_invalid_action'] = 'Acción no válida';
$string['error_n8n_error'] = 'Error de n8n: {$a}';
$string['success_data_sent'] = '¡Datos enviados con éxito a n8n!';
$string['student_count_display'] = 'Visualización del recuento de estudiantes';

// Strings for overview tooltips.
$string['direct_sum_tooltip'] = 'Suma de estudiantes en todos los cursos (incluye duplicados)';
$string['unique_students_tooltip'] = 'Recuento de estudiantes únicos (sin duplicados)';

// Strings for magic reports.
$string['magic_prompt_placeholder'] = 'ej. Muéstrame los 5 cursos principales con las tasas de finalización más bajas...';
$string['magic_ai_description'] = 'Uso de IA para traducir lenguaje natural a consultas SQL.';
$string['show_generated_sql'] = 'Mostrar SQL generado';

// Chart title strings for payment analytics.
$string['chart_revenue_distribution'] = 'Distribución de Ingresos';
$string['chart_students_revenue_category'] = 'Estudiantes e Ingresos por Categoría';

// Student Overview strings.
$string['student_my_courses'] = 'Mis Cursos';
$string['student_upcoming_deadlines'] = 'Próximas Fechas Límite';
$string['student_my_grades'] = 'Mis Calificaciones';
$string['student_overall_average'] = 'Promedio General';
$string['student_complete'] = 'completado';
$string['student_no_deadlines'] = 'No hay fechas límite próximas — ¡estás al día!';
$string['student_no_grades'] = 'Aún no hay calificaciones disponibles.';
$string['student_no_courses'] = 'No estás inscrito en ningún curso.';
$string['student_no_progress'] = 'No rastreado';
$string['student_due_soon'] = 'En {$a} días';
$string['student_view_course'] = 'Ver Curso';
$string['student_course_progress'] = 'Progreso del Curso';
$string['student_active_courses'] = 'Cursos Activos';
$string['student_next_deadline'] = 'Próxima Fecha Límite';
$string['student_recent_feedback'] = 'Comentarios Recientes';
$string['student_no_feedback'] = 'No hay comentarios recientes disponibles.';
$string['student_none'] = 'Ninguno';
$string['student_my_badges'] = 'Mis Últimas Insignias';
$string['student_no_badges'] = 'Aún no has ganado ninguna insignia. ¡Sigue con el buen trabajo!';

// Strings ported from report_studentgrades.
$string['studentgrades:view'] = 'Ver informe de calificaciones de cursos de estudiantes';
$string['studentgrades:viewall'] = 'Ver informes de calificaciones de cursos de todos los usuarios';
$string['selectuser'] = 'Seleccionar usuario';
$string['exporthtml'] = 'Exportar como HTML';
$string['includedescription'] = 'Incluir Descripción';
$string['nousers'] = 'No se encontraron usuarios';
$string['student_nocourses'] = 'El estudiante no está inscrito en ningún curso';
$string['user'] = 'Estudiante';
$string['reportdate'] = 'Fecha del informe';
$string['coursename'] = 'Curso';
$string['gradeitem'] = 'Ítem de calificación';
$string['grade'] = 'Calificación';
$string['range'] = 'Rango';
$string['percentage'] = 'Porcentaje';
$string['total'] = 'Total';
$string['coursetotal'] = 'Total del Curso';
$string['overallsummary'] = 'Resumen General';
$string['totalcourses'] = 'Total de Cursos';
$string['viewmygrades'] = 'Ver Mis Calificaciones';
$string['exportmygrades'] = 'Exportar Mis Calificaciones';
// Added for marketplace compliance
$string['nocontenttoexport'] = 'No hay contenido para exportar.';
$string['filtergrades'] = 'Filtrar Calificaciones';
$string['allcourses'] = 'Todos los Cursos';
$string['categorysearch'] = 'Categoría / Búsqueda';
$string['typetofilter'] = 'Escribe para filtrar...';
$string['analyzeandemail'] = 'Analizar y Enviarme por Correo';
$string['dailylimitreached'] = 'Límite diario alcanzado. Por favor, espera {$a} minuto(s) antes de generar un nuevo análisis.';
$string['viewanalysisnow'] = 'Ver Análisis Ahora';
$string['generatinganalysis'] = 'Generando Análisis...';
$string['talkingtocoreai'] = 'Comunicando con Moodle AI...';
$string['aianalysisresult'] = 'Resultado del Análisis con IA';
$string['downloadpdf'] = 'Descargar PDF';
$string['communicationerror'] = 'Error de Comunicación';
$string['analysishistory'] = 'Historial de Análisis';
$string['defaultprompt'] = 'Eres un asistente educativo de IA. Analiza los siguientes datos de rendimiento del estudiante. Los datos incluyen descripciones de cursos, actividades, calificaciones máximas, calificaciones del estudiante y descripciones de actividades. Proporciona un análisis constructivo de las fortalezas del estudiante y las áreas de mejora basadas en estos datos.';
$string['privacy:metadata:userid'] = 'El ID del usuario.';
$string['privacy:metadata:grades'] = 'Los datos de calificaciones del usuario.';
$string['privacy:metadata:n8n_webhook_summary'] = 'Los datos de calificaciones se envían al webhook de n8n para su análisis con IA.';
$string['permissiondenied'] = 'Permiso denegado. Has iniciado sesión como Usuario ID: {$a->currentuserid} pero solicitaste datos para el Usuario ID: {$a->userid}. Se requiere el permiso adecuado o una cuenta de padre/tutor vinculada.';
$string['airesponsesuccessnocontent'] = 'Respuesta de IA exitosa pero sin contenido. Datos sin procesar: {$a}';
$string['aiprovidererror'] = 'Error del Proveedor de IA: {$a}';
$string['errorinitializingai'] = 'Error al inicializar la acción de IA: {$a}';
$string['aimockresponse'] = 'Respuesta del Sistema de IA: ¡Hola! Recibí tu mensaje. (No se detectaron clases de Moodle Core AI, mostrando respuesta simulada)';
$string['generalerror'] = 'Error: {$a}';
$string['invalidaction'] = 'Acción no válida';
$string['success'] = 'Éxito';
$string['unknownerror'] = 'Ocurrió un error desconocido';
$string['aiconfigmissing'] = 'Configuración de IA (URL del Webhook) no encontrada en los ajustes del Informe de Calificaciones del Estudiante.';
$string['analysisrequestsent'] = '¡Solicitud de análisis enviada con éxito!';
$string['failedtosenddata'] = 'Error al enviar datos. Código HTTP: {$a->code} Respuesta: {$a->response}';
// Color Settings
$string['colorsettings'] = 'Configuración de Colores';
$string['colorsettingsdesc'] = 'Personaliza los colores utilizados en los informes de calificaciones exportados a HTML. Estos ajustes te permiten coincidir con la imagen institucional y mejorar la accesibilidad visual.';
// Header Colors
$string['headerprimarycolor'] = 'Color Primario del Encabezado';
$string['headerprimarycolordesc'] = 'Color primario para el fondo degradado del encabezado del informe';
$string['headersecondarycolor'] = 'Color Secundario del Encabezado';
$string['headersecondarycolordesc'] = 'Color secundario para el fondo degradado del encabezado del informe';
$string['headertextcolor'] = 'Color del Texto del Encabezado';
$string['headertextcolordesc'] = 'Color del texto para el encabezado del informe';
// Grade Performance Colors
$string['gradeexcellentcolor'] = 'Color de Calificación Excelente';
$string['gradeexcellentcolordesc'] = 'Color para los indicadores de rendimiento de calificación excelente';
$string['gradegoodcolor'] = 'Color de Buena Calificación';
$string['gradegoodcolordesc'] = 'Color para los indicadores de rendimiento de buena calificación';
$string['gradeaveragecolor'] = 'Color de Calificación Regular';
$string['gradeaveragecolordesc'] = 'Color para los indicadores de rendimiento de calificación promedio';
$string['gradepoorcolor'] = 'Color de Calificación Deficiente';
$string['gradepoorcolordesc'] = 'Color para los indicadores de rendimiento de calificación deficiente';
// Table Colors
$string['tablebordercolor'] = 'Color del Borde de la Tabla';
$string['tablebordercolordesc'] = 'Color para los bordes de la tabla y separadores de celdas';
$string['rowalternatecolor'] = 'Color Alterno de Filas';
$string['rowalternatecolordesc'] = 'Color de fondo para las filas alternas de la tabla';
$string['rowhovercolor'] = 'Color de Fila al Pasar el Cursor';
$string['rowhovercolordesc'] = 'Color de fondo al pasar el cursor sobre las filas de la tabla';
// Category Colors
$string['categoryprimarycolor'] = 'Color Primario de Categoría';
$string['categoryprimarycolordesc'] = 'Color primario para el fondo degradado de la fila de categoría';
$string['categorysecondarycolor'] = 'Color Secundario de Categoría';
$string['categorysecondarycolordesc'] = 'Color secundario para el fondo degradado de la fila de categoría';
// Total Row Colors
$string['categorytotalprimarycolor'] = 'Color Primario del Total de Categoría';
$string['categorytotalprimarycolordesc'] = 'Color primario para el fondo degradado de la fila de total de categoría';
$string['categorytotalsecondarycolor'] = 'Color Secundario del Total de Categoría';
$string['categorytotalsecondarycolordesc'] = 'Color secundario para el fondo degradado de la fila de total de categoría';
$string['coursetotalprimarycolor'] = 'Color Primario del Total del Curso';
$string['coursetotalprimarycolordesc'] = 'Color primario para el fondo degradado de la fila de total del curso';
$string['coursetotalsecondarycolor'] = 'Color Secundario del Total del Curso';
$string['coursetotalsecondarycolordesc'] = 'Color secundario para el fondo degradado de la fila de total del curso';
// Grade Value Colors
$string['gradevaluecolor'] = 'Color del Texto del Valor de Calificación';
$string['gradevaluecolordesc'] = 'Color del texto para los valores de calificación';
$string['gradevaluebgcolor'] = 'Color de Fondo del Valor de Calificación';
$string['gradevaluebgcolordesc'] = 'Color de fondo para las celdas de valores de calificación';
$string['percentagecolor'] = 'Color del Texto del Porcentaje';
$string['percentagecolordesc'] = 'Color del texto para los valores de porcentaje';
$string['percentagebgcolor'] = 'Color de Fondo del Porcentaje';
$string['percentagebgcolordesc'] = 'Color de fondo para las celdas de porcentaje';
// AI Settings
$string['aisettings'] = 'Configuración del Análisis con IA';
$string['aisettingsdesc'] = 'Configura la integración con servicios externos de IA a través de n8n.';
$string['enableemailanalysis'] = 'Habilitar Análisis por Correo Electrónico';
$string['enableemailanalysisdesc'] = 'Permite a los usuarios solicitar un informe de análisis enviado a su correo electrónico.';
$string['enableinstantanalysis'] = 'Habilitar Análisis Instantáneo';
$string['enableinstantanalysisdesc'] = 'Permite a los usuarios ver un informe de análisis al instante en una ventana modal.';
$string['webhookurl'] = 'URL del Webhook de n8n';
$string['webhookurldesc'] = 'La URL del webhook de n8n que procesará los datos de calificaciones de los estudiantes.';
$string['token'] = 'Token del Webhook de n8n';
$string['tokendesc'] = 'Token seguro para autenticación con el webhook de n8n (enviado en los encabezados).';
$string['aiprompt'] = 'Instrucción de Análisis de IA';
$string['aipromptdesc'] = 'La instrucción enviada a la IA junto con los datos del estudiante. Personalízala para cambiar el tono o el enfoque del análisis.';
$string['aicooldown'] = 'Tiempo de Espera entre Análisis (Minutos)';
$string['aicooldowndesc'] = 'Tiempo mínimo en minutos entre solicitudes de análisis para el ahorro crítico de datos. Establece en 0 para desactivar.';
// Reset Information
$string['resetcolorsheading'] = 'Restablecer Colores';
$string['resetcolorsdesc'] = 'Para restablecer todos los colores a sus valores predeterminados, borra cada campo de color y guarda la configuración. El plugin utilizará automáticamente la combinación de colores predeterminada.';

// Student sidebar widget sections.
$string['grades_summary'] = 'Resumen de Calificaciones';
$string['study_activity'] = 'Actividad de Estudio';
$string['past_7_days_actions'] = 'Últimos 7 días (Acciones de aprendizaje)';
$string['actions_count'] = '{$a} acciones';
$string['day_streak'] = 'Racha de {$a} días';
$string['consecutive_days_active'] = '{$a} días consecutivos activo';

// Configuración de elementos personalizados de la barra lateral.
$string['custom_sidebar_heading'] = 'Elementos personalizados de la barra lateral';
$string['custom_sidebar_desc'] = 'Añade enlaces de navegación personalizados a la barra lateral de Smart Dashboard encima de Configuración.';
$string['custom_sidebar_count'] = 'Número de elementos personalizados de la barra lateral';
$string['custom_sidebar_count_desc'] = 'Elige cuántas ranuras personalizadas mostrar abajo (de 0 a 20). Guarda los cambios para mostrar u ocultar ranuras.';
$string['custom_sidebar_item_heading'] = 'Elemento personalizado {$a}';
$string['custom_sidebar_enabled'] = 'Habilitar elemento';
$string['custom_sidebar_enabled_desc'] = 'Desmarca para ocultar temporalmente este elemento sin perder su configuración.';
$string['custom_sidebar_name'] = 'Etiqueta del elemento';
$string['custom_sidebar_name_desc'] = 'Texto mostrado en la navegación lateral. Admite filtros multiidioma de Moodle; déjalo vacío para omitir esta ranura.';
$string['custom_sidebar_url'] = 'URL del enlace';
$string['custom_sidebar_url_desc'] = 'URL completa (https://...) o ruta relativa de Moodle (/calendar/view.php). Marcadores opcionales: {userid}, {username}, {role}, {targetuserid}.';
$string['custom_sidebar_icon'] = 'Clase de icono (FontAwesome)';
$string['custom_sidebar_icon_desc'] = 'p. ej., "fa-link", "fa-book", "fa-external-link"';
$string['custom_sidebar_newtab'] = 'Abrir en una nueva pestaña';
$string['custom_sidebar_newtab_desc'] = 'Si se habilita, al hacer clic el enlace se abrirá en una nueva pestaña del navegador.';
$string['custom_sidebar_roles'] = 'Vistas visibles';
$string['custom_sidebar_roles_desc'] = 'Selecciona qué vistas del panel pueden ver este enlace personalizado.';
$string['custom_sidebar_role_admin'] = 'Administrador / Gestor';
$string['custom_sidebar_role_teacher'] = 'Profesor';
$string['custom_sidebar_role_student'] = 'Estudiante';


// Student Course Cards & Preferences.
$string['student_course_grade'] = 'Calificación del curso';
$string['student_no_grade_yet'] = 'Sin calificación aún';
$string['student_progress_activities'] = 'Actividades';
$string['student_progress_sections'] = 'Secciones';
$string['student_see_more_dates'] = 'Ver más';
$string['student_show_less_dates'] = 'Ver menos';
$string['student_no_upcoming_deadlines'] = 'No hay entregas próximas';
$string['student_preferences_heading'] = 'Preferencias';
$string['student_preferences_desc'] = 'Personaliza cómo se muestran tus cursos y entregas próximas en el panel.';
$string['pref_course_due_limit'] = 'Fechas de entrega por tarjeta de curso';
$string['pref_course_due_limit_desc'] = 'Elige cuántas fechas de entrega próximas mostrar en cada tarjeta de curso (1–50), o selecciona "Todas".';
$string['pref_course_due_count_label'] = 'Fechas a mostrar:';
$string['pref_course_due_all'] = 'Mostrar todas las entregas próximas';
$string['save_preferences'] = 'Guardar preferencias';
$string['privacy:metadata:preference:course_due_limit'] = 'El número preferido de entregas próximas a mostrar por tarjeta de curso.';

// Phase 3 Sub-phase 4: Synchronized language pack strings.
$string['access_expires_soon'] = 'Vence pronto';
$string['action_acknowledge'] = 'Confirmar recepción';
$string['action_approve'] = 'Aprobar';
$string['action_decline'] = 'Rechazar';
$string['action_reply'] = 'Responder';
$string['active_label'] = 'Activos';
$string['ai_analysis_desc'] = 'Configure la generación instantánea de análisis de calificaciones con IA, límites de espera e instrucciones personalizadas.';
$string['ai_analysis_disabled'] = 'El análisis instantáneo de calificaciones con IA está deshabilitado por el administrador del sitio.';
$string['ai_not_configured'] = 'No hay ningún proveedor de IA configurado. Habilite Moodle Core AI (Administración del sitio -> IA) o instale SmartLearn AI Hub.';
$string['all_currencies'] = 'Todas las monedas';
$string['all_mentees_overview'] = 'Todos los estudiantes (Resumen)';
$string['analytics_overview'] = 'Resumen de analíticas';
$string['cachedef_catalog_courses'] = 'Revisión del catálogo de cursos y anuncios del sitio';
$string['cachedef_payment_analytics'] = 'Agregaciones de analíticas de pagos';
$string['cachedef_student_summary'] = 'Resumen de sesión y anuncios del panel del estudiante';
$string['cachedef_system_analytics'] = 'Agregaciones de analíticas del sistema';
$string['cachedef_user_heatmap'] = 'Mapa de calor de actividad de 7 días del usuario';
$string['catalog_all_categories'] = 'Todas las categorías';
$string['catalog_all_programs'] = 'Todos los programas';
$string['catalog_all_subcategories'] = 'Todas las subcategorías';
$string['catalog_all_teachers'] = 'Todos los profesores';
$string['catalog_category_label'] = 'Categoría';
$string['catalog_clear_filters'] = 'Limpiar filtros';
$string['catalog_explore_courses'] = 'Explorar cursos';
$string['catalog_full_catalog'] = 'Catálogo completo';
$string['catalog_heading'] = 'Catálogo de cursos';
$string['catalog_heading_desc'] = 'Configuración del catálogo de cursos mostrado en los paneles de usuario.';
$string['catalog_level2'] = 'Nivel 2';
$string['catalog_level3'] = 'Nivel 3';
$string['catalog_next_page'] = 'Siguiente';
$string['catalog_no_courses_available'] = 'Actualmente no hay cursos disponibles en el sitio.';
$string['catalog_no_results'] = 'No se encontraron cursos que coincidan con sus criterios';
$string['catalog_page_of'] = 'Página {$a->page} de {$a->total}';
$string['catalog_pagination_aria'] = 'Paginación del catálogo de cursos';
$string['catalog_prev_page'] = 'Anterior';
$string['catalog_program_label'] = 'Programa';
$string['catalog_search_label'] = 'Buscar';
$string['catalog_search_placeholder'] = 'Buscar un curso...';
$string['catalog_showing_range'] = 'Mostrando {$a->from}–{$a->to} de {$a->total} cursos';
$string['catalog_teacher_label'] = 'Profesor';
$string['compact_page_header'] = 'Encabezado de página compacto';
$string['compact_page_header_desc'] = 'Ocultar el encabezado nativo de Moodle en Smart Dashboard. Déjelo desactivado para compatibilidad total con Boost, Moove, RemUI y mb2nl.';
$string['course'] = 'Curso';
$string['course_ends_countdown'] = 'Finaliza: {$a->date} (quedan {$a->days} días)';
$string['course_ends_on'] = 'Finaliza: {$a}';
$string['course_ends_one_day'] = 'Finaliza: {$a} (queda 1 día)';
$string['course_ends_today'] = 'Finaliza: {$a} (Hoy)';
$string['course_enrolment_ended'] = 'Matrícula finalizada';
$string['course_expired_on'] = 'Expiró el {$a}';
$string['course_expiring_alert_desc'] = 'Tiene matrículas próximas a vencer. Complete sus actividades antes de que finalice el acceso.';
$string['course_expiring_alert_title'] = 'El acceso al curso vence pronto';
$string['course_status_expired'] = 'Expirado';
$string['courses_label'] = 'Cursos:';
$string['currency_filter'] = 'Moneda';
$string['date_range'] = 'Rango de fechas';
$string['days_label'] = 'días';
$string['delete_report_confirm'] = '¿Está seguro de que desea eliminar el informe "{$a}"?';
$string['delete_report_title'] = 'Eliminar informe guardado';
$string['details'] = 'Detalles';
$string['due_soon_48h'] = 'vence en 48 h';
$string['exportcsv'] = 'Exportar como CSV';
$string['failing_courses'] = 'Cursos reprobados';
$string['filter_all'] = 'Todas las solicitudes';
$string['filter_pending'] = 'Solo pendientes';
$string['grade_avg'] = 'Prom. notas:';
$string['grade_details'] = 'Detalles de calificaciones';
$string['greeting_hi'] = 'Hola, {$a}';
$string['headermetrics_heading'] = 'Métricas de resumen del encabezado';
$string['headermetrics_heading_desc'] = 'Configure la visibilidad de las tarjetas superiores (Promedio, Cursos activos y Racha).';
$string['interactions_7_days'] = 'Interacciones (7 días)';
$string['loading_absence_notices'] = 'Cargando avisos de ausencia...';
$string['loading_parent_inquiries'] = 'Cargando consultas de padres...';
$string['mentee_grade_progression'] = 'Progresión de calificaciones del estudiante';
$string['mentee_grade_progression_desc'] = 'Rendimiento promedio de calificaciones a lo largo del tiempo.';
$string['mentee_performance_comparison'] = 'Comparación de rendimiento de estudiantes';
$string['mentees_enrolled'] = 'Estudiantes matriculados';
$string['multicurrency_notice'] = 'Se detectaron múltiples monedas. Seleccione una sola moneda para comparar porcentajes y gráficos con precisión.';
$string['no_absences'] = 'No se encontraron solicitudes de ausencia para sus cursos.';
$string['no_inquiries'] = 'No se encontraron consultas de padres.';
$string['open_parentportal'] = 'Abrir portal completo para padres';
$string['parent'] = 'Padre/Madre';
$string['parent_no_mentees'] = 'Actualmente no hay estudiantes vinculados a su cuenta.';
$string['parent_requests'] = 'Solicitudes de padres';
$string['parent_requests_heading'] = 'Solicitudes de padres y revisión de ausencias';
$string['partner_role_values'] = 'Valores de rol de socio';
$string['partner_role_values_desc'] = 'Valores de campo de perfil separados por comas asignados a la vista Socio / Center-Partner cuando se configura un campo.';
$string['payments_heading'] = 'Análisis de pagos e ingresos';
$string['payments_heading_desc'] = 'Configure el seguimiento de pagos y la visibilidad de la pestaña de ingresos en el panel.';
$string['pdf_report_subtitle'] = 'Análisis de rendimiento con IA';
$string['percent_of_total'] = '% del total';
$string['privacy:metadata:ai_provider'] = 'Los resúmenes de cursos y calificaciones del estudiante pueden enviarse a un proveedor de IA configurado al solicitar el análisis de calificaciones.';
$string['privacy:metadata:ai_provider:grades'] = 'Datos resumidos de calificaciones enviados para generar retroalimentación con IA.';
$string['privacy:metadata:ai_provider:userid'] = 'El ID de usuario del estudiante cuyas calificaciones se analizan.';
$string['privacy:metadata:preference:last_ai_request'] = 'Marca de tiempo de la última solicitud de análisis de calificaciones con IA para limitar la frecuencia.';
$string['privacy:metadata:preference:last_streak_date'] = 'La fecha calendario más reciente contabilizada en la racha de estudio del usuario.';
$string['privacy:metadata:preference:streak_count'] = 'El conteo actual de días activos consecutivos del usuario.';
$string['privacy:metadata:preference:theme_mode'] = 'El modo de apariencia seleccionado por el usuario en Smart Dashboard (auto, light o dark).';
$string['program_courses'] = 'Cursos del programa';
$string['reason'] = 'Motivo';
$string['reply_placeholder'] = 'Escriba su respuesta al padre/madre aquí...';
$string['reply_success'] = 'Respuesta enviada correctamente.';
$string['report_deleted_info'] = 'Informe eliminado.';
$string['report_programreport'] = 'Informe del programa';
$string['report_saved_success'] = '¡Informe guardado correctamente!';
$string['report_studentgrades'] = 'Matriz de calificaciones';
$string['request_success'] = 'Estado de la solicitud actualizado correctamente.';
$string['risk_high_threshold'] = 'Umbral de riesgo alto (%)';
$string['risk_high_threshold_desc'] = 'Puntuación mínima de riesgo (0–100) para clasificar como Riesgo alto (En riesgo). Predeterminado: 60.';
$string['risk_medium_threshold'] = 'Umbral de riesgo medio (%)';
$string['risk_medium_threshold_desc'] = 'Puntuación mínima de riesgo (0–100) para clasificar como Riesgo medio (Monitorear). Predeterminado: 30.';
$string['role_adapter_desc'] = 'De forma predeterminada, Smart Dashboard se basa únicamente en roles y capacidades estándar de Moodle. Configure estos campos solo si su sitio usa un campo de perfil personalizado.';
$string['role_adapter_heading'] = 'Adaptador opcional de campo de perfil de rol';
$string['role_profile_field_shortname'] = 'Nombre corto del campo de perfil de rol';
$string['role_profile_field_shortname_desc'] = 'Nombre corto opcional del campo de perfil personalizado (por ejemplo, main_role). Déjelo vacío para desactivar.';
$string['save_report_title'] = 'Guardar informe mágico';
$string['save_report_title_label'] = 'Título del informe';
$string['section_progress_desc'] = 'Resumen del progreso académico, indicadores de riesgo y matrices de rendimiento en sus cursos.';
$string['send_reply'] = 'Enviar respuesta';
$string['showcourseexpiry'] = 'Mostrar fecha de finalización del curso y alertas de vencimiento';
$string['showcourseexpiry_desc'] = 'Muestra la fecha de vencimiento o fin de matrícula en las tarjetas del curso y un banner de alerta cuando esté próxima.';
$string['showheadermetrics'] = 'Mostrar tarjetas de métricas en el encabezado';
$string['showheadermetrics_desc'] = 'Muestra las tarjetas resumen en el banner superior. Si se desactiva, se ocultarán por completo.';
$string['showpayments'] = 'Mostrar pagos en la navegación del panel';
$string['showpayments_desc'] = 'Muestra la sección Pagos en la barra lateral para administradores. Si se desactiva o no hay cuentas de pago activas, se ocultará automáticamente.';
$string['showsitecatalog'] = 'Mostrar catálogo de cursos cuando no esté matriculado';
$string['showsitecatalog_desc'] = 'Si está habilitado, los estudiantes sin matrículas verán el catálogo "Explorar cursos". Si está deshabilitado, se mostrará un mensaje vacío.';
$string['smartdashboard:manageparentrequests'] = 'Aprobar o responder solicitudes de padres';
$string['smartdashboard:managesettings'] = 'Administrar configuración de Smart Dashboard';
$string['smartdashboard:triggerwebhooks'] = 'Activar webhooks de automatización externos';
$string['smartdashboard:usemagicreports'] = 'Usar informes mágicos de IA';
$string['smartdashboard:viewallusers'] = 'Ver todos los usuarios en Smart Dashboard';
$string['smartdashboard:viewparentrequests'] = 'Ver solicitudes de padres y avisos de ausencia';
$string['status'] = 'Estado';
$string['status_acknowledged'] = 'Confirmado';
$string['status_alert'] = 'Alerta de estado';
$string['status_approved'] = 'Aprobado';
$string['status_pending'] = 'Respuesta pendiente';
$string['status_rejected'] = 'Rechazado';
$string['status_replied'] = 'Respondido';
$string['status_submitted'] = 'En revisión';
$string['streak_label'] = 'Racha:';
$string['student'] = 'Estudiante';
$string['student_expired_courses'] = 'Expirados';
$string['student_expiring_soon_courses'] = 'Por vencer';
$string['student_no_active_courses'] = 'No hay cursos activos matriculados actualmente.';
$string['student_no_courses_desc'] = 'Una vez que esté matriculado en un curso, aparecerá aquí en su panel.';
$string['student_no_expired_courses'] = 'No hay cursos expirados.';
$string['student_no_expiring_courses'] = 'No hay cursos próximos a vencer.';
$string['subject_mastery'] = 'Dominio de materias';
$string['subject_mastery_desc'] = 'Fortalezas por categorías.';
$string['tab_absences'] = 'Avisos de ausencia';
$string['tab_inquiries'] = 'Consultas de padres';
$string['teacher_notes_prompt'] = 'Nota opcional para los padres (p. ej., instrucciones de recuperación):';
$string['theme_mode_auto'] = 'Automático';
$string['theme_mode_dark'] = 'Oscuro';
$string['theme_mode_desc'] = 'Elija si Smart Dashboard sigue automáticamente su tema de Moodle o sistema, o permanece en modo Claro u Oscuro.';
$string['theme_mode_label'] = 'Modo de apariencia del panel';
$string['theme_mode_light'] = 'Claro';
$string['theme_mode_switcher_aria'] = 'Selector de esquema de color del panel';
$string['today_date'] = 'Hoy: {$a}';
$string['total_revenue'] = 'Ingresos totales';
$string['unknown'] = 'Desconocido';
$string['view_detailed_grades_report'] = 'Ver informe completo de calificaciones';
$string['view_program_report'] = 'Ver informe del programa';

// Teacher Performance Analytics.
$string['section_teacher_performance'] = 'Desempeño Docente';
$string['smartdashboard:viewteacherperformance'] = 'Ver analítica de desempeño docente';
$string['messageprovider:teacher_perf_reminder'] = 'Recordatorios de calificación de desempeño docente';
$string['messageprovider:teacher_perf_admin_digest'] = 'Resúmenes de escalamiento de desempeño docente para administradores';
$string['task_calculate_teacher_performance'] = 'Calcular instantáneas de analítica de desempeño docente';
$string['task_send_teacher_perf_alerts'] = 'Enviar recordatorios SLA y resúmenes de escalamiento de desempeño docente';

// Settings.
$string['tperf_heading'] = 'Analítica de Desempeño Docente';
$string['tperf_heading_desc'] = 'Configura el seguimiento de la actividad docente, los SLA de calificaciones retrasadas, la programación de instantáneas (<a href="{$a}">Tareas programadas</a>) y las alertas automatizadas de escalamiento en 2 etapas.';
$string['tperf_enabled'] = 'Habilitar Analítica de Desempeño Docente';
$string['tperf_enabled_desc'] = 'Mostrar la sección de Desempeño Docente a administradores y gestores autorizados.';
$string['tperf_allow_teacher_self_view'] = 'Permitir a los profesores ver su propio desempeño';
$string['tperf_allow_teacher_self_view_desc'] = 'Mostrar una vista de "Mi Desempeño" a los profesores que contenga únicamente sus propios cursos y métricas.';
$string['tperf_my_performance'] = 'Mi Desempeño';
$string['tperf_empty_snapshot_self_desc'] = 'Tu administrador aún no ha generado la instantánea de desempeño inicial.';
$string['tperf_data_mode'] = 'Modo de cálculo de datos';
$string['tperf_data_mode_desc'] = 'La instantánea almacenada lee métricas precalculadas para una carga instantánea; SQL en vivo consulta datos actualizados con caché MUC.';
$string['tperf_data_mode_snapshot'] = 'Instantánea almacenada (Recomendado)';
$string['tperf_data_mode_live'] = 'SQL por lotes en vivo + Caché MUC';
$string['tperf_schedule_frequency'] = 'Frecuencia de programación de instantáneas';
$string['tperf_schedule_frequency_desc'] = 'Con qué frecuencia la tarea en segundo plano recalcula las instantáneas de desempeño docente.';
$string['tperf_freq_hourly'] = 'Cada hora';
$string['tperf_freq_every6h'] = 'Cada 6 horas';
$string['tperf_freq_daily'] = 'Diaria';
$string['tperf_freq_weekly'] = 'Semanal';
$string['tperf_schedule_hour'] = 'Hora de ejecución de la instantánea';
$string['tperf_schedule_hour_desc'] = 'Hora del día preferida (hora del servidor) para las ejecuciones diarias/semanales de instantáneas.';
$string['tperf_max_log_lookback_days'] = 'Máximo de días de consulta en registros';
$string['tperf_max_log_lookback_days_desc'] = 'Límite superior en días para analizar los registros estándar en consultas de todo el historial.';
$string['tperf_teacher_roles'] = 'Roles docentes a monitorear';
$string['tperf_teacher_roles_desc'] = 'Selecciona qué roles de Moodle se incluyen en la Analítica de Desempeño Docente.';
$string['tperf_delay_mode'] = 'Regla de calificación retrasada';
$string['tperf_delay_mode_desc'] = 'Elige cómo se clasifican como retrasadas las entregas pendientes sin calificar.';
$string['tperf_delay_mode_hybrid'] = 'SLA híbrido (fecha límite de calificación si existe; de lo contrario, horas SLA)';
$string['tperf_delay_mode_fixed_sla'] = 'Horas SLA fijas desde la entrega';
$string['tperf_delay_mode_duedate_only'] = 'Solo fechas de vencimiento de Moodle';
$string['tperf_sla_hours'] = 'Umbral SLA de calificación (Horas)';
$string['tperf_sla_hours_desc'] = 'Número de horas tras la entrega del estudiante antes de marcar el trabajo sin calificar como retrasado (predeterminado: 72).';
$string['tperf_score_enabled'] = 'Habilitar puntuación ponderada de desempeño (0–100)';
$string['tperf_score_enabled_desc'] = 'Mostrar una puntuación de desempeño adaptativa de 0–100 según capacidades junto con la insignia de estado.';
$string['tperf_weight_grading'] = 'Peso de puntuación: SLA y puntualidad en calificaciones';
$string['tperf_weight_grading_desc'] = 'Peso relativo para la puntualidad al calificar y el cumplimiento del SLA.';
$string['tperf_weight_forum'] = 'Peso de puntuación: Participación en foros';
$string['tperf_weight_forum_desc'] = 'Peso relativo para los debates y respuestas en foros.';
$string['tperf_weight_content'] = 'Peso de puntuación: Creación de contenido';
$string['tperf_weight_content_desc'] = 'Peso relativo para la creación de actividades y recursos del curso (excluido para profesores sin permiso de edición).';
$string['tperf_weight_presence'] = 'Peso de puntuación: Presencia docente';
$string['tperf_weight_presence_desc'] = 'Peso relativo para los días activos en los cursos.';
$string['tperf_weight_outcomes'] = 'Peso de puntuación: Resultados de los estudiantes';
$string['tperf_weight_outcomes_desc'] = 'Peso relativo para las calificaciones promedio y tasas de finalización de los estudiantes.';
$string['tperf_auto_remind_teachers'] = 'Etapa 1 automatizada: Recordatorios a profesores';
$string['tperf_auto_remind_teachers_desc'] = 'Notificar automáticamente a los profesores cuando tengan elementos de calificación retrasados.';
$string['tperf_auto_admin_digest'] = 'Etapa 2 automatizada: Resumen de escalamiento para administradores';
$string['tperf_auto_admin_digest_desc'] = 'Enviar un resumen consolidado a administradores/gestores si las calificaciones retrasadas siguen sin resolverse tras el periodo de gracia.';
$string['tperf_escalation_grace_hours'] = 'Periodo de gracia para escalamiento administrativo (Horas)';
$string['tperf_escalation_grace_hours_desc'] = 'Horas de espera tras recordar a un profesor antes de escalar los retrasos no resueltos a los administradores (predeterminado: 24).';
$string['tperf_reminder_cooldown_hours'] = 'Tiempo de espera entre recordatorios (Horas)';
$string['tperf_reminder_cooldown_hours_desc'] = 'Horas mínimas entre notificaciones repetidas para el mismo acumulado de curso (predeterminado: 48).';

// UI Strings.
$string['tperf_title'] = 'Analítica de Desempeño Docente';
$string['tperf_recalculate_now'] = 'Recalcular ahora';
$string['tperf_export_csv'] = 'Exportar CSV';
$string['tperf_empty_snapshot_title'] = 'Aún no se ha generado ninguna instantánea de desempeño.';
$string['tperf_empty_snapshot_desc'] = 'Haz clic en Calcular ahora para calcular las métricas iniciales de desempeño docente.';
$string['tperf_calculate_now'] = 'Calcular ahora';
$string['tperf_date_range'] = 'Rango de fechas';
$string['tperf_window_7d'] = 'Últimos 7 días';
$string['tperf_window_30d'] = 'Últimos 30 días';
$string['tperf_window_90d'] = 'Últimos 90 días';
$string['tperf_window_all'] = 'Todo el periodo';
$string['tperf_window_custom'] = 'Rango personalizado';
$string['tperf_date_from'] = 'Desde';
$string['tperf_date_to'] = 'Hasta';
$string['tperf_all_categories'] = 'Todas las categorías';
$string['tperf_all_courses'] = 'Todos los cursos';
$string['tperf_status'] = 'Estado';
$string['tperf_status_all'] = 'Todos los estados';
$string['tperf_status_on_track'] = 'En buen ritmo';
$string['tperf_status_needs_attention'] = 'Requiere atención';
$string['tperf_status_delayed'] = 'Retrasado';
$string['tperf_search_teacher'] = 'Buscar profesor';
$string['tperf_search_placeholder'] = 'Nombre o correo electrónico...';
$string['tperf_active_courses_only'] = 'Solo cursos activos';
$string['tperf_kpi_teachers'] = 'Profesores';
$string['tperf_kpi_graded'] = 'Calificados (Tarea + Cuestionario)';
$string['tperf_kpi_pending'] = 'Pendientes acumulados';
$string['tperf_kpi_delayed'] = 'Retrasados / Vencidos';
$string['tperf_kpi_turnaround'] = 'Tiempo promedio';
$string['tperf_chart_grading'] = 'Calificados vs. Pendientes y Retrasados (Top 10)';
$string['tperf_chart_mix'] = 'Combinación de actividad docente';
$string['tperf_chart_trend'] = 'Tendencia semanal de actividad';
$string['tperf_col_teacher'] = 'Profesor';
$string['tperf_col_graded'] = 'Calificados';
$string['tperf_col_turnaround'] = 'Tiempo de respuesta';
$string['tperf_col_backlog'] = 'Pendientes / Retrasados';
$string['tperf_col_forums'] = 'Foros (D/R)';
$string['tperf_col_created'] = 'Creados';
$string['tperf_col_presence'] = 'Presencia';
$string['tperf_col_outcomes'] = 'Resultados';
$string['tperf_col_status'] = 'Estado / Puntuación';
$string['tperf_col_actions'] = 'Acciones';
$string['tperf_no_teachers'] = 'Ningún profesor coincide con los filtros seleccionados.';
$string['tperf_last_updated'] = 'Última actualización';
$string['tperf_never_calculated'] = 'Aún no calculado';
$string['tperf_recalculate_success'] = 'Se recalcularon las instantáneas de desempeño docente.';
$string['tperf_recalculate_busy'] = 'Ya hay un cálculo de instantánea en curso. Por favor, inténtalo de nuevo en unos momentos.';
$string['tperf_detail_title'] = 'Detalles de desempeño docente';
$string['tperf_course_breakdown'] = 'Desglose por curso';
$string['tperf_pending_items_list'] = 'Elementos de calificación pendientes y retrasados';
$string['tperf_no_pending_items'] = 'No se encontraron elementos pendientes de calificación para este profesor.';
$string['tperf_open_grading'] = 'Calificar';
$string['tperf_details'] = 'Detalles';
$string['tperf_remind'] = 'Recordar';
$string['tperf_remind_title'] = 'Enviar recordatorio de calificación';
$string['tperf_remind_subject'] = 'Asunto';
$string['tperf_remind_message'] = 'Mensaje';
$string['tperf_send_reminder'] = 'Enviar recordatorio';
$string['tperf_remind_default_subject'] = 'Recordatorio de calificación: {$a} elemento(s) retrasado(s)';
$string['tperf_remind_default_body'] = 'Hola {$a->fullname}:

Actualmente tienes {$a->count} elemento(s) de calificación retrasado(s) esperando revisión en tus cursos. Por favor, revisa tu cola de calificaciones tan pronto como te sea posible.

Gracias.';
$string['tperf_remind_sent'] = 'Notificación de recordatorio enviada al profesor.';
$string['tperf_auto_reminder_subject'] = 'Acción necesaria: {$a} elemento(s) de calificación retrasado(s)';
$string['tperf_auto_reminder_body'] = 'Hola {$a->fullname}:

Actualmente tienes {$a->count} elemento(s) de calificación retrasado(s) en los siguientes cursos:
{$a->courses}

Por favor, revísalos y califícalos aquí: {$a->url}';
$string['tperf_admin_digest_subject'] = 'Escalamiento de desempeño docente: {$a} cola(s) retrasada(s) sin resolver';
$string['tperf_admin_digest_body'] = 'Las siguientes {$a->count} cola(s) de curso de profesores siguen retrasadas tras el periodo de gracia configurado:
{$a->items}

Ver Analítica de Desempeño Docente: {$a->url}';

// Privacy Metadata.
$string['privacy:metadata:tperf'] = 'Métricas de desempeño docente precalculadas por curso y ventana de tiempo.';
$string['privacy:metadata:tperf:userid'] = 'El ID del profesor.';
$string['privacy:metadata:tperf:courseid'] = 'El ID del curso.';
$string['privacy:metadata:tperf:windowkey'] = 'La clave de la ventana de tiempo (7d, 30d, 90d o all).';
$string['privacy:metadata:tperf:perf_score'] = 'Puntuación de desempeño calculada (0-100).';
$string['privacy:metadata:tperf:health_status'] = 'Estado de desempeño calculado.';
$string['privacy:metadata:tperf:timecalculated'] = 'Marca de tiempo de cuándo se calculó la instantánea.';
$string['privacy:metadata:tpalert'] = 'Registra notificaciones de recordatorio SLA y escalamientos por calificaciones retrasadas.';
$string['privacy:metadata:tpalert:teacherid'] = 'El ID del profesor.';
$string['privacy:metadata:tpalert:courseid'] = 'El ID del curso.';
$string['privacy:metadata:tpalert:delayed_count'] = 'Número de elementos retrasados detectados.';
$string['privacy:metadata:tpalert:teacher_notified_at'] = 'Marca de tiempo de la última notificación al profesor.';
$string['privacy:metadata:tpalert:admin_escalated_at'] = 'Marca de tiempo de cuándo se escaló el retraso a los administradores.';

// Additional security and privacy metadata strings.
$string['error_magic_report_failed'] = 'No se pudo ejecutar el informe. Por favor, revisa tu solicitud e inténtalo de nuevo.';
$string['error_webhook_https_required'] = 'La URL del webhook debe usar HTTPS cuando se configura un token de autenticación.';
$string['privacy:metadata:n8n:fullname'] = 'El nombre completo del estudiante incluido en la alerta del webhook.';
$string['privacy:metadata:n8n:email'] = 'La dirección de correo electrónico del estudiante incluida en la alerta del webhook.';
$string['privacy:metadata:n8n:username'] = 'El nombre de usuario del estudiante incluido en la exportación del webhook.';
$string['privacy:metadata:n8n:grades'] = 'Datos de calificaciones del curso transmitidos para análisis o notificación.';
$string['privacy:metadata:n8n:triggered_by'] = 'El nombre completo del usuario que activó el envío manual del webhook.';
$string['privacy:metadata:ai_provider:fullname'] = 'El nombre completo del estudiante incluido en la instrucción de análisis de calificaciones.';
