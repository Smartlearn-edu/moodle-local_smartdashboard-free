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
 * French language strings for Smart Dashboard.
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['pluginname'] = 'Tableau de Bord Intelligent';
$string['smartdashboard:view'] = 'Voir le Tableau de Bord Intelligent';
$string['mycourses'] = 'Mes Cours';
$string['nocourses'] = 'Vous n\'enseignez encore aucun cours.';
$string['gotocourse'] = 'Aller au Cours';
$string['students'] = 'étudiants';
$string['enrollments'] = 'Inscriptions';
$string['activities'] = 'Activités';
$string['needsgrading'] = 'Devoir(s) à noter';
$string['section_overview'] = 'Vue d\'ensemble';
$string['section_grading'] = 'Évaluation';
$string['section_progress'] = 'Progrès des Étudiants';
$string['section_analytics'] = 'Analytique';
$string['section_settings'] = 'Paramètres';

// Student Dashboard Settings.
$string['student_icons_heading'] = 'Icônes du Tableau de Bord Étudiant';
$string['student_icons_desc'] = 'Configurez les icônes affichées sur la bannière de bienvenue du tableau de bord de l\'étudiant.';
$string['icon_heading'] = 'Icône {$a}';
$string['icon_name'] = 'Nom de l\'icône';
$string['icon_class'] = 'Classe de l\'icône (FontAwesome)';
$string['icon_class_desc'] = 'par ex. "fa-book", "fa-graduation-cap"';
$string['icon_url'] = 'URL du lien';
$string['welcomebackstudent'] = 'Bon retour, {$a} !';

// Dashboard Replacement Settings.
$string['redirect_heading'] = 'Remplacement du Tableau de Bord';
$string['redirect_desc'] = 'Configurez si le Tableau de Bord Intelligent remplace le tableau de bord par défaut de Moodle pour des rôles spécifiques.';
$string['enabledirect'] = 'Activer le Remplacement du Tableau de Bord';
$string['enabledirect_desc'] = 'Si activé, les utilisateurs ayant les rôles sélectionnés visitant le tableau de bord par défaut seront redirigés ici.';
$string['redirectroles'] = 'Rôles à Rediriger';
$string['redirectroles_desc'] = 'Sélectionnez les rôles qui doivent être redirigés vers le Tableau de Bord Intelligent. Les utilisateurs ayant N\'IMPORTE LEQUEL de ces rôles dans N\'IMPORTE QUEL contexte seront affectés.';
$string['redirectadmins'] = 'Rediriger les Administrateurs du Site';
$string['redirectadmins_desc'] = 'Les Administrateurs du Site doivent-ils également être redirigés ?';

// Appearance Settings.
$string['appearance_heading'] = 'Apparence';
$string['appearance_desc'] = 'Personnalisez l\'apparence visuelle du Tableau de Bord Intelligent.';
$string['thememode'] = 'Mode de Couleur';
$string['thememode_desc'] = 'Choisissez le mode de couleur pour le tableau de bord. Utilisez "Clair" si votre thème Moodle a un fond clair, ou "Sombre" pour les sites à thème sombre.';
$string['thememode_dark'] = 'Mode Sombre';
$string['thememode_light'] = 'Mode Clair';
$string['todays_agenda'] = 'Ordre du Jour d\'Aujourd\'hui';
$string['payment_calc_mode'] = 'Mode de Calcul des Paiements';
$string['payment_calc_mode_desc'] = 'Choisissez comment l\'analytique des paiements calcule les revenus et le nombre d\'étudiants.';
$string['save_settings'] = 'Enregistrer les Paramètres';
$string['latest_announcements'] = 'Dernières Annonces';
$string['dont_show_again'] = 'Ne plus afficher ceci';
$string['close'] = 'Fermer';
$string['magic_reports_title'] = 'Rapports Magiques (Analyse IA)';
$string['magic_reports_desc'] = 'Posez des questions sur vos données en langage naturel et l\'IA générera le rapport pour vous.';
$string['saved_reports'] = 'Rapports Enregistrés';
$string['loading'] = 'Chargement...';
$string['ask_a_question'] = 'Poser une question';
$string['generate'] = 'Générer';
$string['result'] = 'Résultat';
$string['save_report'] = 'Enregistrer le Rapport';
$string['assignments_needing_grading'] = 'Devoirs à Noter';
$string['student_welcome_sub'] = 'Voici vos progrès et vos ressources.';
$string['welcome_back'] = 'Bon retour !';
$string['teacher_welcome_sub'] = 'Voici les cours que vous enseignez. Suivez les progrès des étudiants, la notation et les indicateurs d\'engagement.';
$string['parent_welcome_sub'] = 'Ici, vous pouvez suivre les progrès et les activités de vos tutorés.';
$string['parent_mentees_title'] = 'Vos Tutorés';
$string['parent_overall_performance'] = 'Performance Globale';
$string['parent_upcoming_deadlines'] = 'Échéances à Venir';
$string['parent_recent_results'] = 'Résultats Récents';
$string['parent_no_data'] = 'Aucune donnée disponible';
$string['parent_view_calendar'] = 'Afficher le Calendrier';
$string['parent_average_grade'] = 'Note Moyenne';
$string['saving'] = 'Enregistrement en cours...';
$string['filter_by_cat'] = 'Filtrer par Catégorie';
$string['select_category'] = 'Sélectionnez une catégorie...';
$string['show_courses'] = 'Afficher les Cours';
$string['total_enrollments'] = 'Total des Inscriptions';
$string['direct_sum'] = 'Somme Directe';
$string['unique_students'] = 'Étudiants Uniques';
$string['subcategories'] = 'Sous-catégories';
$string['courses'] = 'Cours';
$string['select_category_to_view'] = 'Veuillez sélectionner une catégorie et cliquer sur "Afficher les Cours" pour voir les données.';
$string['select_category_to_filter'] = 'Sélectionnez une catégorie spécifique pour filtrer les résultats.';
$string['no_courses_found'] = 'Aucun cours trouvé correspondant à votre sélection.';
$string['dashboard'] = 'Tableau de bord';
$string['overview'] = 'Vue d\'ensemble';
$string['risk'] = 'Détails du Risque';
$string['detailed'] = 'Détaillé';
$string['grades_overview'] = 'Aperçu des Notes';
$string['payments'] = 'Paiements';
$string['magic_reports'] = 'Rapports Magiques';
$string['payment_analytics'] = 'Analytique des Paiements';
$string['time_range'] = 'Plage de Temps';
$string['all_time'] = 'Depuis le Début';
$string['today'] = 'Aujourd\'hui';
$string['past_7_days'] = '7 Derniers Jours';
$string['past_30_days'] = '30 Derniers Jours';
$string['past_year'] = 'Année Dernière';
$string['custom_range'] = 'Plage Personnalisée';
$string['from'] = 'De';
$string['to'] = 'À';
$string['category'] = 'Catégorie';
$string['system_analytics'] = 'Analytique du Système';
$string['student_grades_will_appear'] = 'Les notes des étudiants apparaîtront ici.';
$string['no_pending_tasks'] = 'Vous n\'avez aucune tâche en attente ni aucun plan d\'étude adaptatif pour aujourd\'hui.';
$string['caught_up'] = 'Vous êtes complètement à jour !';
$string['due_today'] = 'À Rendre Aujourd\'hui';
$string['go_to_course'] = 'Aller au Cours';
$string['role_student'] = 'Étudiant';
$string['role_teacher'] = 'Enseignant';
$string['role_parent'] = 'Parent/Tuteur';
$string['parent_terminology'] = 'Terminologie Parent';
$string['parent_terminology_desc'] = 'Sélectionnez le terme utilisé pour décrire le rôle de Parent/Mentor dans le tableau de bord.';
$string['term_parent'] = 'Parent';
$string['term_mentor'] = 'Mentor';
$string['term_partner'] = 'Partenaire';
$string['term_supervisor'] = 'Superviseur Académique';
$string['term_guardian'] = 'Tuteur Légal';
$string['term_sponsor'] = 'Parrain / Sponsor';

// Privacy API Strings — Reports table.
$string['privacy:metadata:reports'] = 'Rapports personnalisés générés par IA enregistrés et créés par l\'utilisateur.';
$string['privacy:metadata:reports:userid'] = 'L\'utilisateur qui a créé le rapport.';
$string['privacy:metadata:reports:title'] = 'Le nom du rapport enregistré.';
$string['privacy:metadata:reports:description'] = 'Description facultative ou invite IA d\'origine.';
$string['privacy:metadata:reports:sql_query'] = 'La requête SQL générée pour le rapport.';
$string['privacy:metadata:reports:timecreated'] = 'La date et l\'heure de création du rapport.';
$string['privacy:metadata:reports:timemodified'] = 'La date et l\'heure de la dernière modification du rapport.';
$string['privacy:metadata:preference:dismissed_announcements'] = 'Stocke les identifiants des annonces du tableau de bord que l\'utilisateur a ignorées.';

// Privacy API Strings — Risk table.
$string['privacy:metadata:risk'] = 'Instantanés des scores d\'étudiants à risque calculés quotidiennement par le moteur de risque.';
$string['privacy:metadata:risk:userid'] = 'L\'étudiant dont le risque a été évalué.';
$string['privacy:metadata:risk:courseid'] = 'Le contexte de cours pour l\'évaluation du risque.';
$string['privacy:metadata:risk:riskscore'] = 'Le score de risque calculé (0-100).';
$string['privacy:metadata:risk:risklevel'] = 'La classification du risque (faible, moyen ou élevé).';
$string['privacy:metadata:risk:timecreated'] = 'La date et l\'heure auxquelles l\'instantané de risque a été calculé.';

// Privacy API Strings — n8n external data link.
$string['privacy:metadata:n8n'] = 'Les données des étudiants à risque peuvent être envoyées à un webhook de workflow n8n externe configuré par l\'administrateur.';
$string['privacy:metadata:n8n:userid'] = 'L\'identifiant utilisateur de l\'étudiant à risque.';
$string['privacy:metadata:n8n:courseid'] = 'L\'identifiant du cours associé à l\'alerte de risque.';
$string['privacy:metadata:n8n:riskscore'] = 'Le score de risque envoyé au webhook externe.';

// Privacy API Strings — AI Grades table.
$string['privacy:metadata:ai_grades'] = 'Historique des analyses et commentaires IA pour les notes des étudiants.';
$string['privacy:metadata:ai_grades:userid'] = 'L\'étudiant dont les notes ont été analysées.';
$string['privacy:metadata:ai_grades:report_html'] = 'Le code HTML des recommandations et retours générés par l\'IA.';
$string['privacy:metadata:ai_grades:timecreated'] = 'L\'horodatage de la génération de l\'analyse.';

// At-Risk Student Alert System.
$string['task_calculate_risk'] = 'Calculer les scores des étudiants à risque';
$string['risk_heading'] = 'Alertes d\'Étudiants à Risque';
$string['risk_heading_desc'] = 'Configurez le système d\'alerte précoce pour les étudiants à risque. Le moteur de risque s\'exécute quotidiennement et évalue chaque étudiant selon les critères pondérés ci-dessous. Les enseignants sont automatiquement avertis lorsqu\'un étudiant devient à haut risque.';
$string['n8n_webhook_url'] = 'URL du Webhook n8n';
$string['n8n_webhook_url_desc'] = 'L\'URL du webhook de workflow n8n pour envoyer les données des étudiants à risque.';
$string['n8n_webhook_token'] = 'Jeton du Webhook n8n';
$string['n8n_webhook_token_desc'] = 'Jeton Bearer facultatif pour s\'authentifier auprès de votre webhook n8n.';
$string['risk_max_inactive_days'] = 'Nombre maximal de jours d\'inactivité';
$string['risk_max_inactive_days_desc'] = 'Nombre de jours d\'inactivité avant que le score de risque de connexion atteigne 100 %. Par défaut : 14 jours.';
$string['risk_weight_login'] = 'Pondération : Récence de connexion';
$string['risk_weight_completion'] = 'Pondération : Achèvement du cours';
$string['risk_weight_grade'] = 'Pondération : Note du cours';
$string['risk_weight_overdue'] = 'Pondération : Activités en retard';
$string['risk_weight_adaptiveplan'] = 'Pondération : Respect du plan adaptatif';
$string['risk_weight_desc'] = 'Pondération relative pour ce critère (les valeurs sont normalisées à 100 %). Par défaut : 20.';
$string['risk_weight_adaptiveplan_desc'] = 'Pondération relative pour le respect du plan adaptatif. Redistribuée automatiquement si mod_adaptiveplan n\'est pas installé. Par défaut : 20.';
$string['risk_alert_subject'] = 'Alerte de Risque : {$a} nécessite une attention';
$string['risk_alert_body'] = 'L\'étudiant {$a->studentname} a été signalé comme étant à risque dans le cours "{$a->coursename}" avec un score de risque de {$a->riskscore}%.

Veuillez vérifier les progrès de cet étudiant et envisager de le contacter pour lui offrir de l\'aide.

Consultez le tableau de bord pour plus de détails.';
$string['risk_alert_body_html'] = '<p><strong>L\'étudiant {$a->studentname}</strong> a été signalé comme étant <span style="color:#dc3545;font-weight:bold;">à risque</span> dans le cours "<strong>{$a->coursename}</strong>" avec un score de risque de <strong>{$a->riskscore}%</strong>.</p><p>Veuillez vérifier les progrès de cet étudiant et envisager de le contacter pour lui offrir de l\'aide.</p>';
$string['risk_alert_small'] = '{$a->studentname} est à risque dans {$a->coursename}';
$string['risk_level_low'] = 'Sur la Bonne Voie';
$string['risk_level_medium'] = 'À Surveiller';
$string['risk_level_high'] = 'À Risque';
$string['risk_score'] = 'Score de Risque';
$string['risk_no_data'] = 'Données de risque non encore disponibles. Le système calcule les scores de risque quotidiennement.';
$string['messageprovider:risk_alert'] = 'Notifications des étudiants à risque';

// Subplugin definition strings
$string['subplugintype_smartdashboardrule'] = 'Règle de Risque du Tableau de Bord Intelligent';
$string['subplugintype_smartdashboardrule_plural'] = 'Règles de Risque du Tableau de Bord Intelligent';

// Mobile App Support.
$string['mobile_no_data'] = 'Aucune donnée disponible. Tirez vers le bas pour actualiser.';
$string['at_risk_students'] = 'Étudiants à Risque';
$string['risk_high'] = 'Risque Élevé';
$string['risk_medium'] = 'Risque Moyen';
$string['risk_low'] = 'Risque Faible';
$string['grading_pending'] = 'Notation en Attente';
$string['total_students'] = 'Total des Étudiants';
$string['total_courses'] = 'Total des Cours';
$string['due_date'] = 'Échéance';

// Error messages (Issue 8: replacing hard-coded strings).
$string['error_access_denied'] = 'Accès refusé';
$string['error_webhook_not_configured'] = 'L\'URL du webhook n8n n\'est pas configurée.';
$string['error_invalid_json'] = 'Charge utile JSON non valide.';
$string['error_invalid_action'] = 'Action non valide';
$string['error_n8n_error'] = 'Erreur n8n : {$a}';
$string['success_data_sent'] = 'Données envoyées avec succès à n8n !';
$string['student_count_display'] = 'Affichage du nombre d\'étudiants';

// Strings for overview tooltips.
$string['direct_sum_tooltip'] = 'Somme des étudiants de tous les cours (avec doublons)';
$string['unique_students_tooltip'] = 'Nombre d\'étudiants uniques (sans doublons)';

// Strings for magic reports.
$string['magic_prompt_placeholder'] = 'par ex. Montrez-moi les 5 cours avec les taux d\'achèvement les plus bas...';
$string['magic_ai_description'] = 'Utilisation de l\'IA pour traduire le langage naturel en requêtes SQL.';
$string['show_generated_sql'] = 'Afficher le SQL généré';

// Chart title strings for payment analytics.
$string['chart_revenue_distribution'] = 'Distribution des Revenus';
$string['chart_students_revenue_category'] = 'Étudiants et Revenus par Catégorie';

// Student Overview strings.
$string['student_my_courses'] = 'Mes Cours';
$string['student_upcoming_deadlines'] = 'Échéances à Venir';
$string['student_my_grades'] = 'Mes Notes';
$string['student_overall_average'] = 'Moyenne Générale';
$string['student_complete'] = 'terminé';
$string['student_no_deadlines'] = 'Aucune échéance à venir — vous êtes à jour !';
$string['student_no_grades'] = 'Aucune note disponible pour le moment.';
$string['student_no_courses'] = 'Vous n\'êtes inscrit à aucun cours.';
$string['student_no_progress'] = 'Non suivi';
$string['student_due_soon'] = 'Dans {$a} jours';
$string['student_view_course'] = 'Voir le Cours';
$string['student_course_progress'] = 'Progression du Cours';
$string['student_active_courses'] = 'Cours Actifs';
$string['student_next_deadline'] = 'Prochaine Échéance';
$string['student_recent_feedback'] = 'Commentaires Récents';
$string['student_no_feedback'] = 'Aucun commentaire récent disponible.';
$string['student_none'] = 'Aucun';
$string['student_my_badges'] = 'Mes Derniers Badges';
$string['student_no_badges'] = 'Vous n\'avez pas encore obtenu de badge. Continuez vos efforts !';

// Strings ported from report_studentgrades.
$string['studentgrades:view'] = 'Afficher le rapport de notes de cours des étudiants';
$string['studentgrades:viewall'] = 'Afficher les rapports de notes de cours de tous les utilisateurs';
$string['selectuser'] = 'Sélectionner un utilisateur';
$string['exporthtml'] = 'Exporter en HTML';
$string['includedescription'] = 'Inclure la Description';
$string['nousers'] = 'Aucun utilisateur trouvé';
$string['student_nocourses'] = 'L\'étudiant n\'est inscrit à aucun cours';
$string['user'] = 'Étudiant';
$string['reportdate'] = 'Date du rapport';
$string['coursename'] = 'Cours';
$string['gradeitem'] = 'Élément d\'évaluation';
$string['grade'] = 'Note';
$string['range'] = 'Plage';
$string['percentage'] = 'Pourcentage';
$string['total'] = 'Total';
$string['coursetotal'] = 'Total du Cours';
$string['overallsummary'] = 'Résumé Global';
$string['totalcourses'] = 'Total des Cours';
$string['viewmygrades'] = 'Voir Mes Notes';
$string['exportmygrades'] = 'Exporter Mes Notes';
// Added for marketplace compliance
$string['nocontenttoexport'] = 'Aucun contenu à exporter.';
$string['filtergrades'] = 'Filtrer les Notes';
$string['allcourses'] = 'Tous les Cours';
$string['categorysearch'] = 'Catégorie / Recherche';
$string['typetofilter'] = 'Tapez pour filtrer...';
$string['analyzeandemail'] = 'Analyser et m\'Envoyer par E-mail';
$string['dailylimitreached'] = 'Limite quotidienne atteinte. Veuillez patienter {$a} minute(s) avant de générer une nouvelle analyse.';
$string['viewanalysisnow'] = 'Voir l\'Analyse Maintenant';
$string['generatinganalysis'] = 'Génération de l\'Analyse...';
$string['talkingtocoreai'] = 'Communication avec Moodle AI...';
$string['aianalysisresult'] = 'Résultat de l\'Analyse IA';
$string['downloadpdf'] = 'Télécharger le PDF';
$string['communicationerror'] = 'Erreur de Communication';
$string['analysishistory'] = 'Historique des Analyses';
$string['defaultprompt'] = 'Vous êtes un assistant IA éducatif. Analysez les données de performance suivantes des étudiants. Les données comprennent les descriptions de cours, les activités, les notes maximales, les notes de l\'étudiant et les descriptions d\'activités. Fournissez une analyse constructive des points forts de l\'étudiant et des axes d\'amélioration sur la base de ces données.';
$string['privacy:metadata:userid'] = 'L\'identifiant de l\'utilisateur.';
$string['privacy:metadata:grades'] = 'Les données de notes de l\'utilisateur.';
$string['privacy:metadata:n8n_webhook_summary'] = 'Les données de notes sont envoyées au webhook n8n pour analyse par IA.';
$string['permissiondenied'] = 'Permission refusée. Vous êtes connecté avec l\'ID Utilisateur : {$a->currentuserid} mais vous avez demandé des données pour l\'ID Utilisateur : {$a->userid}. Autorisation appropriée ou compte parent associé requis.';
$string['airesponsesuccessnocontent'] = 'Réponse de l\'IA réussie mais aucun contenu. Données brutes : {$a}';
$string['aiprovidererror'] = 'Erreur du Fournisseur d\'IA : {$a}';
$string['errorinitializingai'] = 'Erreur lors de l\'initialisation de l\'action IA : {$a}';
$string['aimockresponse'] = 'Réponse du Système IA : Bonjour ! J\'ai bien reçu votre message. (Classes Moodle Core AI non détectées, affichage d\'une réponse simulée)';
$string['generalerror'] = 'Erreur : {$a}';
$string['invalidaction'] = 'Action non valide';
$string['success'] = 'Succès';
$string['unknownerror'] = 'Une erreur inconnue est survenue';
$string['aiconfigmissing'] = 'Configuration IA (URL du Webhook) introuvable dans les paramètres du Rapport de Notes des Étudiants.';
$string['analysisrequestsent'] = 'Demande d\'analyse envoyée avec succès !';
$string['failedtosenddata'] = 'Échec de l\'envoi des données. Code HTTP : {$a->code} Réponse : {$a->response}';
// Color Settings
$string['colorsettings'] = 'Paramètres des Couleurs';
$string['colorsettingsdesc'] = 'Personnalisez les couleurs utilisées dans les rapports de notes exportés en HTML. Ces paramètres vous permettent d\'adapter l\'image de votre établissement et d\'améliorer l\'accessibilité visuelle.';
// Header Colors
$string['headerprimarycolor'] = 'Couleur Primaire de l\'En-tête';
$string['headerprimarycolordesc'] = 'Couleur primaire pour l\'arrière-plan en dégradé de l\'en-tête du rapport';
$string['headersecondarycolor'] = 'Couleur Secondaire de l\'En-tête';
$string['headersecondarycolordesc'] = 'Couleur secondaire pour l\'arrière-plan en dégradé de l\'en-tête du rapport';
$string['headertextcolor'] = 'Couleur du Texte de l\'En-tête';
$string['headertextcolordesc'] = 'Couleur du texte pour l\'en-tête du rapport';
// Grade Performance Colors
$string['gradeexcellentcolor'] = 'Couleur de Note Excellente';
$string['gradeexcellentcolordesc'] = 'Couleur des indicateurs de performance pour note excellente';
$string['gradegoodcolor'] = 'Couleur de Bonne Note';
$string['gradegoodcolordesc'] = 'Couleur des indicateurs de performance pour bonne note';
$string['gradeaveragecolor'] = 'Couleur de Note Moyenne';
$string['gradeaveragecolordesc'] = 'Couleur des indicateurs de performance pour note moyenne';
$string['gradepoorcolor'] = 'Couleur de Note Faible';
$string['gradepoorcolordesc'] = 'Couleur des indicateurs de performance pour note faible';
// Table Colors
$string['tablebordercolor'] = 'Couleur de Bordure du Tableau';
$string['tablebordercolordesc'] = 'Couleur des bordures du tableau et séparateurs de cellules';
$string['rowalternatecolor'] = 'Couleur Alternée des Lignes';
$string['rowalternatecolordesc'] = 'Couleur d\'arrière-plan pour les lignes alternées du tableau';
$string['rowhovercolor'] = 'Couleur de Survol des Lignes';
$string['rowhovercolordesc'] = 'Couleur d\'arrière-plan au survol des lignes du tableau';
// Category Colors
$string['categoryprimarycolor'] = 'Couleur Primaire de Catégorie';
$string['categoryprimarycolordesc'] = 'Couleur primaire pour l\'arrière-plan en dégradé de la ligne de catégorie';
$string['categorysecondarycolor'] = 'Couleur Secondaire de Catégorie';
$string['categorysecondarycolordesc'] = 'Couleur secondaire pour l\'arrière-plan en dégradé de la ligne de catégorie';
// Total Row Colors
$string['categorytotalprimarycolor'] = 'Couleur Primaire du Total de Catégorie';
$string['categorytotalprimarycolordesc'] = 'Couleur primaire pour l\'arrière-plan en dégradé de la ligne du total de catégorie';
$string['categorytotalsecondarycolor'] = 'Couleur Secondaire du Total de Catégorie';
$string['categorytotalsecondarycolordesc'] = 'Couleur secondaire pour l\'arrière-plan en dégradé de la ligne du total de catégorie';
$string['coursetotalprimarycolor'] = 'Couleur Primaire du Total du Cours';
$string['coursetotalprimarycolordesc'] = 'Couleur primaire pour l\'arrière-plan en dégradé de la ligne du total du cours';
$string['coursetotalsecondarycolor'] = 'Couleur Secondaire du Total du Cours';
$string['coursetotalsecondarycolordesc'] = 'Couleur secondaire pour l\'arrière-plan en dégradé de la ligne du total du cours';
// Grade Value Colors
$string['gradevaluecolor'] = 'Couleur du Texte de la Note';
$string['gradevaluecolordesc'] = 'Couleur du texte pour les valeurs de note';
$string['gradevaluebgcolor'] = 'Couleur de Fond de la Valeur de Note';
$string['gradevaluebgcolordesc'] = 'Couleur d\'arrière-plan pour les cellules de valeur de note';
$string['percentagecolor'] = 'Couleur du Texte du Pourcentage';
$string['percentagecolordesc'] = 'Couleur du texte pour les valeurs de pourcentage';
$string['percentagebgcolor'] = 'Couleur de Fond du Pourcentage';
$string['percentagebgcolordesc'] = 'Couleur d\'arrière-plan pour les cellules de pourcentage';
// AI Settings
$string['aisettings'] = 'Paramètres d\'Analyse IA';
$string['aisettingsdesc'] = 'Configurez l\'intégration avec des services d\'IA externes via n8n.';
$string['enableemailanalysis'] = 'Activer l\'Analyse par E-mail';
$string['enableemailanalysisdesc'] = 'Permettre aux utilisateurs de demander un rapport d\'analyse envoyé à leur adresse e-mail.';
$string['enableinstantanalysis'] = 'Activer l\'Analyse Instantanée';
$string['enableinstantanalysisdesc'] = 'Permettre aux utilisateurs de voir instantanément un rapport d\'analyse dans une fenêtre modale.';
$string['webhookurl'] = 'URL du Webhook n8n';
$string['webhookurldesc'] = 'L\'URL du webhook n8n qui traitera les données de notes des étudiants.';
$string['token'] = 'Jeton du Webhook n8n';
$string['tokendesc'] = 'Jeton sécurisé pour l\'authentification auprès du webhook n8n (envoyé dans les en-têtes).';
$string['aiprompt'] = 'Invite d\'Analyse IA';
$string['aipromptdesc'] = 'L\'invite envoyée à l\'IA avec les données de l\'étudiant. Personnalisez-la pour modifier le ton ou l\'orientation de l\'analyse.';
$string['aicooldown'] = 'Délai d\'Attente entre Analyses (Minutes)';
$string['aicooldowndesc'] = 'Temps minimum en minutes entre les demandes d\'analyse pour économiser les ressources. Définir sur 0 pour désactiver.';
// Reset Information
$string['resetcolorsheading'] = 'Réinitialiser les Couleurs';
$string['resetcolorsdesc'] = 'Pour réinitialiser toutes les couleurs à leurs valeurs par défaut, effacez chaque champ de couleur et enregistrez les paramètres. Le plugin utilisera automatiquement le schéma de couleurs par défaut.';

// Student sidebar widget sections.
$string['grades_summary'] = 'Résumé des Notes';
$string['study_activity'] = 'Activité d\'Étude';
$string['past_7_days_actions'] = '7 derniers jours (Actions d\'apprentissage)';
$string['actions_count'] = '{$a} actions';
$string['day_streak'] = 'Série de {$a} jours';
$string['consecutive_days_active'] = '{$a} jours consécutifs d\'activité';

// Paramètres des éléments personnalisés de la barre latérale.
$string['custom_sidebar_heading'] = 'Éléments personnalisés de la barre latérale';
$string['custom_sidebar_desc'] = 'Ajoutez des liens de navigation personnalisés dans la barre latérale du Smart Dashboard au-dessus de Paramètres.';
$string['custom_sidebar_count'] = 'Nombre d\'éléments personnalisés';
$string['custom_sidebar_count_desc'] = 'Choisissez combien d\'emplacements afficher ci-dessous (0 à 20). Enregistrez les modifications pour afficher ou masquer les emplacements.';
$string['custom_sidebar_item_heading'] = 'Élément personnalisé {$a}';
$string['custom_sidebar_enabled'] = 'Activer l\'élément';
$string['custom_sidebar_enabled_desc'] = 'Décochez pour masquer temporairement cet élément sans perdre sa configuration.';
$string['custom_sidebar_name'] = 'Libellé de l\'élément';
$string['custom_sidebar_name_desc'] = 'Texte affiché dans la barre latérale. Prend en charge les filtres multilingues Moodle ; laissez vide pour ignorer cet emplacement.';
$string['custom_sidebar_url'] = 'URL du lien';
$string['custom_sidebar_url_desc'] = 'URL complète (https://...) ou chemin relatif Moodle (/calendar/view.php). Variables optionnelles : {userid}, {username}, {role}, {targetuserid}.';
$string['custom_sidebar_icon'] = 'Classe d\'icône (FontAwesome)';
$string['custom_sidebar_icon_desc'] = 'ex. "fa-link", "fa-book", "fa-external-link"';
$string['custom_sidebar_newtab'] = 'Ouvrir dans un nouvel onglet';
$string['custom_sidebar_newtab_desc'] = 'Si activé, ce lien s\'ouvre dans un nouvel onglet du navigateur.';
$string['custom_sidebar_roles'] = 'Vues visibles';
$string['custom_sidebar_roles_desc'] = 'Sélectionnez les vues du tableau de bord autorisées à afficher ce lien.';
$string['custom_sidebar_role_admin'] = 'Administrateur / Gestionnaire';
$string['custom_sidebar_role_teacher'] = 'Enseignant';
$string['custom_sidebar_role_student'] = 'Étudiant';


// Student Course Cards & Preferences.
$string['student_course_grade'] = 'Note du cours';
$string['student_no_grade_yet'] = 'Pas encore de note';
$string['student_progress_activities'] = 'Activités';
$string['student_progress_sections'] = 'Sections';
$string['student_see_more_dates'] = 'Voir plus';
$string['student_show_less_dates'] = 'Voir moins';
$string['student_no_upcoming_deadlines'] = 'Aucune échéance à venir';
$string['student_preferences_heading'] = 'Préférences';
$string['student_preferences_desc'] = 'Personnalisez l’affichage de vos cours et des prochaines échéances sur le tableau de bord.';
$string['pref_course_due_limit'] = 'Échéances à venir par carte de cours';
$string['pref_course_due_limit_desc'] = 'Choisissez combien d’échéances afficher par carte de cours (1–50), ou sélectionnez « Tout ».';
$string['pref_course_due_count_label'] = 'Dates à afficher :';
$string['pref_course_due_all'] = 'Afficher toutes les échéances à venir';
$string['save_preferences'] = 'Enregistrer les préférences';
$string['privacy:metadata:preference:course_due_limit'] = 'Le nombre préféré d’échéances à venir affichées par carte de cours.';

// Phase 3 Sub-phase 4: Synchronized language pack strings.
$string['access_expires_soon'] = 'Expire bientôt';
$string['action_acknowledge'] = 'Accuser réception';
$string['action_approve'] = 'Approuver';
$string['action_decline'] = 'Refuser';
$string['action_reply'] = 'Répondre';
$string['active_label'] = 'Actifs';
$string['ai_analysis_desc'] = 'Configurez l\'analyse instantanée des notes par IA, les délais d\'attente et les instructions personnalisées.';
$string['ai_analysis_disabled'] = 'L\'analyse instantanée des notes par IA est désactivée par l\'administrateur du site.';
$string['ai_not_configured'] = 'Aucun fournisseur d\'IA configuré. Activez Moodle Core AI (Administration du site -> IA) ou installez SmartLearn AI Hub.';
$string['all_currencies'] = 'Toutes les devises';
$string['all_mentees_overview'] = 'Tous les apprenants (Aperçu)';
$string['analytics_overview'] = 'Aperçu analytique';
$string['cachedef_catalog_courses'] = 'Révision du catalogue de cours et des annonces du site';
$string['cachedef_payment_analytics'] = 'Agrégations des analyses de paiement';
$string['cachedef_student_summary'] = 'Résumé de session et annonces du tableau de bord étudiant';
$string['cachedef_system_analytics'] = 'Agrégations des analyses système';
$string['cachedef_user_heatmap'] = 'Carte thermique d\'activité sur 7 jours de l\'utilisateur';
$string['catalog_all_categories'] = 'Toutes les catégories';
$string['catalog_all_programs'] = 'Tous les programmes';
$string['catalog_all_subcategories'] = 'Toutes les sous-catégories';
$string['catalog_all_teachers'] = 'Tous les enseignants';
$string['catalog_category_label'] = 'Catégorie';
$string['catalog_clear_filters'] = 'Effacer les filtres';
$string['catalog_explore_courses'] = 'Explorer les cours';
$string['catalog_full_catalog'] = 'Catalogue complet';
$string['catalog_heading'] = 'Catalogue des cours';
$string['catalog_heading_desc'] = 'Configuration du catalogue des cours affiché sur les tableaux de bord des utilisateurs.';
$string['catalog_level2'] = 'Niveau 2';
$string['catalog_level3'] = 'Niveau 3';
$string['catalog_next_page'] = 'Suivant';
$string['catalog_no_courses_available'] = 'Aucun cours n\'est actuellement disponible sur le site.';
$string['catalog_no_results'] = 'Aucun cours trouvé correspondant à vos critères';
$string['catalog_page_of'] = 'Page {$a->page} sur {$a->total}';
$string['catalog_pagination_aria'] = 'Pagination du catalogue des cours';
$string['catalog_prev_page'] = 'Précédent';
$string['catalog_program_label'] = 'Programme';
$string['catalog_search_label'] = 'Rechercher';
$string['catalog_search_placeholder'] = 'Trouver un cours...';
$string['catalog_showing_range'] = 'Affichage de {$a->from}–{$a->to} sur {$a->total} cours';
$string['catalog_teacher_label'] = 'Enseignant';
$string['compact_page_header'] = 'En-tête de page compact';
$string['compact_page_header_desc'] = 'Masquer l\'en-tête natif de Moodle sur Smart Dashboard. Laissez désactivé pour une compatibilité complète avec Boost, Moove, RemUI et mb2nl.';
$string['course'] = 'Cours';
$string['course_ends_countdown'] = 'Se termine : {$a->date} ({$a->days} jours restants)';
$string['course_ends_on'] = 'Se termine : {$a}';
$string['course_ends_one_day'] = 'Se termine : {$a} (1 jour restant)';
$string['course_ends_today'] = 'Se termine : {$a} (Aujourd\'hui)';
$string['course_enrolment_ended'] = 'Inscription terminée';
$string['course_expired_on'] = 'Expiré le {$a}';
$string['course_expiring_alert_desc'] = 'Certaines de vos inscriptions arrivent à échéance. Veuillez terminer vos activités avant la fin de l\'accès.';
$string['course_expiring_alert_title'] = 'Accès au cours bientôt expiré';
$string['course_status_expired'] = 'Expiré';
$string['courses_label'] = 'Cours :';
$string['currency_filter'] = 'Devise';
$string['date_range'] = 'Plage de dates';
$string['days_label'] = 'jours';
$string['delete_report_confirm'] = 'Voulez-vous vraiment supprimer le rapport "{$a}" ?';
$string['delete_report_title'] = 'Supprimer le rapport enregistré';
$string['details'] = 'Détails';
$string['due_soon_48h'] = 'échéance sous 48 h';
$string['exportcsv'] = 'Exporter en CSV';
$string['failing_courses'] = 'Cours en échec';
$string['filter_all'] = 'Toutes les demandes';
$string['filter_pending'] = 'En attente uniquement';
$string['grade_avg'] = 'Moy. notes :';
$string['grade_details'] = 'Détails des notes';
$string['greeting_hi'] = 'Bonjour, {$a}';
$string['headermetrics_heading'] = 'Indicateurs de synthèse d\'en-tête';
$string['headermetrics_heading_desc'] = 'Configurez la visibilité des cartes d\'indicateurs supérieures (Moyenne, Cours actifs et Série).';
$string['interactions_7_days'] = 'Interactions (7 jours)';
$string['loading_absence_notices'] = 'Chargement des avis d\'absence...';
$string['loading_parent_inquiries'] = 'Chargement des questions des parents...';
$string['mentee_grade_progression'] = 'Évolution des notes de l\'apprenant';
$string['mentee_grade_progression_desc'] = 'Performance moyenne des notes au fil du temps.';
$string['mentee_performance_comparison'] = 'Comparaison des performances des apprenants';
$string['mentees_enrolled'] = 'Apprenants inscrits';
$string['multicurrency_notice'] = 'Plusieurs devises détectées. Sélectionnez une seule devise pour comparer les parts de revenus et graphiques avec précision.';
$string['no_absences'] = 'Aucune demande d\'absence trouvée pour vos cours.';
$string['no_inquiries'] = 'Aucune question de parent trouvée.';
$string['open_parentportal'] = 'Ouvrir le portail parents complet';
$string['parent'] = 'Parent';
$string['parent_no_mentees'] = 'Aucun apprenant actif n\'est actuellement lié à votre compte.';
$string['parent_requests'] = 'Demandes des parents';
$string['parent_requests_heading'] = 'Demandes des parents et justificatifs d\'absence';
$string['partner_role_values'] = 'Valeurs du rôle partenaire';
$string['partner_role_values_desc'] = 'Valeurs de champ de profil séparées par des virgules associées à la vue Partenaire / Center-Partner.';
$string['payments_heading'] = 'Analyses des paiements et des revenus';
$string['payments_heading_desc'] = 'Configurez le suivi des paiements et la visibilité de l\'onglet revenus dans le tableau de bord.';
$string['pdf_report_subtitle'] = 'Analyse de performance par IA';
$string['percent_of_total'] = '% du total';
$string['privacy:metadata:ai_provider'] = 'Les résumés de cours et de notes de l\'étudiant peuvent être envoyés à un fournisseur d\'IA configuré lors d\'une demande d\'analyse.';
$string['privacy:metadata:ai_provider:grades'] = 'Données de synthèse des notes envoyées pour générer un retour par IA.';
$string['privacy:metadata:ai_provider:userid'] = 'L\'identifiant utilisateur de l\'étudiant dont les notes sont analysées.';
$string['privacy:metadata:preference:last_ai_request'] = 'Horodatage de la dernière demande d\'analyse de notes par IA pour la limitation de débit.';
$string['privacy:metadata:preference:last_streak_date'] = 'La date calendaire la plus récente comptée pour la série d\'étude de l\'utilisateur.';
$string['privacy:metadata:preference:streak_count'] = 'Le nombre actuel de jours actifs consécutifs de l\'utilisateur.';
$string['privacy:metadata:preference:theme_mode'] = 'Le mode d\'apparence sélectionné par l\'utilisateur dans Smart Dashboard (auto, light ou dark).';
$string['program_courses'] = 'Cours du programme';
$string['reason'] = 'Motif';
$string['reply_placeholder'] = 'Saisissez votre réponse au parent ici...';
$string['reply_success'] = 'Réponse envoyée avec succès.';
$string['report_deleted_info'] = 'Rapport supprimé.';
$string['report_programreport'] = 'Rapport de programme';
$string['report_saved_success'] = 'Rapport enregistré avec succès !';
$string['report_studentgrades'] = 'Matrice des notes des étudiants';
$string['request_success'] = 'Statut de la demande mis à jour avec succès.';
$string['risk_high_threshold'] = 'Seuil de risque élevé (%)';
$string['risk_high_threshold_desc'] = 'Score de risque minimal (0–100) pour classer un étudiant en Risque élevé (À risque). Défaut : 60.';
$string['risk_medium_threshold'] = 'Seuil de risque moyen (%)';
$string['risk_medium_threshold_desc'] = 'Score de risque minimal (0–100) pour classer un étudiant en Risque moyen (À surveiller). Défaut : 30.';
$string['role_adapter_desc'] = 'Par défaut, Smart Dashboard s\'appuie uniquement sur les rôles et capacités standard de Moodle. Configurez ces champs uniquement si un champ de profil personnalisé est utilisé.';
$string['role_adapter_heading'] = 'Adaptateur optionnel de champ de profil de rôle';
$string['role_profile_field_shortname'] = 'Nom abrégé du champ de profil de rôle';
$string['role_profile_field_shortname_desc'] = 'Nom abrégé optionnel du champ de profil personnalisé (par ex. main_role). Laisser vide pour désactiver.';
$string['save_report_title'] = 'Enregistrer le rapport magique';
$string['save_report_title_label'] = 'Titre du rapport';
$string['section_progress_desc'] = 'Vue d\'ensemble de la progression académique, des indicateurs de risque et des matrices de performance.';
$string['send_reply'] = 'Envoyer la réponse';
$string['showcourseexpiry'] = 'Afficher la date de fin du cours et les alertes d\'expiration';
$string['showcourseexpiry_desc'] = 'Affiche la date d\'expiration ou de fin d\'inscription sur les cartes de cours et une bannière d\'alerte avant l\'échéance.';
$string['showheadermetrics'] = 'Afficher les cartes d\'indicateurs d\'en-tête';
$string['showheadermetrics_desc'] = 'Affiche les cartes de synthèse dans la bannière supérieure. Si désactivé, elles sont entièrement masquées.';
$string['showpayments'] = 'Afficher les paiements dans la navigation du tableau de bord';
$string['showpayments_desc'] = 'Affiche la section Paiements dans la barre latérale pour les administrateurs. Si désactivé ou sans compte de paiement actif, l\'onglet est masqué.';
$string['showsitecatalog'] = 'Afficher le catalogue des cours si non inscrit';
$string['showsitecatalog_desc'] = 'Si activé, les étudiants sans inscription verront le catalogue "Explorer les cours". Sinon, un message d\'état vide s\'affichera.';
$string['smartdashboard:manageparentrequests'] = 'Approuver ou répondre aux demandes des parents';
$string['smartdashboard:managesettings'] = 'Gérer les paramètres de Smart Dashboard';
$string['smartdashboard:triggerwebhooks'] = 'Déclencher des webhooks d\'automatisation externes';
$string['smartdashboard:usemagicreports'] = 'Utiliser les rapports magiques IA';
$string['smartdashboard:viewallusers'] = 'Voir tous les utilisateurs dans Smart Dashboard';
$string['smartdashboard:viewparentrequests'] = 'Voir les demandes des parents et avis d\'absence';
$string['status'] = 'Statut';
$string['status_acknowledged'] = 'Accusé de réception';
$string['status_alert'] = 'Alerte de statut';
$string['status_approved'] = 'Approuvé';
$string['status_pending'] = 'En attente de réponse';
$string['status_rejected'] = 'Refusé';
$string['status_replied'] = 'Répondu';
$string['status_submitted'] = 'En cours d\'examen';
$string['streak_label'] = 'Série :';
$string['student'] = 'Étudiant';
$string['student_expired_courses'] = 'Expirés';
$string['student_expiring_soon_courses'] = 'Expire bientôt';
$string['student_no_active_courses'] = 'Aucun cours actif inscrit actuellement.';
$string['student_no_courses_desc'] = 'Dès que vous serez inscrit à un cours, il apparaîtra ici sur votre tableau de bord.';
$string['student_no_expired_courses'] = 'Aucun cours expiré.';
$string['student_no_expiring_courses'] = 'Aucun cours n\'expire bientôt.';
$string['subject_mastery'] = 'Maîtrise des matières';
$string['subject_mastery_desc'] = 'Points forts par catégorie.';
$string['tab_absences'] = 'Avis d\'absence';
$string['tab_inquiries'] = 'Questions des parents';
$string['teacher_notes_prompt'] = 'Note facultative aux parents (ex. consignes de rattrapage) :';
$string['theme_mode_auto'] = 'Auto';
$string['theme_mode_dark'] = 'Sombre';
$string['theme_mode_desc'] = 'Choisissez si Smart Dashboard suit automatiquement votre thème Moodle ou système, ou reste en mode Clair ou Sombre.';
$string['theme_mode_label'] = 'Mode d\'apparence du tableau de bord';
$string['theme_mode_light'] = 'Clair';
$string['theme_mode_switcher_aria'] = 'Sélecteur de thème couleur du tableau de bord';
$string['today_date'] = 'Aujourd\'hui : {$a}';
$string['total_revenue'] = 'Revenu total';
$string['unknown'] = 'Inconnu';
$string['view_detailed_grades_report'] = 'Voir le rapport complet des notes';
$string['view_program_report'] = 'Voir le rapport de programme';

// Teacher Performance Analytics.
$string['section_teacher_performance'] = 'Performance des Enseignants';
$string['smartdashboard:viewteacherperformance'] = 'Voir l\'analytique de performance des enseignants';
$string['messageprovider:teacher_perf_reminder'] = 'Rappels d\'évaluation de performance des enseignants';
$string['messageprovider:teacher_perf_admin_digest'] = 'Synthèses d\'escalade de performance des enseignants pour les administrateurs';
$string['task_calculate_teacher_performance'] = 'Calculer les instantanés d\'analytique de performance des enseignants';
$string['task_send_teacher_perf_alerts'] = 'Envoyer les rappels SLA et synthèses d\'escalade de performance des enseignants';

// Settings.
$string['tperf_heading'] = 'Analytique de Performance des Enseignants';
$string['tperf_heading_desc'] = 'Configurez le suivi de l\'activité des enseignants, les SLA de notation en retard, la planification des instantanés (<a href="{$a}">Tâches programmées</a>) et les alertes d\'escalade automatisées en 2 étapes.';
$string['tperf_enabled'] = 'Activer l\'Analytique de Performance des Enseignants';
$string['tperf_enabled_desc'] = 'Afficher la section Performance des Enseignants aux administrateurs et aux gestionnaires autorisés.';
$string['tperf_allow_teacher_self_view'] = 'Autoriser les enseignants à consulter leur propre performance';
$string['tperf_allow_teacher_self_view_desc'] = 'Afficher une vue « Ma Performance » aux enseignants contenant uniquement leurs propres cours et indicateurs.';
$string['tperf_my_performance'] = 'Ma Performance';
$string['tperf_empty_snapshot_self_desc'] = 'Votre administrateur n\'a pas encore généré l\'instantané de performance initial.';
$string['tperf_data_mode'] = 'Mode de calcul des données';
$string['tperf_data_mode_desc'] = 'L\'instantané stocké lit des indicateurs précalculés pour un chargement instantané ; SQL en direct interroge des données récentes avec mise en cache MUC.';
$string['tperf_data_mode_snapshot'] = 'Instantané stocké (Recommandé)';
$string['tperf_data_mode_live'] = 'SQL par lots en direct + Cache MUC';
$string['tperf_schedule_frequency'] = 'Fréquence de planification des instantanés';
$string['tperf_schedule_frequency_desc'] = 'À quelle fréquence la tâche en arrière-plan recalcule les instantanés de performance des enseignants.';
$string['tperf_freq_hourly'] = 'Toutes les heures';
$string['tperf_freq_every6h'] = 'Toutes les 6 heures';
$string['tperf_freq_daily'] = 'Quotidienne';
$string['tperf_freq_weekly'] = 'Hebdomadaire';
$string['tperf_schedule_hour'] = 'Heure d\'exécution de l\'instantané';
$string['tperf_schedule_hour_desc'] = 'Heure de la journée privilégiée (heure du serveur) pour les exécutions quotidiennes/hebdomadaires des instantanés.';
$string['tperf_max_log_lookback_days'] = 'Historique maximal des journaux (Jours)';
$string['tperf_max_log_lookback_days_desc'] = 'Limite supérieure en jours pour l\'analyse des journaux standard lors des requêtes sur toute la période.';
$string['tperf_teacher_roles'] = 'Rôles d\'enseignant à suivre';
$string['tperf_teacher_roles_desc'] = 'Sélectionnez les rôles Moodle inclus dans l\'Analytique de Performance des Enseignants.';
$string['tperf_delay_mode'] = 'Règle de retard de notation';
$string['tperf_delay_mode_desc'] = 'Choisissez comment les remises en attente non notées sont classées comme en retard.';
$string['tperf_delay_mode_hybrid'] = 'SLA hybride (date limite de notation si définie, sinon heures SLA)';
$string['tperf_delay_mode_fixed_sla'] = 'Heures SLA fixes depuis la remise';
$string['tperf_delay_mode_duedate_only'] = 'Dates d\'échéance Moodle uniquement';
$string['tperf_sla_hours'] = 'Seuil SLA de notation (Heures)';
$string['tperf_sla_hours_desc'] = 'Nombre d\'heures après la remise de l\'étudiant avant que le travail non noté ne soit marqué en retard (par défaut : 72).';
$string['tperf_score_enabled'] = 'Activer le score de performance pondéré (0–100)';
$string['tperf_score_enabled_desc'] = 'Afficher un score de performance adaptatif de 0–100 selon les capacités à côté du badge d\'état.';
$string['tperf_weight_grading'] = 'Pondération : SLA et ponctualité de notation';
$string['tperf_weight_grading_desc'] = 'Poids relatif pour la ponctualité de la notation et le respect du SLA.';
$string['tperf_weight_forum'] = 'Pondération : Participation aux forums';
$string['tperf_weight_forum_desc'] = 'Poids relatif pour les discussions et réponses dans les forums.';
$string['tperf_weight_content'] = 'Pondération : Création de contenu';
$string['tperf_weight_content_desc'] = 'Poids relatif pour la création d\'activités et de ressources de cours (exclu pour les enseignants non éditeurs).';
$string['tperf_weight_presence'] = 'Pondération : Présence de l\'enseignant';
$string['tperf_weight_presence_desc'] = 'Poids relatif pour les jours d\'activité dans les cours.';
$string['tperf_weight_outcomes'] = 'Pondération : Résultats des étudiants';
$string['tperf_weight_outcomes_desc'] = 'Poids relatif pour les notes moyennes et les taux d\'achèvement des étudiants.';
$string['tperf_auto_remind_teachers'] = 'Étape 1 automatisée : Rappels aux enseignants';
$string['tperf_auto_remind_teachers_desc'] = 'Notifier automatiquement les enseignants lorsqu\'ils ont des éléments à noter en retard.';
$string['tperf_auto_admin_digest'] = 'Étape 2 automatisée : Synthèse d\'escalade pour les administrateurs';
$string['tperf_auto_admin_digest_desc'] = 'Envoyer une synthèse consolidée aux administrateurs/gestionnaires si la notation en retard reste non résolue après le délai de grâce.';
$string['tperf_escalation_grace_hours'] = 'Délai de grâce d\'escalade administrateur (Heures)';
$string['tperf_escalation_grace_hours_desc'] = 'Nombre d\'heures d\'attente après un rappel à un enseignant avant d\'escalader les retards non résolus aux administrateurs (par défaut : 24).';
$string['tperf_reminder_cooldown_hours'] = 'Délai minimal entre rappels (Heures)';
$string['tperf_reminder_cooldown_hours_desc'] = 'Nombre minimal d\'heures entre deux notifications pour le même retard de cours (par défaut : 48).';

// UI Strings.
$string['tperf_title'] = 'Analytique de Performance des Enseignants';
$string['tperf_recalculate_now'] = 'Recalculer maintenant';
$string['tperf_export_csv'] = 'Exporter CSV';
$string['tperf_empty_snapshot_title'] = 'Aucun instantané de performance n\'a encore été généré.';
$string['tperf_empty_snapshot_desc'] = 'Cliquez sur Calculer maintenant pour calculer les premiers indicateurs de performance des enseignants.';
$string['tperf_calculate_now'] = 'Calculer maintenant';
$string['tperf_date_range'] = 'Période';
$string['tperf_window_7d'] = '7 derniers jours';
$string['tperf_window_30d'] = '30 derniers jours';
$string['tperf_window_90d'] = '90 derniers jours';
$string['tperf_window_all'] = 'Toute la période';
$string['tperf_window_custom'] = 'Période personnalisée';
$string['tperf_date_from'] = 'Du';
$string['tperf_date_to'] = 'Au';
$string['tperf_all_categories'] = 'Toutes les catégories';
$string['tperf_all_courses'] = 'Tous les cours';
$string['tperf_status'] = 'État';
$string['tperf_status_all'] = 'Tous les états';
$string['tperf_status_on_track'] = 'Dans les délais';
$string['tperf_status_needs_attention'] = 'À surveiller';
$string['tperf_status_delayed'] = 'En retard';
$string['tperf_search_teacher'] = 'Rechercher un enseignant';
$string['tperf_search_placeholder'] = 'Nom ou courriel...';
$string['tperf_active_courses_only'] = 'Cours actifs uniquement';
$string['tperf_kpi_teachers'] = 'Enseignants';
$string['tperf_kpi_graded'] = 'Notés (Devoir + Test)';
$string['tperf_kpi_pending'] = 'En attente';
$string['tperf_kpi_delayed'] = 'En retard / Échus';
$string['tperf_kpi_turnaround'] = 'Délai moyen';
$string['tperf_chart_grading'] = 'Notés vs En attente et En retard (Top 10)';
$string['tperf_chart_mix'] = 'Répartition des activités des enseignants';
$string['tperf_chart_trend'] = 'Tendance hebdomadaire d\'activité';
$string['tperf_col_teacher'] = 'Enseignant';
$string['tperf_col_graded'] = 'Notés';
$string['tperf_col_turnaround'] = 'Délai';
$string['tperf_col_backlog'] = 'En attente / En retard';
$string['tperf_col_forums'] = 'Forums (D/R)';
$string['tperf_col_created'] = 'Créés';
$string['tperf_col_presence'] = 'Présence';
$string['tperf_col_outcomes'] = 'Résultats';
$string['tperf_col_status'] = 'État / Score';
$string['tperf_col_actions'] = 'Actions';
$string['tperf_no_teachers'] = 'Aucun enseignant ne correspond aux filtres sélectionnés.';
$string['tperf_last_updated'] = 'Dernière mise à jour';
$string['tperf_never_calculated'] = 'Pas encore calculé';
$string['tperf_recalculate_success'] = 'Les instantanés de performance des enseignants ont été recalculés.';
$string['tperf_recalculate_busy'] = 'Un calcul d\'instantané est déjà en cours. Veuillez réessayer dans quelques instants.';
$string['tperf_detail_title'] = 'Détails de performance de l\'enseignant';
$string['tperf_course_breakdown'] = 'Répartition par cours';
$string['tperf_pending_items_list'] = 'Éléments à noter en attente et en retard';
$string['tperf_no_pending_items'] = 'Aucun élément en attente de notation trouvé pour cet enseignant.';
$string['tperf_open_grading'] = 'Noter';
$string['tperf_details'] = 'Détails';
$string['tperf_remind'] = 'Rappeler';
$string['tperf_remind_title'] = 'Envoyer un rappel de notation';
$string['tperf_remind_subject'] = 'Objet';
$string['tperf_remind_message'] = 'Message';
$string['tperf_send_reminder'] = 'Envoyer le rappel';
$string['tperf_remind_default_subject'] = 'Rappel de notation : {$a} élément(s) en retard';
$string['tperf_remind_default_body'] = 'Bonjour {$a->fullname},

Vous avez actuellement {$a->count} élément(s) à noter en retard en attente de révision dans vos cours. Veuillez consulter votre file de notation dès que possible.

Merci.';
$string['tperf_remind_sent'] = 'Notification de rappel envoyée à l\'enseignant.';
$string['tperf_auto_reminder_subject'] = 'Action requise : {$a} élément(s) à noter en retard';
$string['tperf_auto_reminder_body'] = 'Bonjour {$a->fullname},

Vous avez actuellement {$a->count} élément(s) à noter en retard dans les cours suivants :
{$a->courses}

Veuillez les examiner et les noter ici : {$a->url}';
$string['tperf_admin_digest_subject'] = 'Escalade de performance des enseignants : {$a} file(s) en retard non résolue(s)';
$string['tperf_admin_digest_body'] = 'Les {$a->count} file(s) de cours d\'enseignants suivantes restent en retard après le délai de grâce configuré :
{$a->items}

Voir l\'Analytique de Performance des Enseignants : {$a->url}';

// Privacy Metadata.
$string['privacy:metadata:tperf'] = 'Indicateurs précalculés de performance des enseignants par cours et période.';
$string['privacy:metadata:tperf:userid'] = 'L\'identifiant de l\'enseignant.';
$string['privacy:metadata:tperf:courseid'] = 'L\'identifiant du cours.';
$string['privacy:metadata:tperf:windowkey'] = 'La clé de période (7d, 30d, 90d ou all).';
$string['privacy:metadata:tperf:perf_score'] = 'Score de performance calculé (0-100).';
$string['privacy:metadata:tperf:health_status'] = 'État de performance calculé.';
$string['privacy:metadata:tperf:timecalculated'] = 'Horodatage du calcul de l\'instantané.';
$string['privacy:metadata:tpalert'] = 'Suit les notifications de rappel SLA et les escalades pour notation en retard.';
$string['privacy:metadata:tpalert:teacherid'] = 'L\'identifiant de l\'enseignant.';
$string['privacy:metadata:tpalert:courseid'] = 'L\'identifiant du cours.';
$string['privacy:metadata:tpalert:delayed_count'] = 'Nombre d\'éléments en retard détectés.';
$string['privacy:metadata:tpalert:teacher_notified_at'] = 'Horodatage de la dernière notification envoyée à l\'enseignant.';
$string['privacy:metadata:tpalert:admin_escalated_at'] = 'Horodatage de l\'escalade du retard vers les administrateurs.';

// Additional security and privacy metadata strings.
$string['error_magic_report_failed'] = 'Impossible d\'exécuter le rapport. Veuillez vérifier votre demande et réessayer.';
$string['error_webhook_https_required'] = 'L\'URL du webhook doit utiliser HTTPS lorsqu\'un jeton d\'authentification est configuré.';
$string['privacy:metadata:n8n:fullname'] = 'Le nom complet de l\'étudiant inclus dans l\'alerte du webhook.';
$string['privacy:metadata:n8n:email'] = 'L\'adresse e-mail de l\'étudiant incluse dans l\'alerte du webhook.';
$string['privacy:metadata:n8n:username'] = 'Le nom d\'utilisateur de l\'étudiant inclus dans l\'export du webhook.';
$string['privacy:metadata:n8n:grades'] = 'Données de notes de cours transmises à des fins d\'analyse ou de notification.';
$string['privacy:metadata:n8n:triggered_by'] = 'Le nom complet de l\'utilisateur qui a déclenché l\'envoi manuel du webhook.';
$string['privacy:metadata:ai_provider:fullname'] = 'Le nom complet de l\'étudiant inclus dans l\'invite d\'analyse des notes.';
