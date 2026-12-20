#!/usr/bin/env python3
"""Cache-busting for the built site: append ?v=<content hash> to every local asset a page references.

Cloudflare sits in front of w4erj.com and keeps images, CSS and JS for up to a day, so a changed logo would
otherwise stay old. HTML isn't cached, so once a page points at logo.svg?v=<new hash> the new file is fetched.

Usage: python tools/bust.py site
"""
from __future__ import annotations

import hashlib
import re
import sys
from pathlib import Path

EXT = (".svg", ".css", ".js", ".png", ".jpg", ".jpeg", ".webp", ".ico", ".gif")
ATTR = re.compile(r'''((?:src|href)\s*=\s*)(["'])([^"'#?]+?)(\2)''')
JS_SRC = re.compile(r'''(<script[^>]+src=)(["'])([^"'#?]+?)(\2)''')


def digest(p: Path, cache: dict) -> str:
    if p not in cache:
        cache[p] = hashlib.sha256(p.read_bytes()).hexdigest()[:10]
    return cache[p]


def bust(root: Path) -> int:
    cache: dict = {}
    changed = 0
    for page in root.rglob("*.html"):
        s = page.read_text(encoding="utf-8")

        def fix(m):
            url = m.group(3)
            if not url.lower().endswith(EXT) or re.match(r"^[a-z]+:|^//", url, re.I):
                return m.group(0)
            target = (root / url.lstrip("/")) if url.startswith("/") else (page.parent / url)
            try:
                target = target.resolve()
                target.relative_to(root.resolve())
            except (OSError, ValueError):
                return m.group(0)
            if not target.is_file():
                return m.group(0)
            return f"{m.group(1)}{m.group(2)}{url}?v={digest(target, cache)}{m.group(4)}"

        t = ATTR.sub(fix, s)
        if t != s:
            page.write_text(t, encoding="utf-8")
            changed += 1
    return changed


if __name__ == "__main__":
    root = Path(sys.argv[1] if len(sys.argv) > 1 else "site")
    print(f"cache-busted asset links in {bust(root)} pages")
