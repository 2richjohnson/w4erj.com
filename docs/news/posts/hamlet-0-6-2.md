---
date: 2026-12-22
categories:
  - Releases
slug: hamlet-0-6-2
---

# HAMLET 0.6.2: packet and APRS on one radio, and listen in the browser

0.6.2 fixes packet on a radio that also does APRS, and lets you listen to any of your radios from the console.

<!-- more -->

## Fixed: packet and APRS on the same radio

If one radio (say an HT on an AIOC cable) had both an APRS mode and a packet mode, the packet mode didn't really work.
A connect went out, but came back as "connected on APRS", and HAMLET hung up. The Heard map also filed packet
stations under APRS. Now a radio's modes share one Direwolf channel, and HAMLET files what it hears under the mode
the radio is on. Connect attempts show in the Terminal as they go out.

For now, a radio's packet and APRS modes need the same speed (1200 baud on VHF). HAMLET tells you plainly if they
don't.

## New: listen to a radio

Each radio's waterfall has a **🔊** button. It plays that radio's receive audio in your browser, about half a second
behind the radio. It's listen only: nothing goes back to the radio.

## What you need to do

- **Pi / Linux:** the console's **Upgrade now** button (Software tile), or `hamlet upgrade`.
- **Windows:** run the new installer from [Download](../../download.md) over your current install.
- On its first start, HAMLET updates the Direwolf settings it wrote and restarts Direwolf once, so APRS and packet go
  quiet for a few seconds. Nothing else to change.

Still early software: [tell us how it goes](../../comments.md).
