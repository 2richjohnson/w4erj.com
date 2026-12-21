---
date: 2026-12-21
categories:
  - Releases
slug: hamlet-0-5-0
---

# HAMLET 0.5.0: easy upgrades

HAMLET is changing fast, so 0.5.0 makes keeping up easy: the console tells you when a new version is out, and one
command upgrades safely.

<!-- more -->

## What's new

- **A Software tile and a header badge** say when a newer HAMLET is out, with what's new and what (if anything) you
  need to do. HAMLET checks once a day and sends nothing about your station.
- **`hamlet upgrade`** backs up your settings and messages, waits until the radio is quiet and no one is connected,
  installs the new version, restarts HAMLET, checks it came back, and **puts the old version back if it didn't**.
- **It never installs by itself.** As control operator, you decide when the software keying your transmitter changes.

This is the last upgrade by hand: `pipx upgrade hamlet-radio`, or the new Windows installer. After that,
[upgrading](../../wiki/install.md#upgrading) is one command.

73 de W4ERJ
