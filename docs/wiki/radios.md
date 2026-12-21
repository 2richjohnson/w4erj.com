# Radios

*Written for HAMLET 0.5.0.*

HAMLET talks to your radio the way any digital-mode program does: **audio** through a sound card, **push-to-talk**,
and, for an HF rig, optional **radio control** (CAT).

## What you need per radio

| | VHF handheld for APRS | HF rig |
|---|---|---|
| Audio | An interface such as the AIOC, Digirig or a TNC | The rig's USB sound card (e.g. FT-991A) or an interface |
| Push-to-talk | The interface's serial line (RTS/DTR) or CM108 | CAT through rigctld, or a serial line |
| Radio control | Not needed | Recommended: HAMLET then knows the real frequency and sideband |

## Adding a radio

In the console, open **Radios → Add a radio**. HAMLET lists the sound cards and serial ports it finds, so you pick
from what's plugged in. For an HF rig, search your model by name for radio control.

Everything is saved in one settings file. HAMLET writes the Direwolf and rigctld settings from it, and **Apply**
rolls back automatically if a change stops something working.

## One HF radio, several modes

An HF rig can carry several channels (HF packet, JS8, VARA, PSK31), one at a time. The console's **Workflow** tab
shows which mode the radio is on and tunes to another with one click (click the same mode again to change band).
The **radio panel** on the Dashboard has one-click presets too.

A preset and a channel go together: if you add a preset in **Radios → Radio control → Presets**, also add its
frequency to the matching channel's **Frequency** list, or HAMLET won't send anything unattended there. HAMLET checks the radio's actual frequency and sideband before
it transmits on any channel.

## Tips

- **Start receive-only** and check the waterfall and heard list before enabling transmit.
- **Keep ALC low** on the HF data modes: lower the rig's data input gain until ALC barely moves.
