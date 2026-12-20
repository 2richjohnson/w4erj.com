# w4erj.com

Source for [w4erj.com](https://w4erj.com): the home of HAMLET (open any-mode ham radio microsite and messaging protocol), with a wiki, downloads, a map of hamlets on the air, and news.

- **Suggest a fix:** use *Edit this page* on any wiki page, or open a pull request. Rich Johnson, W4ERJ, reviews every change.
- **Nothing goes live without approval.** Every change is built to a password-protected staging site first. Publishing to w4erj.com needs W4ERJ's approval in GitHub.

Status: **draft**, not yet published.

## Build it

```bash
python3 -m venv .venv && .venv/bin/pip install zensical
.venv/bin/python tools/release.py     # fills the release boxes from GitHub Releases and PyPI
.venv/bin/zensical serve              # http://localhost:8000
```

Pages are Markdown in `docs/`. News posts go in `docs/news/posts/`. The interactive tour, demo and workflow diagrams
are plain HTML in `docs/explore/`.
