---
hide:
  - toc
---

# Where HAMLET is heading

*Ideas from W4ERJ's design notes, December 2026. They're still evolving: tell us what you think on the
[comments page](../comments.md).*

!!! note "What's built and what isn't"
    Everything on this page is **an idea or a plan** unless it says *built*. The commands `?`, `WHERE`, `MSG` and `R`
    work today, on every mode a hamlet runs. A first version of `CALL` is **new in 0.6.1**;
    the hamlet-to-hamlet parts below are **not built yet**.

## What a hamlet is for

> **HAMLET makes your station reachable on every digital mode at once, shows who's around and where, and gets messages
> to you or onward, using the systems hams already run.**

It isn't mainly a mail system or a chat system. It's **reachability and awareness across modes**: your station's front
door, open on every mode it runs, with you at the controls.

- **One front door.** APRS, packet, JS8, PSK31 and VARA visitors reach the same pages, the same mailbox and the same
  way to page you. Every other system stays inside one mode.
- **Presence.** Who's around, and on which mode can I reach them right now?
- **Reaching you, not just your station.** Paging, chat and phone notifications, with Winlink as the last hop.
- **A multi-mode station that's easy and legal.** One console for Direwolf, JS8, fldigi, VARA and rig control, with a
  [Part 97](../wiki/part97.md) check on every transmission.

APRS messaging may finally get answered, too. Most hams turn APRS on and look at a map, because nobody ever replies to a
message. A hamlet always does: from your handheld, send `?` as an APRS message to `W4ERJ-10`.

## Calls first, messages second

The plan is to make the main thing an **operator-assisted call**: "get me W4C". A message is what happens when the
call doesn't go through. **The rule to remember: talk to the hamlet, say who, say what.**

![W4A on any mode asks hamlet W4B for W4C: MSG is stored and W4C is told when he's heard; CALL and hamlet-to-hamlet steps are planned](../assets/ideas/crossmode-msg.svg){ .wide-art }

![The words](../assets/ideas/the-words.svg){ .wide-art }

| W4A wants to… | Sends to the hamlet | |
|---|---|---|
| see what the hamlet can do | `?` | built |
| find W4C | `WHERE W4C` | built |
| leave W4C a message | `MSG W4C QRV 40M 2100Z` | built |
| read his own mail | `R` | built |
| reach W4C now | `CALL W4C` | **in testing** ([how it works](../wiki/visiting.md#calling-a-station-through-a-hamlet-in-testing)) |
| finish | `73` | built |

The same words on every mode; only the way you address the hamlet changes (full guide: [Visiting a hamlet](../wiki/visiting.md)):

| Mode | W4A sends |
|---|---|
| JS8 | pick the hamlet in JS8Call, type `MSG W4C …` |
| APRS | an APRS message to the hamlet's APRS call, e.g. `W4B-10` |
| Packet, VARA | connect to the hamlet, type the words |
| PSK31, RTTY, Olivia | `W4B DE W4A MSG W4C … K` |
| CW | the same framing (**not built**; HAMLET may only answer in CW while its operator is at the keyboard) |

**How a call goes (first version in testing; asking other hamlets is planned):** the hamlet answers right away with what it knows ("W4C heard 12 min ago on APRS,
asking, stand by"). If W4C is on a mode the hamlet can legally use right now, it asks him `Y / N / SKED`. If another
hamlet has heard him, it asks that hamlet. If nobody has: "W4C not available. Leave a message? Y/N". The message waits
about a day, and any hamlet that knows about it tells W4C when he turns up.

## JS8 as the backbone

Hamlets need a common HF meeting place. The plan is to start with **JS8**: it's popular and works on weak signals and
modest power, where packet struggles.

![Each hamlet has a local door (APRS, VHF packet) for local hams and a shared HF backbone between hamlets](../assets/ideas/hamlet-backbone.svg){ .wide-art }

- **A single-mode hamlet,** on whatever mode, still has its pages and a message store. It tells W4C about his message
  when it hears him.
- **A cross-mode hamlet** (HF and VHF, like W4ERJ's) bridges: an HT user on APRS in one town can reach someone in
  another town through two hamlets that share JS8.
- **Pull, not push.** JS8's usual frequencies are outside the bands where an unattended station may start a
  transmission (§97.221). An unattended hamlet may still *reply*, so every step is designed as an answer to someone who
  asked. Pushing news to another station waits for an operator at the keyboard.

## One HF radio, several modes

An HF radio can only be on one frequency, so a one-radio hamlet can't hear every mode at once. Three ways to run one:

![Hamlet with one HF radio, Hamlet plus an SDR receiver, and a station with several HF transceivers](../assets/ideas/hamlet-tiers.svg){ .wide-art }

- **Band and mode changes need the operator at the keyboard,** with a warning every time to check the radio is tuned,
  SWR is normal and it isn't stuck transmitting. HAMLET never changes band by itself. *(Built in 0.6.0: Go on the
  Dashboard, and after a restart HAMLET asks instead of retuning.)*
- **A day/night schedule** for the JS8 ear (your own times and bands, e.g. 20 m by day, 40 m at night): planned, and
  it follows the same rule.
- **Cheap ways to add a mode**, such as a VHF handheld with an AIOC or Digirig cable, a small SDR as a second ear, or a
  small QRP digital radio kept on JS8: a page of suggestions is planned.

## Any radio, not just a digital one *(ideas)*

A hamlet should be reachable from whatever radio a ham has in his hand. Two ideas on the list, neither built yet:

- **Touch tone from any HT.** Key in your callsign and a short code on the keypad, and the hamlet answers in a
  synthesized voice or in CW. Callsigns use the existing **APRStt** scheme by Bob Bruninga, WB4APR: each letter is its
  key plus A, B, C or D for its place on that key, so W is `9A`. It's the same few words as everywhere else:

    | Keys | Meaning |
    |---|---|
    | `*` callsign `#` | this is me |
    | `1#` | any mail for me? (read out) |
    | `2` callsign `#` | WHERE: when and on what mode he was last heard |
    | `3#` | CHAT: page the operator |
    | `4` callsign `#` number | leave a canned message (1 "call me", 2 "QRV on this frequency", 3 "73"…) |
    | `0#` | the menu, spoken |

    A ham without APRS could leave W4C a "call me", and W4C could get it on JS8. Voice and CW replies aren't data,
    so on simplex this would only run **while the operator is at the station**. Unattended, it belongs on a repeater
    whose owner wants it.
- **Show up on APRS radio screens.** Following WB4APR's Local Info Initiative, a hamlet would send itself as an APRS
  object ("W4ERJ hamlet: JS8 7.078, msg ? to W4ERJ-10"), so every APRS radio in range lists it, and some can tune to it
  from the screen. Quiet and local: only from the hamlet's own area, at a slow rate.
- **Bluetooth and hardware TNCs.** Radios with a built-in TNC, such as the Kenwood TH-D74 and TH-D75, Bluetooth TNCs like
  the Mobilinkd, and USB TNCs like the NinoTNC, plugged straight into HAMLET for APRS and packet, with no sound card.

## Tell us what you think

These are ideas, not promises. If you'd use them, or think they won't work, [leave a comment](../comments.md).
