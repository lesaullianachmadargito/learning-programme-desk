"""Memotong potret Moodle untuk halaman web."""
import pymupdf
from pathlib import Path
I = Path(__file__).resolve().parent.parent / "img"
for n, k in dict(kursus=(250, 330, 1420, 1500), hadir=(30, 655, 1700, 1825), tes=(20, 2180, 1700, 3310), evaluasi=(300, 1260, 1450, 2180)).items():
    if not (I / f"{n}.png").exists(): continue
    s = pymupdf.open(I / f"{n}.png"); p = s[0]; f = p.rect.width / pymupdf.Pixmap(str(I / f"{n}.png")).width
    x = p.get_pixmap(clip=pymupdf.Rect(*[v * f for v in k]), matrix=pymupdf.Matrix(1 / f, 1 / f)); x.save(I / f"moodle-{n}.jpg", jpg_quality=86); print(n, x.width, x.height)
