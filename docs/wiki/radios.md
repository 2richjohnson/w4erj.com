# Radios

*Written for HAMLET 0.6.0.*

HAMLET talks to your radio the way any digital-mode program does: **audio** through a sound card, **push-to-talk**,
and, for an HF rig, optional **radio control** (CAT).

## What you need per radio

| | VHF handheld for APRS | HF rig |
|---|---|---|
| Audio | An interface such as the AIOC, Digirig or a TNC | The rig's USB sound card (e.g. FT-991A) or an interface |
| Push-to-talk | The interface's serial line (RTS/DTR) or CM108 | CAT through rigctld, or a serial line |
| Radio control | Not needed | Recommended: HAMLET then knows the real frequency and sideband |

## Adding a radio

In the console, open **Radios → Add a radio or a mode**:

1. **Pick what it's for** (APRS, packet, JS8, VARA, PSK31…) and the **sound card** and **push-to-talk** from the
   drop-downs: HAMLET lists what's plugged in. **↻ Rescan** after plugging something in.
2. **Pick the bands.** HAMLET fills in the usual frequency and sideband for that mode on each band, and shows whether
   it may answer there on its own or only while you're at the console. Change the frequency if you like.
3. **Apply.** Everything is saved in one settings file. HAMLET writes the Direwolf and rigctld settings from it, and
   rolls back automatically if a change stops something working.

**JS8:** choose JF8Call (HAMLET installs and runs it for you, good for a Pi with no screen: about 6 minutes on a Pi 4)
or your own JS8Call (HAMLET talks to its TCP API).

## Radio control (CAT)

The CAT radio's card has:

- **Detect:** tries each serial port at each speed and names the radio it finds (it pauses radio control for up to
  half a minute and never transmits).
- **Test CAT:** reads the frequency, mode and power, to prove the cable and settings work.
- **Tune:** a WSJT-X-style test transmission. Press it and it turns red while transmitting; press again (or Esc) to
  stop, or it stops after 15 seconds. It sends a CW ID afterwards. Only while you're at the console, and Linux and
  Raspberry Pi only for now.

## One mode per radio

Each radio runs **one mode at a time**. On the **Dashboard**, pick **Radio → Mode → Band** and press **Go**: HAMLET
tunes the radio (if it has CAT), runs that mode's program, and switches the radio's other modes off. Their transmitters
stay locked until you pick them.

- **A radio without CAT** (an HT on an AIOC cable, say) is on whatever its knob says. Turn it to the new frequency
  first, then press Go.
- **HAMLET never changes band by itself.** After a band change it reminds you to check the radio is tuned, SWR is
  normal and it isn't stuck transmitting. If the radio is somewhere else after a restart, the Dashboard asks before
  it retunes.
- On HF, after Go, HAMLET can offer to **announce your hamlet** on that mode (while you're at the console).

## Tips

- **Start receive-only** and check the waterfall and heard list before enabling transmit.
- **Keep ALC low** on the HF data modes: lower the rig's data input gain until ALC barely moves.
