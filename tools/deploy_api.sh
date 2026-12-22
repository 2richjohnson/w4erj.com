#!/usr/bin/env bash
# Upload the network-map collector (api/) to Bluehost. Only ever writes inside public_html/website_447f6270/api/,
# and never uploads map.json or the database (the server owns those).
# The admin token lives in ~/.config/w4erj/api-config.php (created on first run, never committed).
set -euo pipefail
cd "$(dirname "$0")/.."
KEY=${KEY:-$HOME/.ssh/w4erj_bluehost}
HOST=${HOST:-goiuspmy@50.6.19.97}
DEST=public_html/website_447f6270/api
CONF=$HOME/.config/w4erj/api-config.php

if [ ! -f "$CONF" ]; then
  mkdir -p "$(dirname "$CONF")"
  ( umask 077; printf "<?php return ['admin_token' => '%s'];\n" "$(python3 -c 'import secrets; print(secrets.token_hex(24))')" > "$CONF" )
  echo "made a new admin token in $CONF"
fi
if ! grep -q review_token "$CONF"; then  # comments-only key for W4ERJ's review page (can't touch the map)
  python3 - "$CONF" <<'PY'
import re, secrets, sys
p = sys.argv[1]; s = open(p).read()
s = s.replace("];", ", 'review_token' => '%s'];" % secrets.token_hex(24), 1)
open(p, "w").write(s)
PY
  echo "added a review_token to $CONF"
fi

OUT=$(mktemp -d); trap 'rm -rf "$OUT"' EXIT
mkdir -p "$OUT/data"
cp api/report.php api/admin.php api/comment.php api/lib.php api/.htaccess "$OUT/"
cp api/data/.htaccess "$OUT/data/"
cp "$CONF" "$OUT/config.php"
find "$OUT" -type d -exec chmod 755 {} +
find "$OUT" -type f -exec chmod 644 {} +
chmod 600 "$OUT/config.php"

BATCH=$(mktemp)
{
  echo "-mkdir $DEST"
  echo "-mkdir $DEST/data"
  for f in report.php admin.php comment.php lib.php .htaccess config.php data/.htaccess; do
    echo "put \"$f\" \"$DEST/$f\""
  done
  for f in report.php admin.php comment.php lib.php .htaccess data/.htaccess; do echo "chmod 644 $DEST/$f"; done
  echo "chmod 600 $DEST/config.php"
} > "$BATCH"
if grep -v "$DEST" "$BATCH" | grep -q .; then echo "refusing: batch touches something outside $DEST" >&2; exit 1; fi
( cd "$OUT" && sftp -q -b "$BATCH" -i "$KEY" -o IdentitiesOnly=yes -o BatchMode=yes "$HOST" 2>&1 >/dev/null | grep -v "remote mkdir .*: Failure" || true )
rm -f "$BATCH"
page=$(curl -fsS -m 20 -H "Host: w4erj.com" http://50.6.19.97/api/report.php)
case "$page" in *hamlet-map*) echo "collector answering at /api/report.php";; *) echo "collector check failed: $page" >&2; exit 1;; esac
