#!/usr/bin/env bash
# Construit le zip installable (Modules > Gestionnaire de modules > Installer
# un module), avec le seul dossier navi/ à la racine, comme PrestaShop l'attend :
#   build/navi-VERSION.zip  (version figée, pour l'historique)
#   build/navi.zip          (nom fixe : lien stable .../releases/latest/download/navi.zip)
# Les vidéos déposées par les marchands (views/uploads/*.mp4) sont exclues.
#
# Usage : ./scripts/build-zip.sh

set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT"

./scripts/check-version-sync.sh >/dev/null
VERSION=$(grep -oP "\\\$this->version\s*=\s*'\K[0-9]+\.[0-9]+\.[0-9]+" navi/navi.php)

mkdir -p build
OUT="build/navi-$VERSION.zip"
rm -f "$OUT" build/navi.zip
python3 - "$OUT" <<'PY'
import pathlib, sys, zipfile
out = sys.argv[1]
with zipfile.ZipFile(out, "w", zipfile.ZIP_DEFLATED) as z:
    for path in sorted(pathlib.Path("navi").rglob("*")):
        if not path.is_file() or path.name == ".DS_Store" or ".git" in path.parts:
            continue
        if path.parent.as_posix() == "navi/views/uploads" and path.suffix.lower() == ".mp4":
            continue
        z.write(path, path.as_posix())
PY
cp "$OUT" build/navi.zip
echo "$OUT"
