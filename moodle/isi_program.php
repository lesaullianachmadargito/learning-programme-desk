<?php
// Membuat program di Moodle 4.5: kursus, aktivitas, peserta, kehadiran, tes, tugas, dan evaluasi.
define('CLI_SCRIPT', true);
require(getenv('MOODLE_DIR') . '/config.php');
require_once($CFG->libdir . '/testing/generator/lib.php'); require_once($CFG->libdir . '/testing/classes/util.php');
require_once($CFG->dirroot . '/course/lib.php'); require_once($CFG->dirroot . '/group/lib.php'); require_once($CFG->libdir . '/questionlib.php'); require_once($CFG->dirroot . '/question/format.php');
require_once($CFG->dirroot . '/question/format/gift/format.php'); require_once($CFG->dirroot . '/mod/quiz/locallib.php'); require_once($CFG->dirroot . '/mod/assign/locallib.php');
require_once($CFG->dirroot . '/mod/attendance/locallib.php'); require_once($CFG->dirroot . '/mod/attendance/lib.php'); require_once($CFG->libdir . '/completionlib.php');

global $DB, $USER; \core\session\manager::set_user(get_admin());
$W = fn($s) => (new DateTime($s, new DateTimeZone('Asia/Jakarta')))->getTimestamp();
$akar = dirname(__DIR__); $D = json_decode(file_get_contents("$akar/data/peserta.json"), true);
if (!is_dir($CFG->dataroot . '/lang/id')) { (new \tool_langimport\controller())->install_languagepacks(['id']); }
set_config('lang', 'id'); set_config('enablecompletion', 1); set_config('enableavailability', 1); set_config('noemailever', 1);
if ($lama = $DB->get_record('course', ['shortname' => 'KRSM-4'])) { delete_course($lama, false); echo "kursus lama buatan skrip ini dihapus\n"; }
$DB->set_field('user', 'lang', 'id', ['id' => get_admin()->id]); $DB->set_field('tool_usertours_tours', 'enabled', 0); \cache_helper::purge_all();
set_config('brandcolor', '#1f5f5b', 'theme_boost'); \theme_reset_all_caches();
$g = new testing_data_generator();
if (!$fid = $DB->get_field('user_info_field', 'id', ['shortname' => 'atasan'])) {
    $kat = $DB->insert_record('user_info_category', ['name' => 'Program', 'sortorder' => 1]);
    $fid = $DB->insert_record('user_info_field', ['shortname' => 'atasan', 'name' => 'Atasan ikut pengarahan', 'datatype' => 'checkbox', 'description' => '', 'descriptionformat' => 1, 'categoryid' => $kat, 'sortorder' => 1, 'required' => 0, 'locked' => 1, 'visible' => 2, 'forceunique' => 0, 'signup' => 0, 'defaultdata' => 0, 'defaultdataformat' => 0]);
}
$c = $g->create_course(['fullname' => 'Kepala Regu Siap Memimpin, Angkatan 4', 'shortname' => 'KRSM-4', 'startdate' => $W('2026-09-28'), 'enddate' => $W('2026-11-20'), 'numsections' => 4, 'format' => 'topics', 'enablecompletion' => 1, 'summary' => '<p>Program tujuh minggu untuk 30 calon kepala regu dari enam unit usaha. Dimulai dengan tes awal, dilanjutkan tiga hari kelas, dan ditutup dengan penerapan 30 hari di tempat kerja.</p>', 'summaryformat' => FORMAT_HTML]);
$bagian = [0 => 'Mulai di sini', 1 => 'Sebelum kelas: 28 September sampai 9 Oktober', 2 => 'Kelas tatap muka: 12 sampai 14 Oktober', 3 => 'Setelah kelas: 15 Oktober sampai 13 November', 4 => 'Khusus penyelenggara'];
foreach ($bagian as $n => $nama) { $s = $DB->get_record('course_sections', ['course' => $c->id, 'section' => $n]); course_update_section($c, $s, ['name' => $nama, 'visible' => $n == 4 ? 0 : 1]); }
$selesai = ['completion' => COMPLETION_TRACKING_MANUAL]; $kirim = ['completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionsubmit' => 1];
$buka = fn($s) => json_encode(['op' => '&', 'c' => [['type' => 'date', 'd' => '>=', 't' => $W($s)]], 'showc' => [true]]);
$hal = fn($sec, $nama, $isi) => $g->create_module('page', ['course' => $c->id, 'section' => $sec, 'name' => $nama, 'content' => $isi, 'contentformat' => FORMAT_HTML, 'printintro' => 0] + $selesai);
$hal(0, 'Panduan peserta', '<h4>Yang perlu disiapkan</h4><ul><li>Satu masalah nyata di regu Anda</li><li>Angka harian regu selama dua minggu terakhir</li><li>Waktu 30 menit bersama atasan setelah kelas</li></ul><h4>Cara lulus</h4><p>Hadir minimal 7 dari 8 sesi, mengerjakan dua tes, serta mengirim rencana aksi dan bukti penerapan.</p><h4>Bila ada kendala</h4><p>Tulis di forum pengumuman. Penyelenggara menjawab pada hari kerja yang sama sebelum pukul 16.00.</p>');
$hal(0, 'Jadwal lengkap', '<table class="table"><tr><th>Tanggal</th><th>Kegiatan</th><th>Tempat</th></tr><tr><td>28 September</td><td>Pembukaan dan pengarahan atasan</td><td>Kelas daring</td></tr><tr><td>28 September sampai 9 Oktober</td><td>Tes awal, bacaan, dan tugas kasus</td><td>Moodle</td></tr><tr><td>12 sampai 14 Oktober</td><td>Kelas, 08.00 sampai 16.30</td><td>Ruang Pelatihan 2</td></tr><tr><td>19 Oktober</td><td>Batas rencana aksi</td><td>Moodle</td></tr><tr><td>4 November</td><td>Klinik penerapan</td><td>Kelas daring</td></tr><tr><td>13 November</td><td>Batas bukti penerapan</td><td>Moodle</td></tr></table>');
$g->create_module('url', ['course' => $c->id, 'section' => 0, 'name' => 'Tautan kelas daring (Microsoft Teams)', 'externalurl' => 'https://example.com/kelas-daring', 'intro' => 'Masuk 10 menit lebih awal untuk memeriksa suara dan kamera.', 'showdescription' => 1] + $selesai);
$g->create_module('forum', ['course' => $c->id, 'section' => 0, 'name' => 'Tanya penyelenggara', 'type' => 'general', 'intro' => 'Pertanyaan tentang jadwal, tugas, dan akses.']);
$tes1 = $g->create_module('quiz', ['course' => $c->id, 'section' => 1, 'name' => 'Tes awal', 'intro' => 'Sepuluh situasi. Nilainya hanya dipakai untuk menyusun kelas.', 'timelimit' => 1800, 'attempts' => 1, 'grade' => 100, 'sumgrades' => 10, 'questionsperpage' => 5, 'shuffleanswers' => 1, 'timeopen' => $W('2026-09-28 08:00'), 'timeclose' => $W('2026-10-07 23:59'), 'completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionusegrade' => 1, 'completiongradeitemnumber' => 0]);
$hal(1, 'Bacaan 1: memberi umpan balik yang bisa dipakai', '<p>Umpan balik yang membantu memuat tiga hal: kejadian yang bisa dilihat, akibatnya, dan pertanyaan yang membuka penjelasan.</p><p><b>Contoh:</b> "Catatan mesin tanggal 5, 6, dan 8 masuk setelah pukul 16.00 sehingga perawatan tertunda. Apa yang membuatnya terlambat?"</p>');
$hal(1, 'Bacaan 2: membaca angka harian', '<p>Lihat urutannya, bukan hanya rata-ratanya. Angka 110, 108, 107, 85, 80 punya rata-rata 98, tetapi dua hari terakhir sudah memberi tanda.</p>');
$rich = ['assignsubmission_onlinetext_enabled' => 1, 'assignsubmission_file_enabled' => 0, 'submissiondrafts' => 0];
$kasus = $g->create_module('assign', ['course' => $c->id, 'section' => 1, 'name' => 'Tugas kasus dari regu sendiri', 'intro' => 'Tulis satu masalah di regu Anda: kapan terjadi, seberapa sering, dan siapa yang terkena akibatnya. Kasus ini dipakai pada hari kedua.', 'duedate' => $W('2026-10-09 17:00')] + $rich + $kirim);
$abs = $g->create_module('attendance', ['course' => $c->id, 'section' => 2, 'name' => 'Daftar hadir', 'intro' => 'Diisi paling lambat 15 menit setelah sesi dimulai. Batas lulus: 7 dari 8 sesi.', 'introformat' => FORMAT_HTML]);
$hal(2, 'Hari 1: memimpin giliran kerja', '<p>Membuka giliran, membagi tugas, dan menegur soal keselamatan. Setiap regu memperagakan pengarahan lima menit.</p>');
$hal(2, 'Hari 2: angka dan penyebab', '<p>Membaca angka harian, mencari penyebab, dan membahas kasus dari regu sendiri.</p>');
$hal(2, 'Hari 3: mengembangkan anggota', '<p>Umpan balik, melatih anggota baru, menengahi perselisihan, dan menjaga perbaikan.</p>');
$tes2 = $g->create_module('quiz', ['course' => $c->id, 'section' => 2, 'name' => 'Tes akhir', 'intro' => 'Soal yang sama dengan urutan jawaban acak, supaya perubahan setiap topik bisa dibandingkan.', 'timelimit' => 1800, 'attempts' => 1, 'grade' => 100, 'sumgrades' => 10, 'questionsperpage' => 5, 'shuffleanswers' => 1, 'timeopen' => $W('2026-10-14 15:00'), 'timeclose' => $W('2026-10-16 23:59'), 'completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionusegrade' => 1, 'completiongradeitemnumber' => 0]);
$umpan = $g->create_module('feedback', ['course' => $c->id, 'section' => 2, 'name' => 'Evaluasi kelas', 'intro' => 'Dua menit. Jawaban dibaca bersama nilai rata-rata, bukan per orang.', 'anonymous' => 2, 'completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionsubmit' => 1]);
$aksi = $g->create_module('assign', ['course' => $c->id, 'section' => 3, 'name' => 'Rencana aksi 30 hari', 'intro' => 'Satu kebiasaan baru, ukurannya, dan tanggal atasan akan memeriksanya.', 'duedate' => $W('2026-10-19 17:00'), 'availability' => $buka('2026-10-14 15:00')] + $rich + $kirim);
$bukti = $g->create_module('assign', ['course' => $c->id, 'section' => 3, 'name' => 'Bukti penerapan', 'intro' => 'Kirim angka sebelum dan sesudah, serta catatan atasan.', 'duedate' => $W('2026-11-13 17:00'), 'grade' => 100, 'availability' => $buka('2026-10-21')] + $rich + $kirim);
$hal(4, 'Daftar periksa penyelenggara', '<p>Unduh dari buku kerja program. Perbarui statusnya setiap Senin pagi.</p>');
// bank soal dari berkas GIFT
$ctx = context_course::instance($c->id); $kat = question_make_default_categories([$ctx]);
$q = new qformat_gift(); $q->setCategory($kat); $q->setCourse($c); $q->setContexts([$ctx]); $q->setFilename("$akar/moodle/bank-soal.gift"); $q->setRealfilename('bank-soal.gift'); $q->setMatchgrades('error'); $q->setCatfromfile(true); $q->setContextfromfile(false); $q->setStoponerror(true);
ob_start(); $ok = $q->importpreprocess() && $q->importprocess() && $q->importpostprocess(); $log = ob_get_clean(); if (!$ok) { die(strip_tags($log)); }
$soal = $DB->get_records_sql("SELECT q.id, q.name FROM {question} q JOIN {question_versions} v ON v.questionid = q.id JOIN {question_bank_entries} e ON e.id = v.questionbankentryid JOIN {question_categories} k ON k.id = e.questioncategoryid WHERE k.contextid = ? AND q.qtype = 'multichoice' ORDER BY q.name", [$ctx->id]);
echo count($soal), " soal diimpor\n"; $benar = $salah = []; $i = 0;
foreach ($soal as $s) { $i++; foreach ($DB->get_records('question_answers', ['question' => $s->id], 'id') as $a) { if ($a->fraction > .9) { $benar[$i] = $a->answer; } else { $salah[$i][] = $a->answer; } } foreach ([$tes1, $tes2] as $t) { quiz_add_quiz_question($s->id, $t); } }
foreach ([$tes1, $tes2] as $t) { \mod_quiz\quiz_settings::create($t->id)->get_grade_calculator()->recompute_quiz_sumgrades(); }
$gf = $g->get_plugin_generator('mod_feedback'); $fb = $DB->get_record('feedback', ['id' => $umpan->id]);
foreach (['Tujuan kelas jelas', 'Contoh sesuai dengan pekerjaan saya', 'Waktu untuk setiap topik cukup', 'Fasilitator membantu saya memahami materi', 'Kelas daring dan Moodle mudah dipakai', 'Saya tahu apa yang akan diterapkan minggu depan'] as $n => $t) { $gf->create_item_multichoicerated($fb, ['name' => $t, 'label' => 'n' . ($n + 1), 'required' => 1, 'values' => "1/Sangat tidak setuju\n2/Tidak setuju\n3/Cukup\n4/Setuju\n5/Sangat setuju"]); }
$gf->create_item_textarea($fb, ['name' => 'Satu hal yang perlu diperbaiki atau dipertahankan', 'label' => 'kesan']); $butir = array_values($DB->get_records('feedback_item', ['feedback' => $fb->id], 'position'));
// peserta
$regu = []; foreach (range(1, 5) as $r) { $regu[$r] = $g->create_group(['courseid' => $c->id, 'name' => "Regu $r"])->id; } $uid = [];
foreach ($D['orang'] as $o) {
    $nm = strtolower($o['nama'] . '.' . $o['belakang']); $u = $DB->get_record('user', ['username' => $nm]) ?: $g->create_user(['username' => $nm, 'firstname' => $o['nama'], 'lastname' => $o['belakang'], 'email' => "$nm@example.com", 'idnumber' => $o['id'], 'institution' => $o['unit'], 'department' => 'Operasi', 'lang' => 'id', 'timezone' => 'Asia/Jakarta']);
    $DB->delete_records('user_info_data', ['userid' => $u->id, 'fieldid' => $fid]); $DB->insert_record('user_info_data', ['userid' => $u->id, 'fieldid' => $fid, 'data' => (string)(int)$o['atasan_ikut'], 'dataformat' => 0]);
    $g->enrol_user($u->id, $c->id, 'student'); groups_add_member($regu[$o['regu']], $u->id); $uid[$o['id']] = $u->id;
}
// kehadiran
$sesi = [['2026-09-28 13:00', 5400, 'Pembukaan daring'], ['2026-10-12 08:00', 14400, 'Hari 1 pagi'], ['2026-10-12 13:00', 12600, 'Hari 1 siang'], ['2026-10-13 08:00', 14400, 'Hari 2 pagi'], ['2026-10-13 13:00', 12600, 'Hari 2 siang'], ['2026-10-14 08:00', 14400, 'Hari 3 pagi'], ['2026-10-14 13:00', 12600, 'Hari 3 siang'], ['2026-11-04 13:00', 5400, 'Klinik penerapan daring']];
$st = $DB->get_records_menu('attendance_statuses', ['attendanceid' => $abs->id], 'id', 'acronym, id'); $ak = array_values($st); $peta = ['H' => $ak[0], 'A' => $ak[1], 'T' => $ak[2], 'I' => $ak[3]]; $set = implode(',', $ak);
foreach ([['P', 'H', 'Hadir'], ['A', 'A', 'Tanpa kabar'], ['L', 'T', 'Terlambat'], ['E', 'I', 'Izin']] as $k => [, $akr, $ket]) { $DB->update_record('attendance_statuses', (object)['id' => $ak[$k], 'acronym' => $akr, 'description' => $ket]); }
foreach ($sesi as $k => [$w, $lama, $ket]) {
    $sid = $DB->insert_record('attendance_sessions', (object)['attendanceid' => $abs->id, 'groupid' => 0, 'sessdate' => $W($w), 'duration' => $lama, 'lasttaken' => $W($w) + 900, 'lasttakenby' => $USER->id, 'timemodified' => $W($w), 'description' => $ket, 'descriptionformat' => 1, 'studentscanmark' => 0, 'allowupdatestatus' => 0, 'studentsearlyopentime' => 0, 'autoassignstatus' => 0, 'automark' => 0, 'automarkcompleted' => 0, 'statusset' => 0, 'absenteereport' => 1, 'preventsharedip' => 0, 'caleventid' => 0, 'calendarevent' => 0, 'includeqrcode' => 0, 'rotateqrcode' => 0]);
    foreach ($D['orang'] as $o) { $DB->insert_record('attendance_log', (object)['sessionid' => $sid, 'studentid' => $uid[$o['id']], 'statusid' => $peta[$o['hadir'][$k]], 'statusset' => $set, 'timetaken' => $W($w) + 900, 'takenby' => $USER->id, 'remarks' => '']); }
}
// tes, tugas, evaluasi
$gq = $g->get_plugin_generator('mod_quiz'); $gp = $g->get_plugin_generator('core_question'); $ga = $g->get_plugin_generator('mod_assign'); $acak = fn($n) => ($n * 7919) % 1000 / 1000; $n = 0; $admin = get_admin();
$DB->set_field('quiz', 'timeopen', 0, ['course' => $c->id]); $DB->set_field('quiz', 'timeclose', 0, ['course' => $c->id]); $DB->set_field('quiz', 'timelimit', 0, ['course' => $c->id]);
foreach ($D['orang'] as $o) { $n++; $u = $DB->get_record('user', ['id' => $uid[$o['id']]]); \core\session\manager::set_user($u);
    foreach ([[$tes1, 'pre', $W('2026-09-29 09:00') + (int)($acak($n) * 7 * 86400)], [$tes2, 'post', $W('2026-10-14 15:20') + (int)($acak($n + 40) * 1500)]] as [$t, $k, $mulai]) {
        $at = $gq->create_attempt($t->id, $u->id); $jaw = []; foreach (range(1, 10) as $j) { $jaw[$j] = $o[$k][$j - 1] ? $benar[$j] : $salah[$j][$o["salah_$k"][$j - 1] - 1]; }
        $akhir = $mulai + $o["menit_$k"] * 60; $ao = \mod_quiz\quiz_attempt::create($at->id); $qu = question_engine::load_questions_usage_by_activity($ao->get_uniqueid()); $ao->process_submitted_actions($akhir, false, $gp->get_simulated_post_data_for_questions_in_usage($qu, $jaw, false)); $ao->process_finish($akhir, false); $DB->set_field('quiz_attempts', 'timestart', $mulai, ['id' => $at->id]);
    }
    $krm = function($m, $teks, $w) use ($ga, $u, $DB) { $ga->create_submission(['userid' => $u->id, 'cmid' => $m->cmid, 'onlinetext' => $teks]); foreach (['timecreated', 'timemodified'] as $f) { $DB->set_field('assign_submission', $f, $w, ['assignment' => $m->id, 'userid' => $u->id]); } };
    $tp = $D['topik'][$n % 10];
    if ($o['tugas']) { $krm($kasus, 'Masalah di regu saya berkaitan dengan ' . strtolower($tp) . '. Terjadi beberapa kali dalam dua minggu terakhir.', $W('2026-10-08 10:00') + $n * 600); }
    if ($o['rencana']) { $krm($aksi, 'Kebiasaan baru: ' . strtolower($tp) . ' setiap hari kerja. Ukuran dicatat di papan regu. Atasan memeriksa setiap Jumat.', $W('2026-10-14 16:30') + $o['hari_rencana'] * 86400 + $n * 300); }
    if ($o['bukti']) { $krm($bukti, 'Catatan 30 hari dan komentar atasan terlampir pada formulir.', $W('2026-10-14 10:00') + $o['hari_bukti'] * 86400 + $n * 300); }
    if ($o['isi_umpan']) { \core\session\manager::set_user($u); $isi = []; foreach ($butir as $b => $it) { $isi[$it->typ . '_' . $it->id] = $b < 6 ? $o['umpan'][$b] : $o['kesan']; } $cm = get_coursemodule_from_instance('feedback', $fb->id); $fc = new mod_feedback_completion($DB->get_record('feedback', ['id' => $fb->id]), $cm, $c->id, false, null, $u->id, $u->id); $fc->save_response_tmp((object)$isi); $fc->save_response(); }
}
\core\session\manager::set_user($admin);
$cm = get_coursemodule_from_instance('assign', $bukti->id); $as = new assign(context_module::instance($cm->id), $cm, $c);
foreach ($D['orang'] as $o) { if ($o['bukti']) { $gr = $as->get_user_grade($uid[$o['id']], true); $gr->grade = $o['nilai_bukti']; $gr->grader = $admin->id; $as->update_grade($gr); } }
foreach ([[$tes1, '2026-09-28 08:00', '2026-10-07 23:59'], [$tes2, '2026-10-14 15:00', '2026-10-16 23:59']] as [$t, $a, $b]) { $DB->update_record('quiz', (object)['id' => $t->id, 'timeopen' => $W($a), 'timeclose' => $W($b), 'timelimit' => 1800]); }
grade_regrade_final_grades($c->id); foreach (['page', 'forum'] as $m) { $DB->execute("UPDATE {" . $m . "} SET intro = '' WHERE course = ? AND intro LIKE 'Test %'", [$c->id]); }
rebuild_course_cache($c->id, true); echo "kursus {$c->id} selesai, tes1 {$tes1->cmid} tes2 {$tes2->cmid} absensi {$abs->cmid} evaluasi {$umpan->cmid} bukti {$bukti->cmid}\n";
