#!/usr/bin/env bash
# Build the draft for https://w4erj.com/preview/ and upload it to Bluehost over SFTP.
# Only ever writes inside public_html/website_447f6270/preview/ (the account also hosts other live sites).
set -euo pipefail
cd "$(dirname "$0")/.."
KEY=${KEY:-$HOME/.ssh/w4erj_bluehost}
HOST=${HOST:-goiuspmy@50.6.19.97}
DEST=public_html/website_447f6270/preview
PY=${PY:-.venv/bin/python}
ZS=${ZS:-.venv/bin/zensical}
OUT=$(mktemp -d)

$PY tools/release.py || true
sed 's|^site_url: https://w4erj.com/|site_url: https://w4erj.com/preview/|' mkdocs.yml > mkdocs.preview.yml
printf '\nextra:\n  staging: true\n' >> mkdocs.preview.yml
trap 'rm -f mkdocs.preview.yml; rm -rf "$OUT"' EXIT
$ZS build -c -f mkdocs.preview.yml >/dev/null
cp -r site/. "$OUT/"
rm -rf site
$PY tools/bust.py "$OUT"
printf 'User-agent: *\nDisallow: /\n' > "$OUT/robots.txt"
# Pages: always re-check (Cloudflare and browsers otherwise keep them 2 h). Assets carry ?v=<hash>, so they can stay cached.
cat > "$OUT/.htaccess" <<'HT'
<IfModule mod_headers.c>
  <FilesMatch "\.(html|xml|json|txt)$">
    Header set Cache-Control "no-cache, must-revalidate"
    Header unset Expires
  </FilesMatch>
</IfModule>
HT
find "$OUT" -type d -exec chmod 755 {} +
find "$OUT" -type f -exec chmod 644 {} +

BATCH=$(mktemp)
( cd "$OUT"
  echo "-mkdir $DEST"
  find . -mindepth 1 -type d | sed "s|^\./|-mkdir $DEST/|"
  find . -type f | sed "s|^\./\(.*\)|put \"\1\" \"$DEST/\1\"|"
  find . -type f | sed "s|^\./|chmod 644 $DEST/|"
) > "$BATCH"
# safety: every command must target the preview folder
if grep -v " \"\?$DEST" "$BATCH" | grep -v "^-mkdir $DEST" | grep -q .; then
  echo "refusing: batch touches something outside $DEST" >&2; exit 1
fi
( cd "$OUT" && sftp -q -b "$BATCH" -i "$KEY" -o IdentitiesOnly=yes -o BatchMode=yes "$HOST" 2>&1 >/dev/null | grep -v "remote mkdir .*: Failure" || true )
# confirm the upload landed
page=$(curl -fsS -m 20 -H "Host: w4erj.com" http://50.6.19.97/preview/)
case "$page" in *"logo.svg?v="*) ;; *) echo "upload check failed" >&2; exit 1;; esac
rm -f "$BATCH"
echo "uploaded $(find "$OUT" -type f | wc -l) files to https://w4erj.com/preview/"
