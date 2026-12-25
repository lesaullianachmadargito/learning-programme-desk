"""Peserta dan perilaku belajar rekaan untuk diisikan ke Moodle. Semua nama dan unit usaha fiktif."""
import json, random
from pathlib import Path
R = random.Random(41226); ROOT = Path(__file__).resolve().parent.parent
UNIT = ["Karsa Logistik", "Karsa Komponen", "Karsa Pangan", "Karsa Alat Berat", "Karsa Jasa", "Karsa Kebun"]
DEPAN = "Arif Bayu Citra Damar Eka Fajar Gita Hendra Intan Jaya Kirana Laras Mega Naufal Oki Putri Rani Satria Tiara Umar Vina Wahyu Yoga Zahra Anisa Bagas Dewi Farhan Galih Hana".split()
BELAKANG = "Prasetya Wibowo Lestari Nugraha Santoso Maharani Saputra Handayani Kurnia Hidayat Permata Setiawan Anggraini Firmansyah Utami Ramadhan Wijaya Puspita Gunawan Safitri Hakim Rahayu Pratama Melati Siregar Halim Astuti Yulianto Cahyono Oktavia".split()
R.shuffle(BELAKANG)
# peluang menjawab benar: sebelum kelas, tambahan setelah kelas
TOPIK = [("Membuka giliran kerja", .60, .30), ("Membagi tugas", .34, .16), ("Memberi umpan balik", .38, .40), ("Menegur soal keselamatan", .66, .26), ("Menengahi perselisihan", .52, .28),
         ("Membaca angka harian", .44, .36), ("Mencari penyebab", .40, .38), ("Melatih anggota baru", .56, .32), ("Melapor kepada atasan", .48, .36), ("Menjaga perbaikan", .30, .18)]
KESAN = ["Latihan umpan balik dengan kasus sendiri paling membantu.", "Contoh dari lini produksi perlu ditambah.", "Sesi membagi tugas terlalu singkat.", "Bacaan sebelum kelas membuat diskusi lebih cepat.", "Formulir rencana aksi mudah dipakai bersama atasan.",
         "Minta contoh laporan harian yang baik.", "Hari kedua padat, jeda siang terlalu pendek.", "Latihan membaca angka langsung saya pakai.", "Tautan kelas daring sempat sulit ditemukan.", "Peran atasan perlu dijelaskan sejak awal."]
orang = []
for i, d in enumerate(DEPAN):
    b = BELAKANG[i]; ikut = i % 15 < 8; tekun = R.gauss(0, .11)
    hadir = ["H" if R.random() < p else R.choice("TI") for p in (.90, .97, .97, .97, .94, .94, .95, .86)]
    pre = [R.random() < min(.95, max(.05, p + tekun)) for _, p, _ in TOPIK]
    post = [R.random() < min(.97, max(.05, p + g + tekun)) for _, p, g in TOPIK]
    rencana = R.random() < (.97 if ikut else .82); bukti = rencana and R.random() < (.90 if ikut else .36)
    orang.append(dict(id=f"P{i+1:02d}", nama=d, belakang=b, unit=UNIT[i % 6], regu=i // 6 + 1, atasan_ikut=ikut, lama_kerja=R.randint(2, 9), anggota=R.randint(5, 14), hadir=hadir,
                      pre=pre, post=post, salah_pre=[R.randint(1, 3) for _ in TOPIK], salah_post=[R.randint(1, 3) for _ in TOPIK], menit_pre=R.randint(9, 21), menit_post=R.randint(8, 19),
                      tugas=R.random() < .93, rencana=rencana, hari_rencana=R.randint(0, 6), bukti=bukti, hari_bukti=R.randint(24, 34), nilai_bukti=R.choice([70, 75, 80, 80, 85, 85, 90]) if bukti else None,
                      isi_umpan=R.random() < .93, umpan=[min(5, max(2, round(R.gauss(m, .65)))) for m in (4.3, 4.4, 3.6, 4.2, 3.7, 4.4)], kesan=KESAN[i % 10]))
json.dump(dict(topik=[t[0] for t in TOPIK], orang=orang), open(ROOT / "data" / "peserta.json", "w", encoding="utf-8"), ensure_ascii=False, indent=1)
n = len(orang); print(n, "pre", sum(sum(o["pre"]) for o in orang) / n, "post", sum(sum(o["post"]) for o in orang) / n, "rencana", sum(o["rencana"] for o in orang), "bukti", sum(o["bukti"] for o in orang),
      [(k, sum(o["atasan_ikut"] == k for o in orang), sum(o["bukti"] for o in orang if o["atasan_ikut"] == k)) for k in (True, False)], "umpan", sum(o["isi_umpan"] for o in orang))
