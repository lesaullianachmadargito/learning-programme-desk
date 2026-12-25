-- Dijalankan pada basis data Moodle 4.5 (MariaDB). Setiap blok disimpan menjadi satu CSV.

-- @peserta
SELECT u.idnumber AS id, CONCAT(u.firstname, ' ', u.lastname) AS nama, u.institution AS unit, g.name AS regu, IF(d.data = '1', 'Ya', 'Tidak') AS atasan_ikut
FROM mdl_user u JOIN mdl_groups_members m ON m.userid = u.id JOIN mdl_groups g ON g.id = m.groupid JOIN mdl_course c ON c.id = g.courseid AND c.shortname = 'KRSM-4'
JOIN mdl_user_info_data d ON d.userid = u.id JOIN mdl_user_info_field f ON f.id = d.fieldid AND f.shortname = 'atasan' ORDER BY u.idnumber;

-- @kehadiran
SELECT u.idnumber AS id, FROM_UNIXTIME(s.sessdate, '%Y-%m-%d') AS tanggal, s.description AS sesi, t.acronym AS status
FROM mdl_attendance_log l JOIN mdl_attendance_sessions s ON s.id = l.sessionid JOIN mdl_attendance a ON a.id = s.attendanceid JOIN mdl_course c ON c.id = a.course AND c.shortname = 'KRSM-4'
JOIN mdl_attendance_statuses t ON t.id = l.statusid JOIN mdl_user u ON u.id = l.studentid ORDER BY s.sessdate, u.idnumber;

-- @jawaban
SELECT u.idnumber AS id, q.name AS tes, SUBSTRING(k.name, 1, 2) AS nomor, SUBSTRING(k.name, 4) AS topik, ROUND(MAX(st.fraction)) AS benar
FROM mdl_quiz_attempts p JOIN mdl_quiz q ON q.id = p.quiz JOIN mdl_course c ON c.id = q.course AND c.shortname = 'KRSM-4' JOIN mdl_user u ON u.id = p.userid
JOIN mdl_question_attempts qa ON qa.questionusageid = p.uniqueid JOIN mdl_question k ON k.id = qa.questionid JOIN mdl_question_attempt_steps st ON st.questionattemptid = qa.id AND st.fraction IS NOT NULL
WHERE p.state = 'finished' GROUP BY u.idnumber, q.name, k.name ORDER BY q.name DESC, u.idnumber, k.name;

-- @tugas
SELECT u.idnumber AS id, a.name AS tugas, FROM_UNIXTIME(s.timemodified, '%Y-%m-%d') AS dikirim, FROM_UNIXTIME(a.duedate, '%Y-%m-%d') AS batas, IF(s.timemodified <= a.duedate, 'Ya', 'Tidak') AS tepat_waktu, ROUND(n.grade) AS nilai
FROM mdl_assign_submission s JOIN mdl_assign a ON a.id = s.assignment JOIN mdl_course c ON c.id = a.course AND c.shortname = 'KRSM-4' JOIN mdl_user u ON u.id = s.userid
LEFT JOIN mdl_assign_grades n ON n.assignment = a.id AND n.userid = s.userid WHERE s.status = 'submitted' AND s.latest = 1 ORDER BY a.duedate, u.idnumber;

-- @evaluasi
SELECT cp.id AS jawaban, i.label AS kode, i.name AS butir, v.value AS isi
FROM mdl_feedback_completed cp JOIN mdl_feedback f ON f.id = cp.feedback JOIN mdl_course c ON c.id = f.course AND c.shortname = 'KRSM-4' JOIN mdl_feedback_value v ON v.completed = cp.id JOIN mdl_feedback_item i ON i.id = v.item ORDER BY cp.id, i.position;
