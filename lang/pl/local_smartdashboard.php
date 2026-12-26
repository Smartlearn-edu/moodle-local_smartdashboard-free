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
 * Polish language strings for Smart Dashboard.
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['pluginname'] = 'Inteligentny kokpit';
$string['smartdashboard:view'] = 'Wyświetlanie inteligentnego kokpitu';
$string['mycourses'] = 'Moje kursy';
$string['nocourses'] = 'Nie prowadzisz jeszcze żadnych kursów.';
$string['gotocourse'] = 'Przejdź do kursu';
$string['students'] = 'studenci';
$string['enrollments'] = 'Zapisy';
$string['activities'] = 'Aktywności';
$string['needsgrading'] = 'Prace do ocenienia';
$string['section_overview'] = 'Przegląd';
$string['section_grading'] = 'Ocenianie';
$string['section_progress'] = 'Postępy studentów';
$string['section_analytics'] = 'Analityka';
$string['section_settings'] = 'Ustawienia';

// Student Dashboard Settings.
$string['student_icons_heading'] = 'Ikony kokpitu studenta';
$string['student_icons_desc'] = 'Skonfiguruj ikony wyświetlane na banerze powitalnym kokpitu studenta.';
$string['icon_heading'] = 'Ikona {$a}';
$string['icon_name'] = 'Nazwa ikony';
$string['icon_class'] = 'Klasa ikony (FontAwesome)';
$string['icon_class_desc'] = 'np. "fa-book", "fa-graduation-cap"';
$string['icon_url'] = 'Adres URL linku';
$string['welcomebackstudent'] = 'Witaj ponownie, {$a}!';

// Dashboard Replacement Settings.
$string['redirect_heading'] = 'Zastąpienie kokpitu';
$string['redirect_desc'] = 'Skonfiguruj, czy Inteligentny kokpit ma zastępować domyślny kokpit Moodle dla określonych ról.';
$string['enabledirect'] = 'Włącz zastąpienie kokpitu';
$string['enabledirect_desc'] = 'Jeśli włączone, użytkownicy z wybranymi rolami odwiedzający domyślny kokpit zostaną przekierowani tutaj.';
$string['redirectroles'] = 'Role do przekierowania';
$string['redirectroles_desc'] = 'Wybierz role, które powinny zostać przekierowane do Inteligentnego kokpitu. Wpłynie to na użytkowników posiadających DOWOLNĄ z tych ról w DOWOLNYM kontekście.';
$string['redirectadmins'] = 'Przekieruj administratorów witryny';
$string['redirectadmins_desc'] = 'Czy administratorzy witryny również powinni być przekierowywani?';

// Appearance Settings.
$string['appearance_heading'] = 'Wygląd';
$string['appearance_desc'] = 'Dostosuj wygląd wizualny Inteligentnego kokpitu.';
$string['thememode'] = 'Tryb kolorów';
$string['thememode_desc'] = 'Wybierz tryb kolorów dla kokpitu. Użyj "Jasny", jeśli Twój motyw Moodle ma jasne tło, lub "Ciemny" dla witryn o ciemnym motywie.';
$string['thememode_dark'] = 'Tryb ciemny';
$string['thememode_light'] = 'Tryb jasny';
$string['todays_agenda'] = 'Harmonogram na dziś';
$string['payment_calc_mode'] = 'Tryb obliczania płatności';
$string['payment_calc_mode_desc'] = 'Wybierz, w jaki sposób analityka płatności oblicza przychody oraz liczbę studentów.';
$string['save_settings'] = 'Zapisz ustawienia';
$string['latest_announcements'] = 'Najnowsze ogłoszenia';
$string['dont_show_again'] = 'Nie pokazuj tego ponownie';
$string['close'] = 'Zamknij';
$string['magic_reports_title'] = 'Magiczne raporty (Analiza AI)';
$string['magic_reports_desc'] = 'Zadawaj pytania dotyczące Twoich danych w języku naturalnym, a sztuczna inteligencja wygeneruje dla Ciebie raport.';
$string['saved_reports'] = 'Zapisane raporty';
$string['loading'] = 'Ładowanie...';
$string['ask_a_question'] = 'Zadaj pytanie';
$string['generate'] = 'Generuj';
$string['result'] = 'Wynik';
$string['save_report'] = 'Zapisz raport';
$string['assignments_needing_grading'] = 'Zadania wymagające ocenienia';
$string['student_welcome_sub'] = 'Oto Twoje postępy i zasoby.';
$string['welcome_back'] = 'Witaj ponownie!';
$string['teacher_welcome_sub'] = 'Oto kursy, które prowadzisz. Śledź postępy studentów, oceny oraz wskaźniki zaangażowania.';
$string['parent_welcome_sub'] = 'Tutaj możesz monitorować postępy i aktywności swoich podopiecznych.';
$string['parent_mentees_title'] = 'Twoi podopieczni';
$string['parent_overall_performance'] = 'Ogólne wyniki';
$string['parent_upcoming_deadlines'] = 'Nadchodzące terminy';
$string['parent_recent_results'] = 'Ostatnie wyniki';
$string['parent_no_data'] = 'Brak dostępnych danych';
$string['parent_view_calendar'] = 'Zobacz kalendarz';
$string['parent_average_grade'] = 'Średnia ocena';
$string['saving'] = 'Zapisywanie...';
$string['filter_by_cat'] = 'Filtruj według kategorii';
$string['select_category'] = 'Wybierz kategorię...';
$string['show_courses'] = 'Pokaż kursy';
$string['total_enrollments'] = 'Łączna liczba zapisów';
$string['direct_sum'] = 'Suma bezpośrednia';
$string['unique_students'] = 'Unikalni studenci';
$string['subcategories'] = 'Podkategorie';
$string['courses'] = 'Kursy';
$string['select_category_to_view'] = 'Wybierz kategorię i kliknij "Pokaż kursy", aby wyświetlić dane.';
$string['select_category_to_filter'] = 'Wybierz określoną kategorię, aby filtrować wyniki.';
$string['no_courses_found'] = 'Nie znaleziono kursów pasujących do Twojego wyboru.';
$string['dashboard'] = 'Kokpit';
$string['overview'] = 'Przegląd';
$string['risk'] = 'Szczegóły ryzyka';
$string['detailed'] = 'Szczegółowy';
$string['grades_overview'] = 'Przegląd ocen';
$string['payments'] = 'Płatności';
$string['magic_reports'] = 'Magiczne raporty';
$string['payment_analytics'] = 'Analityka płatności';
$string['time_range'] = 'Zakres czasu';
$string['all_time'] = 'Cały okres';
$string['today'] = 'Dzisiaj';
$string['past_7_days'] = 'Ostatnie 7 dni';
$string['past_30_days'] = 'Ostatnie 30 dni';
$string['past_year'] = 'Ostatni rok';
$string['custom_range'] = 'Własny zakres';
$string['from'] = 'Od';
$string['to'] = 'Do';
$string['category'] = 'Kategoria';
$string['system_analytics'] = 'Analityka systemowa';
$string['student_grades_will_appear'] = 'Tutaj pojawią się oceny studenta.';
$string['no_pending_tasks'] = 'Nie masz żadnych oczekujących zadań ani adaptacyjnych planów nauki na dziś.';
$string['caught_up'] = 'Wszystko zrobione na bieżąco!';
$string['due_today'] = 'Termin na dziś';
$string['go_to_course'] = 'Przejdź do kursu';
$string['role_student'] = 'Student';
$string['role_teacher'] = 'Nauczyciel';
$string['role_parent'] = 'Rodzic';
$string['parent_terminology'] = 'Terminologia roli rodzica';
$string['parent_terminology_desc'] = 'Wybierz słowo używane do opisania roli Rodzica/Mentora w kokpicie.';
$string['term_parent'] = 'Rodzic';
$string['term_mentor'] = 'Mentor';
$string['term_partner'] = 'Partner';
$string['term_supervisor'] = 'Opiekun naukowy';
$string['term_guardian'] = 'Opiekun prawny';
$string['term_sponsor'] = 'Sponsor';

// Privacy API Strings — Reports table.
$string['privacy:metadata:reports'] = 'Zapisane niestandardowe raporty wygenerowane przez AI utworzone przez użytkownika.';
$string['privacy:metadata:reports:userid'] = 'Użytkownik, który utworzył raport.';
$string['privacy:metadata:reports:title'] = 'Nazwa zapisanego raportu.';
$string['privacy:metadata:reports:description'] = 'Opcjonalny opis lub oryginalne zapytanie do AI.';
$string['privacy:metadata:reports:sql_query'] = 'Zapytanie SQL wygenerowane dla raportu.';
$string['privacy:metadata:reports:timecreated'] = 'Czas utworzenia raportu.';
$string['privacy:metadata:reports:timemodified'] = 'Czas ostatniej modyfikacji raportu.';
$string['privacy:metadata:preference:dismissed_announcements'] = 'Przechowuje identyfikatory ogłoszeń w kokpicie, które użytkownik odrzucił.';

// Privacy API Strings — Risk table.
$string['privacy:metadata:risk'] = 'Migawki punktacji studentów zagrożonych obliczane codziennie przez mechanizm ryzyka.';
$string['privacy:metadata:risk:userid'] = 'Student, którego ryzyko zostało ocenione.';
$string['privacy:metadata:risk:courseid'] = 'Kontekst kursu dla oceny ryzyka.';
$string['privacy:metadata:risk:riskscore'] = 'Obliczony wskaźnik ryzyka (0-100).';
$string['privacy:metadata:risk:risklevel'] = 'Klasyfikacja ryzyka (niskie, średnie lub wysokie).';
$string['privacy:metadata:risk:timecreated'] = 'Czas obliczenia migawki ryzyka.';

// Privacy API Strings — n8n external data link.
$string['privacy:metadata:n8n'] = 'Dane studentów zagrożonych mogą być wysyłane do zewnętrznego webhooka przepływu pracy n8n skonfigurowanego przez administratora.';
$string['privacy:metadata:n8n:userid'] = 'Identyfikator użytkownika zagrożonego studenta.';
$string['privacy:metadata:n8n:courseid'] = 'Identyfikator kursu powiązanego z alertem o ryzyku.';
$string['privacy:metadata:n8n:riskscore'] = 'Wskaźnik ryzyka wysłany do zewnętrznego webhooka.';

// Privacy API Strings — AI Grades table.
$string['privacy:metadata:ai_grades'] = 'Historyczna analiza AI i informacje zwrotne dotyczące ocen studenta.';
$string['privacy:metadata:ai_grades:userid'] = 'Student, którego oceny zostały przeanalizowane.';
$string['privacy:metadata:ai_grades:report_html'] = 'Kod HTML wygenerowanych przez AI informacji zwrotnych i rekomendacji.';
$string['privacy:metadata:ai_grades:timecreated'] = 'Znacznik czasu wygenerowania analizy.';

// At-Risk Student Alert System.
$string['task_calculate_risk'] = 'Oblicz wskaźniki studentów zagrożonych';
$string['risk_heading'] = 'Alerty o studentach zagrożonych';
$string['risk_heading_desc'] = 'Skonfiguruj system wczesnego ostrzegania o studentach zagrożonych. Silnik ryzyka działa codziennie i ocenia każdego studenta na podstawie poniższych ważonych kryteriów. Nauczyciele są automatycznie powiadamiani, gdy student znajdzie się w grupie wysokiego ryzyka.';
$string['n8n_webhook_url'] = 'Adres URL webhooka n8n';
$string['n8n_webhook_url_desc'] = 'Adres URL do webhooka przepływu pracy n8n do wysyłania danych zagrożonych studentów.';
$string['n8n_webhook_token'] = 'Token webhooka n8n';
$string['n8n_webhook_token_desc'] = 'Opcjonalny token Bearer do uwierzytelniania w webhooku n8n.';
$string['risk_max_inactive_days'] = 'Maksymalna liczba dni nieaktywności';
$string['risk_max_inactive_days_desc'] = 'Liczba dni braku aktywności, zanim wskaźnik ryzyka logowania osiągnie 100%. Domyślnie: 14 dni.';
$string['risk_weight_login'] = 'Waga: Ostatnie logowanie';
$string['risk_weight_completion'] = 'Waga: Ukończenie kursu';
$string['risk_weight_grade'] = 'Waga: Ocena z kursu';
$string['risk_weight_overdue'] = 'Waga: Zaległe aktywności';
$string['risk_weight_adaptiveplan'] = 'Waga: Zgodność z planem adaptacyjnym';
$string['risk_weight_desc'] = 'Względna waga dla tego kryterium (wartości są normalizowane do 100%). Domyślnie: 20.';
$string['risk_weight_adaptiveplan_desc'] = 'Względna waga zgodności z planem adaptacyjnym. Automatycznie redystrybuowana, jeśli mod_adaptiveplan nie jest zainstalowany. Domyślnie: 20.';
$string['risk_alert_subject'] = 'Alert o ryzyku: {$a} wymaga uwagi';
$string['risk_alert_body'] = 'Student {$a->studentname} został oznaczony jako zagrożony w kursie "{$a->coursename}" ze wskaźnikiem ryzyka {$a->riskscore}%.

Sprawdź postępy tego studenta i rozważ zaoferowanie wsparcia.

Wyświetl kokpit, aby uzyskać więcej szczegółów.';
$string['risk_alert_body_html'] = '<p><strong>Student {$a->studentname}</strong> został oznaczony jako <span style="color:#dc3545;font-weight:bold;">zagrożony</span> w kursie "<strong>{$a->coursename}</strong>" ze wskaźnikiem ryzyka <strong>{$a->riskscore}%</strong>.</p><p>Sprawdź postępy tego studenta i rozważ zaoferowanie wsparcia.</p>';
$string['risk_alert_small'] = '{$a->studentname} jest w grupie ryzyka w {$a->coursename}';
$string['risk_level_low'] = 'W normie';
$string['risk_level_medium'] = 'Do obserwacji';
$string['risk_level_high'] = 'W grupie ryzyka';
$string['risk_score'] = 'Wskaźnik ryzyka';
$string['risk_no_data'] = 'Dane o ryzyku nie są jeszcze dostępne. System oblicza wskaźniki ryzyka codziennie.';
$string['messageprovider:risk_alert'] = 'Powiadomienia o studentach zagrożonych';

// Subplugin definition strings
$string['subplugintype_smartdashboardrule'] = 'Reguła ryzyka inteligentnego kokpitu';
$string['subplugintype_smartdashboardrule_plural'] = 'Reguły ryzyka inteligentnego kokpitu';

// Mobile App Support.
$string['mobile_no_data'] = 'Brak dostępnych danych. Przeciągnij w dół, aby odświeżyć.';
$string['at_risk_students'] = 'Zagrożeni studenci';
$string['risk_high'] = 'Wysokie ryzyko';
$string['risk_medium'] = 'Średnie ryzyko';
$string['risk_low'] = 'Niskie ryzyko';
$string['grading_pending'] = 'Oczekujące na ocenę';
$string['total_students'] = 'Łączna liczba studentów';
$string['total_courses'] = 'Łączna liczba kursów';
$string['due_date'] = 'Termin';

// Error messages (Issue 8: replacing hard-coded strings).
$string['error_access_denied'] = 'Brak dostępu';
$string['error_webhook_not_configured'] = 'Adres URL webhooka n8n nie jest skonfigurowany.';
$string['error_invalid_json'] = 'Nieprawidłowy ładunek JSON.';
$string['error_invalid_action'] = 'Nieprawidłowa akcja';
$string['error_n8n_error'] = 'Błąd n8n: {$a}';
$string['success_data_sent'] = 'Dane zostały pomyślnie wysłane do n8n!';
$string['student_count_display'] = 'Wyświetlanie liczby studentów';

// Strings for overview tooltips.
$string['direct_sum_tooltip'] = 'Suma studentów we wszystkich kursach (uwzględnia duplikaty)';
$string['unique_students_tooltip'] = 'Liczba unikalnych studentów (bez duplikatów)';

// Strings for magic reports.
$string['magic_prompt_placeholder'] = 'np. Pokaż 5 kursów o najniższym wskaźniku ukończenia...';
$string['magic_ai_description'] = 'Wykorzystanie AI do tłumaczenia języka naturalnego na zapytania SQL.';
$string['show_generated_sql'] = 'Pokaż wygenerowany SQL';

// Chart title strings for payment analytics.
$string['chart_revenue_distribution'] = 'Dystrybucja przychodów';
$string['chart_students_revenue_category'] = 'Studenci i przychody według kategorii';

// Student Overview strings.
$string['student_my_courses'] = 'Moje kursy';
$string['student_upcoming_deadlines'] = 'Nadchodzące terminy';
$string['student_my_grades'] = 'Moje oceny';
$string['student_overall_average'] = 'Ogólna średnia';
$string['student_complete'] = 'ukończono';
$string['student_no_deadlines'] = 'Brak nadchodzących terminów — wszystko zrobione na bieżąco!';
$string['student_no_grades'] = 'Brak dostępnych ocen.';
$string['student_no_courses'] = 'Nie jesteś zapisany na żaden kurs.';
$string['student_no_progress'] = 'Nieśledzone';
$string['student_due_soon'] = 'Za {$a} dni';
$string['student_view_course'] = 'Zobacz kurs';
$string['student_course_progress'] = 'Postęp w kursie';
$string['student_active_courses'] = 'Aktywne kursy';
$string['student_next_deadline'] = 'Najbliższy termin';
$string['student_recent_feedback'] = 'Ostatnia informacja zwrotna';
$string['student_no_feedback'] = 'Brak ostatnich informacji zwrotnych.';
$string['student_none'] = 'Brak';
$string['student_my_badges'] = 'Moje najnowsze odznaki';
$string['student_no_badges'] = 'Nie zdobyłeś jeszcze żadnych odznak. Tak trzymaj!';

// Strings ported from report_studentgrades.
$string['studentgrades:view'] = 'Wyświetlanie raportu ocen studenta z kursu';
$string['studentgrades:viewall'] = 'Wyświetlanie raportów ocen z kursu wszystkich użytkowników';
$string['selectuser'] = 'Wybierz użytkownika';
$string['exporthtml'] = 'Eksportuj jako HTML';
$string['includedescription'] = 'Dołącz opis';
$string['nousers'] = 'Nie znaleziono użytkowników';
$string['student_nocourses'] = 'Student nie jest zapisany na żaden kurs';
$string['user'] = 'Student';
$string['reportdate'] = 'Data raportu';
$string['coursename'] = 'Kurs';
$string['gradeitem'] = 'Pozycja oceny';
$string['grade'] = 'Ocena';
$string['range'] = 'Zakres';
$string['percentage'] = 'Procent';
$string['total'] = 'Razem';
$string['coursetotal'] = 'Razem dla kursu';
$string['overallsummary'] = 'Podsumowanie ogólne';
$string['totalcourses'] = 'Łączna liczba kursów';
$string['viewmygrades'] = 'Zobacz moje oceny';
$string['exportmygrades'] = 'Eksportuj moje oceny';
// Added for marketplace compliance
$string['nocontenttoexport'] = 'Brak zawartości do wyeksportowania.';
$string['filtergrades'] = 'Filtruj oceny';
$string['allcourses'] = 'Wszystkie kursy';
$string['categorysearch'] = 'Kategoria / Szukaj';
$string['typetofilter'] = 'Wpisz, aby przefiltrować...';
$string['analyzeandemail'] = 'Przeanalizuj i wyślij mi e-mail';
$string['dailylimitreached'] = 'Osiągnięto dzienny limit. Odczekaj {$a} min., zanim wygenerujesz nową analizę.';
$string['viewanalysisnow'] = 'Wyświetl analizę teraz';
$string['generatinganalysis'] = 'Generowanie analizy...';
$string['talkingtocoreai'] = 'Łączenie z Moodle AI...';
$string['aianalysisresult'] = 'Wynik analizy AI';
$string['downloadpdf'] = 'Pobierz PDF';
$string['communicationerror'] = 'Błąd komunikacji';
$string['analysishistory'] = 'Historia analiz';
$string['defaultprompt'] = 'Jesteś edukacyjnym asystentem AI. Przeanalizuj poniższe dane dotyczące wyników studenta. Dane obejmują opisy kursów, aktywności, maksymalne oceny, oceny studenta oraz opisy zadań. Przygotuj konstruktywną analizę mocnych stron studenta oraz obszarów wymagających poprawy w oparciu o te dane.';
$string['privacy:metadata:userid'] = 'Identyfikator użytkownika.';
$string['privacy:metadata:grades'] = 'Dane o ocenach użytkownika.';
$string['privacy:metadata:n8n_webhook_summary'] = 'Dane ocen są wysyłane do webhooka n8n w celu analizy AI.';
$string['permissiondenied'] = 'Odmowa dostępu. Jesteś zalogowany jako użytkownik o ID: {$a->currentuserid}, ale zażądano danych dla użytkownika o ID: {$a->userid}. Wymagane odpowiednie uprawnienia lub powiązane konto rodzica.';
$string['airesponsesuccessnocontent'] = 'Odpowiedź AI powiodła się, ale brak zawartości. Surowe dane: {$a}';
$string['aiprovidererror'] = 'Błąd dostawcy AI: {$a}';
$string['errorinitializingai'] = 'Błąd inicjalizacji akcji AI: {$a}';
$string['aimockresponse'] = 'Odpowiedź systemu AI: Witaj! Otrzymałem Twoją wiadomość. (Nie wykryto klas Moodle Core AI, wyświetlono odpowiedź demonstracyjną)';
$string['generalerror'] = 'Błąd: {$a}';
$string['invalidaction'] = 'Nieprawidłowa akcja';
$string['success'] = 'Sukces';
$string['unknownerror'] = 'Wystąpił nieznany błąd';
$string['aiconfigmissing'] = 'Brak konfiguracji AI (adres URL webhooka) w ustawieniach Raportu ocen studenta.';
$string['analysisrequestsent'] = 'Żądanie analizy zostało pomyślnie wysłane!';
$string['failedtosenddata'] = 'Nie udało się wysłać danych. Kod HTTP: {$a->code} Odpowiedź: {$a->response}';
// Color Settings
$string['colorsettings'] = 'Ustawienia kolorów';
$string['colorsettingsdesc'] = 'Dostosuj kolory używane w eksportowanych raportach ocen HTML. Ustawienia te pozwalają dopasować raporty do identyfikacji wizualnej instytucji i poprawić dostępność.';
// Header Colors
$string['headerprimarycolor'] = 'Główny kolor nagłówka';
$string['headerprimarycolordesc'] = 'Główny kolor gradientu tła nagłówka raportu';
$string['headersecondarycolor'] = 'Drugi kolor nagłówka';
$string['headersecondarycolordesc'] = 'Drugorzędny kolor gradientu tła nagłówka raportu';
$string['headertextcolor'] = 'Kolor tekstu nagłówka';
$string['headertextcolordesc'] = 'Kolor tekstu w nagłówku raportu';
// Grade Performance Colors
$string['gradeexcellentcolor'] = 'Kolor oceny celującej';
$string['gradeexcellentcolordesc'] = 'Kolor dla wskaźników doskonałych wyników ocen';
$string['gradegoodcolor'] = 'Kolor oceny dobrej';
$string['gradegoodcolordesc'] = 'Kolor dla wskaźników dobrych wyników ocen';
$string['gradeaveragecolor'] = 'Kolor oceny przeciętnej';
$string['gradeaveragecolordesc'] = 'Kolor dla wskaźników przeciętnych wyników ocen';
$string['gradepoorcolor'] = 'Kolor oceny niedostatecznej';
$string['gradepoorcolordesc'] = 'Kolor dla wskaźników słabych wyników ocen';
// Table Colors
$string['tablebordercolor'] = 'Kolor obramowania tabeli';
$string['tablebordercolordesc'] = 'Kolor obramowań tabeli i separatorów komórek';
$string['rowalternatecolor'] = 'Kolor naprzemiennych wierszy';
$string['rowalternatecolordesc'] = 'Kolor tła dla naprzemiennych wierszy tabeli';
$string['rowhovercolor'] = 'Kolor podświetlenia wiersza';
$string['rowhovercolordesc'] = 'Kolor tła po najechaniu kursorem na wiersze tabeli';
// Category Colors
$string['categoryprimarycolor'] = 'Główny kolor kategorii';
$string['categoryprimarycolordesc'] = 'Główny kolor gradientu tła wiersza kategorii';
$string['categorysecondarycolor'] = 'Drugi kolor kategorii';
$string['categorysecondarycolordesc'] = 'Drugorzędny kolor gradientu tła wiersza kategorii';
// Total Row Colors
$string['categorytotalprimarycolor'] = 'Główny kolor sumy kategorii';
$string['categorytotalprimarycolordesc'] = 'Główny kolor gradientu tła wiersza sumy kategorii';
$string['categorytotalsecondarycolor'] = 'Drugi kolor sumy kategorii';
$string['categorytotalsecondarycolordesc'] = 'Drugorzędny kolor gradientu tła wiersza sumy kategorii';
$string['coursetotalprimarycolor'] = 'Główny kolor sumy kursu';
$string['coursetotalprimarycolordesc'] = 'Główny kolor gradientu tła wiersza sumy kursu';
$string['coursetotalsecondarycolor'] = 'Drugi kolor sumy kursu';
$string['coursetotalsecondarycolordesc'] = 'Drugorzędny kolor gradientu tła wiersza sumy kursu';
// Grade Value Colors
$string['gradevaluecolor'] = 'Kolor tekstu wartości oceny';
$string['gradevaluecolordesc'] = 'Kolor tekstu dla wartości ocen';
$string['gradevaluebgcolor'] = 'Kolor tła wartości oceny';
$string['gradevaluebgcolordesc'] = 'Kolor tła dla komórek z wartościami ocen';
$string['percentagecolor'] = 'Kolor tekstu wartości procentowej';
$string['percentagecolordesc'] = 'Kolor tekstu dla wartości procentowych';
$string['percentagebgcolor'] = 'Kolor tła wartości procentowej';
$string['percentagebgcolordesc'] = 'Kolor tła dla komórek z wartościami procentowymi';
// AI Settings
$string['aisettings'] = 'Ustawienia analizy AI';
$string['aisettingsdesc'] = 'Skonfiguruj integrację z zewnętrznymi usługami AI za pośrednictwem n8n.';
$string['enableemailanalysis'] = 'Włącz analizę przez e-mail';
$string['enableemailanalysisdesc'] = 'Zezwól użytkownikom na zamawianie raportu z analizy wysyłanego na ich adres e-mail.';
$string['enableinstantanalysis'] = 'Włącz natychmiastową analizę';
$string['enableinstantanalysisdesc'] = 'Zezwól użytkownikom na natychmiastowe przeglądanie raportu analizy w oknie modalnym.';
$string['webhookurl'] = 'Adres URL webhooka n8n';
$string['webhookurldesc'] = 'Adres URL webhooka n8n, który będzie przetwarzać dane ocen studenta.';
$string['token'] = 'Token webhooka n8n';
$string['tokendesc'] = 'Bezpieczny token do uwierzytelniania w webhooku n8n (wysyłany w nagłówkach).';
$string['aiprompt'] = 'Zapytanie analizy AI';
$string['aipromptdesc'] = 'Zapytanie wysyłane do AI wraz z danymi studenta. Dostosuj je, aby zmienić ton lub cel analizy.';
$string['aicooldown'] = 'Czas oczekiwania między analizami (w minutach)';
$string['aicooldowndesc'] = 'Minimalny czas w minutach między żądaniami analizy w celu oszczędzania zasobów. Ustaw 0, aby wyłączyć.';
// Reset Information
$string['resetcolorsheading'] = 'Zresetuj kolory';
$string['resetcolorsdesc'] = 'Aby przywrócić domyślne wartości wszystkich kolorów, wyczyść każde pole koloru i zapisz ustawienia. Wtyczka automatycznie zastosuje domyślny schemat kolorów.';

// Student sidebar widget sections.
$string['grades_summary'] = 'Podsumowanie ocen';
$string['study_activity'] = 'Aktywność edukacyjna';
$string['past_7_days_actions'] = 'Ostatnie 7 dni (Działania edukacyjne)';
$string['actions_count'] = '{$a} działań';
$string['day_streak'] = 'Seria {$a} dni';
$string['consecutive_days_active'] = '{$a} kolejnych dni aktywności';

// Ustawienia niestandardowych elementów paska bocznego.
$string['custom_sidebar_heading'] = 'Niestandardowe elementy paska bocznego';
$string['custom_sidebar_desc'] = 'Dodaj niestandardowe linki nawigacyjne do paska bocznego Smart Dashboard powyżej Ustawień.';
$string['custom_sidebar_count'] = 'Liczba niestandardowych elementów';
$string['custom_sidebar_count_desc'] = 'Wybierz liczbę pól wyświetlanych poniżej (od 0 do 20). Zapisz zmiany, aby pokazać lub ukryć pola.';
$string['custom_sidebar_item_heading'] = 'Niestandardowy element {$a}';
$string['custom_sidebar_enabled'] = 'Włącz element';
$string['custom_sidebar_enabled_desc'] = 'Odznacz, aby tymczasowo ukryć ten element bez utraty jego konfiguracji.';
$string['custom_sidebar_name'] = 'Etykieta elementu';
$string['custom_sidebar_name_desc'] = 'Tekst wyświetlany w pasku bocznym. Obsługuje filtry wielojęzyczne Moodle; pozostaw puste, aby pominąć to pole.';
$string['custom_sidebar_url'] = 'Adres URL linku';
$string['custom_sidebar_url_desc'] = 'Pełny URL (https://...) lub względna ścieżka Moodle (/calendar/view.php). Opcjonalne zmienne: {userid}, {username}, {role}, {targetuserid}.';
$string['custom_sidebar_icon'] = 'Klasa ikony (FontAwesome)';
$string['custom_sidebar_icon_desc'] = 'np. "fa-link", "fa-book", "fa-external-link"';
$string['custom_sidebar_newtab'] = 'Otwórz w nowej karcie';
$string['custom_sidebar_newtab_desc'] = 'Jeśli włączone, link otworzy się w nowej karcie przeglądarki.';
$string['custom_sidebar_roles'] = 'Widoczne widoki';
$string['custom_sidebar_roles_desc'] = 'Wybierz widoki pulpitu, dla których ten link ma być widoczny.';
$string['custom_sidebar_role_admin'] = 'Administrator / Menedżer';
$string['custom_sidebar_role_teacher'] = 'Nauczyciel';
$string['custom_sidebar_role_student'] = 'Uczeń / Student';


// Student Course Cards & Preferences.
$string['student_course_grade'] = 'Ocena z kursu';
$string['student_no_grade_yet'] = 'Brak oceny';
$string['student_progress_activities'] = 'Aktywności';
$string['student_progress_sections'] = 'Sekcje';
$string['student_see_more_dates'] = 'Pokaż więcej';
$string['student_show_less_dates'] = 'Pokaż mniej';
$string['student_no_upcoming_deadlines'] = 'Brak nadchodzących terminów';
$string['student_preferences_heading'] = 'Preferencje';
$string['student_preferences_desc'] = 'Dostosuj sposób wyświetlania kursów i nadchodzących terminów w panelu.';
$string['pref_course_due_limit'] = 'Nadchodzące terminy na karcie kursu';
$string['pref_course_due_limit_desc'] = 'Wybierz liczbę nadchodzących terminów wyświetlanych na każdej karcie kursu (1–50) lub zaznacz „Wszystkie”.';
$string['pref_course_due_count_label'] = 'Liczba terminów:';
$string['pref_course_due_all'] = 'Pokaż wszystkie nadchodzące terminy';
$string['save_preferences'] = 'Zapisz preferencje';
$string['privacy:metadata:preference:course_due_limit'] = 'Preferowana przez użytkownika liczba nadchodzących terminów na karcie kursu.';

// Phase 3 Sub-phase 4: Synchronized language pack strings.
$string['access_expires_soon'] = 'Wkrótce wygasa';
$string['action_acknowledge'] = 'Potwierdź';
$string['action_approve'] = 'Zatwierdź';
$string['action_decline'] = 'Odrzuć';
$string['action_reply'] = 'Odpowiedz';
$string['active_label'] = 'Aktywne';
$string['ai_analysis_desc'] = 'Skonfiguruj natychmiastową analizę ocen AI, limity czasu oczekiwania oraz własne instrukcje.';
$string['ai_analysis_disabled'] = 'Natychmiastowa analiza ocen AI została wyłączona przez administratora serwisu.';
$string['ai_not_configured'] = 'Nie skonfigurowano dostawcy AI. Włącz Moodle Core AI (Administracja serwisu -> AI) lub zainstaluj SmartLearn AI Hub.';
$string['all_currencies'] = 'Wszystkie waluty';
$string['all_mentees_overview'] = 'Wszyscy podopieczni (Przegląd)';
$string['analytics_overview'] = 'Przegląd analityki';
$string['cachedef_catalog_courses'] = 'Wersja katalogu kursów i ogłoszeń serwisu';
$string['cachedef_payment_analytics'] = 'Agregacje analityki płatności';
$string['cachedef_student_summary'] = 'Podsumowanie sesji pulpitu ucznia i ogłoszenia';
$string['cachedef_system_analytics'] = 'Agregacje analityki systemowej';
$string['cachedef_user_heatmap'] = '7-dniowa mapa cieplna aktywności użytkownika';
$string['catalog_all_categories'] = 'Wszystkie kategorie';
$string['catalog_all_programs'] = 'Wszystkie programy';
$string['catalog_all_subcategories'] = 'Wszystkie podkategorie';
$string['catalog_all_teachers'] = 'Wszyscy nauczyciele';
$string['catalog_category_label'] = 'Kategoria';
$string['catalog_clear_filters'] = 'Wyczyść filtry';
$string['catalog_explore_courses'] = 'Przeglądaj kursy';
$string['catalog_full_catalog'] = 'Pełny katalog';
$string['catalog_heading'] = 'Katalog kursów';
$string['catalog_heading_desc'] = 'Konfiguracja katalogu kursów wyświetlanego na pulpitach użytkowników.';
$string['catalog_level2'] = 'Poziom 2';
$string['catalog_level3'] = 'Poziom 3';
$string['catalog_next_page'] = 'Następna';
$string['catalog_no_courses_available'] = 'W serwisie nie ma obecnie dostępnych kursów.';
$string['catalog_no_results'] = 'Nie znaleziono kursów spełniających kryteria';
$string['catalog_page_of'] = 'Strona {$a->page} z {$a->total}';
$string['catalog_pagination_aria'] = 'Stronicowanie katalogu kursów';
$string['catalog_prev_page'] = 'Poprzednia';
$string['catalog_program_label'] = 'Program';
$string['catalog_search_label'] = 'Szukaj';
$string['catalog_search_placeholder'] = 'Znajdź kurs...';
$string['catalog_showing_range'] = 'Wyświetlono {$a->from}–{$a->to} z {$a->total} kursów';
$string['catalog_teacher_label'] = 'Nauczyciel';
$string['compact_page_header'] = 'Kompaktowy nagłówek strony';
$string['compact_page_header_desc'] = 'Ukryj natywny nagłówek strony Moodle w Smart Dashboard. Pozostaw wyłączone dla pełnej zgodności z motywami Boost, Moove, RemUI i mb2nl.';
$string['course'] = 'Kurs';
$string['course_ends_countdown'] = 'Koniec: {$a->date} (pozostało {$a->days} dni)';
$string['course_ends_on'] = 'Koniec: {$a}';
$string['course_ends_one_day'] = 'Koniec: {$a} (pozostał 1 dzień)';
$string['course_ends_today'] = 'Koniec: {$a} (Dzisiaj)';
$string['course_enrolment_ended'] = 'Zapisy zakończone';
$string['course_expired_on'] = 'Wygasł dnia {$a}';
$string['course_expiring_alert_desc'] = 'Niektóre zapisy na kursy wkrótce wygasną. Ukończ zadania przed zakończeniem dostępu.';
$string['course_expiring_alert_title'] = 'Dostęp do kursu wkrótce wygaśnie';
$string['course_status_expired'] = 'Wygasły';
$string['courses_label'] = 'Kursy:';
$string['currency_filter'] = 'Waluta';
$string['date_range'] = 'Zakres dat';
$string['days_label'] = 'dni';
$string['delete_report_confirm'] = 'Czy na pewno chcesz usunąć raport "{$a}"?';
$string['delete_report_title'] = 'Usuń zapisany raport';
$string['details'] = 'Szczegóły';
$string['due_soon_48h'] = 'termin za 48 godz.';
$string['exportcsv'] = 'Eksportuj jako CSV';
$string['failing_courses'] = 'Niezdane kursy';
$string['filter_all'] = 'Wszystkie zgłoszenia';
$string['filter_pending'] = 'Tylko oczekujące';
$string['grade_avg'] = 'Śr. ocen:';
$string['grade_details'] = 'Szczegóły ocen';
$string['greeting_hi'] = 'Cześć, {$a}';
$string['headermetrics_heading'] = 'Metryki podsumowania w nagłówku';
$string['headermetrics_heading_desc'] = 'Skonfiguruj widoczność górnych kart metryk (Średnia ocen, Aktywne kursy i Seria).';
$string['interactions_7_days'] = 'Interakcje (7 dni)';
$string['loading_absence_notices'] = 'Ładowanie zgłoszeń nieobecności...';
$string['loading_parent_inquiries'] = 'Ładowanie zapytań rodziców...';
$string['mentee_grade_progression'] = 'Postęp ocen podopiecznego';
$string['mentee_grade_progression_desc'] = 'Średnie wyniki ocen w czasie.';
$string['mentee_performance_comparison'] = 'Porównanie wyników podopiecznych';
$string['mentees_enrolled'] = 'Zapisani podopieczni';
$string['multicurrency_notice'] = 'Wykryto wiele walut. Wybierz jedną walutę, aby dokładnie porównać udziały przychodów i wykresy.';
$string['no_absences'] = 'Nie znaleziono wniosków o nieobecność dla Twoich kursów.';
$string['no_inquiries'] = 'Nie znaleziono zapytań od rodziców.';
$string['open_parentportal'] = 'Otwórz pełny portal rodzica';
$string['parent'] = 'Rodzic';
$string['parent_no_mentees'] = 'Do Twojego konta nie są obecnie przypisani żadni aktywni podopieczni.';
$string['parent_requests'] = 'Zgłoszenia rodziców';
$string['parent_requests_heading'] = 'Zgłoszenia rodziców i przeglądy nieobecności';
$string['partner_role_values'] = 'Wartości roli partnera';
$string['partner_role_values_desc'] = 'Rozdzielone przecinkami wartości pola profilu mapowane na widok Partner / Center-Partner.';
$string['payments_heading'] = 'Analityka płatności i przychodów';
$string['payments_heading_desc'] = 'Skonfiguruj śledzenie płatności oraz widoczność zakładki przychodów w pulpicie.';
$string['pdf_report_subtitle'] = 'Analiza wyników AI';
$string['percent_of_total'] = '% całości';
$string['privacy:metadata:ai_provider'] = 'Podsumowania kursów i ocen ucznia mogą zostać wysłane do skonfigurowanego dostawcy AI podczas żądania analizy ocen.';
$string['privacy:metadata:ai_provider:grades'] = 'Zbiorcze dane ocen z kursu przesyłane w celu wygenerowania opinii AI.';
$string['privacy:metadata:ai_provider:userid'] = 'Identyfikator użytkownika ucznia, którego oceny są analizowane.';
$string['privacy:metadata:preference:last_ai_request'] = 'Znacznik czasu ostatniego żądania analizy ocen AI w celu ograniczania częstotliwości.';
$string['privacy:metadata:preference:last_streak_date'] = 'Najnowsza data kalendarzowa zaliczona do serii nauki użytkownika.';
$string['privacy:metadata:preference:streak_count'] = 'Aktualna liczba kolejnych aktywnych dni użytkownika.';
$string['privacy:metadata:preference:theme_mode'] = 'Wybrany przez użytkownika tryb wyglądu Smart Dashboard (auto, light lub dark).';
$string['program_courses'] = 'Kursy programu';
$string['reason'] = 'Powód';
$string['reply_placeholder'] = 'Wpisz tutaj odpowiedź dla rodzica...';
$string['reply_success'] = 'Odpowiedź została pomyślnie wysłana.';
$string['report_deleted_info'] = 'Raport usunięty.';
$string['report_programreport'] = 'Raport programu';
$string['report_saved_success'] = 'Raport został pomyślnie zapisany!';
$string['report_studentgrades'] = 'Macierz ocen uczniów';
$string['request_success'] = 'Status zgłoszenia został pomyślnie zaktualizowany.';
$string['risk_high_threshold'] = 'Próg wysokiego ryzyka (%)';
$string['risk_high_threshold_desc'] = 'Minimalny wynik ryzyka (0–100) dla klasyfikacji Wysokie ryzyko (Zagrożony). Domyślnie: 60.';
$string['risk_medium_threshold'] = 'Próg średniego ryzyka (%)';
$string['risk_medium_threshold_desc'] = 'Minimalny wynik ryzyka (0–100) dla klasyfikacji Średnie ryzyko (Monitoruj). Domyślnie: 30.';
$string['role_adapter_desc'] = 'Domyślnie Smart Dashboard polega wyłącznie na standardowych rolach i uprawnieniach Moodle. Skonfiguruj te pola tylko wtedy, gdy witryna przechowuje rolę w niestandardowym polu profilu.';
$string['role_adapter_heading'] = 'Opcjonalny adapter pola profilu roli';
$string['role_profile_field_shortname'] = 'Krótka nazwa pola profilu roli';
$string['role_profile_field_shortname_desc'] = 'Opcjonalna krótka nazwa niestandardowego pola profilu (np. main_role). Pozostaw puste, aby wyłączyć.';
$string['save_report_title'] = 'Zapisz raport Magic';
$string['save_report_title_label'] = 'Tytuł raportu';
$string['section_progress_desc'] = 'Przegląd postępów w nauce, wskaźników ryzyka i macierzy wyników na Twoich kursach.';
$string['send_reply'] = 'Wyślij odpowiedź';
$string['showcourseexpiry'] = 'Pokaż datę zakończenia kursu i alerty wygaśnięcia';
$string['showcourseexpiry_desc'] = 'Wyświetla datę wygaśnięcia lub zakończenia zapisów na kartach kursów oraz baner ostrzegawczy przed wygaśnięciem.';
$string['showheadermetrics'] = 'Pokaż karty metryk w nagłówku';
$string['showheadermetrics_desc'] = 'Wyświetla karty podsumowania w górnym banerze. Po wyłączeniu karty są całkowicie ukryte.';
$string['showpayments'] = 'Pokaż płatności w nawigacji pulpitu';
$string['showpayments_desc'] = 'Wyświetla sekcję Płatności w pasku bocznym dla administratorów. Gdy jest wyłączona lub brak aktywnych kont płatniczych, karta jest automatycznie ukrywana.';
$string['showsitecatalog'] = 'Pokaż katalog kursów, gdy użytkownik nie jest zapisany';
$string['showsitecatalog_desc'] = 'Po włączeniu uczniowie niezapisani na żadne kursy zobaczą katalog "Przeglądaj kursy". W przeciwnym razie wyświetlony zostanie pusty komunikat.';
$string['smartdashboard:manageparentrequests'] = 'Zatwierdzaj lub odpowiadaj na zgłoszenia rodziców';
$string['smartdashboard:managesettings'] = 'Zarządzaj ustawieniami Smart Dashboard';
$string['smartdashboard:triggerwebhooks'] = 'Wyzwalaj zewnętrzne webhooki automatyzacji';
$string['smartdashboard:usemagicreports'] = 'Korzystaj z raportów AI Magic';
$string['smartdashboard:viewallusers'] = 'Wyświetl wszystkich użytkowników w Smart Dashboard';
$string['smartdashboard:viewparentrequests'] = 'Wyświetl zgłoszenia rodziców i powiadomienia o nieobecności';
$string['status'] = 'Status';
$string['status_acknowledged'] = 'Potwierdzono';
$string['status_alert'] = 'Alert statusu';
$string['status_approved'] = 'Zatwierdzono';
$string['status_pending'] = 'Oczekuje na odpowiedź';
$string['status_rejected'] = 'Odrzucono';
$string['status_replied'] = 'Odpowiedziano';
$string['status_submitted'] = 'W trakcie weryfikacji';
$string['streak_label'] = 'Seria:';
$string['student'] = 'Uczeń';
$string['student_expired_courses'] = 'Wygasłe';
$string['student_expiring_soon_courses'] = 'Wkrótce wygasa';
$string['student_no_active_courses'] = 'Brak obecnie aktywnych zapisanych kursów.';
$string['student_no_courses_desc'] = 'Gdy zapiszesz się na kurs, pojawi się on tutaj na Twoim pulpicie.';
$string['student_no_expired_courses'] = 'Brak wygasłych kursów.';
$string['student_no_expiring_courses'] = 'Brak kursów wygasających wkrótce.';
$string['subject_mastery'] = 'Opanowanie przedmiotów';
$string['subject_mastery_desc'] = 'Mocne strony w poszczególnych kategoriach.';
$string['tab_absences'] = 'Zgłoszenia nieobecności';
$string['tab_inquiries'] = 'Zapytania rodziców';
$string['teacher_notes_prompt'] = 'Opcjonalna notatka dla rodzica (np. instrukcje nadrobienia zaległości):';
$string['theme_mode_auto'] = 'Auto';
$string['theme_mode_dark'] = 'Ciemny';
$string['theme_mode_desc'] = 'Wybierz, czy Smart Dashboard ma automatycznie podążać za motywem Moodle lub systemu, czy pozostać w trybie jasnym lub ciemnym.';
$string['theme_mode_label'] = 'Tryb wyglądu pulpitu';
$string['theme_mode_light'] = 'Jasny';
$string['theme_mode_switcher_aria'] = 'Przełącznik motywu kolorystycznego pulpitu';
$string['today_date'] = 'Dzisiaj: {$a}';
$string['total_revenue'] = 'Łączny przychód';
$string['unknown'] = 'Nieznany';
$string['view_detailed_grades_report'] = 'Zobacz pełny raport ocen';
$string['view_program_report'] = 'Zobacz raport programu';

// Teacher Performance Analytics.
$string['section_teacher_performance'] = 'Wyniki nauczycieli';
$string['smartdashboard:viewteacherperformance'] = 'Wyświetlanie analityki wyników nauczycieli';
$string['messageprovider:teacher_perf_reminder'] = 'Przypomnienia o ocenianiu w ramach wyników nauczycieli';
$string['messageprovider:teacher_perf_admin_digest'] = 'Zestawienia eskalacji wyników nauczycieli dla administratorów';
$string['task_calculate_teacher_performance'] = 'Obliczanie migawek analityki wyników nauczycieli';
$string['task_send_teacher_perf_alerts'] = 'Wysyłanie przypomnień SLA i zestawień eskalacji wyników nauczycieli';
$string['tperf_heading'] = 'Analityka wyników nauczycieli';
$string['tperf_heading_desc'] = 'Skonfiguruj śledzenie aktywności nauczycieli, SLA dla opóźnionego oceniania, harmonogram migawek (<a href="{$a}">Zaplanowane zadania</a>) oraz automatyczne dwuetapowe alerty eskalacji.';
$string['tperf_enabled'] = 'Włącz analitykę wyników nauczycieli';
$string['tperf_enabled_desc'] = 'Pokaż sekcję Wyniki nauczycieli administratorom oraz uprawnionym menedżerom.';
$string['tperf_allow_teacher_self_view'] = 'Zezwól nauczycielom na podgląd własnych wyników';
$string['tperf_allow_teacher_self_view_desc'] = 'Pokaż nauczycielom widok „Moje wyniki” zawierający wyłącznie ich własne kursy i wskaźniki.';
$string['tperf_my_performance'] = 'Moje wyniki';
$string['tperf_empty_snapshot_self_desc'] = 'Administrator nie wygenerował jeszcze początkowej migawki wyników.';
$string['tperf_data_mode'] = 'Tryb obliczania danych';
$string['tperf_data_mode_desc'] = 'Zapisana migawka odczytuje wstępnie obliczone wskaźniki dla natychmiastowego ładowania; Live SQL pobiera bieżące dane z pamięcią podręczną MUC.';
$string['tperf_data_mode_snapshot'] = 'Zapisana migawka (zalecane)';
$string['tperf_data_mode_live'] = 'Live SQL (wsadowe) + pamięć podręczna MUC';
$string['tperf_schedule_frequency'] = 'Częstotliwość harmonogramu migawek';
$string['tperf_schedule_frequency_desc'] = 'Jak często zadanie w tle ponownie oblicza migawki wyników nauczycieli.';
$string['tperf_freq_hourly'] = 'Co godzinę';
$string['tperf_freq_every6h'] = 'Co 6 godzin';
$string['tperf_freq_daily'] = 'Codziennie';
$string['tperf_freq_weekly'] = 'Co tydzień';
$string['tperf_schedule_hour'] = 'Godzina uruchomienia migawki';
$string['tperf_schedule_hour_desc'] = 'Preferowana godzina (czas serwera) dla dziennego/tygodniowego generowania migawek.';
$string['tperf_max_log_lookback_days'] = 'Maksymalny zakres przeglądania logów (dni)';
$string['tperf_max_log_lookback_days_desc'] = 'Górny limit w dniach dla skanowania standardowych logów w zapytaniach dla całego okresu.';
$string['tperf_teacher_roles'] = 'Śledzone role nauczycieli';
$string['tperf_teacher_roles_desc'] = 'Wybierz role Moodle uwzględniane w analityce wyników nauczycieli.';
$string['tperf_delay_mode'] = 'Zasada opóźnionego oceniania';
$string['tperf_delay_mode_desc'] = 'Wybierz, w jaki sposób oczekujące nieocenione zadania są klasyfikowane jako opóźnione.';
$string['tperf_delay_mode_hybrid'] = 'Hybrydowe SLA (termin oceniania, jeśli ustawiony, w przeciwnym razie godziny SLA)';
$string['tperf_delay_mode_fixed_sla'] = 'Stała liczba godzin SLA od przesłania';
$string['tperf_delay_mode_duedate_only'] = 'Wyłącznie terminy Moodle';
$string['tperf_sla_hours'] = 'Próg SLA oceniania (godziny)';
$string['tperf_sla_hours_desc'] = 'Liczba godzin od przesłania pracy przez studenta, po których nieoceniona praca jest oznaczana jako opóźniona (domyślnie: 72).';
$string['tperf_score_enabled'] = 'Włącz ważony wynik efektywności (0–100)';
$string['tperf_score_enabled_desc'] = 'Wyświetlaj adaptacyjny wynik efektywności (0–100) uwzględniający uprawnienia obok etykiety statusu.';
$string['tperf_weight_grading'] = 'Waga wyniku: SLA i terminowość oceniania';
$string['tperf_weight_grading_desc'] = 'Względna waga dla terminowości oceniania i zgodności z SLA.';
$string['tperf_weight_forum'] = 'Waga wyniku: Zaangażowanie na forum';
$string['tperf_weight_forum_desc'] = 'Względna waga dla dyskusji i odpowiedzi na forum.';
$string['tperf_weight_content'] = 'Waga wyniku: Tworzenie treści';
$string['tperf_weight_content_desc'] = 'Względna waga dla tworzenia aktywności i zasobów kursu (wyłączona dla nauczycieli bez prawa edycji).';
$string['tperf_weight_presence'] = 'Waga wyniku: Obecność nauczyciela';
$string['tperf_weight_presence_desc'] = 'Względna waga dla dni aktywności w kursach.';
$string['tperf_weight_outcomes'] = 'Waga wyniku: Wyniki studentów';
$string['tperf_weight_outcomes_desc'] = 'Względna waga dla średnich ocen i wskaźników ukończenia studentów.';
$string['tperf_auto_remind_teachers'] = 'Automatyczny etap 1: Przypomnienia dla nauczycieli';
$string['tperf_auto_remind_teachers_desc'] = 'Automatycznie powiadamiaj nauczycieli, gdy mają opóźnione elementy do oceny.';
$string['tperf_auto_admin_digest'] = 'Automatyczny etap 2: Zestawienie eskalacji dla administratorów';
$string['tperf_auto_admin_digest_desc'] = 'Wysyłaj zbiorcze zestawienie do administratorów/menedżerów, jeśli opóźnione ocenianie pozostaje nierozwiązane po okresie karencji.';
$string['tperf_escalation_grace_hours'] = 'Okres karencji eskalacji do administratora (godziny)';
$string['tperf_escalation_grace_hours_desc'] = 'Liczba godzin oczekiwania po przypomnieniu nauczycielowi przed eskalacją nierozwiązanych opóźnień do administratorów (domyślnie: 24).';
$string['tperf_reminder_cooldown_hours'] = 'Okres wyciszenia przypomnień (godziny)';
$string['tperf_reminder_cooldown_hours_desc'] = 'Minimalna liczba godzin między kolejnymi powiadomieniami dla tych samych zaległości w kursie (domyślnie: 48).';
$string['tperf_title'] = 'Analityka wyników nauczycieli';
$string['tperf_recalculate_now'] = 'Przelicz teraz';
$string['tperf_export_csv'] = 'Eksportuj CSV';
$string['tperf_empty_snapshot_title'] = 'Nie wygenerowano jeszcze żadnej migawki wyników.';
$string['tperf_empty_snapshot_desc'] = 'Kliknij Oblicz teraz, aby wygenerować początkowe wskaźniki wyników nauczycieli.';
$string['tperf_calculate_now'] = 'Oblicz teraz';
$string['tperf_date_range'] = 'Zakres dat';
$string['tperf_window_7d'] = 'Ostatnie 7 dni';
$string['tperf_window_30d'] = 'Ostatnie 30 dni';
$string['tperf_window_90d'] = 'Ostatnie 90 dni';
$string['tperf_window_all'] = 'Cały okres';
$string['tperf_window_custom'] = 'Zakres niestandardowy';
$string['tperf_date_from'] = 'Od';
$string['tperf_date_to'] = 'Do';
$string['tperf_all_categories'] = 'Wszystkie kategorie';
$string['tperf_all_courses'] = 'Wszystkie kursy';
$string['tperf_status'] = 'Status';
$string['tperf_status_all'] = 'Wszystkie statusy';
$string['tperf_status_on_track'] = 'Zgodnie z planem';
$string['tperf_status_needs_attention'] = 'Wymaga uwagi';
$string['tperf_status_delayed'] = 'Opóźnione';
$string['tperf_search_teacher'] = 'Szukaj nauczyciela';
$string['tperf_search_placeholder'] = 'Imię, nazwisko lub e-mail...';
$string['tperf_active_courses_only'] = 'Tylko aktywne kursy';
$string['tperf_kpi_teachers'] = 'Nauczyciele';
$string['tperf_kpi_graded'] = 'Ocenione (Zadania + Testy)';
$string['tperf_kpi_pending'] = 'Oczekujące zaległości';
$string['tperf_kpi_delayed'] = 'Opóźnione / Po terminie';
$string['tperf_kpi_turnaround'] = 'Śr. czas oceny';
$string['tperf_chart_grading'] = 'Ocenione vs. Oczekujące i opóźnione (Top 10)';
$string['tperf_chart_mix'] = 'Struktura aktywności nauczycieli';
$string['tperf_chart_trend'] = 'Tygodniowy trend aktywności';
$string['tperf_col_teacher'] = 'Nauczyciel';
$string['tperf_col_graded'] = 'Ocenione';
$string['tperf_col_turnaround'] = 'Czas oceny';
$string['tperf_col_backlog'] = 'Oczekujące / Opóźnione';
$string['tperf_col_forums'] = 'Fora (D/O)';
$string['tperf_col_created'] = 'Utworzone';
$string['tperf_col_presence'] = 'Obecność';
$string['tperf_col_outcomes'] = 'Wyniki';
$string['tperf_col_status'] = 'Status / Wynik';
$string['tperf_col_actions'] = 'Akcje';
$string['tperf_no_teachers'] = 'Żaden nauczyciel nie spełnia wybranych filtrów.';
$string['tperf_last_updated'] = 'Ostatnia aktualizacja';
$string['tperf_never_calculated'] = 'Jeszcze nie obliczono';
$string['tperf_recalculate_success'] = 'Migawki wyników nauczycieli zostały przeliczone.';
$string['tperf_recalculate_busy'] = 'Obliczanie migawki jest już w toku. Spróbuj ponownie za chwilę.';
$string['tperf_detail_title'] = 'Szczegóły wyników nauczyciela';
$string['tperf_course_breakdown'] = 'Zestawienie według kursów';
$string['tperf_pending_items_list'] = 'Oczekujące i opóźnione elementy do oceny';
$string['tperf_no_pending_items'] = 'Brak oczekujących elementów do oceny dla tego nauczyciela.';
$string['tperf_open_grading'] = 'Oceń';
$string['tperf_details'] = 'Szczegóły';
$string['tperf_remind'] = 'Przypomnij';
$string['tperf_remind_title'] = 'Wyślij przypomnienie o ocenianiu';
$string['tperf_remind_subject'] = 'Temat';
$string['tperf_remind_message'] = 'Wiadomość';
$string['tperf_send_reminder'] = 'Wyślij przypomnienie';
$string['tperf_remind_default_subject'] = 'Przypomnienie o ocenianiu: opóźnione elementy ({$a})';
$string['tperf_remind_default_body'] = 'Cześć {$a->fullname},

Masz obecnie {$a->count} opóźnionych elementów oczekujących na ocenę w swoich kursach. Prosimy o sprawdzenie kolejki oceniania w najbliższym możliwym terminie.

Dziękujemy.';
$string['tperf_remind_sent'] = 'Powiadomienie z przypomnieniem zostało wysłane do nauczyciela.';
$string['tperf_auto_reminder_subject'] = 'Wymagane działanie: opóźnione elementy do oceny ({$a})';
$string['tperf_auto_reminder_body'] = 'Cześć {$a->fullname},

Masz obecnie {$a->count} opóźnionych elementów do oceny w następujących kursach:
{$a->courses}

Przejrzyj je i oceń tutaj: {$a->url}';
$string['tperf_admin_digest_subject'] = 'Eskalacja wyników nauczycieli: nierozwiązane opóźnione kolejki ({$a})';
$string['tperf_admin_digest_body'] = 'Następujące kolejki kursów nauczycieli ({$a->count}) pozostają opóźnione po upływie skonfigurowanego okresu karencji:
{$a->items}

Wyświetl analitykę wyników nauczycieli: {$a->url}';

// Privacy metadata.
$string['privacy:metadata:tperf'] = 'Wstępnie obliczone wskaźniki wyników nauczycieli dla każdego kursu i przedziału czasu.';
$string['privacy:metadata:tperf:userid'] = 'Identyfikator nauczyciela.';
$string['privacy:metadata:tperf:courseid'] = 'Identyfikator kursu.';
$string['privacy:metadata:tperf:windowkey'] = 'Klucz przedziału czasu (7d, 30d, 90d lub all).';
$string['privacy:metadata:tperf:perf_score'] = 'Obliczony wynik efektywności (0-100).';
$string['privacy:metadata:tperf:health_status'] = 'Obliczony status.';
$string['privacy:metadata:tperf:timecalculated'] = 'Znacznik czasu obliczenia migawki.';
$string['privacy:metadata:tpalert'] = 'Śledzi powiadomienia z przypomnieniami SLA i eskalacje dotyczące opóźnionego oceniania.';
$string['privacy:metadata:tpalert:teacherid'] = 'Identyfikator nauczyciela.';
$string['privacy:metadata:tpalert:courseid'] = 'Identyfikator kursu.';
$string['privacy:metadata:tpalert:delayed_count'] = 'Liczba wykrytych opóźnionych elementów.';
$string['privacy:metadata:tpalert:teacher_notified_at'] = 'Znacznik czasu ostatniego powiadomienia nauczyciela.';
$string['privacy:metadata:tpalert:admin_escalated_at'] = 'Znacznik czasu eskalacji opóźnienia do administratorów.';

// Additional security and privacy metadata strings.
$string['error_magic_report_failed'] = 'Nie udało się uruchomić raportu. Sprawdź swoje żądanie i spróbuj ponownie.';
$string['error_webhook_https_required'] = 'Adres URL webhooka musi używać protokołu HTTPS, gdy skonfigurowany jest token uwierzytelniający.';
$string['privacy:metadata:n8n:fullname'] = 'Imię i nazwisko studenta uwzględnione w alercie webhooka.';
$string['privacy:metadata:n8n:email'] = 'Adres e-mail studenta uwzględniony w alercie webhooka.';
$string['privacy:metadata:n8n:username'] = 'Nazwa użytkownika studenta uwzględniona w eksporcie webhooka.';
$string['privacy:metadata:n8n:grades'] = 'Dane o ocenach z kursu przesyłane do analizy lub powiadomień.';
$string['privacy:metadata:n8n:triggered_by'] = 'Imię i nazwisko użytkownika, który uruchomił ręczne wysłanie webhooka.';
$string['privacy:metadata:ai_provider:fullname'] = 'Imię i nazwisko studenta uwzględnione w prompcie do analizy ocen.';
