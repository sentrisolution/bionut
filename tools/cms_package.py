#!/usr/bin/env python3
"""Hostinqə yüklənəcək bionut-cms.zip paketini yığır: config.php, baza və yüklənmiş fayllar daxil edilmir."""
import os
import zipfile

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
SRC = os.path.join(ROOT, "cms")
OUT = os.path.join(ROOT, "bionut-cms.zip")

with zipfile.ZipFile(OUT, "w", zipfile.ZIP_DEFLATED) as z:
    for d, _, files in os.walk(SRC):
        for f in files:
            p = os.path.join(d, f)
            r = os.path.relpath(p, SRC)
            if r in ("config.php", ".gitignore") or r.startswith(("app/data/", "_dl/")) or (r.startswith("uploads/") and r != "uploads/.htaccess"):
                continue
            z.write(p, r)
print("%s: %d fayl, %.1f MB" % (OUT, len(zipfile.ZipFile(OUT).namelist()), os.path.getsize(OUT) / 1048576))
