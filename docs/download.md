---
hide:
  - navigation
---

# Download

!!! warning "Early preview"
    HAMLET is new. It runs on the air at W4ERJ every day, but expect rough edges and changes between versions.
    **Try the simulator first**, and keep transmit off until receive works. Problems and ideas are welcome on
    [GitHub](https://github.com/2richjohnson/hamlet/issues).

<!-- release:download:start -->
## HAMLET 0.6.3

Released **23 December 2026**. [Release notes](https://github.com/2richjohnson/hamlet/releases/tag/v0.6.3) · [All versions](https://github.com/2richjohnson/hamlet/releases)

<div class="dl-grid" markdown>

<div class="dl-card" markdown>
### :material-microsoft-windows: Windows

[:material-microsoft-windows: Windows installer](https://github.com/2richjohnson/hamlet/releases/download/v0.6.3/HAMLET-0.6.3-windows-setup.exe){ .md-button .md-button--primary } <span class="dl-meta">HAMLET-0.6.3-windows-setup.exe · 38 MB</span>

Includes Direwolf and Hamlib. No administrator rights needed. [Install guide](wiki/install.md#windows)

<details><summary>SHA-256</summary><code class="sha">b7e341da500a8bb517d58e9e700efe5a81708b5c3a07c72939b257dbd2c1aadf</code></details>
</div>

<div class="dl-card" markdown>
### :material-raspberry-pi: Raspberry Pi and Linux

```bash
pipx install hamlet-radio==0.6.3
hamlet setup
```

From [PyPI](https://pypi.org/project/hamlet-radio/). [Install guide](wiki/install.md#raspberry-pi-and-linux)
</div>

<div class="dl-card" markdown>
### :material-flask-outline: Try it, no radio

```bash
pipx install hamlet-radio==0.6.3
hamlet --sim
```

The simulator plays the other hams. [Getting started](wiki/getting-started.md)
</div>

</div>
<!-- release:download:end -->

## Before you install

- **Windows:** the installer isn't code-signed yet, so SmartScreen will warn. Choose *More info → Run anyway*.
- **Raspberry Pi:** Raspberry Pi OS (Bookworm or newer) or Debian, with Python 3.11 or later.
- **You'll want:** a radio with a sound-card interface (Digirig, AIOC, SignaLink or a radio's own USB audio).
  See [Radios](wiki/radios.md).

HAMLET is free and open source (MIT). The source is on [GitHub](https://github.com/2richjohnson/hamlet).
