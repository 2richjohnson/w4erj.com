# Part 97

*Written for HAMLET 0.5.0. This is how HAMLET applies the rules, not legal advice. You remain the control operator.*

Every transmission HAMLET makes passes through one **compliance guard**. If the guard says no, nothing is sent.

## What the guard checks

- **Plain text, identified.** No encryption, ever. Transmissions carry your callsign, and long VARA sessions get a CW ID.
- **Attended or unattended.** While you're at the console you're the control operator. When you're away, HAMLET
  follows the automatic-control rules.
- **Where unattended transmissions may go (§97.221).** On HF, HAMLET may start a transmission unattended only inside
  the automatic-control sub-bands, checked against the whole signal width, not just the dial frequency.
- **Replies are different.** Outside those sub-bands, HAMLET may still *answer* a station that called it, using a
  signal no wider than 500 Hz (§97.221(c)). That's how JS8, VARA 500 and PSK31 answer while you're away.
- **The radio's real frequency.** With radio control, HAMLET reads the rig's actual frequency and sideband before
  transmitting, and refuses if it's not on the mode's frequency.

## Quiet by default

HAMLET beacons only where beaconing is already the custom (APRS status, packet nets that beacon), never more often
than every 10 minutes. Everywhere else it only answers.

## Third-party traffic

Messages between licensed hams are ordinary amateur traffic. Don't use HAMLET to pass messages for non-hams, or
for business.
