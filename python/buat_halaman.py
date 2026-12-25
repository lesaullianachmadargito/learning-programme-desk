import csv, json, re
from pathlib import Path
R = Path(__file__).resolve().parent.parent; b = lambda n: list(csv.DictReader(open(R / "data" / f"{n}.csv", encoding="utf-8")))
P, H, J, T, E = (b(n) for n in ("peserta", "kehadiran", "jawaban", "tugas", "evaluasi")); topik = list(dict.fromkeys(r["topik"] for r in J)); hit = lambda t, k: sum(int(r["benar"]) for r in J if r["tes"] == t and r["topik"] == k)
nil = lambda i, t: sum(int(r["benar"]) for r in J if r["id"] == i and r["tes"] == t) * 10; kirim = {(r["id"], r["tugas"]): r["tepat_waktu"] for r in T}
src = (R / "python" / "buat_excel.py").read_text(encoding="utf-8"); TG = eval(re.search(r"TG = (\[.*?\])\nfor i", src, re.S).group(1))
d = dict(topik=[[k, hit("Tes awal", k), hit("Tes akhir", k)] for k in topik], orang=[[r["nama"], r["unit"], r["atasan_ikut"], nil(r["id"], "Tes awal"), nil(r["id"], "Tes akhir"), sum(h["status"] in "HT" for h in H if h["id"] == r["id"]), kirim.get((r["id"], "Rencana aksi 30 hari"), ""), kirim.get((r["id"], "Bukti penerapan"), "")] for r in P],
         evaluasi=[[r["butir"], round(sum(int(x["isi"]) for x in E if x["kode"] == r["kode"]) / 28, 2)] for r in E[:6]], kerja=[[a, s, h, k] for a, s, h, k, _ in TG])
(R / "data.js").write_text("const D=" + json.dumps(d, ensure_ascii=False, separators=(",", ":")) + ";", encoding="utf-8"); print(d["evaluasi"], len(TG))
