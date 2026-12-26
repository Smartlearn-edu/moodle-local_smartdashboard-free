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
 * Dutch language strings for Smart Dashboard.
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['pluginname'] = 'Smart Dashboard';
$string['smartdashboard:view'] = 'Het Smart Dashboard bekijken';
$string['mycourses'] = 'Mijn cursussen';
$string['nocourses'] = 'Je geeft nog geen les in cursussen.';
$string['gotocourse'] = 'Ga naar cursus';
$string['students'] = 'studenten';
$string['enrollments'] = 'Aanmeldingen';
$string['activities'] = 'Activiteiten';
$string['needsgrading'] = 'Te beoordelen inzending(en)';
$string['section_overview'] = 'Overzicht';
$string['section_grading'] = 'Beoordeling';
$string['section_progress'] = 'Voortgang van de student';
$string['section_analytics'] = 'Analyses';
$string['section_settings'] = 'Instellingen';

// Student Dashboard Settings.
$string['student_icons_heading'] = 'Pictogrammen studentendashboard';
$string['student_icons_desc'] = 'Configureer de pictogrammen die worden weergegeven op de welkomstbanner van het studentendashboard.';
$string['icon_heading'] = 'Pictogram {$a}';
$string['icon_name'] = 'Pictogramnaam';
$string['icon_class'] = 'Pictogramklasse (FontAwesome)';
$string['icon_class_desc'] = 'bijv. "fa-book", "fa-graduation-cap"';
$string['icon_url'] = 'Link-URL';
$string['welcomebackstudent'] = 'Welkom terug, {$a}!';

// Dashboard Replacement Settings.
$string['redirect_heading'] = 'Dashboard-vervanging';
$string['redirect_desc'] = 'Configureer of het Smart Dashboard het standaard Moodle-dashboard vervangt voor specifieke rollen.';
$string['enabledirect'] = 'Dashboard-vervanging inschakelen';
$string['enabledirect_desc'] = 'Indien ingeschakeld, worden gebruikers met geselecteerde rollen die het standaarddashboard bezoeken hierheen doorgestuurd.';
$string['redirectroles'] = 'Door te sturen rollen';
$string['redirectroles_desc'] = 'Selecteer de rollen die moeten worden doorgestuurd naar het Smart Dashboard. Gebruikers met ELK van deze rollen in ELKE context worden beïnvloed.';
$string['redirectadmins'] = 'Sitebeheerders doorsturen';
$string['redirectadmins_desc'] = 'Moeten sitebeheerders ook worden doorgestuurd?';

// Appearance Settings.
$string['appearance_heading'] = 'Uiterlijk';
$string['appearance_desc'] = 'Pas het visuele uiterlijk van het Smart Dashboard aan.';
$string['thememode'] = 'Kleurmodus';
$string['thememode_desc'] = 'Kies de kleurmodus voor het dashboard. Gebruik "Licht" als je Moodle-thema een lichte achtergrond heeft, of "Donker" voor websites met een donker thema.';
$string['thememode_dark'] = 'Donkere modus';
$string['thememode_light'] = 'Lichte modus';
$string['todays_agenda'] = 'Agenda van vandaag';
$string['payment_calc_mode'] = 'Betalingsberekeningsmodus';
$string['payment_calc_mode_desc'] = 'Kies hoe de betalingsanalyse de omzet en het aantal studenten berekent.';
$string['save_settings'] = 'Instellingen opslaan';
$string['latest_announcements'] = 'Laatste aankondigingen';
$string['dont_show_again'] = 'Dit niet meer weergeven';
$string['close'] = 'Sluiten';
$string['magic_reports_title'] = 'Magische rapporten (AI-analyse)';
$string['magic_reports_desc'] = 'Stel vragen over je gegevens in natuurlijke taal en de AI genereert het rapport voor je.';
$string['saved_reports'] = 'Opgeslagen rapporten';
$string['loading'] = 'Laden...';
$string['ask_a_question'] = 'Stel een vraag';
$string['generate'] = 'Genereren';
$string['result'] = 'Resultaat';
$string['save_report'] = 'Rapport opslaan';
$string['assignments_needing_grading'] = 'Opdrachten die moeten worden beoordeeld';
$string['student_welcome_sub'] = 'Hier is je voortgang en leermiddelen.';
$string['welcome_back'] = 'Welkom terug!';
$string['teacher_welcome_sub'] = 'Hier zijn de cursussen waarin je lesgeeft. Volg de voortgang van studenten, beoordelingen en inzichten in betrokkenheid.';
$string['parent_welcome_sub'] = 'Hier kun je de voortgang en activiteiten van je pupillen volgen.';
$string['parent_mentees_title'] = 'Je pupillen';
$string['parent_overall_performance'] = 'Algehele prestatie';
$string['parent_upcoming_deadlines'] = 'Aankomende deadlines';
$string['parent_recent_results'] = 'Recente resultaten';
$string['parent_no_data'] = 'Geen gegevens beschikbaar';
$string['parent_view_calendar'] = 'Kalender bekijken';
$string['parent_average_grade'] = 'Gemiddeld cijfer';
$string['saving'] = 'Opslaan...';
$string['filter_by_cat'] = 'Filteren op categorie';
$string['select_category'] = 'Selecteer een categorie...';
$string['show_courses'] = 'Cursussen tonen';
$string['total_enrollments'] = 'Totaal aantal aanmeldingen';
$string['direct_sum'] = 'Directe som';
$string['unique_students'] = 'Unieke studenten';
$string['subcategories'] = 'Subcategorieën';
$string['courses'] = 'Cursussen';
$string['select_category_to_view'] = 'Selecteer een categorie en klik op "Cursussen tonen" om gegevens te bekijken.';
$string['select_category_to_filter'] = 'Selecteer een specifieke categorie om de resultaten te filteren.';
$string['no_courses_found'] = 'Geen cursussen gevonden die overeenkomen met je selectie.';
$string['dashboard'] = 'Dashboard';
$string['overview'] = 'Overzicht';
$string['risk'] = 'Risicodetails';
$string['detailed'] = 'Gedetailleerd';
$string['grades_overview'] = 'Cijferoverzicht';
$string['payments'] = 'Betalingen';
$string['magic_reports'] = 'Magische rapporten';
$string['payment_analytics'] = 'Betalingsanalyse';
$string['time_range'] = 'Tijdsbereik';
$string['all_time'] = 'Alle periodes';
$string['today'] = 'Vandaag';
$string['past_7_days'] = 'Afgelopen 7 dagen';
$string['past_30_days'] = 'Afgelopen 30 dagen';
$string['past_year'] = 'Afgelopen jaar';
$string['custom_range'] = 'Aangepast bereik';
$string['from'] = 'Van';
$string['to'] = 'Tot';
$string['category'] = 'Categorie';
$string['system_analytics'] = 'Systeemanalyse';
$string['student_grades_will_appear'] = 'Cijfers van de student worden hier weergegeven.';
$string['no_pending_tasks'] = 'Je hebt vandaag geen openstaande taken of adaptieve studieplannen.';
$string['caught_up'] = 'Je bent helemaal bij!';
$string['due_today'] = 'Vandaag inleveren';
$string['go_to_course'] = 'Ga naar cursus';
$string['role_student'] = 'Student';
$string['role_teacher'] = 'Docent';
$string['role_parent'] = 'Ouder';
$string['parent_terminology'] = 'Ouderterminologie';
$string['parent_terminology_desc'] = 'Selecteer het woord dat wordt gebruikt om de rol Ouder/Mentor in het dashboard te beschrijven.';
$string['term_parent'] = 'Ouder';
$string['term_mentor'] = 'Mentor';
$string['term_partner'] = 'Partner';
$string['term_supervisor'] = 'Academisch begeleider';
$string['term_guardian'] = 'Voogd';
$string['term_sponsor'] = 'Sponsor';
// Privacy API Strings — Reports table.
$string['privacy:metadata:reports'] = 'Opgeslagen aangepaste AI-gegenereerde rapporten gemaakt door de gebruiker.';
$string['privacy:metadata:reports:userid'] = 'De gebruiker die het rapport heeft gemaakt.';
$string['privacy:metadata:reports:title'] = 'De naam van het opgeslagen rapport.';
$string['privacy:metadata:reports:description'] = 'Optionele beschrijving of de oorspronkelijke AI-prompt.';
$string['privacy:metadata:reports:sql_query'] = 'De SQL-query gegenereerd voor het rapport.';
$string['privacy:metadata:reports:timecreated'] = 'Het tijdstip waarop het rapport is gemaakt.';
$string['privacy:metadata:reports:timemodified'] = 'Het tijdstip waarop het rapport voor het laatst is gewijzigd.';
$string['privacy:metadata:preference:dismissed_announcements'] = 'Slaat de ID\'s op van dashboardaankondigingen die de gebruiker heeft gesloten.';

// Privacy API Strings — Risk table.
$string['privacy:metadata:risk'] = 'Momentopnamen van risicoscores van studenten die dagelijks worden berekend door het risicosysteem.';
$string['privacy:metadata:risk:userid'] = 'De student wiens risico is geëvalueerd.';
$string['privacy:metadata:risk:courseid'] = 'De cursuscontext voor de risico-evaluatie.';
$string['privacy:metadata:risk:riskscore'] = 'De berekende risicoscore (0-100).';
$string['privacy:metadata:risk:risklevel'] = 'De risicoclassificatie (laag, gemiddeld of hoog).';
$string['privacy:metadata:risk:timecreated'] = 'Het tijdstip waarop de risicomomentopname is berekend.';

// Privacy API Strings — n8n external data link.
$string['privacy:metadata:n8n'] = 'Gegevens van risicostudenten kunnen worden verzonden naar een externe n8n-workflow-webhook die is geconfigureerd door de beheerder.';
$string['privacy:metadata:n8n:userid'] = 'De gebruikers-ID van de risicostudent.';
$string['privacy:metadata:n8n:courseid'] = 'De cursus-ID gerelateerd aan de risicomelding.';
$string['privacy:metadata:n8n:riskscore'] = 'De risicoscore die naar de externe webhook is verzonden.';

// Privacy API Strings — AI Grades table.
$string['privacy:metadata:ai_grades'] = 'Historische AI-analyses en feedback voor cijfers van studenten.';
$string['privacy:metadata:ai_grades:userid'] = 'De student wiens cijfers zijn geanalyseerd.';
$string['privacy:metadata:ai_grades:report_html'] = 'De door AI gegenereerde HTML voor feedback en aanbevelingen.';
$string['privacy:metadata:ai_grades:timecreated'] = 'De tijdstempel waarop de analyse is gegenereerd.';

// At-Risk Student Alert System.
$string['task_calculate_risk'] = 'Risicoscores van studenten berekenen';
$string['risk_heading'] = 'Meldingen voor risicostudenten';
$string['risk_heading_desc'] = 'Configureer het vroegtijdige waarschuwingssysteem voor risicostudenten. Het risicosysteem draait dagelijks en beoordeelt elke student op basis van de onderstaande gewogen criteria. Docenten worden automatisch op de hoogte gebracht wanneer een student een hoog risico loopt.';
$string['n8n_webhook_url'] = 'n8n Webhook-URL';
$string['n8n_webhook_url_desc'] = 'De URL naar je n8n-workflow-webhook voor het verzenden van gegevens over risicostudenten.';
$string['n8n_webhook_token'] = 'n8n Webhook-token';
$string['n8n_webhook_token_desc'] = 'Optioneel Bearer-token voor authenticatie bij je n8n-webhook.';
$string['risk_max_inactive_days'] = 'Maximaal aantal inactieve dagen';
$string['risk_max_inactive_days_desc'] = 'Aantal dagen van inactiviteit voordat de inlogrisicoscore 100% bereikt. Standaard: 14 dagen.';
$string['risk_weight_login'] = 'Gewicht: Recentheid van inloggen';
$string['risk_weight_completion'] = 'Gewicht: Cursusvoltooiing';
$string['risk_weight_grade'] = 'Gewicht: Cursuscijfer';
$string['risk_weight_overdue'] = 'Gewicht: Achterstallige activiteiten';
$string['risk_weight_adaptiveplan'] = 'Gewicht: Naleving van adaptief studieplan';
$string['risk_weight_desc'] = 'Relatief gewicht voor dit criterium (waarden worden genormaliseerd naar 100%). Standaard: 20.';
$string['risk_weight_adaptiveplan_desc'] = 'Relatief gewicht voor de naleving van het adaptieve studieplan. Wordt automatisch herverdeeld als mod_adaptiveplan niet is geïnstalleerd. Standaard: 20.';
$string['risk_alert_subject'] = 'Risicomelding: {$a} heeft aandacht nodig';
$string['risk_alert_body'] = 'Student {$a->studentname} is gemarkeerd als risicostudent in de cursus "{$a->coursename}" met een risicoscore van {$a->riskscore}%.

Controleer de voortgang van deze student en overweeg om ondersteuning aan te bieden.

Bekijk het dashboard voor meer details.';
$string['risk_alert_body_html'] = '<p><strong>Student {$a->studentname}</strong> is gemarkeerd als <span style="color:#dc3545;font-weight:bold;">risicostudent</span> in de cursus "<strong>{$a->coursename}</strong>" met een risicoscore van <strong>{$a->riskscore}%</strong>.</p><p>Controleer de voortgang van deze student en overweeg om ondersteuning aan te bieden.</p>';
$string['risk_alert_small'] = '{$a->studentname} loopt risico in {$a->coursename}';
$string['risk_level_low'] = 'Op schema';
$string['risk_level_medium'] = 'Monitoren';
$string['risk_level_high'] = 'In risicozone';
$string['risk_score'] = 'Risicoscore';
$string['risk_no_data'] = 'Risicogegevens zijn nog niet beschikbaar. Het systeem berekent dagelijks de risicoscores.';
$string['messageprovider:risk_alert'] = 'Meldingen over risicostudenten';

// Subplugin definition strings
$string['subplugintype_smartdashboardrule'] = 'Smart Dashboard risicoregel';
$string['subplugintype_smartdashboardrule_plural'] = 'Smart Dashboard risicoregels';

// Mobile App Support.
$string['mobile_no_data'] = 'Geen gegevens beschikbaar. Trek omlaag om te vernieuwen.';
$string['at_risk_students'] = 'Risicostudenten';
$string['risk_high'] = 'Hoog risico';
$string['risk_medium'] = 'Gemiddeld risico';
$string['risk_low'] = 'Laag risico';
$string['grading_pending'] = 'Beoordeling in behandeling';
$string['total_students'] = 'Totaal aantal studenten';
$string['total_courses'] = 'Totaal aantal cursussen';
$string['due_date'] = 'Uiterste datum';

// Error messages (Issue 8: replacing hard-coded strings).
$string['error_access_denied'] = 'Toegang geweigerd';
$string['error_webhook_not_configured'] = 'n8n Webhook-URL is niet geconfigureerd.';
$string['error_invalid_json'] = 'Ongeldige JSON-payload.';
$string['error_invalid_action'] = 'Ongeldige actie';
$string['error_n8n_error'] = 'n8n-fout: {$a}';
$string['success_data_sent'] = 'Gegevens succesvol verzonden naar n8n!';
$string['student_count_display'] = 'Weergave aantal studenten';

// Strings for overview tooltips.
$string['direct_sum_tooltip'] = 'Som van studenten in alle cursussen (inclusief duplicaten)';
$string['unique_students_tooltip'] = 'Aantal unieke studenten (zonder duplicaten)';

// Strings for magic reports.
$string['magic_prompt_placeholder'] = 'bijv. Toon me de top 5 cursussen met de laagste voltooiingspercentages...';
$string['magic_ai_description'] = 'AI gebruiken om natuurlijke taal te vertalen naar SQL-query\'s.';
$string['show_generated_sql'] = 'Gegenereerde SQL tonen';

// Chart title strings for payment analytics.
$string['chart_revenue_distribution'] = 'Omzetverdeling';
$string['chart_students_revenue_category'] = 'Studenten en omzet per categorie';

// Student Overview strings.
$string['student_my_courses'] = 'Mijn cursussen';
$string['student_upcoming_deadlines'] = 'Aankomende deadlines';
$string['student_my_grades'] = 'Mijn cijfers';
$string['student_overall_average'] = 'Algemeen gemiddelde';
$string['student_complete'] = 'voltooid';
$string['student_no_deadlines'] = 'Geen aankomende deadlines — je bent helemaal bij!';
$string['student_no_grades'] = 'Nog geen cijfers beschikbaar.';
$string['student_no_courses'] = 'Je bent niet ingeschreven voor cursussen.';
$string['student_no_progress'] = 'Niet bijgehouden';
$string['student_due_soon'] = 'Over {$a} dagen';
$string['student_view_course'] = 'Cursus bekijken';
$string['student_course_progress'] = 'Cursusvoortgang';
$string['student_active_courses'] = 'Actieve cursussen';
$string['student_next_deadline'] = 'Volgende deadline';
$string['student_recent_feedback'] = 'Recente feedback';
$string['student_no_feedback'] = 'Geen recente feedback beschikbaar.';
$string['student_none'] = 'Geen';
$string['student_my_badges'] = 'Mijn nieuwste badges';
$string['student_no_badges'] = 'Je hebt nog geen badges verdiend. Ga zo door!';



// Strings ported from report_studentgrades.
$string['studentgrades:view'] = 'Cursuscijferrapport van student bekijken';
$string['studentgrades:viewall'] = 'Cursuscijferrapporten van alle gebruikers bekijken';
$string['selectuser'] = 'Gebruiker selecteren';
$string['exporthtml'] = 'Exporteren als HTML';
$string['includedescription'] = 'Beschrijving opnemen';
$string['nousers'] = 'Geen gebruikers gevonden';
$string['student_nocourses'] = 'Student is niet ingeschreven voor cursussen';
$string['user'] = 'Student';
$string['reportdate'] = 'Rapportdatum';
$string['coursename'] = 'Cursus';
$string['gradeitem'] = 'Beoordelingsitem';
$string['grade'] = 'Cijfer';
$string['range'] = 'Bereik';
$string['percentage'] = 'Percentage';
$string['total'] = 'Totaal';
$string['coursetotal'] = 'Cursustotaal';
$string['overallsummary'] = 'Algemeen overzicht';
$string['totalcourses'] = 'Totaal aantal cursussen';
$string['viewmygrades'] = 'Mijn cijfers bekijken';
$string['exportmygrades'] = 'Mijn cijfers exporteren';
// Added for marketplace compliance
$string['nocontenttoexport'] = 'Geen inhoud om te exporteren.';
$string['filtergrades'] = 'Cijfers filteren';
$string['allcourses'] = 'Alle cursussen';
$string['categorysearch'] = 'Categorie / Zoeken';
$string['typetofilter'] = 'Typ om te filteren...';
$string['analyzeandemail'] = 'Analyseren en naar mij e-mailen';
$string['dailylimitreached'] = 'Dagelijkse limiet bereikt. Wacht {$a} minuut/minuten voordat je een nieuwe analyse genereert.';
$string['viewanalysisnow'] = 'Analyse nu bekijken';
$string['generatinganalysis'] = 'Analyse genereren...';
$string['talkingtocoreai'] = 'Communiceren met Moodle AI...';
$string['aianalysisresult'] = 'Resultaat van AI-analyse';
$string['downloadpdf'] = 'PDF downloaden';
$string['communicationerror'] = 'Communicatiefout';
$string['analysishistory'] = 'Analysegeschiedenis';
$string['defaultprompt'] = 'Je bent een educatieve AI-assistent. Analyseer de volgende prestatiegegevens van de student. De gegevens omvatten cursusbeschrijvingen, activiteiten, maximale cijfers, cijfers van de student en activiteitsbeschrijvingen. Geef een constructieve analyse van de sterke punten van de student en verbeterpunten op basis van deze gegevens.';
$string['privacy:metadata:userid'] = 'De gebruikers-ID.';
$string['privacy:metadata:grades'] = 'De cijfergegevens van de gebruiker.';
$string['privacy:metadata:n8n_webhook_summary'] = 'Cijfergegevens worden naar de n8n-webhook verzonden voor AI-analyse.';
$string['permissiondenied'] = 'Toegang geweigerd. Je bent ingelogd als gebruikers-ID: {$a->currentuserid} maar hebt gegevens aangevraagd voor gebruikers-ID: {$a->userid}. De juiste bevoegdheid of een gekoppeld ouderaccount is vereist.';
$string['airesponsesuccessnocontent'] = 'AI-antwoord succesvol maar geen inhoud. Ruwe gegevens: {$a}';
$string['aiprovidererror'] = 'AI-providerfout: {$a}';
$string['errorinitializingai'] = 'Fout bij initialiseren van AI-actie: {$a}';
$string['aimockresponse'] = 'AI-systeemantwoord: Hallo! Ik heb je bericht ontvangen. (Moodle Core AI-klassen niet gedetecteerd, mock-antwoord wordt weergegeven)';
$string['generalerror'] = 'Fout: {$a}';
$string['invalidaction'] = 'Ongeldige actie';
$string['success'] = 'Succes';
$string['unknownerror'] = 'Onbekende fout opgetreden';
$string['aiconfigmissing'] = 'AI-configuratie (Webhook-URL) niet gevonden in de instellingen van het Cursuscijferrapport.';
$string['analysisrequestsent'] = 'Analyseverzoek succesvol verzonden!';
$string['failedtosenddata'] = 'Verzenden van gegevens mislukt. HTTP-code: {$a->code} Antwoord: {$a->response}';
// Color Settings
$string['colorsettings'] = 'Kleurinstellingen';
$string['colorsettingsdesc'] = 'Pas de kleuren aan die worden gebruikt in de HTML-exportcijferrapporten. Met deze instellingen kun je aansluiten bij de huisstijl van je instelling en de visuele toegankelijkheid verbeteren.';
// Header Colors
$string['headerprimarycolor'] = 'Primaire koptekstkleur';
$string['headerprimarycolordesc'] = 'Primaire kleur voor de verloopachtergrond van de rapportkoptekst';
$string['headersecondarycolor'] = 'Secundaire koptekstkleur';
$string['headersecondarycolordesc'] = 'Secundaire kleur voor de verloopachtergrond van de rapportkoptekst';
$string['headertextcolor'] = 'Tekstkleur van koptekst';
$string['headertextcolordesc'] = 'Tekstkleur voor de rapportkoptekst';
// Grade Performance Colors
$string['gradeexcellentcolor'] = 'Kleur voor uitstekend cijfer';
$string['gradeexcellentcolordesc'] = 'Kleur voor prestatie-indicatoren bij uitstekende cijfers';
$string['gradegoodcolor'] = 'Kleur voor goed cijfer';
$string['gradegoodcolordesc'] = 'Kleur voor prestatie-indicatoren bij goede cijfers';
$string['gradeaveragecolor'] = 'Kleur voor gemiddeld cijfer';
$string['gradeaveragecolordesc'] = 'Kleur voor prestatie-indicatoren bij gemiddelde cijfers';
$string['gradepoorcolor'] = 'Kleur voor onvoldoende cijfer';
$string['gradepoorcolordesc'] = 'Kleur voor prestatie-indicatoren bij onvoldoende cijfers';
// Table Colors
$string['tablebordercolor'] = 'Tabelrandkleur';
$string['tablebordercolordesc'] = 'Kleur voor tabelranden en celscheidingen';
$string['rowalternatecolor'] = 'Kleur voor afwisselende rijen';
$string['rowalternatecolordesc'] = 'Achtergrondkleur voor afwisselende tabelrijen';
$string['rowhovercolor'] = 'Rij-hoverkleur';
$string['rowhovercolordesc'] = 'Achtergrondkleur bij het aanwijzen van tabelrijen';
// Category Colors
$string['categoryprimarycolor'] = 'Primaire categoriekleur';
$string['categoryprimarycolordesc'] = 'Primaire kleur voor de verloopachtergrond van categorierijen';
$string['categorysecondarycolor'] = 'Secundaire categoriekleur';
$string['categorysecondarycolordesc'] = 'Secundaire kleur voor de verloopachtergrond van categorierijen';
// Total Row Colors
$string['categorytotalprimarycolor'] = 'Primaire kleur categorietotaal';
$string['categorytotalprimarycolordesc'] = 'Primaire kleur voor de verloopachtergrond van categorietotaalrijen';
$string['categorytotalsecondarycolor'] = 'Secundaire kleur categorietotaal';
$string['categorytotalsecondarycolordesc'] = 'Secundaire kleur voor de verloopachtergrond van categorietotaalrijen';
$string['coursetotalprimarycolor'] = 'Primaire kleur cursustotaal';
$string['coursetotalprimarycolordesc'] = 'Primaire kleur voor de verloopachtergrond van cursustotaalrijen';
$string['coursetotalsecondarycolor'] = 'Secundaire kleur cursustotaal';
$string['coursetotalsecondarycolordesc'] = 'Secundaire kleur voor de verloopachtergrond van cursustotaalrijen';
// Grade Value Colors
$string['gradevaluecolor'] = 'Tekstkleur voor cijferwaarde';
$string['gradevaluecolordesc'] = 'Tekstkleur voor cijferwaarden';
$string['gradevaluebgcolor'] = 'Achtergrondkleur voor cijferwaarde';
$string['gradevaluebgcolordesc'] = 'Achtergrondkleur voor cellen met cijferwaarden';
$string['percentagecolor'] = 'Tekstkleur voor percentage';
$string['percentagecolordesc'] = 'Tekstkleur voor percentagewaarden';
$string['percentagebgcolor'] = 'Achtergrondkleur voor percentage';
$string['percentagebgcolordesc'] = 'Achtergrondkleur voor percentagecellen';
// AI Settings
$string['aisettings'] = 'AI-analyse-instellingen';
$string['aisettingsdesc'] = 'Configureer de integratie met externe AI-diensten via n8n.';
$string['enableemailanalysis'] = 'Analyse via e-mail inschakelen';
$string['enableemailanalysisdesc'] = 'Sta gebruikers toe om een analyserapport aan te vragen dat naar hun e-mail wordt verzonden.';
$string['enableinstantanalysis'] = 'Directe analyse inschakelen';
$string['enableinstantanalysisdesc'] = 'Sta gebruikers toe om direct een analyserapport te bekijken in een pop-upvenster.';
$string['webhookurl'] = 'n8n Webhook-URL';
$string['webhookurldesc'] = 'De URL van de n8n-webhook die de cijfergegevens van de student verwerkt.';
$string['token'] = 'n8n Webhook-token';
$string['tokendesc'] = 'Beveiligingstoken voor authenticatie bij de n8n-webhook (verzonden in headers).';
$string['aiprompt'] = 'AI-analyseprompt';
$string['aipromptdesc'] = 'De prompt die samen met de studentgegevens naar de AI wordt gestuurd. Pas dit aan om de toon of focus van de analyse te wijzigen.';
$string['aicooldown'] = 'Afkoelperiode analyse (minuten)';
$string['aicooldowndesc'] = 'Minimale tijd in minuten tussen analyseverzoeken om datalimieten te besparen. Stel in op 0 om uit te schakelen.';
// Reset Information
$string['resetcolorsheading'] = 'Kleuren herstellen';
$string['resetcolorsdesc'] = 'Om alle kleuren terug te zetten naar de standaardwaarden, maakt u elk kleurveld leeg en slaat u de instellingen op. De plug-in gebruikt automatisch het standaardkleurenschema.';

// Student sidebar widget sections.
$string['grades_summary'] = 'Cijferoverzicht';
$string['study_activity'] = 'Studieactiviteit';
$string['past_7_days_actions'] = 'Afgelopen 7 dagen (Leeracties)';
$string['actions_count'] = '{$a} acties';
$string['day_streak'] = '{$a} dagen reeks';
$string['consecutive_days_active'] = '{$a} opeenvolgende dagen actief';

// Instellingen voor aangepaste zijbalkitems.
$string['custom_sidebar_heading'] = 'Aangepaste zijbalkitems';
$string['custom_sidebar_desc'] = 'Voeg aangepaste navigatielinks toe aan de zijbalk van Smart Dashboard boven Instellingen.';
$string['custom_sidebar_count'] = 'Aantal aangepaste zijbalkitems';
$string['custom_sidebar_count_desc'] = 'Kies hoeveel aangepaste slots hieronder worden weergegeven (0 tot 20). Sla wijzigingen op om slots te tonen of te verbergen.';
$string['custom_sidebar_item_heading'] = 'Aangepast zijbalkitem {$a}';
$string['custom_sidebar_enabled'] = 'Item inschakelen';
$string['custom_sidebar_enabled_desc'] = 'Schakel uit om dit item tijdelijk te verbergen zonder de instellingen te verliezen.';
$string['custom_sidebar_name'] = 'Itemlabel';
$string['custom_sidebar_name_desc'] = 'Tekst in de zijbalknavigatie. Ondersteunt Moodle-meertalige filters; laat leeg om dit slot over te slaan.';
$string['custom_sidebar_url'] = 'Link-URL';
$string['custom_sidebar_url_desc'] = 'Volledige URL (https://...) of relatief Moodle-pad (/calendar/view.php). Optionele tijdelijke aanduidingen: {userid}, {username}, {role}, {targetuserid}.';
$string['custom_sidebar_icon'] = 'Icon-klasse (FontAwesome)';
$string['custom_sidebar_icon_desc'] = 'bijv. "fa-link", "fa-book", "fa-external-link"';
$string['custom_sidebar_newtab'] = 'Openen in nieuw tabblad';
$string['custom_sidebar_newtab_desc'] = 'Indien ingeschakeld, wordt deze link geopend in een nieuw browsertabblad.';
$string['custom_sidebar_roles'] = 'Zichtbare weergaven';
$string['custom_sidebar_roles_desc'] = 'Selecteer voor welke dashboardweergaven deze aangepaste link zichtbaar is.';
$string['custom_sidebar_role_admin'] = 'Beheerder / Manager';
$string['custom_sidebar_role_teacher'] = 'Docent';
$string['custom_sidebar_role_student'] = 'Student';


// Student Course Cards & Preferences.
$string['student_course_grade'] = 'Cursuscijfer';
$string['student_no_grade_yet'] = 'Nog geen cijfer';
$string['student_progress_activities'] = 'Activiteiten';
$string['student_progress_sections'] = 'Secties';
$string['student_see_more_dates'] = 'Meer tonen';
$string['student_show_less_dates'] = 'Minder tonen';
$string['student_no_upcoming_deadlines'] = 'Geen komende deadlines';
$string['student_preferences_heading'] = 'Voorkeuren';
$string['student_preferences_desc'] = 'Pas aan hoe je cursussen en komende deadlines op het dashboard worden weergegeven.';
$string['pref_course_due_limit'] = 'Komende deadlines per cursuskaart';
$string['pref_course_due_limit_desc'] = 'Kies hoeveel komende deadlines per cursuskaart worden getoond (1–50), of selecteer "Alles".';
$string['pref_course_due_count_label'] = 'Te tonen datums:';
$string['pref_course_due_all'] = 'Alle komende deadlines tonen';
$string['save_preferences'] = 'Voorkeuren opslaan';
$string['privacy:metadata:preference:course_due_limit'] = 'Het voorkeursaantal komende deadlines per cursuskaart.';

// Phase 3 Sub-phase 4: Synchronized language pack strings.
$string['access_expires_soon'] = 'Verloopt binnenkort';
$string['action_acknowledge'] = 'Bevestigen';
$string['action_approve'] = 'Goedkeuren';
$string['action_decline'] = 'Afwijzen';
$string['action_reply'] = 'Beantwoorden';
$string['active_label'] = 'Actief';
$string['ai_analysis_desc'] = 'Configureer directe AI-cijferanalyse, wachttijdlimieten en aangepaste promptinstructies.';
$string['ai_analysis_disabled'] = 'Directe AI-cijferanalyse is uitgeschakeld door de sitebeheerder.';
$string['ai_not_configured'] = 'Geen AI-provider geconfigureerd. Schakel Moodle Core AI in (Sitebeheer -> AI) of installeer SmartLearn AI Hub.';
$string['all_currencies'] = 'Alle valuta\'s';
$string['all_mentees_overview'] = 'Alle leerlingen (Overzicht)';
$string['analytics_overview'] = 'Analyseoverzicht';
$string['cachedef_catalog_courses'] = 'Revisie van cursuscatalogus en siteaankondigingen';
$string['cachedef_payment_analytics'] = 'Betalingsanalyse-aggregaties';
$string['cachedef_student_summary'] = 'Sessiesamenvatting en aankondigingen studentendashboard';
$string['cachedef_system_analytics'] = 'Systeemanalyse-aggregaties';
$string['cachedef_user_heatmap'] = '7-daagse activiteitenheatmap van gebruiker';
$string['catalog_all_categories'] = 'Alle categorieën';
$string['catalog_all_programs'] = 'Alle programma\'s';
$string['catalog_all_subcategories'] = 'Alle subcategorieën';
$string['catalog_all_teachers'] = 'Alle docenten';
$string['catalog_category_label'] = 'Categorie';
$string['catalog_clear_filters'] = 'Filters wissen';
$string['catalog_explore_courses'] = 'Cursussen verkennen';
$string['catalog_full_catalog'] = 'Volledige catalogus';
$string['catalog_heading'] = 'Cursuscatalogus';
$string['catalog_heading_desc'] = 'Configuratie voor de cursuscatalogus die op gebruikersdashboards wordt weergegeven.';
$string['catalog_level2'] = 'Niveau 2';
$string['catalog_level3'] = 'Niveau 3';
$string['catalog_next_page'] = 'Volgende';
$string['catalog_no_courses_available'] = 'Er zijn momenteel geen cursussen beschikbaar op de site.';
$string['catalog_no_results'] = 'Geen cursussen gevonden die aan uw criteria voldoen';
$string['catalog_page_of'] = 'Pagina {$a->page} van {$a->total}';
$string['catalog_pagination_aria'] = 'Paginering cursuscatalogus';
$string['catalog_prev_page'] = 'Vorige';
$string['catalog_program_label'] = 'Programma';
$string['catalog_search_label'] = 'Zoeken';
$string['catalog_search_placeholder'] = 'Zoek een cursus...';
$string['catalog_showing_range'] = '{$a->from}–{$a->to} van {$a->total} cursussen weergegeven';
$string['catalog_teacher_label'] = 'Docent';
$string['compact_page_header'] = 'Compacte paginakoptekst';
$string['compact_page_header_desc'] = 'Verberg de standaard paginakoptekst van Moodle op Smart Dashboard. Laat uitgeschakeld voor volledige compatibiliteit met Boost, Moove, RemUI en mb2nl.';
$string['course'] = 'Cursus';
$string['course_ends_countdown'] = 'Eindigt: {$a->date} (nog {$a->days} dagen)';
$string['course_ends_on'] = 'Eindigt: {$a}';
$string['course_ends_one_day'] = 'Eindigt: {$a} (nog 1 dag)';
$string['course_ends_today'] = 'Eindigt: {$a} (Vandaag)';
$string['course_enrolment_ended'] = 'Inschrijving beëindigd';
$string['course_expired_on'] = 'Verlopen op {$a}';
$string['course_expiring_alert_desc'] = 'U heeft cursusinschrijvingen die bijna verlopen. Rond uw opdrachten af voordat de toegang eindigt.';
$string['course_expiring_alert_title'] = 'Cursustoegang verloopt binnenkort';
$string['course_status_expired'] = 'Verlopen';
$string['courses_label'] = 'Cursussen:';
$string['currency_filter'] = 'Valuta';
$string['date_range'] = 'Datumbereik';
$string['days_label'] = 'dagen';
$string['delete_report_confirm'] = 'Weet u zeker dat u het rapport "{$a}" wilt verwijderen?';
$string['delete_report_title'] = 'Opgeslagen rapport verwijderen';
$string['details'] = 'Details';
$string['due_soon_48h'] = 'vervalt binnen 48 uur';
$string['exportcsv'] = 'Exporteren als CSV';
$string['failing_courses'] = 'Onvoldoende cursussen';
$string['filter_all'] = 'Alle verzoeken';
$string['filter_pending'] = 'Alleen in behandeling';
$string['grade_avg'] = 'Gem. cijfer:';
$string['grade_details'] = 'Cijferdetails';
$string['greeting_hi'] = 'Hallo, {$a}';
$string['headermetrics_heading'] = 'Samenvattingsmetrieken in koptekst';
$string['headermetrics_heading_desc'] = 'Configureer de zichtbaarheid van de bovenste metriekkaarten (Gemiddeld cijfer, Actieve cursussen en Reeks).';
$string['interactions_7_days'] = 'Interacties (7 dagen)';
$string['loading_absence_notices'] = 'Afwezigheidsmeldingen laden...';
$string['loading_parent_inquiries'] = 'Oudervragen laden...';
$string['mentee_grade_progression'] = 'Cijferontwikkeling leerling';
$string['mentee_grade_progression_desc'] = 'Gemiddelde cijferprestaties in de loop van de tijd.';
$string['mentee_performance_comparison'] = 'Prestatievergelijking leerlingen';
$string['mentees_enrolled'] = 'Ingeschreven leerlingen';
$string['multicurrency_notice'] = 'Meerdere valuta\'s gedetecteerd. Selecteer één valuta om omzetaandelen en grafieken nauwkeurig te vergelijken.';
$string['no_absences'] = 'Geen afwezigheidsverzoeken gevonden voor uw cursussen.';
$string['no_inquiries'] = 'Geen oudervragen gevonden.';
$string['open_parentportal'] = 'Volledig ouderportaal openen';
$string['parent'] = 'Ouder';
$string['parent_no_mentees'] = 'Er zijn momenteel geen actieve leerlingen aan uw account gekoppeld.';
$string['parent_requests'] = 'Ouderverzoeken';
$string['parent_requests_heading'] = 'Ouderverzoeken & afwezigheidsbeoordelingen';
$string['partner_role_values'] = 'Waarden partnerrol';
$string['partner_role_values_desc'] = 'Door komma\'s gescheiden profielveldwaarden die aan de weergave Partner / Center-Partner worden gekoppeld.';
$string['payments_heading'] = 'Betalings- en omzetanalyses';
$string['payments_heading_desc'] = 'Configureer betalingsregistratie en zichtbaarheid van het omzettabblad in het dashboard.';
$string['pdf_report_subtitle'] = 'AI-prestatieanalyse';
$string['percent_of_total'] = '% van totaal';
$string['privacy:metadata:ai_provider'] = 'Cursus- en cijferoverzichten van de student kunnen naar een geconfigureerde AI-provider worden verzonden bij het aanvragen van analyse.';
$string['privacy:metadata:ai_provider:grades'] = 'Samengevatte cursuscijfergegevens verzonden voor het genereren van AI-feedback.';
$string['privacy:metadata:ai_provider:userid'] = 'De gebruikers-ID van de student wiens cijfers worden geanalyseerd.';
$string['privacy:metadata:preference:last_ai_request'] = 'Tijdstempel van het laatste AI-cijferanalyseverzoek van de gebruiker voor snelheidsbeperking.';
$string['privacy:metadata:preference:last_streak_date'] = 'De meest recente kalenderdatum die is meegeteld voor de studiereeks van de gebruiker.';
$string['privacy:metadata:preference:streak_count'] = 'Het huidige aantal opeenvolgende actieve dagen van de gebruiker.';
$string['privacy:metadata:preference:theme_mode'] = 'De door de gebruiker geselecteerde weergavemodus voor Smart Dashboard (auto, light of dark).';
$string['program_courses'] = 'Programmacursussen';
$string['reason'] = 'Reden';
$string['reply_placeholder'] = 'Typ hier uw antwoord aan de ouder...';
$string['reply_success'] = 'Antwoord succesvol verzonden.';
$string['report_deleted_info'] = 'Rapport verwijderd.';
$string['report_programreport'] = 'Programmarapport';
$string['report_saved_success'] = 'Rapport succesvol opgeslagen!';
$string['report_studentgrades'] = 'Cijfermatrix studenten';
$string['request_success'] = 'Verzoekstatus succesvol bijgewerkt.';
$string['risk_high_threshold'] = 'Drempelwaarde hoog risico (%)';
$string['risk_high_threshold_desc'] = 'Minimale risicoscore (0–100) om een student als Hoog risico te classificeren. Standaard: 60.';
$string['risk_medium_threshold'] = 'Drempelwaarde gemiddeld risico (%)';
$string['risk_medium_threshold_desc'] = 'Minimale risicoscore (0–100) om een student als Gemiddeld risico (Volgen) te classificeren. Standaard: 30.';
$string['role_adapter_desc'] = 'Standaard vertrouwt Smart Dashboard volledig op standaard Moodle-rollen en -rechten. Configureer deze velden alleen als uw site een aangepast profielveld gebruikt.';
$string['role_adapter_heading'] = 'Optionele profielveld-roladapter';
$string['role_profile_field_shortname'] = 'Korte naam rolprofielveld';
$string['role_profile_field_shortname_desc'] = 'Optionele korte naam van het aangepaste gebruikersprofielveld (bijv. main_role). Laat leeg om uit te schakelen.';
$string['save_report_title'] = 'Magic-rapport opslaan';
$string['save_report_title_label'] = 'Rapporttitel';
$string['section_progress_desc'] = 'Overzicht van studievoortgang, risico-indicatoren en prestatiematrices in uw cursussen.';
$string['send_reply'] = 'Antwoord verzenden';
$string['showcourseexpiry'] = 'Einddatum van cursus en vervalmeldingen tonen';
$string['showcourseexpiry_desc'] = 'Toont de verval- of einddatum op cursuskaarten en een waarschuwingsbanner wanneer de toegang bijna verloopt.';
$string['showheadermetrics'] = 'Koptekst-metriekkaarten tonen';
$string['showheadermetrics_desc'] = 'Toont de samenvattingskaarten in de bovenste banner. Indien uitgeschakeld worden ze volledig verborgen.';
$string['showpayments'] = 'Betalingen tonen in dashboardnavigatie';
$string['showpayments_desc'] = 'Toont de sectie Betalingen in de zijbalk voor beheerders. Indien uitgeschakeld of zonder actieve betaalaccounts wordt het tabblad automatisch verborgen.';
$string['showsitecatalog'] = 'Cursuscatalogus tonen wanneer niet ingeschreven';
$string['showsitecatalog_desc'] = 'Indien ingeschakeld zien studenten zonder inschrijvingen de catalogus "Cursussen verkennen". Anders wordt een lege statusmelding getoond.';
$string['smartdashboard:manageparentrequests'] = 'Ouderverzoeken goedkeuren of beantwoorden';
$string['smartdashboard:managesettings'] = 'Smart Dashboard-instellingen beheren';
$string['smartdashboard:triggerwebhooks'] = 'Externe automatiseringswebhooks activeren';
$string['smartdashboard:usemagicreports'] = 'AI Magic-rapporten gebruiken';
$string['smartdashboard:viewallusers'] = 'Alle gebruikers bekijken in Smart Dashboard';
$string['smartdashboard:viewparentrequests'] = 'Ouderverzoeken en afwezigheidsmeldingen bekijken';
$string['status'] = 'Status';
$string['status_acknowledged'] = 'Bevestigd';
$string['status_alert'] = 'Statusmelding';
$string['status_approved'] = 'Goedgekeurd';
$string['status_pending'] = 'Wacht op antwoord';
$string['status_rejected'] = 'Afgewezen';
$string['status_replied'] = 'Beantwoord';
$string['status_submitted'] = 'In behandeling';
$string['streak_label'] = 'Reeks:';
$string['student'] = 'Student';
$string['student_expired_courses'] = 'Verlopen';
$string['student_expiring_soon_courses'] = 'Verloopt binnenkort';
$string['student_no_active_courses'] = 'Momenteel geen actieve cursussen ingeschreven.';
$string['student_no_courses_desc'] = 'Zodra u bent ingeschreven voor een cursus, verschijnt deze hier op uw dashboard.';
$string['student_no_expired_courses'] = 'Geen verlopen cursussen.';
$string['student_no_expiring_courses'] = 'Geen cursussen die binnenkort verlopen.';
$string['subject_mastery'] = 'Vakbeheersing';
$string['subject_mastery_desc'] = 'Sterke punten per categorie.';
$string['tab_absences'] = 'Afwezigheidsmeldingen';
$string['tab_inquiries'] = 'Oudervragen';
$string['teacher_notes_prompt'] = 'Optionele opmerking voor ouders (bijv. inhaalinstructies):';
$string['theme_mode_auto'] = 'Auto';
$string['theme_mode_dark'] = 'Donker';
$string['theme_mode_desc'] = 'Kies of Smart Dashboard automatisch uw Moodle-thema of systeeminstelling volgt, of in de lichte of donkere modus blijft.';
$string['theme_mode_label'] = 'Weergavemodus dashboard';
$string['theme_mode_light'] = 'Licht';
$string['theme_mode_switcher_aria'] = 'Kleurenschema-schakelaar dashboard';
$string['today_date'] = 'Vandaag: {$a}';
$string['total_revenue'] = 'Totale omzet';
$string['unknown'] = 'Onbekend';
$string['view_detailed_grades_report'] = 'Volledig cijferrapport bekijken';
$string['view_program_report'] = 'Programmarapport bekijken';

// Teacher Performance Analytics.
$string['section_teacher_performance'] = 'Docentprestaties';
$string['smartdashboard:viewteacherperformance'] = 'Docentprestatie-analyses bekijken';
$string['messageprovider:teacher_perf_reminder'] = 'Herinneringen voor beoordeling docentprestaties';
$string['messageprovider:teacher_perf_admin_digest'] = 'Overzichten van escalaties voor docentprestaties aan beheerders';
$string['task_calculate_teacher_performance'] = 'Snapshots voor docentprestatie-analyses berekenen';
$string['task_send_teacher_perf_alerts'] = 'SLA-herinneringen en escalatie-overzichten voor docentprestaties verzenden';
$string['tperf_heading'] = 'Docentprestatie-analyses';
$string['tperf_heading_desc'] = 'Configureer het bijhouden van docentactiviteiten, SLA\'s voor vertraagde beoordelingen, snapshotplanning (<a href="{$a}">Geplande taken</a>) en geautomatiseerde escalatiemeldingen in 2 fasen.';
$string['tperf_enabled'] = 'Docentprestatie-analyses inschakelen';
$string['tperf_enabled_desc'] = 'Toon de sectie Docentprestaties aan beheerders en managers met toegang binnen het betreffende bereik.';
$string['tperf_allow_teacher_self_view'] = 'Docenten toestaan hun eigen prestaties te bekijken';
$string['tperf_allow_teacher_self_view_desc'] = 'Toon een weergave "Mijn prestaties" aan docenten met alleen hun eigen cursussen en statistieken.';
$string['tperf_my_performance'] = 'Mijn prestaties';
$string['tperf_empty_snapshot_self_desc'] = 'Je beheerder heeft de eerste prestatie-snapshot nog niet gegenereerd.';
$string['tperf_data_mode'] = 'Gegevensberekeningsmodus';
$string['tperf_data_mode_desc'] = 'Opgeslagen snapshot leest vooraf berekende statistieken voor direct laden; Live SQL haalt actuele gegevens op met MUC-caching.';
$string['tperf_data_mode_snapshot'] = 'Opgeslagen snapshot (aanbevolen)';
$string['tperf_data_mode_live'] = 'Live gebatchte SQL + MUC-cache';
$string['tperf_schedule_frequency'] = 'Snapshot-planningsfrequentie';
$string['tperf_schedule_frequency_desc'] = 'Hoe vaak de achtergrondtaak de snapshots voor docentprestaties opnieuw berekent.';
$string['tperf_freq_hourly'] = 'Elk uur';
$string['tperf_freq_every6h'] = 'Elke 6 uur';
$string['tperf_freq_daily'] = 'Dagelijks';
$string['tperf_freq_weekly'] = 'Wekelijks';
$string['tperf_schedule_hour'] = 'Uitvoeruur voor snapshot';
$string['tperf_schedule_hour_desc'] = 'Voorkeursuur van de dag (servertijd) voor dagelijkse/wekelijkse snapshot-uitvoeringen.';
$string['tperf_max_log_lookback_days'] = 'Maximale log-terugkijkperiode (dagen)';
$string['tperf_max_log_lookback_days_desc'] = 'Bovengrens in dagen voor het scannen van standaardlogboeken bij query\'s over alle tijd.';
$string['tperf_teacher_roles'] = 'Te volgen docentrollen';
$string['tperf_teacher_roles_desc'] = 'Selecteer welke Moodle-rollen worden opgenomen in Docentprestatie-analyses.';
$string['tperf_delay_mode'] = 'Regel voor vertraagde beoordeling';
$string['tperf_delay_mode_desc'] = 'Kies hoe openstaande, niet-beoordeelde inzendingen als vertraagd worden geclassificeerd.';
$string['tperf_delay_mode_hybrid'] = 'Hybride SLA (beoordelingsdeadline indien ingesteld, anders SLA-uren)';
$string['tperf_delay_mode_fixed_sla'] = 'Vaste SLA-uren sinds inzending';
$string['tperf_delay_mode_duedate_only'] = 'Alleen Moodle-inleverdeadlines';
$string['tperf_sla_hours'] = 'SLA-drempel voor beoordeling (uren)';
$string['tperf_sla_hours_desc'] = 'Aantal uren na inlevering door de student voordat niet-beoordeeld werk als vertraagd wordt gemarkeerd (standaard: 72).';
$string['tperf_score_enabled'] = 'Gewogen prestatiescore inschakelen (0–100)';
$string['tperf_score_enabled_desc'] = 'Toon een adaptieve, rolbewuste prestatiescore (0–100) naast de statusbadge.';
$string['tperf_weight_grading'] = 'Scoregewicht: SLA en tijdigheid van beoordeling';
$string['tperf_weight_grading_desc'] = 'Relatief gewicht voor tijdigheid van beoordeling en SLA-naleving.';
$string['tperf_weight_forum'] = 'Scoregewicht: Forumbetrokkenheid';
$string['tperf_weight_forum_desc'] = 'Relatief gewicht voor forumdiscussies en reacties.';
$string['tperf_weight_content'] = 'Scoregewicht: Contentcreatie';
$string['tperf_weight_content_desc'] = 'Relatief gewicht voor het aanmaken van cursusactiviteiten en bronnen (uitgesloten voor niet-bewerkende docenten).';
$string['tperf_weight_presence'] = 'Scoregewicht: Aanwezigheid docent';
$string['tperf_weight_presence_desc'] = 'Relatief gewicht voor actieve dagen in cursussen.';
$string['tperf_weight_outcomes'] = 'Scoregewicht: Studentresultaten';
$string['tperf_weight_outcomes_desc'] = 'Relatief gewicht voor gemiddelde cijfers en voltooiingspercentages van studenten.';
$string['tperf_auto_remind_teachers'] = 'Geautomatiseerde fase 1: Docentherinneringen';
$string['tperf_auto_remind_teachers_desc'] = 'Stuur docenten automatisch een melding wanneer ze vertraagde beoordelingsitems hebben.';
$string['tperf_auto_admin_digest'] = 'Geautomatiseerde fase 2: Escalatie-overzicht voor beheerders';
$string['tperf_auto_admin_digest_desc'] = 'Stuur een gebundeld overzicht naar beheerders/managers als vertraagde beoordelingen na de respijtperiode onopgelost blijven.';
$string['tperf_escalation_grace_hours'] = 'Respijtperiode voor beheerdersescalatie (uren)';
$string['tperf_escalation_grace_hours_desc'] = 'Aantal uren wachten na het herinneren van een docent voordat onopgeloste vertragingen worden geëscaleerd naar beheerders (standaard: 24).';
$string['tperf_reminder_cooldown_hours'] = 'Afkoelperiode voor herinneringen (uren)';
$string['tperf_reminder_cooldown_hours_desc'] = 'Minimumaantal uren tussen herhaalde meldingen voor dezelfde cursusachterstand (standaard: 48).';
$string['tperf_title'] = 'Docentprestatie-analyses';
$string['tperf_recalculate_now'] = 'Nu opnieuw berekenen';
$string['tperf_export_csv'] = 'CSV exporteren';
$string['tperf_empty_snapshot_title'] = 'Er is nog geen prestatie-snapshot gegenereerd.';
$string['tperf_empty_snapshot_desc'] = 'Klik op Nu berekenen om de eerste docentprestatiestatistieken te berekenen.';
$string['tperf_calculate_now'] = 'Nu berekenen';
$string['tperf_date_range'] = 'Datumbereik';
$string['tperf_window_7d'] = 'Laatste 7 dagen';
$string['tperf_window_30d'] = 'Laatste 30 dagen';
$string['tperf_window_90d'] = 'Laatste 90 dagen';
$string['tperf_window_all'] = 'Alle tijd';
$string['tperf_window_custom'] = 'Aangepast bereik';
$string['tperf_date_from'] = 'Van';
$string['tperf_date_to'] = 'Tot';
$string['tperf_all_categories'] = 'Alle categorieën';
$string['tperf_all_courses'] = 'Alle cursussen';
$string['tperf_status'] = 'Status';
$string['tperf_status_all'] = 'Alle statussen';
$string['tperf_status_on_track'] = 'Op schema';
$string['tperf_status_needs_attention'] = 'Vereist aandacht';
$string['tperf_status_delayed'] = 'Vertraagd';
$string['tperf_search_teacher'] = 'Docent zoeken';
$string['tperf_search_placeholder'] = 'Naam of e-mailadres...';
$string['tperf_active_courses_only'] = 'Alleen actieve cursussen';
$string['tperf_kpi_teachers'] = 'Docenten';
$string['tperf_kpi_graded'] = 'Beoordeeld (Opdracht + Test)';
$string['tperf_kpi_pending'] = 'Openstaande achterstand';
$string['tperf_kpi_delayed'] = 'Vertraagd / Te laat';
$string['tperf_kpi_turnaround'] = 'Gem. doorlooptijd';
$string['tperf_chart_grading'] = 'Beoordeeld vs. Openstaand & Vertraagd (Top 10)';
$string['tperf_chart_mix'] = 'Activiteitenmix docent';
$string['tperf_chart_trend'] = 'Wekelijkse activiteitstrend';
$string['tperf_col_teacher'] = 'Docent';
$string['tperf_col_graded'] = 'Beoordeeld';
$string['tperf_col_turnaround'] = 'Doorlooptijd';
$string['tperf_col_backlog'] = 'Openstaand / Vertraagd';
$string['tperf_col_forums'] = 'Forums (D/R)';
$string['tperf_col_created'] = 'Aangemaakt';
$string['tperf_col_presence'] = 'Aanwezigheid';
$string['tperf_col_outcomes'] = 'Resultaten';
$string['tperf_col_status'] = 'Status / Score';
$string['tperf_col_actions'] = 'Acties';
$string['tperf_no_teachers'] = 'Geen docenten komen overeen met de geselecteerde filters.';
$string['tperf_last_updated'] = 'Laatst bijgewerkt';
$string['tperf_never_calculated'] = 'Nog niet berekend';
$string['tperf_recalculate_success'] = 'Snapshots voor docentprestaties opnieuw berekend.';
$string['tperf_recalculate_busy'] = 'Er wordt al een snapshot berekend. Probeer het over enkele ogenblikken opnieuw.';
$string['tperf_detail_title'] = 'Details docentprestaties';
$string['tperf_course_breakdown'] = 'Overzicht per cursus';
$string['tperf_pending_items_list'] = 'Openstaande en vertraagde beoordelingsitems';
$string['tperf_no_pending_items'] = 'Geen openstaande beoordelingsitems gevonden voor deze docent.';
$string['tperf_open_grading'] = 'Beoordelen';
$string['tperf_details'] = 'Details';
$string['tperf_remind'] = 'Herinneren';
$string['tperf_remind_title'] = 'Beoordelingsherinnering verzenden';
$string['tperf_remind_subject'] = 'Onderwerp';
$string['tperf_remind_message'] = 'Bericht';
$string['tperf_send_reminder'] = 'Herinnering verzenden';
$string['tperf_remind_default_subject'] = 'Beoordelingsherinnering: {$a} vertraagd(e) item(s)';
$string['tperf_remind_default_body'] = 'Hallo {$a->fullname},

Je hebt momenteel {$a->count} vertraagd(e) beoordelingsitem(s) wachtend op beoordeling in je cursussen. Controleer je beoordelingswachtrij zo snel mogelijk.

Bedankt.';
$string['tperf_remind_sent'] = 'Herinneringsmelding verzonden naar de docent.';
$string['tperf_auto_reminder_subject'] = 'Actie vereist: {$a} vertraagd(e) beoordelingsitem(s)';
$string['tperf_auto_reminder_body'] = 'Hallo {$a->fullname},

Je hebt momenteel {$a->count} vertraagd(e) beoordelingsitem(s) in de volgende cursussen:
{$a->courses}

Bekijk en beoordeel ze hier: {$a->url}';
$string['tperf_admin_digest_subject'] = 'Escalatie docentprestaties: {$a} onopgeloste vertraagde wachtrij(en)';
$string['tperf_admin_digest_body'] = 'De volgende {$a->count} cursuswachtrij(en) van docenten zijn nog steeds vertraagd na de geconfigureerde respijtperiode:
{$a->items}

Bekijk Docentprestatie-analyses: {$a->url}';

// Privacy metadata.
$string['privacy:metadata:tperf'] = 'Vooraf berekende prestatiestatistieken van docenten per cursus en tijdvenster.';
$string['privacy:metadata:tperf:userid'] = 'De ID van de docent.';
$string['privacy:metadata:tperf:courseid'] = 'De ID van de cursus.';
$string['privacy:metadata:tperf:windowkey'] = 'De tijdvenstersleutel (7d, 30d, 90d of all).';
$string['privacy:metadata:tperf:perf_score'] = 'Berekende prestatiescore (0-100).';
$string['privacy:metadata:tperf:health_status'] = 'Berekende status.';
$string['privacy:metadata:tperf:timecalculated'] = 'Tijdstempel waarop de snapshot is berekend.';
$string['privacy:metadata:tpalert'] = 'Houdt SLA-herinneringsmeldingen en escalaties voor vertraagde beoordelingen bij.';
$string['privacy:metadata:tpalert:teacherid'] = 'De ID van de docent.';
$string['privacy:metadata:tpalert:courseid'] = 'De ID van de cursus.';
$string['privacy:metadata:tpalert:delayed_count'] = 'Aantal gedetecteerde vertraagde items.';
$string['privacy:metadata:tpalert:teacher_notified_at'] = 'Tijdstempel waarop de docent voor het laatst op de hoogte is gesteld.';
$string['privacy:metadata:tpalert:admin_escalated_at'] = 'Tijdstempel waarop de vertraging naar beheerders is geëscaleerd.';

// Additional security and privacy metadata strings.
$string['error_magic_report_failed'] = 'Kan het rapport niet uitvoeren. Controleer je verzoek en probeer het opnieuw.';
$string['error_webhook_https_required'] = 'De webhook-URL moet HTTPS gebruiken wanneer een authenticatietoken is geconfigureerd.';
$string['privacy:metadata:n8n:fullname'] = 'De volledige naam van de student die is opgenomen in de webhook-melding.';
$string['privacy:metadata:n8n:email'] = 'Het e-mailadres van de student dat is opgenomen in de webhook-melding.';
$string['privacy:metadata:n8n:username'] = 'De gebruikersnaam van de student die is opgenomen in de webhook-export.';
$string['privacy:metadata:n8n:grades'] = 'Cursuscijfergegevens verzonden voor analyse of melding.';
$string['privacy:metadata:n8n:triggered_by'] = 'De volledige naam van de gebruiker die de handmatige webhook-verzending heeft gestart.';
$string['privacy:metadata:ai_provider:fullname'] = 'De volledige naam van de student die is opgenomen in de prompt voor cijferanalyse.';
