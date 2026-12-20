#!/usr/bin/env python3
"""Fill the release boxes on the site from GitHub Releases and PyPI, so they never go stale.

Rewrites everything between  <!-- release:NAME:start -->  and  <!-- release:NAME:end -->  in docs/*.md.
Run before every build (the GitHub Action does). Without network it leaves the pages as they are.
"""
from __future__ import annotations

import json
import re
import sys
import urllib.request
from datetime import datetime
from pathlib import Path

REPO = "2richjohnson/hamlet"
PYPI = "hamlet-radio"
DOCS = Path(__file__).resolve().parent.parent / "docs"


def get(url: str) -> dict:
    req = urllib.request.Request(url, headers={"Accept": "application/vnd.github+json", "User-Agent": "w4erj.com-build"})
    with urllib.request.urlopen(req, timeout=20) as r:
        return json.load(r)


def mb(n: int) -> str:
    return f"{n / 1e6:.0f} MB"


def blocks(rel: dict, pypi_version: str) -> dict[str, str]:
    tag = rel["tag_name"]
    ver = tag.lstrip("v")
    date = datetime.fromisoformat(rel["published_at"].replace("Z", "+00:00")).strftime("%-d %B %Y")
    exe = next((a for a in rel["assets"] if a["name"].endswith("-windows-setup.exe")), None)
    sha = (exe or {}).get("digest", "") or ""
    sha = sha.split(":", 1)[1] if sha.startswith("sha256:") else ""
    pypi_note = "" if pypi_version == ver else f" (PyPI has {pypi_version})"
    win = (f'[:material-microsoft-windows: Windows installer]({exe["browser_download_url"]}){{ .md-button .md-button--primary }}'
           f' <span class="dl-meta">{exe["name"]} · {mb(exe["size"])}</span>') if exe else "*No Windows installer in this release.*"
    out = {}
    out["home"] = (f'<div class="release" markdown>\n<span class="rel-tag">Latest release</span>\n\n'
                   f'**HAMLET {ver}** · {date} · *early preview*\n\n'
                   f'[Download](download.md){{ .md-button .md-button--primary }} [What\'s new]({rel["html_url"]}){{ .md-button }}\n</div>')
    out["download"] = "\n".join([
        f"## HAMLET {ver}",
        "",
        f"Released **{date}**. [Release notes]({rel['html_url']}) · [All versions](https://github.com/{REPO}/releases)",
        "",
        '<div class="dl-grid" markdown>',
        "",
        '<div class="dl-card" markdown>',
        "### :material-microsoft-windows: Windows",
        "",
        win,
        "",
        "Includes Direwolf and Hamlib. No administrator rights needed. [Install guide](wiki/install.md#windows)",
        "",
        (f'<details><summary>SHA-256</summary><code class="sha">{sha}</code></details>' if sha else ""),
        "</div>",
        "",
        '<div class="dl-card" markdown>',
        "### :material-raspberry-pi: Raspberry Pi and Linux",
        "",
        "```bash",
        f"pipx install {PYPI}=={ver}",
        "hamlet setup",
        "```",
        "",
        f"From [PyPI](https://pypi.org/project/{PYPI}/){pypi_note}. [Install guide](wiki/install.md#raspberry-pi-and-linux)",
        "</div>",
        "",
        '<div class="dl-card" markdown>',
        "### :material-flask-outline: Try it, no radio",
        "",
        "```bash",
        f"pipx install {PYPI}=={ver}",
        "hamlet --sim",
        "```",
        "",
        "The simulator plays the other hams. [Getting started](wiki/getting-started.md)",
        "</div>",
        "",
        "</div>",
    ])
    return out


def main() -> int:
    try:
        rel = get(f"https://api.github.com/repos/{REPO}/releases/latest")
        pv = get(f"https://pypi.org/pypi/{PYPI}/json")["info"]["version"]
    except Exception as e:  # offline: keep what's there
        print(f"release info not fetched ({e}); pages left as they are", file=sys.stderr)
        return 0
    new = blocks(rel, pv)
    for md in DOCS.rglob("*.md"):
        s = md.read_text()
        t = s
        for name, body in new.items():
            t = re.sub(rf"(<!-- release:{name}:start -->\n).*?(\n<!-- release:{name}:end -->)",
                       lambda m: m.group(1) + body + m.group(2), t, flags=re.S)
        if t != s:
            md.write_text(t)
            print(f"updated {md.relative_to(DOCS)} -> {rel['tag_name']}")
    return 0


if __name__ == "__main__":
    sys.exit(main())
