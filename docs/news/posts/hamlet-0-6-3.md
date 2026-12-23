---
date: 2026-12-23
categories:
  - Releases
slug: hamlet-0-6-3
---

# HAMLET 0.6.3: one bad cable no longer takes your other radios down

0.6.3 gives each radio its own Direwolf, says plainly which cable the computer can't see, and makes the Radios tab's
Apply touch only what you changed.

<!-- more -->

## Each radio gets its own Direwolf

With two or more radios, a single Direwolf used to run them all. When one radio's USB sound card vanished (an AIOC
cable knocked off USB by HF RF, say), Direwolf couldn't start, and the *other* radio's packet went down with it. Now
each radio has its own Direwolf, so a missing cable only takes its own radio off the air.

One-radio stations, and stations where you run Direwolf yourself, don't change.

## It says what's wrong

Instead of "Direwolf not connected", the setup page names the radio and the missing part, for example *"UV-K6: the
computer can't see its cable. Sound card AllInOneCable and PTT port missing. Replug; if it doesn't come back,
reboot."*

## Also

- **Apply** in the Radios tab restarts and checks only the programs whose settings changed. If it ever has to roll
  back, it says so in red and shows the settings really in effect.
- **VARA** listens on any HF frequency once it's the radio's mode; the compliance guard still decides what may go out
  unattended.
- **SWR, ALC and power** after a transmission show the typical reading, so a spike at key-up no longer reads as a
  bad SWR.
- **Waterfall** scale in MHz like the radio, with the dial marked; hover the dashed lines to see what they mark.
- **Terminal** connects through digipeaters (`K1AJD-7 VIA KP2L-10`).

## What you need to do

- **Pi / Linux:** the console's **Upgrade now** button (Software tile), or `hamlet upgrade`.
- **Windows:** run the new installer from [Download](../../download.md) over your current install.
- With two or more radios, HAMLET splits Direwolf on its first start, so APRS and packet go quiet for a few seconds.

Still early software: [tell us how it goes](../../comments.md).
