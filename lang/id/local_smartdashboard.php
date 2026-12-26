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
 * Indonesian language strings for Smart Dashboard.
 *
 * @package     local_smartdashboard
 * @copyright   2026 Mohammad Nabil <mohammad@smartlearn.education>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['pluginname'] = 'Dasbor Cerdas';
$string['smartdashboard:view'] = 'Lihat Dasbor Cerdas';
$string['mycourses'] = 'Kursus Saya';
$string['nocourses'] = 'Anda belum mengajar kursus apa pun.';
$string['gotocourse'] = 'Buka Kursus';
$string['students'] = 'siswa';
$string['enrollments'] = 'Pendaftaran';
$string['activities'] = 'Aktivitas';
$string['needsgrading'] = 'Pengajuan yang perlu dinilai';
$string['section_overview'] = 'Ringkasan';
$string['section_grading'] = 'Penilaian';
$string['section_progress'] = 'Kemajuan Siswa';
$string['section_analytics'] = 'Analitik';
$string['section_settings'] = 'Pengaturan';

// Student Dashboard Settings.
$string['student_icons_heading'] = 'Ikon Dasbor Siswa';
$string['student_icons_desc'] = 'Konfigurasikan ikon yang ditampilkan pada banner selamat datang di dasbor siswa.';
$string['icon_heading'] = 'Ikon {$a}';
$string['icon_name'] = 'Nama Ikon';
$string['icon_class'] = 'Kelas Ikon (FontAwesome)';
$string['icon_class_desc'] = 'cth. "fa-book", "fa-graduation-cap"';
$string['icon_url'] = 'URL Tautan';
$string['welcomebackstudent'] = 'Selamat datang kembali, {$a}!';

// Dashboard Replacement Settings.
$string['redirect_heading'] = 'Penggantian Dasbor';
$string['redirect_desc'] = 'Konfigurasikan apakah Dasbor Cerdas menggantikan dasbor bawaan Moodle untuk peran tertentu.';
$string['enabledirect'] = 'Aktifkan Penggantian Dasbor';
$string['enabledirect_desc'] = 'Jika diaktifkan, pengguna dengan peran yang dipilih yang mengunjungi dasbor bawaan akan dialihkan ke sini.';
$string['redirectroles'] = 'Peran yang Dialihkan';
$string['redirectroles_desc'] = 'Pilih peran yang harus dialihkan ke Dasbor Cerdas. Pengguna dengan SALAH SATU peran ini dalam konteks APA PUN akan terpengaruh.';
$string['redirectadmins'] = 'Alihkan Administrator Situs';
$string['redirectadmins_desc'] = 'Apakah Administrator Situs juga harus dialihkan?';

// Appearance Settings.
$string['appearance_heading'] = 'Tampilan';
$string['appearance_desc'] = 'Sesuaikan tampilan visual Dasbor Cerdas.';
$string['thememode'] = 'Mode Warna';
$string['thememode_desc'] = 'Pilih mode warna untuk dasbor. Gunakan "Terang" jika tema Moodle Anda berlatar belakang terang, atau "Gelap" untuk situs bertema gelap.';
$string['thememode_dark'] = 'Mode Gelap';
$string['thememode_light'] = 'Mode Terang';
$string['todays_agenda'] = 'Agenda Hari Ini';
$string['payment_calc_mode'] = 'Mode Perhitungan Pembayaran';
$string['payment_calc_mode_desc'] = 'Pilih cara analitik pembayaran menghitung pendapatan dan jumlah siswa.';
$string['save_settings'] = 'Simpan Pengaturan';
$string['latest_announcements'] = 'Pengumuman Terbaru';
$string['dont_show_again'] = 'Jangan tampilkan ini lagi';
$string['close'] = 'Tutup';
$string['magic_reports_title'] = 'Laporan Ajaib (Analisis AI)';
$string['magic_reports_desc'] = 'Ajukan pertanyaan tentang data Anda dalam bahasa sehari-hari, dan AI akan menghasilkan laporan untuk Anda.';
$string['saved_reports'] = 'Laporan Tersimpan';
$string['loading'] = 'Memuat...';
$string['ask_a_question'] = 'Ajukan pertanyaan';
$string['generate'] = 'Hasilkan';
$string['result'] = 'Hasil';
$string['save_report'] = 'Simpan Laporan';
$string['assignments_needing_grading'] = 'Tugas yang Perlu Dinilai';
$string['student_welcome_sub'] = 'Berikut adalah kemajuan dan sumber belajar Anda.';
$string['welcome_back'] = 'Selamat datang kembali!';
$string['teacher_welcome_sub'] = 'Berikut adalah kursus yang Anda ajar. Pantau kemajuan siswa, penilaian, dan wawasan keterlibatan.';
$string['parent_welcome_sub'] = 'Di sini Anda dapat memantau kemajuan dan aktivitas bimbingan Anda.';
$string['parent_mentees_title'] = 'Bimbingan Anda';
$string['parent_overall_performance'] = 'Kinerja Keseluruhan';
$string['parent_upcoming_deadlines'] = 'Tenggat Waktu Mendatang';
$string['parent_recent_results'] = 'Hasil Terbaru';
$string['parent_no_data'] = 'Tidak ada data yang tersedia';
$string['parent_view_calendar'] = 'Lihat Kalender';
$string['parent_average_grade'] = 'Nilai Rata-rata';
$string['saving'] = 'Menyimpan...';
$string['filter_by_cat'] = 'Filter berdasarkan Kategori';
$string['select_category'] = 'Pilih kategori...';
$string['show_courses'] = 'Tampilkan Kursus';
$string['total_enrollments'] = 'Total Pendaftaran';
$string['direct_sum'] = 'Jumlah Langsung';
$string['unique_students'] = 'Siswa Unik';
$string['subcategories'] = 'Subkategori';
$string['courses'] = 'Kursus';
$string['select_category_to_view'] = 'Silakan pilih kategori dan klik "Tampilkan Kursus" untuk melihat data.';
$string['select_category_to_filter'] = 'Pilih kategori tertentu untuk memfilter hasil.';
$string['no_courses_found'] = 'Tidak ditemukan kursus yang cocok dengan pilihan Anda.';
$string['dashboard'] = 'Dasbor';
$string['overview'] = 'Ringkasan';
$string['risk'] = 'Detail Risiko';
$string['detailed'] = 'Terperinci';
$string['grades_overview'] = 'Ringkasan Nilai';
$string['payments'] = 'Pembayaran';
$string['magic_reports'] = 'Laporan Ajaib';
$string['payment_analytics'] = 'Analitik Pembayaran';
$string['time_range'] = 'Rentang Waktu';
$string['all_time'] = 'Sepanjang Waktu';
$string['today'] = 'Hari Ini';
$string['past_7_days'] = '7 Hari Terakhir';
$string['past_30_days'] = '30 Hari Terakhir';
$string['past_year'] = 'Tahun Terakhir';
$string['custom_range'] = 'Rentang Kustom';
$string['from'] = 'Dari';
$string['to'] = 'Sampai';
$string['category'] = 'Kategori';
$string['system_analytics'] = 'Analitik Sistem';
$string['student_grades_will_appear'] = 'Nilai siswa akan muncul di sini.';
$string['no_pending_tasks'] = 'Anda tidak memiliki tugas tertunda atau rencana belajar adaptif untuk hari ini.';
$string['caught_up'] = 'Semua tugas Anda sudah selesai!';
$string['due_today'] = 'Jatuh Tempo Hari Ini';
$string['go_to_course'] = 'Buka Kursus';
$string['role_student'] = 'Siswa';
$string['role_teacher'] = 'Pengajar';
$string['role_parent'] = 'Orang Tua';
$string['parent_terminology'] = 'Terminologi Orang Tua';
$string['parent_terminology_desc'] = 'Pilih istilah yang digunakan untuk menggambarkan peran Orang Tua/Mentor di dasbor.';
$string['term_parent'] = 'Orang Tua';
$string['term_mentor'] = 'Mentor';
$string['term_partner'] = 'Mitra';
$string['term_supervisor'] = 'Pengawas Akademik';
$string['term_guardian'] = 'Wali';
$string['term_sponsor'] = 'Sponsor';

// Privacy API Strings — Reports table.
$string['privacy:metadata:reports'] = 'Laporan kustom tersimpan yang dihasilkan oleh AI yang dibuat oleh pengguna.';
$string['privacy:metadata:reports:userid'] = 'Pengguna yang membuat laporan.';
$string['privacy:metadata:reports:title'] = 'Nama laporan yang disimpan.';
$string['privacy:metadata:reports:description'] = 'Deskripsi opsional atau prompt AI asli.';
$string['privacy:metadata:reports:sql_query'] = 'Kueri SQL yang dihasilkan untuk laporan.';
$string['privacy:metadata:reports:timecreated'] = 'Waktu laporan dibuat.';
$string['privacy:metadata:reports:timemodified'] = 'Waktu laporan terakhir diubah.';
$string['privacy:metadata:preference:dismissed_announcements'] = 'Menyimpan ID pengumuman dasbor yang telah ditutup oleh pengguna.';

// Privacy API Strings — Risk table.
$string['privacy:metadata:risk'] = 'Snapshot skor siswa berisiko yang dihitung setiap hari oleh mesin risiko.';
$string['privacy:metadata:risk:userid'] = 'Siswa yang risikonya dievaluasi.';
$string['privacy:metadata:risk:courseid'] = 'Konteks kursus untuk evaluasi risiko.';
$string['privacy:metadata:risk:riskscore'] = 'Skor risiko yang dihitung (0-100).';
$string['privacy:metadata:risk:risklevel'] = 'Klasifikasi risiko (rendah, sedang, atau tinggi).';
$string['privacy:metadata:risk:timecreated'] = 'Waktu snapshot risiko dihitung.';

// Privacy API Strings — n8n external data link.
$string['privacy:metadata:n8n'] = 'Data siswa berisiko dapat dikirim ke webhook alur kerja n8n eksternal yang dikonfigurasikan oleh administrator.';
$string['privacy:metadata:n8n:userid'] = 'ID pengguna dari siswa yang berisiko.';
$string['privacy:metadata:n8n:courseid'] = 'ID kursus yang terkait dengan peringatan risiko.';
$string['privacy:metadata:n8n:riskscore'] = 'Skor risiko yang dikirim ke webhook eksternal.';

// Privacy API Strings — AI Grades table.
$string['privacy:metadata:ai_grades'] = 'Riwayat analisis AI dan umpan balik untuk nilai siswa.';
$string['privacy:metadata:ai_grades:userid'] = 'Siswa yang nilainya dianalisis.';
$string['privacy:metadata:ai_grades:report_html'] = 'HTML umpan balik dan rekomendasi yang dihasilkan oleh AI.';
$string['privacy:metadata:ai_grades:timecreated'] = 'Stempel waktu saat analisis dibuat.';

// At-Risk Student Alert System.
$string['task_calculate_risk'] = 'Hitung skor siswa berisiko';
$string['risk_heading'] = 'Peringatan Siswa Berisiko';
$string['risk_heading_desc'] = 'Konfigurasikan sistem peringatan dini siswa berisiko. Mesin risiko berjalan setiap hari dan memberi skor pada setiap siswa berdasarkan kriteria berbobot di bawah ini. Pengajar secara otomatis diberi tahu ketika seorang siswa menjadi berisiko tinggi.';
$string['n8n_webhook_url'] = 'URL Webhook n8n';
$string['n8n_webhook_url_desc'] = 'URL ke webhook alur kerja n8n Anda untuk mengirimkan data siswa berisiko.';
$string['n8n_webhook_token'] = 'Token Webhook n8n';
$string['n8n_webhook_token_desc'] = 'Token Bearer opsional untuk autentikasi dengan webhook n8n Anda.';
$string['risk_max_inactive_days'] = 'Hari tidak aktif maksimal';
$string['risk_max_inactive_days_desc'] = 'Jumlah hari tidak aktif sebelum skor risiko login mencapai 100%. Standar: 14 hari.';
$string['risk_weight_login'] = 'Bobot: Keterbaruan login';
$string['risk_weight_completion'] = 'Bobot: Penyelesaian kursus';
$string['risk_weight_grade'] = 'Bobot: Nilai kursus';
$string['risk_weight_overdue'] = 'Bobot: Aktivitas terlambat';
$string['risk_weight_adaptiveplan'] = 'Bobot: Kepatuhan rencana adaptif';
$string['risk_weight_desc'] = 'Bobot relatif untuk kriteria ini (nilai dinormalisasi menjadi 100%). Standar: 20.';
$string['risk_weight_adaptiveplan_desc'] = 'Bobot relatif untuk kepatuhan rencana adaptif. Didistribusikan ulang secara otomatis jika mod_adaptiveplan tidak diinstal. Standar: 20.';
$string['risk_alert_subject'] = 'Peringatan Berisiko: {$a} membutuhkan perhatian';
$string['risk_alert_body'] = 'Siswa {$a->studentname} telah ditandai sebagai berisiko dalam kursus "{$a->coursename}" dengan skor risiko {$a->riskscore}%.

Silakan periksa kemajuan siswa ini dan pertimbangkan untuk menghubunginya guna memberikan bantuan.

Lihat dasbor untuk detail lebih lanjut.';
$string['risk_alert_body_html'] = '<p><strong>Siswa {$a->studentname}</strong> telah ditandai sebagai <span style="color:#dc3545;font-weight:bold;">berisiko</span> dalam kursus "<strong>{$a->coursename}</strong>" dengan skor risiko <strong>{$a->riskscore}%</strong>.</p><p>Silakan periksa kemajuan siswa ini dan pertimbangkan untuk menghubunginya guna memberikan bantuan.</p>';
$string['risk_alert_small'] = '{$a->studentname} berisiko di {$a->coursename}';
$string['risk_level_low'] = 'Sesuai Jalur';
$string['risk_level_medium'] = 'Perlu Dipantau';
$string['risk_level_high'] = 'Berisiko';
$string['risk_score'] = 'Skor Risiko';
$string['risk_no_data'] = 'Data risiko belum tersedia. Sistem menghitung skor risiko setiap hari.';
$string['messageprovider:risk_alert'] = 'Pemberitahuan siswa berisiko';

// Subplugin definition strings
$string['subplugintype_smartdashboardrule'] = 'Aturan Risiko Dasbor Cerdas';
$string['subplugintype_smartdashboardrule_plural'] = 'Aturan-aturan Risiko Dasbor Cerdas';

// Mobile App Support.
$string['mobile_no_data'] = 'Tidak ada data yang tersedia. Tarik ke bawah untuk memuat ulang.';
$string['at_risk_students'] = 'Siswa Berisiko';
$string['risk_high'] = 'Risiko Tinggi';
$string['risk_medium'] = 'Risiko Sedang';
$string['risk_low'] = 'Risiko Rendah';
$string['grading_pending'] = 'Menunggu Penilaian';
$string['total_students'] = 'Total Siswa';
$string['total_courses'] = 'Total Kursus';
$string['due_date'] = 'Batas Waktu';

// Error messages (Issue 8: replacing hard-coded strings).
$string['error_access_denied'] = 'Akses ditolak';
$string['error_webhook_not_configured'] = 'URL Webhook n8n belum dikonfigurasi.';
$string['error_invalid_json'] = 'Muatan JSON tidak valid.';
$string['error_invalid_action'] = 'Tindakan tidak valid';
$string['error_n8n_error'] = 'Kesalahan n8n: {$a}';
$string['success_data_sent'] = 'Data berhasil dikirim ke n8n!';
$string['student_count_display'] = 'Tampilan jumlah siswa';

// Strings for overview tooltips.
$string['direct_sum_tooltip'] = 'Jumlah siswa di semua kursus (termasuk duplikat)';
$string['unique_students_tooltip'] = 'Jumlah siswa unik (tanpa duplikat)';

// Strings for magic reports.
$string['magic_prompt_placeholder'] = 'cth. Tampilkan 5 kursus dengan tingkat penyelesaian terendah...';
$string['magic_ai_description'] = 'Menggunakan AI untuk menerjemahkan bahasa alami ke dalam kueri SQL.';
$string['show_generated_sql'] = 'Tampilkan SQL yang dihasilkan';

// Chart title strings for payment analytics.
$string['chart_revenue_distribution'] = 'Distribusi Pendapatan';
$string['chart_students_revenue_category'] = 'Siswa & Pendapatan per Kategori';

// Student Overview strings.
$string['student_my_courses'] = 'Kursus Saya';
$string['student_upcoming_deadlines'] = 'Tenggat Waktu Mendatang';
$string['student_my_grades'] = 'Nilai Saya';
$string['student_overall_average'] = 'Rata-rata Keseluruhan';
$string['student_complete'] = 'selesai';
$string['student_no_deadlines'] = 'Tidak ada tenggat waktu mendatang — semua tugas Anda telah selesai!';
$string['student_no_grades'] = 'Belum ada nilai yang tersedia.';
$string['student_no_courses'] = 'Anda belum terdaftar dalam kursus apa pun.';
$string['student_no_progress'] = 'Tidak dilacak';
$string['student_due_soon'] = 'Dalam {$a} hari';
$string['student_view_course'] = 'Lihat Kursus';
$string['student_course_progress'] = 'Kemajuan Kursus';
$string['student_active_courses'] = 'Kursus Aktif';
$string['student_next_deadline'] = 'Tenggat Waktu Berikutnya';
$string['student_recent_feedback'] = 'Umpan Balik Terbaru';
$string['student_no_feedback'] = 'Belum ada umpan balik terbaru yang tersedia.';
$string['student_none'] = 'Tidak ada';
$string['student_my_badges'] = 'Lencana Terbaru Saya';
$string['student_no_badges'] = 'Anda belum mendapatkan lencana apa pun. Teruslah berusaha!';

// Strings ported from report_studentgrades.
$string['studentgrades:view'] = 'Lihat laporan nilai kursus siswa';
$string['studentgrades:viewall'] = 'Lihat laporan nilai kursus semua pengguna';
$string['selectuser'] = 'Pilih pengguna';
$string['exporthtml'] = 'Ekspor sebagai HTML';
$string['includedescription'] = 'Sertakan Deskripsi';
$string['nousers'] = 'Pengguna tidak ditemukan';
$string['student_nocourses'] = 'Siswa tidak terdaftar dalam kursus apa pun';
$string['user'] = 'Siswa';
$string['reportdate'] = 'Tanggal laporan';
$string['coursename'] = 'Kursus';
$string['gradeitem'] = 'Item penilaian';
$string['grade'] = 'Nilai';
$string['range'] = 'Rentang';
$string['percentage'] = 'Persentase';
$string['total'] = 'Total';
$string['coursetotal'] = 'Total Kursus';
$string['overallsummary'] = 'Ringkasan Keseluruhan';
$string['totalcourses'] = 'Total Kursus';
$string['viewmygrades'] = 'Lihat Nilai Saya';
$string['exportmygrades'] = 'Ekspor Nilai Saya';
// Added for marketplace compliance
$string['nocontenttoexport'] = 'Tidak ada konten untuk diekspor.';
$string['filtergrades'] = 'Filter Nilai';
$string['allcourses'] = 'Semua Kursus';
$string['categorysearch'] = 'Kategori / Cari';
$string['typetofilter'] = 'Ketik untuk memfilter...';
$string['analyzeandemail'] = 'Analisis & Kirim Email ke Saya';
$string['dailylimitreached'] = 'Batas harian tercapai. Harap tunggu {$a} menit sebelum membuat analisis baru.';
$string['viewanalysisnow'] = 'Lihat Analisis Sekarang';
$string['generatinganalysis'] = 'Menghasilkan Analisis...';
$string['talkingtocoreai'] = 'Menghubungi AI Moodle...';
$string['aianalysisresult'] = 'Hasil Analisis AI';
$string['downloadpdf'] = 'Unduh PDF';
$string['communicationerror'] = 'Kesalahan Komunikasi';
$string['analysishistory'] = 'Riwayat Analisis';
$string['defaultprompt'] = 'Anda adalah asisten AI pendidikan. Analisis data kinerja siswa berikut ini. Data tersebut mencakup deskripsi kursus, aktivitas, nilai maksimal, nilai siswa, dan deskripsi aktivitas. Berikan analisis konstruktif mengenai kekuatan dan area perbaikan siswa berdasarkan data ini.';
$string['privacy:metadata:userid'] = 'ID pengguna.';
$string['privacy:metadata:grades'] = 'Data nilai pengguna.';
$string['privacy:metadata:n8n_webhook_summary'] = 'Data nilai dikirim ke webhook n8n untuk analisis AI.';
$string['permissiondenied'] = 'Izin Ditolak. Anda masuk sebagai ID Pengguna: {$a->currentuserid} tetapi meminta data untuk ID Pengguna: {$a->userid}. Diperlukan izin yang sesuai atau akun orang tua yang terhubung.';
$string['airesponsesuccessnocontent'] = 'Respons AI berhasil tetapi tidak ada konten. Data mentah: {$a}';
$string['aiprovidererror'] = 'Kesalahan Penyedia AI: {$a}';
$string['errorinitializingai'] = 'Kesalahan saat menginisialisasi tindakan AI: {$a}';
$string['aimockresponse'] = 'Respons Sistem AI: Halo! Saya telah menerima pesan Anda. (Kelas AI Moodle Core tidak terdeteksi, menampilkan respons simulasi)';
$string['generalerror'] = 'Kesalahan: {$a}';
$string['invalidaction'] = 'Tindakan tidak valid';
$string['success'] = 'Berhasil';
$string['unknownerror'] = 'Terjadi kesalahan yang tidak diketahui';
$string['aiconfigmissing'] = 'Konfigurasi AI (URL Webhook) tidak ditemukan dalam pengaturan Laporan Nilai Siswa.';
$string['analysisrequestsent'] = 'Permintaan analisis berhasil dikirim!';
$string['failedtosenddata'] = 'Gagal mengirim data. Kode HTTP: {$a->code} Respons: {$a->response}';
// Color Settings
$string['colorsettings'] = 'Pengaturan Warna';
$string['colorsettingsdesc'] = 'Sesuaikan warna yang digunakan dalam laporan nilai ekspor HTML. Pengaturan ini memungkinkan Anda menyesuaikan dengan merek institusi Anda dan meningkatkan aksesibilitas visual.';
// Header Colors
$string['headerprimarycolor'] = 'Warna Utama Header';
$string['headerprimarycolordesc'] = 'Warna utama untuk latar belakang gradien header laporan';
$string['headersecondarycolor'] = 'Warna Sekunder Header';
$string['headersecondarycolordesc'] = 'Warna sekunder untuk latar belakang gradien header laporan';
$string['headertextcolor'] = 'Warna Teks Header';
$string['headertextcolordesc'] = 'Warna teks untuk header laporan';
// Grade Performance Colors
$string['gradeexcellentcolor'] = 'Warna Nilai Sangat Baik';
$string['gradeexcellentcolordesc'] = 'Warna untuk indikator kinerja nilai sangat baik';
$string['gradegoodcolor'] = 'Warna Nilai Baik';
$string['gradegoodcolordesc'] = 'Warna untuk indikator kinerja nilai baik';
$string['gradeaveragecolor'] = 'Warna Nilai Cukup';
$string['gradeaveragecolordesc'] = 'Warna untuk indikator kinerja nilai rata-rata/cukup';
$string['gradepoorcolor'] = 'Warna Nilai Kurang';
$string['gradepoorcolordesc'] = 'Warna untuk indikator kinerja nilai kurang';
// Table Colors
$string['tablebordercolor'] = 'Warna Batas Tabel';
$string['tablebordercolordesc'] = 'Warna untuk batas tabel dan pemisah sel';
$string['rowalternatecolor'] = 'Warna Baris Selang-Seling';
$string['rowalternatecolordesc'] = 'Warna latar belakang untuk baris tabel yang berselang-seling';
$string['rowhovercolor'] = 'Warna Baris Saat Disorot';
$string['rowhovercolordesc'] = 'Warna latar belakang saat mengarahkan kursor ke atas baris tabel';
// Category Colors
$string['categoryprimarycolor'] = 'Warna Utama Kategori';
$string['categoryprimarycolordesc'] = 'Warna utama untuk latar belakang gradien baris kategori';
$string['categorysecondarycolor'] = 'Warna Sekunder Kategori';
$string['categorysecondarycolordesc'] = 'Warna sekunder untuk latar belakang gradien baris kategori';
// Total Row Colors
$string['categorytotalprimarycolor'] = 'Warna Utama Total Kategori';
$string['categorytotalprimarycolordesc'] = 'Warna utama untuk latar belakang gradien baris total kategori';
$string['categorytotalsecondarycolor'] = 'Warna Sekunder Total Kategori';
$string['categorytotalsecondarycolordesc'] = 'Warna sekunder untuk latar belakang gradien baris total kategori';
$string['coursetotalprimarycolor'] = 'Warna Utama Total Kursus';
$string['coursetotalprimarycolordesc'] = 'Warna utama untuk latar belakang gradien baris total kursus';
$string['coursetotalsecondarycolor'] = 'Warna Sekunder Total Kursus';
$string['coursetotalsecondarycolordesc'] = 'Warna sekunder untuk latar belakang gradien baris total kursus';
// Grade Value Colors
$string['gradevaluecolor'] = 'Warna Teks Nilai Angka';
$string['gradevaluecolordesc'] = 'Warna teks untuk nilai angka';
$string['gradevaluebgcolor'] = 'Warna Latar Belakang Nilai Angka';
$string['gradevaluebgcolordesc'] = 'Warna latar belakang untuk sel nilai angka';
$string['percentagecolor'] = 'Warna Teks Persentase';
$string['percentagecolordesc'] = 'Warna teks untuk nilai persentase';
$string['percentagebgcolor'] = 'Warna Latar Belakang Persentase';
$string['percentagebgcolordesc'] = 'Warna latar belakang untuk sel persentase';
// AI Settings
$string['aisettings'] = 'Pengaturan Analisis AI';
$string['aisettingsdesc'] = 'Konfigurasikan integrasi dengan layanan AI eksternal melalui n8n.';
$string['enableemailanalysis'] = 'Aktifkan Analisis melalui Email';
$string['enableemailanalysisdesc'] = 'Izinkan pengguna meminta laporan analisis dikirimkan ke email mereka.';
$string['enableinstantanalysis'] = 'Aktifkan Analisis Instan';
$string['enableinstantanalysisdesc'] = 'Izinkan pengguna melihat laporan analisis secara instan di jendela modal.';
$string['webhookurl'] = 'URL Webhook n8n';
$string['webhookurldesc'] = 'URL webhook n8n yang akan memproses data nilai siswa.';
$string['token'] = 'Token Webhook n8n';
$string['tokendesc'] = 'Token aman untuk autentikasi dengan webhook n8n (dikirim dalam header).';
$string['aiprompt'] = 'Prompt Analisis AI';
$string['aipromptdesc'] = 'Prompt yang dikirim ke AI bersama dengan data siswa. Sesuaikan ini untuk mengubah nada atau fokus analisis.';
$string['aicooldown'] = 'Jeda Waktu Analisis (Menit)';
$string['aicooldowndesc'] = 'Waktu minimum dalam hitungan menit antara permintaan analisis untuk penghematan data penting. Atur ke 0 untuk menonaktifkan.';
// Reset Information
$string['resetcolorsheading'] = 'Atur Ulang Warna';
$string['resetcolorsdesc'] = 'Untuk mengatur ulang semua warna ke nilai standarnya, kosongkan setiap bidang warna dan simpan pengaturan. Plugin akan secara otomatis menggunakan skema warna default.';

// Student sidebar widget sections.
$string['grades_summary'] = 'Ringkasan Nilai';
$string['study_activity'] = 'Aktivitas Belajar';
$string['past_7_days_actions'] = '7 Hari Terakhir (Aktivitas Belajar)';
$string['actions_count'] = '{$a} aktivitas';
$string['day_streak'] = 'Beruntun {$a} Hari';
$string['consecutive_days_active'] = 'Aktif {$a} hari berturut-turut';

// Pengaturan Item Sidebar Kustom.
$string['custom_sidebar_heading'] = 'Item Sidebar Kustom';
$string['custom_sidebar_desc'] = 'Tambahkan tautan navigasi kustom ke sidebar Smart Dashboard di atas Pengaturan.';
$string['custom_sidebar_count'] = 'Jumlah item sidebar kustom';
$string['custom_sidebar_count_desc'] = 'Pilih berapa banyak slot sidebar kustom yang ditampilkan di bawah (0 hingga 20). Simpan perubahan untuk menampilkan atau menyembunyikan slot.';
$string['custom_sidebar_item_heading'] = 'Item Sidebar Kustom {$a}';
$string['custom_sidebar_enabled'] = 'Aktifkan item';
$string['custom_sidebar_enabled_desc'] = 'Hapus centang untuk menyembunyikan item ini sementara tanpa menghapus konfigurasinya.';
$string['custom_sidebar_name'] = 'Label Item';
$string['custom_sidebar_name_desc'] = 'Teks yang ditampilkan di navigasi sidebar. Mendukung filter multibahasa Moodle; kosongkan untuk melewati slot ini.';
$string['custom_sidebar_url'] = 'URL Tautan';
$string['custom_sidebar_url_desc'] = 'URL lengkap (https://...) atau jalur relatif Moodle (/calendar/view.php). Placeholder opsional: {userid}, {username}, {role}, {targetuserid}.';
$string['custom_sidebar_icon'] = 'Kelas Ikon (FontAwesome)';
$string['custom_sidebar_icon_desc'] = 'mis. "fa-link", "fa-book", "fa-external-link"';
$string['custom_sidebar_newtab'] = 'Buka di tab baru';
$string['custom_sidebar_newtab_desc'] = 'Jika diaktifkan, tautan ini akan terbuka di tab browser baru.';
$string['custom_sidebar_roles'] = 'Tampilan Terlihat';
$string['custom_sidebar_roles_desc'] = 'Pilih tampilan dasbor mana saja yang dapat melihat tautan sidebar kustom ini.';
$string['custom_sidebar_role_admin'] = 'Admin / Manajer';
$string['custom_sidebar_role_teacher'] = 'Pengajar';
$string['custom_sidebar_role_student'] = 'Siswa';


// Student Course Cards & Preferences.
$string['student_course_grade'] = 'Nilai Kursus';
$string['student_no_grade_yet'] = 'Belum ada nilai';
$string['student_progress_activities'] = 'Aktivitas';
$string['student_progress_sections'] = 'Bagian';
$string['student_see_more_dates'] = 'Lihat lainnya';
$string['student_show_less_dates'] = 'Tampilkan lebih sedikit';
$string['student_no_upcoming_deadlines'] = 'Tidak ada tenggat waktu mendatang';
$string['student_preferences_heading'] = 'Preferensi';
$string['student_preferences_desc'] = 'Sesuaikan tampilan kursus dan tenggat waktu mendatang di dasbor.';
$string['pref_course_due_limit'] = 'Tenggat Waktu Mendatang per Kartu Kursus';
$string['pref_course_due_limit_desc'] = 'Pilih jumlah tenggat waktu mendatang yang ditampilkan di setiap kartu kursus (1–50), atau pilih "Semua".';
$string['pref_course_due_count_label'] = 'Tanggal yang ditampilkan:';
$string['pref_course_due_all'] = 'Tampilkan semua tenggat waktu mendatang';
$string['save_preferences'] = 'Simpan Preferensi';
$string['privacy:metadata:preference:course_due_limit'] = 'Jumlah tenggat waktu mendatang pilihan pengguna di setiap kartu kursus.';

// Phase 3 Sub-phase 4: Synchronized language pack strings.
$string['access_expires_soon'] = 'Segera berakhir';
$string['action_acknowledge'] = 'Konfirmasi';
$string['action_approve'] = 'Setujui';
$string['action_decline'] = 'Tolak';
$string['action_reply'] = 'Balas';
$string['active_label'] = 'Aktif';
$string['ai_analysis_desc'] = 'Konfigurasikan pembuatan analisis nilai AI instan, batas waktu tunggu, dan instruksi prompt khusus.';
$string['ai_analysis_disabled'] = 'Analisis nilai AI instan dinonaktifkan oleh administrator situs Anda.';
$string['ai_not_configured'] = 'Tidak ada penyedia AI yang dikonfigurasi. Aktifkan Moodle Core AI (Administrasi Situs -> AI) atau pasang SmartLearn AI Hub.';
$string['all_currencies'] = 'Semua Mata Uang';
$string['all_mentees_overview'] = 'Semua Siswa Binaan (Ringkasan)';
$string['analytics_overview'] = 'Ringkasan Analitik';
$string['cachedef_catalog_courses'] = 'Revisi katalog kursus dan pengumuman situs';
$string['cachedef_payment_analytics'] = 'Agregasi analitik pembayaran';
$string['cachedef_student_summary'] = 'Ringkasan sesi dasbor siswa dan pengumuman';
$string['cachedef_system_analytics'] = 'Agregasi analitik sistem';
$string['cachedef_user_heatmap'] = 'Peta panas aktivitas 7 hari pengguna';
$string['catalog_all_categories'] = 'Semua Kategori';
$string['catalog_all_programs'] = 'Semua Program';
$string['catalog_all_subcategories'] = 'Semua Subkategori';
$string['catalog_all_teachers'] = 'Semua Pengajar';
$string['catalog_category_label'] = 'Kategori';
$string['catalog_clear_filters'] = 'Hapus Filter';
$string['catalog_explore_courses'] = 'Jelajahi Kursus';
$string['catalog_full_catalog'] = 'Katalog Lengkap';
$string['catalog_heading'] = 'Katalog Kursus';
$string['catalog_heading_desc'] = 'Konfigurasi katalog kursus yang ditampilkan di dasbor pengguna.';
$string['catalog_level2'] = 'Tingkat 2';
$string['catalog_level3'] = 'Tingkat 3';
$string['catalog_next_page'] = 'Berikutnya';
$string['catalog_no_courses_available'] = 'Saat ini tidak ada kursus yang tersedia di situs.';
$string['catalog_no_results'] = 'Tidak ada kursus yang sesuai dengan kriteria Anda';
$string['catalog_page_of'] = 'Halaman {$a->page} dari {$a->total}';
$string['catalog_pagination_aria'] = 'Paginasi katalog kursus';
$string['catalog_prev_page'] = 'Sebelumnya';
$string['catalog_program_label'] = 'Program';
$string['catalog_search_label'] = 'Cari';
$string['catalog_search_placeholder'] = 'Cari kursus...';
$string['catalog_showing_range'] = 'Menampilkan {$a->from}–{$a->to} dari {$a->total} kursus';
$string['catalog_teacher_label'] = 'Pengajar';
$string['compact_page_header'] = 'Header halaman ringkas';
$string['compact_page_header_desc'] = 'Sembunyikan header halaman asli Moodle di Smart Dashboard. Biarkan nonaktif untuk kompatibilitas penuh dengan tema Boost, Moove, RemUI, dan mb2nl.';
$string['course'] = 'Kursus';
$string['course_ends_countdown'] = 'Berakhir: {$a->date} ({$a->days} hari lagi)';
$string['course_ends_on'] = 'Berakhir: {$a}';
$string['course_ends_one_day'] = 'Berakhir: {$a} (1 hari lagi)';
$string['course_ends_today'] = 'Berakhir: {$a} (Hari ini)';
$string['course_enrolment_ended'] = 'Pendaftaran berakhir';
$string['course_expired_on'] = 'Kedaluwarsa pada {$a}';
$string['course_expiring_alert_desc'] = 'Anda memiliki pendaftaran kursus yang mendekati kedaluwarsa. Harap selesaikan tugas sebelum akses berakhir.';
$string['course_expiring_alert_title'] = 'Akses Kursus Segera Berakhir';
$string['course_status_expired'] = 'Kedaluwarsa';
$string['courses_label'] = 'Kursus:';
$string['currency_filter'] = 'Mata Uang';
$string['date_range'] = 'Rentang Tanggal';
$string['days_label'] = 'hari';
$string['delete_report_confirm'] = 'Apakah Anda yakin ingin menghapus laporan "{$a}"?';
$string['delete_report_title'] = 'Hapus Laporan Tersimpan';
$string['details'] = 'Detail';
$string['due_soon_48h'] = 'jatuh tempo dalam 48 jam';
$string['exportcsv'] = 'Ekspor sebagai CSV';
$string['failing_courses'] = 'Kursus Tidak Lulus';
$string['filter_all'] = 'Semua Permintaan';
$string['filter_pending'] = 'Hanya Tertunda';
$string['grade_avg'] = 'Rata-rata Nilai:';
$string['grade_details'] = 'Detail Nilai';
$string['greeting_hi'] = 'Halo, {$a}';
$string['headermetrics_heading'] = 'Metrik Ringkasan Header';
$string['headermetrics_heading_desc'] = 'Konfigurasikan visibilitas kartu metrik banner atas (Rata-rata Nilai, Kursus Aktif, dan Runtunan).';
$string['interactions_7_days'] = 'Interaksi (7 Hari)';
$string['loading_absence_notices'] = 'Memuat pemberitahuan ketidakhadiran...';
$string['loading_parent_inquiries'] = 'Memuat pertanyaan orang tua...';
$string['mentee_grade_progression'] = 'Perkembangan Nilai Siswa Binaan';
$string['mentee_grade_progression_desc'] = 'Rata-rata kinerja nilai dari waktu ke waktu.';
$string['mentee_performance_comparison'] = 'Perbandingan Kinerja Siswa Binaan';
$string['mentees_enrolled'] = 'Siswa Binaan Terdaftar';
$string['multicurrency_notice'] = 'Beberapa mata uang terdeteksi. Pilih satu mata uang untuk membandingkan porsi pendapatan dan grafik secara akurat.';
$string['no_absences'] = 'Tidak ada permohonan ketidakhadiran untuk kursus Anda.';
$string['no_inquiries'] = 'Tidak ada pertanyaan orang tua yang ditemukan.';
$string['open_parentportal'] = 'Buka Portal Orang Tua Lengkap';
$string['parent'] = 'Orang Tua';
$string['parent_no_mentees'] = 'Saat ini tidak ada siswa binaan aktif yang tertaut ke akun Anda.';
$string['parent_requests'] = 'Permintaan Orang Tua';
$string['parent_requests_heading'] = 'Permintaan Orang Tua & Tinjauan Ketidakhadiran';
$string['partner_role_values'] = 'Nilai peran mitra';
$string['partner_role_values_desc'] = 'Nilai bidang profil dipisahkan koma yang dipetakan ke tampilan Mitra / Center-Partner saat bidang khusus dikonfigurasi.';
$string['payments_heading'] = 'Analitik Pembayaran & Pendapatan';
$string['payments_heading_desc'] = 'Konfigurasikan pelacakan pembayaran dan visibilitas tab analitik pendapatan di dasbor.';
$string['pdf_report_subtitle'] = 'Analisis Kinerja AI';
$string['percent_of_total'] = '% dari Total';
$string['privacy:metadata:ai_provider'] = 'Ringkasan kursus dan nilai siswa dapat dikirim ke penyedia AI yang dikonfigurasi saat analisis nilai diminta.';
$string['privacy:metadata:ai_provider:grades'] = 'Data ringkasan nilai kursus yang dikirim untuk pembuatan umpan balik AI.';
$string['privacy:metadata:ai_provider:userid'] = 'ID pengguna siswa yang nilainya dianalisis.';
$string['privacy:metadata:preference:last_ai_request'] = 'Stempel waktu permintaan analisis nilai AI terakhir pengguna untuk pembatasan laju.';
$string['privacy:metadata:preference:last_streak_date'] = 'Tanggal kalender terbaru yang dihitung dalam runtunan belajar pengguna.';
$string['privacy:metadata:preference:streak_count'] = 'Jumlah hari aktif berturut-turut pengguna saat ini.';
$string['privacy:metadata:preference:theme_mode'] = 'Mode tampilan Smart Dashboard yang dipilih pengguna (auto, light, atau dark).';
$string['program_courses'] = 'Kursus Program';
$string['reason'] = 'Alasan';
$string['reply_placeholder'] = 'Ketik tanggapan Anda kepada orang tua di sini...';
$string['reply_success'] = 'Balasan berhasil dikirim.';
$string['report_deleted_info'] = 'Laporan dihapus.';
$string['report_programreport'] = 'Laporan Program';
$string['report_saved_success'] = 'Laporan berhasil disimpan!';
$string['report_studentgrades'] = 'Matriks Nilai Siswa';
$string['request_success'] = 'Status permintaan berhasil diperbarui.';
$string['risk_high_threshold'] = 'Ambang Batas Risiko Tinggi (%)';
$string['risk_high_threshold_desc'] = 'Skor risiko minimum (0–100) untuk mengklasifikasikan siswa sebagai Risiko Tinggi (Berisiko). Default: 60.';
$string['risk_medium_threshold'] = 'Ambang Batas Risiko Sedang (%)';
$string['risk_medium_threshold_desc'] = 'Skor risiko minimum (0–100) untuk mengklasifikasikan siswa sebagai Risiko Sedang (Pantau). Default: 30.';
$string['role_adapter_desc'] = 'Secara default, Smart Dashboard hanya mengandalkan peran dan kapabilitas standar Moodle. Konfigurasikan bidang ini hanya jika situs Anda menyimpan petunjuk peran di bidang profil khusus.';
$string['role_adapter_heading'] = 'Adaptor Bidang Profil Peran Opsional';
$string['role_profile_field_shortname'] = 'Nama singkat bidang profil peran';
$string['role_profile_field_shortname_desc'] = 'Nama singkat bidang profil pengguna khusus opsional (misalnya main_role). Biarkan kosong untuk menonaktifkan.';
$string['save_report_title'] = 'Simpan Laporan Ajaib';
$string['save_report_title_label'] = 'Judul Laporan';
$string['section_progress_desc'] = 'Ringkasan kemajuan akademik siswa, indikator risiko, dan matriks kinerja di seluruh kursus Anda.';
$string['send_reply'] = 'Kirim Balasan';
$string['showcourseexpiry'] = 'Tampilkan tanggal berakhir kursus dan peringatan kedaluwarsa';
$string['showcourseexpiry_desc'] = 'Menampilkan tanggal kedaluwarsa/berakhir pendaftaran pada kartu kursus siswa dan banner peringatan saat mendekati batas waktu.';
$string['showheadermetrics'] = 'Tampilkan kartu metrik header';
$string['showheadermetrics_desc'] = 'Menampilkan kartu metrik ringkasan di banner dasbor atas. Jika dinonaktifkan, kartu akan disembunyikan sepenuhnya.';
$string['showpayments'] = 'Tampilkan pembayaran di navigasi dasbor';
$string['showpayments_desc'] = 'Menampilkan bagian Pembayaran di bilah sisi untuk administrator. Jika dinonaktifkan atau tidak ada akun pembayaran aktif, tab akan otomatis disembunyikan.';
$string['showsitecatalog'] = 'Tampilkan katalog kursus saat belum terdaftar';
$string['showsitecatalog_desc'] = 'Jika diaktifkan, siswa yang belum terdaftar di kursus mana pun akan melihat katalog "Jelajahi Kursus". Jika dinonaktifkan, pesan kosong akan ditampilkan.';
$string['smartdashboard:manageparentrequests'] = 'Setujui atau balas permintaan orang tua';
$string['smartdashboard:managesettings'] = 'Kelola pengaturan Smart Dashboard';
$string['smartdashboard:triggerwebhooks'] = 'Picu webhook otomatisasi eksternal';
$string['smartdashboard:usemagicreports'] = 'Gunakan Laporan Ajaib AI';
$string['smartdashboard:viewallusers'] = 'Lihat semua pengguna di Smart Dashboard';
$string['smartdashboard:viewparentrequests'] = 'Lihat permintaan orang tua dan pemberitahuan ketidakhadiran';
$string['status'] = 'Status';
$string['status_acknowledged'] = 'Dikonfirmasi';
$string['status_alert'] = 'Peringatan Status';
$string['status_approved'] = 'Disetujui';
$string['status_pending'] = 'Menunggu Balasan';
$string['status_rejected'] = 'Ditolak';
$string['status_replied'] = 'Dibalas';
$string['status_submitted'] = 'Sedang Ditinjau';
$string['streak_label'] = 'Runtunan:';
$string['student'] = 'Siswa';
$string['student_expired_courses'] = 'Kedaluwarsa';
$string['student_expiring_soon_courses'] = 'Segera Berakhir';
$string['student_no_active_courses'] = 'Saat ini tidak ada kursus aktif yang diikuti.';
$string['student_no_courses_desc'] = 'Setelah Anda terdaftar di kursus, kursus tersebut akan muncul di dasbor Anda.';
$string['student_no_expired_courses'] = 'Tidak ada kursus yang kedaluwarsa.';
$string['student_no_expiring_courses'] = 'Tidak ada kursus yang akan segera berakhir.';
$string['subject_mastery'] = 'Penguasaan Materi';
$string['subject_mastery_desc'] = 'Kekuatan di seluruh kategori.';
$string['tab_absences'] = 'Pemberitahuan Ketidakhadiran';
$string['tab_inquiries'] = 'Pertanyaan Orang Tua';
$string['teacher_notes_prompt'] = 'Catatan opsional untuk orang tua (mis. instruksi tugas susulan):';
$string['theme_mode_auto'] = 'Otomatis';
$string['theme_mode_dark'] = 'Gelap';
$string['theme_mode_desc'] = 'Pilih apakah Smart Dashboard mengikuti tema Moodle atau pengaturan OS secara otomatis, atau tetap dalam mode Terang atau Gelap.';
$string['theme_mode_label'] = 'Mode Tampilan Dasbor';
$string['theme_mode_light'] = 'Terang';
$string['theme_mode_switcher_aria'] = 'Pengalih skema warna dasbor';
$string['today_date'] = 'Hari ini: {$a}';
$string['total_revenue'] = 'Total Pendapatan';
$string['unknown'] = 'Tidak diketahui';
$string['view_detailed_grades_report'] = 'Lihat Laporan Nilai Lengkap';
$string['view_program_report'] = 'Lihat Laporan Program';

// Teacher Performance Analytics.
$string['section_teacher_performance'] = 'Kinerja Pengajar';
$string['smartdashboard:viewteacherperformance'] = 'Lihat Analitik Kinerja Pengajar';
$string['messageprovider:teacher_perf_reminder'] = 'Pengingat penilaian kinerja pengajar';
$string['messageprovider:teacher_perf_admin_digest'] = 'Ringkasan eskalasi kinerja pengajar untuk admin';
$string['task_calculate_teacher_performance'] = 'Hitung snapshot Analitik Kinerja Pengajar';
$string['task_send_teacher_perf_alerts'] = 'Kirim pengingat SLA & ringkasan eskalasi Kinerja Pengajar';
$string['tperf_heading'] = 'Analitik Kinerja Pengajar';
$string['tperf_heading_desc'] = 'Konfigurasikan pelacakan aktivitas pengajar, SLA keterlambatan penilaian, penjadwalan snapshot (<a href="{$a}">Tugas terjadwal</a>), dan peringatan eskalasi otomatis 2 tahap.';
$string['tperf_enabled'] = 'Aktifkan Analitik Kinerja Pengajar';
$string['tperf_enabled_desc'] = 'Tampilkan bagian Kinerja Pengajar kepada admin dan manajer dalam cakupan terkait.';
$string['tperf_allow_teacher_self_view'] = 'Izinkan pengajar melihat kinerja mereka sendiri';
$string['tperf_allow_teacher_self_view_desc'] = 'Tampilkan tampilan "Kinerja Saya" kepada pengajar yang hanya memuat kursus dan metrik mereka sendiri.';
$string['tperf_my_performance'] = 'Kinerja Saya';
$string['tperf_empty_snapshot_self_desc'] = 'Administrator Anda belum membuat snapshot kinerja awal.';
$string['tperf_data_mode'] = 'Mode Perhitungan Data';
$string['tperf_data_mode_desc'] = 'Snapshot Tersimpan membaca metrik yang sudah dihitung agar dimuat secara instan; SQL Langsung mengkueri data terbaru dengan cache MUC.';
$string['tperf_data_mode_snapshot'] = 'Snapshot Tersimpan (Disarankan)';
$string['tperf_data_mode_live'] = 'SQL Langsung Bertahap + Cache MUC';
$string['tperf_schedule_frequency'] = 'Frekuensi Jadwal Snapshot';
$string['tperf_schedule_frequency_desc'] = 'Seberapa sering tugas latar belakang menghitung ulang snapshot kinerja pengajar.';
$string['tperf_freq_hourly'] = 'Setiap jam';
$string['tperf_freq_every6h'] = 'Setiap 6 jam';
$string['tperf_freq_daily'] = 'Harian';
$string['tperf_freq_weekly'] = 'Mingguan';
$string['tperf_schedule_hour'] = 'Jam Eksekusi Snapshot';
$string['tperf_schedule_hour_desc'] = 'Jam pilihan (waktu server) untuk menjalankan snapshot Harian/Mingguan.';
$string['tperf_max_log_lookback_days'] = 'Batas Maksimum Penelusuran Log (Hari)';
$string['tperf_max_log_lookback_days_desc'] = 'Batas atas dalam hari untuk memindai log standar pada kueri Sepanjang Waktu.';
$string['tperf_teacher_roles'] = 'Peran Pengajar yang Dilacak';
$string['tperf_teacher_roles_desc'] = 'Pilih peran Moodle mana yang disertakan dalam Analitik Kinerja Pengajar.';
$string['tperf_delay_mode'] = 'Aturan Penilaian Terlambat';
$string['tperf_delay_mode_desc'] = 'Pilih bagaimana pengumpulan yang belum dinilai diklasifikasikan sebagai terlambat.';
$string['tperf_delay_mode_hybrid'] = 'SLA Hibrida (Tenggat penilaian jika diatur, jika tidak jam SLA)';
$string['tperf_delay_mode_fixed_sla'] = 'Jam SLA tetap sejak pengumpulan';
$string['tperf_delay_mode_duedate_only'] = 'Hanya tenggat waktu Moodle';
$string['tperf_sla_hours'] = 'Ambang SLA Penilaian (Jam)';
$string['tperf_sla_hours_desc'] = 'Jumlah jam setelah pengumpulan siswa sebelum tugas yang belum dinilai ditandai terlambat (default: 72).';
$string['tperf_score_enabled'] = 'Aktifkan Skor Kinerja Berbobot (0–100)';
$string['tperf_score_enabled_desc'] = 'Tampilkan skor kinerja adaptif berbasis kapabilitas (0–100) di samping lencana status kesehatan.';
$string['tperf_weight_grading'] = 'Bobot Skor: SLA & Ketepatan Penilaian';
$string['tperf_weight_grading_desc'] = 'Bobot relatif untuk ketepatan waktu penilaian dan kepatuhan SLA.';
$string['tperf_weight_forum'] = 'Bobot Skor: Keterlibatan Forum';
$string['tperf_weight_forum_desc'] = 'Bobot relatif untuk diskusi dan balasan forum.';
$string['tperf_weight_content'] = 'Bobot Skor: Pembuatan Konten';
$string['tperf_weight_content_desc'] = 'Bobot relatif untuk pembuatan aktivitas dan sumber belajar kursus (dikecualikan untuk pengajar tanpa hak sunting).';
$string['tperf_weight_presence'] = 'Bobot Skor: Kehadiran Pengajar';
$string['tperf_weight_presence_desc'] = 'Bobot relatif untuk jumlah hari aktif di dalam kursus.';
$string['tperf_weight_outcomes'] = 'Bobot Skor: Hasil Belajar Siswa';
$string['tperf_weight_outcomes_desc'] = 'Bobot relatif untuk nilai rata-rata dan tingkat penyelesaian siswa.';
$string['tperf_auto_remind_teachers'] = 'Tahap Otomatis 1: Pengingat Pengajar';
$string['tperf_auto_remind_teachers_desc'] = 'Beri tahu pengajar secara otomatis ketika mereka memiliki item penilaian yang terlambat.';
$string['tperf_auto_admin_digest'] = 'Tahap Otomatis 2: Ringkasan Eskalasi Admin';
$string['tperf_auto_admin_digest_desc'] = 'Kirim ringkasan gabungan kepada admin/manajer jika penilaian terlambat belum diselesaikan setelah masa tenggang.';
$string['tperf_escalation_grace_hours'] = 'Masa Tenggang Eskalasi Admin (Jam)';
$string['tperf_escalation_grace_hours_desc'] = 'Jam tunggu setelah mengingatkan pengajar sebelum mengeskalasi keterlambatan yang belum selesai ke admin (default: 24).';
$string['tperf_reminder_cooldown_hours'] = 'Jeda Ulang Pengingat (Jam)';
$string['tperf_reminder_cooldown_hours_desc'] = 'Minimum jam antara notifikasi berulang untuk tunggakan kursus yang sama (default: 48).';
$string['tperf_title'] = 'Analitik Kinerja Pengajar';
$string['tperf_recalculate_now'] = 'Hitung Ulang Sekarang';
$string['tperf_export_csv'] = 'Ekspor CSV';
$string['tperf_empty_snapshot_title'] = 'Belum ada snapshot kinerja yang dibuat.';
$string['tperf_empty_snapshot_desc'] = 'Klik Hitung Sekarang untuk menghitung metrik kinerja pengajar awal.';
$string['tperf_calculate_now'] = 'Hitung Sekarang';
$string['tperf_date_range'] = 'Rentang Tanggal';
$string['tperf_window_7d'] = '7 Hari Terakhir';
$string['tperf_window_30d'] = '30 Hari Terakhir';
$string['tperf_window_90d'] = '90 Hari Terakhir';
$string['tperf_window_all'] = 'Sepanjang Waktu';
$string['tperf_window_custom'] = 'Rentang Kustom';
$string['tperf_date_from'] = 'Dari';
$string['tperf_date_to'] = 'Sampai';
$string['tperf_all_categories'] = 'Semua Kategori';
$string['tperf_all_courses'] = 'Semua Kursus';
$string['tperf_status'] = 'Status Kesehatan';
$string['tperf_status_all'] = 'Semua Status';
$string['tperf_status_on_track'] = 'Sesuai Jadwal';
$string['tperf_status_needs_attention'] = 'Perlu Perhatian';
$string['tperf_status_delayed'] = 'Terlambat';
$string['tperf_search_teacher'] = 'Cari Pengajar';
$string['tperf_search_placeholder'] = 'Nama atau email...';
$string['tperf_active_courses_only'] = 'Hanya kursus aktif';
$string['tperf_kpi_teachers'] = 'Pengajar';
$string['tperf_kpi_graded'] = 'Dinilai (Tugas + Kuis)';
$string['tperf_kpi_pending'] = 'Tunggakan Menunggu';
$string['tperf_kpi_delayed'] = 'Terlambat / Lewat Batas';
$string['tperf_kpi_turnaround'] = 'Rata-rata Waktu Proses';
$string['tperf_chart_grading'] = 'Dinilai vs. Menunggu & Terlambat (10 Teratas)';
$string['tperf_chart_mix'] = 'Komposisi Aktivitas Pengajar';
$string['tperf_chart_trend'] = 'Tren Aktivitas Mingguan';
$string['tperf_col_teacher'] = 'Pengajar';
$string['tperf_col_graded'] = 'Dinilai';
$string['tperf_col_turnaround'] = 'Waktu Proses';
$string['tperf_col_backlog'] = 'Menunggu / Terlambat';
$string['tperf_col_forums'] = 'Forum (D/B)';
$string['tperf_col_created'] = 'Dibuat';
$string['tperf_col_presence'] = 'Kehadiran';
$string['tperf_col_outcomes'] = 'Hasil Belajar';
$string['tperf_col_status'] = 'Status / Skor';
$string['tperf_col_actions'] = 'Tindakan';
$string['tperf_no_teachers'] = 'Tidak ada pengajar yang cocok dengan filter yang dipilih.';
$string['tperf_last_updated'] = 'Terakhir diperbarui';
$string['tperf_never_calculated'] = 'Belum dihitung';
$string['tperf_recalculate_success'] = 'Snapshot kinerja pengajar telah dihitung ulang.';
$string['tperf_recalculate_busy'] = 'Perhitungan snapshot sedang berlangsung. Silakan coba lagi sebentar lagi.';
$string['tperf_detail_title'] = 'Detail Kinerja Pengajar';
$string['tperf_course_breakdown'] = 'Rincian per Kursus';
$string['tperf_pending_items_list'] = 'Item Penilaian Menunggu & Terlambat';
$string['tperf_no_pending_items'] = 'Tidak ditemukan item penilaian yang menunggu untuk pengajar ini.';
$string['tperf_open_grading'] = 'Nilai';
$string['tperf_details'] = 'Detail';
$string['tperf_remind'] = 'Ingatkan';
$string['tperf_remind_title'] = 'Kirim Pengingat Penilaian';
$string['tperf_remind_subject'] = 'Subjek';
$string['tperf_remind_message'] = 'Pesan';
$string['tperf_send_reminder'] = 'Kirim Pengingat';
$string['tperf_remind_default_subject'] = 'Pengingat Penilaian: {$a} Item Terlambat';
$string['tperf_remind_default_body'] = 'Halo {$a->fullname},

Saat ini Anda memiliki {$a->count} item penilaian yang terlambat menunggu untuk ditinjau di kursus Anda. Silakan periksa antrean penilaian Anda sesegera mungkin.

Terima kasih.';
$string['tperf_remind_sent'] = 'Notifikasi pengingat telah dikirim ke pengajar.';
$string['tperf_auto_reminder_subject'] = 'Tindakan Diperlukan: {$a} Item Penilaian Terlambat';
$string['tperf_auto_reminder_body'] = 'Halo {$a->fullname},

Saat ini Anda memiliki {$a->count} item penilaian yang terlambat di kursus berikut:
{$a->courses}

Silakan tinjau dan nilai di sini: {$a->url}';
$string['tperf_admin_digest_subject'] = 'Eskalasi Kinerja Pengajar: {$a} Antrean Terlambat Belum Diselesaikan';
$string['tperf_admin_digest_body'] = '{$a->count} antrean kursus pengajar berikut masih terlambat melewati masa tenggang yang dikonfigurasi:
{$a->items}

Lihat Analitik Kinerja Pengajar: {$a->url}';

// Privacy metadata.
$string['privacy:metadata:tperf'] = 'Metrik kinerja pengajar yang telah dihitung sebelumnya per kursus dan jendela waktu.';
$string['privacy:metadata:tperf:userid'] = 'ID pengajar.';
$string['privacy:metadata:tperf:courseid'] = 'ID kursus.';
$string['privacy:metadata:tperf:windowkey'] = 'Kunci jendela waktu (7d, 30d, 90d, atau all).';
$string['privacy:metadata:tperf:perf_score'] = 'Skor kinerja yang dihitung (0-100).';
$string['privacy:metadata:tperf:health_status'] = 'Status kesehatan yang dihitung.';
$string['privacy:metadata:tperf:timecalculated'] = 'Stempel waktu saat snapshot dihitung.';
$string['privacy:metadata:tpalert'] = 'Melacak notifikasi pengingat SLA dan eskalasi untuk penilaian yang terlambat.';
$string['privacy:metadata:tpalert:teacherid'] = 'ID pengajar.';
$string['privacy:metadata:tpalert:courseid'] = 'ID kursus.';
$string['privacy:metadata:tpalert:delayed_count'] = 'Jumlah item terlambat yang terdeteksi.';
$string['privacy:metadata:tpalert:teacher_notified_at'] = 'Stempel waktu saat pengajar terakhir kali diberi tahu.';
$string['privacy:metadata:tpalert:admin_escalated_at'] = 'Stempel waktu saat keterlambatan dieskalasikan ke admin.';

// Additional security and privacy metadata strings.
$string['error_magic_report_failed'] = 'Tidak dapat menjalankan laporan. Silakan periksa permintaan Anda dan coba lagi.';
$string['error_webhook_https_required'] = 'URL webhook harus menggunakan HTTPS saat token autentikasi dikonfigurasi.';
$string['privacy:metadata:n8n:fullname'] = 'Nama lengkap siswa yang disertakan dalam peringatan webhook.';
$string['privacy:metadata:n8n:email'] = 'Alamat email siswa yang disertakan dalam peringatan webhook.';
$string['privacy:metadata:n8n:username'] = 'Nama pengguna siswa yang disertakan dalam ekspor webhook.';
$string['privacy:metadata:n8n:grades'] = 'Data nilai kursus yang dikirimkan untuk analisis atau notifikasi.';
$string['privacy:metadata:n8n:triggered_by'] = 'Nama lengkap pengguna yang memicu pengiriman webhook manual.';
$string['privacy:metadata:ai_provider:fullname'] = 'Nama lengkap siswa yang disertakan dalam prompt analisis nilai.';
