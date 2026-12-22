#!/usr/bin/env bash
# Build the LIVE site for https://w4erj.com/ (development notice on) and upload it to Bluehost over SFTP.
# Writes only inside public_html/website_447f6270/, never into its api/, preview/, .well-known/ or cgi-bin/
# folders, and never deletes anything (the account also hosts other live sites).
set -euo pipefail
cd "$(dirname "$0")/.."
KEY=${KEY:-$HOME/.ssh/w4erj_bluehost}
HOST=${HOST:-goiuspmy@50.6.19.97}
DEST=public_html/website_447f6270
PY=${PY:-.venv/bin/python}
ZS=${ZS:-.venv/bin/zensical}
OUT=$(mktemp -d)

$PY tools/release.py || true
cp mkdocs.yml mkdocs.live.yml
printf '\nextra:\n  devmode: true\n' >> mkdocs.live.yml
trap 'rm -f mkdocs.live.yml; rm -rf "$OUT"' EXIT
$ZS build -c -f mkdocs.live.yml >/dev/null
cp -r site/. "$OUT/"
rm -rf site
$PY tools/bust.py "$OUT"
printf 'User-agent: *\nDisallow: /preview/\nDisallow: /review/\nDisallow: /api/\n' > "$OUT/robots.txt"
for d in api preview .well-known cgi-bin; do  # the site must never carry files for the server's own folders
  if [ -e "$OUT/$d" ]; then echo "refusing: the build has a $d/ folder" >&2; exit 1; fi
done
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
# safety: every command must target the site folder, and nothing inside api/, preview/, .well-known/ or cgi-bin/
if grep -v " \"\?$DEST/" "$BATCH" | grep -v "^-mkdir $DEST" | grep -q .; then
  echo "refusing: batch touches something outside $DEST" >&2; exit 1
fi
if grep -E "$DEST/(api|preview|\.well-known|cgi-bin)(/|\"| |$)" "$BATCH" | grep -q .; then
  echo "refusing: batch touches a server folder" >&2; exit 1
fi
if [ "${DRY:-}" = 1 ]; then grep -c "^put" "$BATCH"; grep -v "^chmod" "$BATCH" | head -8; cut -d\" -f4 "$BATCH" | grep -o "website_447f6270/[^/\"]*" | sort | uniq -c | sort -rn | head -20; exit 0; fi
( cd "$OUT" && sftp -q -b "$BATCH" -i "$KEY" -o IdentitiesOnly=yes -o BatchMode=yes "$HOST" 2>&1 >/dev/null | grep -v "remote mkdir .*: Failure" || true )
# confirm the upload landed
page=$(curl -fsS -m 20 -H "Host: w4erj.com" http://50.6.19.97/)
case "$page" in *"logo.svg?v="*) ;; *) echo "upload check failed" >&2; exit 1;; esac
rm -f "$BATCH"
echo "uploaded $(find "$OUT" -type f | wc -l) files to https://w4erj.com/"
