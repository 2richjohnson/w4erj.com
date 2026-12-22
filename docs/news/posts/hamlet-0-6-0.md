---
date: 2026-12-22
categories:
  - Releases
slug: hamlet-0-6-0
---

# HAMLET 0.6.0: radio first, and a map

0.6.0 changes how you run your station: pick a radio, a mode and a band, press **Go**. Setting up a radio is easier,
JS8 can be installed from the console, and hamlets can show up on the [map](../../map.md).

<!-- more -->

## What's new

- **Radio first.** The Dashboard starts with your radios. Pick **Radio → Mode → Band**, adjust the frequency if you
  like, and press **Go**: HAMLET tunes the radio, runs that mode's program and stops the radio's other modes.
  - **One mode per radio,** from the first start: a radio with CAT gets the mode it's tuned to; a radio without CAT
    gets its first mode, because HAMLET can't see its knob. The Dashboard tells you what it picked.
  - **HAMLET never changes band by itself.** If the radio is somewhere else after a restart, the Dashboard asks before
    it retunes, and after a band change it reminds you to check the radio is tuned and not stuck transmitting.
  - After Go, on HF, HAMLET can **offer to announce your hamlet** on that mode (once per half hour, while you're at
    the console). You can edit the text, or tell it not to ask for that mode.
- **Easier radio setup** (Radios tab): one card per radio, drop-downs of the sound cards and serial ports it finds,
  **Detect** (tries the CAT port at each speed), **Test CAT**, a band picker with the usual frequencies, and a
  WSJT-X-style **Tune** button (attended only, 15 seconds at most, CW ID afterwards; Linux and Raspberry Pi only for now).
- **JS8 in "Add a radio",** with **JF8Call installed for you** on a Raspberry Pi with no screen (`hamlet install jf8call`
  or the console's Install button, about 6 minutes on a Pi 4), or your own JS8Call.
- **The network map:** tick **Workflow → Network map** and your hamlet shows on [w4erj.com/map](../../map.md), with
  only the modes it's on right now.
- **A waterfall per radio,** side by side; "modes" instead of "channels" on every screen; presets are gone (Go does
  the job); Recently heard scrolls.

## What you need to do

- **Pi / Linux on 0.5.1:** the console's **Upgrade now** button (Software tile), or `hamlet upgrade`.
- **Windows:** run the new installer from [Download](../../download.md) over your current install.
- **After upgrading,** look at the Dashboard: each radio now runs one mode. Pick the one you want and press **Go**.

## Early, honestly

0.6.0 has been run in the simulator and on W4ERJ's station. **Go, Tune and the announcement's Send button haven't
been tried on the air yet.** Tell us how it goes on the [comments page](../../comments.md).

73 de W4ERJ
