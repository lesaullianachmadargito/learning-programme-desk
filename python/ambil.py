"""Menjalankan sql/laporan.sql di basis data Moodle dan menyimpan hasilnya sebagai CSV."""
import csv, re, subprocess, sys
from pathlib import Path
ROOT = Path(__file__).resolve().parent.parent; MYSQL = sys.argv[1] if len(sys.argv) > 1 else "mysql"
for nama, q in re.findall(r"-- @(\w+)\n(.*?);", (ROOT / "sql" / "laporan.sql").read_text(encoding="utf-8"), re.S):
    r = subprocess.run([MYSQL, "-h127.0.0.1", "-P3319", "-uroot", "--default-character-set=utf8mb4", "--batch", "moodle", "-e", q], capture_output=True, check=True)
    baris = [b.split("\t") for b in r.stdout.decode("utf-8").splitlines()]
    with open(ROOT / "data" / f"{nama}.csv", "w", newline="", encoding="utf-8") as f: csv.writer(f).writerows([["" if x == "NULL" else x for x in b] for b in baris])
    print(nama, len(baris) - 1, baris[1] if len(baris) > 1 else "")
