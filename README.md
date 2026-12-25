# Angkatan 4: menjalankan program pelatihan dari undangan sampai laporan

Halaman: https://lesaullianachmadargito.github.io/learning-programme-desk/

Program tujuh minggu untuk 30 calon kepala regu di Moodle 4.5: tes awal, daftar hadir, tugas, tes akhir, evaluasi, dan bukti penerapan. Perusahaan, peserta, dan jawabannya fiktif.

## Temuan

- Nilai rata-rata naik dari 46,3 ke 79,0.
- Soal membagi tugas tidak bergerak: 11 dari 30 benar sebelum dan sesudah kelas, dengan daya beda negatif di laporan Moodle.
- Bukti penerapan masuk dari 15 dari 16 peserta yang atasannya ikut pengarahan, dan 5 dari 14 peserta lainnya.
- Empat dari 28 pekerjaan penyelenggara terlambat satu sampai dua hari, dan laporan akhir belum selesai pada tanggal laporan.

## Isi

| Berkas | Isi |
|---|---|
| `files/kursus-kepala-regu.mbz` | Cadangan kursus, dipulihkan lewat Administrasi, Pulihkan kursus |
| `files/buku-kerja-program.xlsx` | Linimasa, susunan acara, kelulusan, topik, evaluasi, anggaran; 488 rumus |
| `moodle/isi_program.php` | Membuat kursus, regu, soal, sesi hadir, tugas, dan evaluasi lewat API Moodle |
| `moodle/bank-soal.gift` | Sepuluh soal situasi |
| `sql/laporan.sql` | Lima laporan dari basis data Moodle |
| `python/` | Peserta simulasi, pengambilan data, buku kerja, dan data halaman |

## Menjalankan ulang

Perlu Moodle 4.5 dengan plugin `mod_attendance`, MariaDB, PHP 8, dan Python 3 dengan `openpyxl`.

```
python python/buat_peserta.py
MOODLE_DIR=/lokasi/moodle php moodle/isi_program.php
python python/ambil.py mysql
python python/buat_excel.py
python python/buat_halaman.py
```

## Batasan

Angka kenaikan nilai berasal dari simulasi, jadi tidak membuktikan mutu materi. Tes awal dan tes akhir memakai soal yang sama, sehingga sebagian kenaikan bisa berasal dari ingatan.
