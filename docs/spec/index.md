# HAMLET on-air protocol (draft 0.1)

!!! warning "Draft for comment, not a standard yet"
    Draft 0.1, December 2026. Written from what the reference implementation (`hamlet-radio` 0.6.x) actually sends
    and understands, so most of it is already on the air. Anything that might still change is marked **Open**.
    Anything written down but not built yet is marked **Draft**. Comments are very welcome on the
    [Comments](../comments.md) page.

## What this is for

HAMLET is meant to work the way APRS does: a set of **conventions**, not one program. W4ERJ's HAMLET is the first,
*reference* implementation. Anyone (say, Joe, W3ABC) should be able to write his own, in any language and with his own
screens, and work with every other HAMLET station on the air, the way a Yaesu, a Kenwood and Direwolf all speak APRS.

This page covers only what has to match **between stations**: what goes over the air and how it's read. Everything
else is up to each implementation:

| Must match (this spec) | Each implementation's own business |
|---|---|
| Commands a visitor sends, and the words in an answer that a program reads | The wording of human-readable replies |
| How HAMLET rides each mode (framing, labels, splitting) | Screens, maps, settings, the language it's written in |
| The HELLO line hamlets use to find each other | When it beacons, how often it answers, rate limits |
| The report format for the shared map | How it decides it's allowed to transmit (Part 97 is each station's own job) |

The words **must**, **should** and **may** mean what they do in internet standards (RFC 2119).

## 1. Ground rules

1. **Plain text, readable by a person.** Every line on the air must make sense to an operator copying it by eye
   or ear. Programs parse the same text. No encryption, ever (§97.113(a)(4)).
2. **The callsign is the address.** Matching is case-insensitive.
3. **Must-ignore.** An unknown command, field or line is never an error. A station that gets something it
   doesn't understand answers with its main page, or ignores it. That's what lets new things be tried next to old ones.
4. **Identify.** Every transmission is identified as Part 97 requires. In the formats below, the station's
   callsign is part of the line wherever the mode doesn't already carry it.
5. **Each station follows its own rules for transmitting.** This spec says what a line looks like, never that a
   station must send it. Automatic control, attended operation and band segments are the licensee's call.

### Callsigns

```text
call     = prefix digit suffix [ "-" ssid ]
prefix   = 1*3 ( letter / digit )        ; at least the shape of an ITU prefix
suffix   = 0*3 ( letter / digit ) letter ; ends in a letter
ssid     = 1*2 digit                     ; 0-15 on AX.25
```

For example `W4ERJ`, `KD4AAA-9`, `VE3QBZ-1`. The **base call** is the call without `-ssid`; mail for `W4ERJ-7`
belongs to `W4ERJ`.

!!! note "Open"
    The reference implementation checks callsigns four slightly different ways today (one of them accepts `/P`).
    It will move to this one grammar. Should portable suffixes (`W4ERJ/M`) be accepted everywhere?

## 2. Pages: one site, served at the size each mode fits

A hamlet has pages, each with a short **card** and an optional longer body and numbered choices. How a station
stores its pages is its own business. What a visitor gets is fixed:

| Tier | Used on | What it is |
|---|---|---|
| **Card** | APRS, slow modes (JS8, Olivia) | One line, **≤ 67 characters** |
| **CW** | CW | The card's first 12 words (or a hand-written CW form), in capitals, ending ` K` |
| **Menu** | Packet, VARA, fast keyboard modes | The body, then the choices as ` <key> <label>`, then a blank line and the navigation line |

The navigation line is `? Help  B Bye` on the main page and `0 Back  B Bye` everywhere else.

## 3. Commands a visitor can send

These work on every mode. Commands are case-insensitive. Anything after the command is its argument.

| Command | Does | Reply (what a program can rely on) |
|---|---|---|
| `?` `H` `HELP` `M` `MENU` | The main page | The main page in this mode's tier |
| `<key>` | Follow a numbered choice on the current page | That page |
| `0` | Back to the main page | The main page |
| `MSG <call> <text>` | Leave a message for `<call>` | Begins `Stored` |
| `MSG <text>` | Leave a message for the station's operator | Begins `Stored` |
| `R` | Read your next waiting message | `<from> <mm/dd hhmmZ>: <text>`, plus ` (<n> more, R)` if more are waiting, or `No messages.` |
| `QRV <text>` | Say where and when you're on the air | `QRV set: <text>` |
| `QRV` | Who has said they're QRV | A list, or a "nobody" line |
| `WHERE <call>` | When and where `<call>` was last heard | `<call> … heard <where> <mm/dd hhmmZ>`, or `<call> not heard here.` |
| `CALL <call>` | Ask the hamlet to get someone on the air with you ([section 4](#4-call-meeting-someone-on-the-air)) | A status line |
| `CHAT` | Page the operator (connected modes) | A "paging" line |
| `CAPS` | What this hamlet supports | `HAMLET/<version> <profile> …` |
| `B` `BYE` `73` | End a session | `73 de <call>` |

A session (the "current page") lasts 30 minutes from the visitor's last line.

!!! note "Draft"
    `MSG <call>@<node> <text>` (mail for someone whose home is another hamlet), `QRV <mode> <freq> TIL <hhmm>Z`
    (presence that expires) and `WHERE` returning a home node are part of the design but not built yet. A station
    that doesn't support them yet treats the extra words as text.

!!! note "Open: CAPS"
    Today's reply is `HAMLET/0 core/0 site/0 mail/0 dir:qrv/0`. The design uses names like `page:menu/1`,
    `msg:short/1`. The shape will be fixed in draft 0.2.

## 4. CALL: meeting someone on the air

A ham asks a hamlet to reach someone: `CALL W3ABC`. The hamlet replies at once with what it knows, then does one of
these:

1. **He was heard on the caller's own mode lately:** it says so. The caller calls him directly.
2. **He can be asked:** the hamlet sends him a line ending in a question, for example
   `KD4AAA (APRS 144.390) wants you via W4ERJ. Y, N or SKED <when>?`
3. **Otherwise, or no answer:** it offers the caller `Leave a message? Y/N`.

The words that matter, which every implementation must understand:

| From | Words | Meaning |
|---|---|---|
| The person called | `Y` `YES` `YEP` `OK` | Yes: the hamlet tells the caller where to find him, or opens a relay chat ([section 5](#5-relay-chat-a-short-conversation-across-two-modes)) |
| The person called | `N` `NO` `NOPE` | Not now: the caller is told, and may leave a message |
| The person called | `SKED <anything>` | A proposal, passed to the caller as it was sent |
| The caller, after `Leave a message? Y/N` | `Y` (then one line of text) or `N` | Store the next line for him, or nothing |

Every answer to the caller must fit in **one APRS message (67 characters)**. How long to wait, how many CALLs to
allow and how recent "heard lately" is are each station's own choice.

!!! note "Draft"
    A caller-initiated `SKED <call> <time> <freq/mode>`, and saying where *you* are in the CALL
    (`CALL W3ABC QRV CW 7.045`), are designed but not built.

## 5. Relay chat: a short conversation across two modes

After a `Y`, a hamlet may pass a few lines back and forth between the two hams, each on his own mode (for example,
one on APRS and one on JS8). Each relayed line carries the sender's call and mode, in the style of the mode it goes
out on:

| Goes out on | Format | Example |
|---|---|---|
| APRS | `<call> (<mode>): <text>` | `KD4AAA (JS8): QSL 1900Z on 7.078` |
| JS8 | `FM <call> <mode> - <text>` | `FM KD4AAA APRS - QSL 1900Z ON 7.078` |
| Packet, VARA | `*** <call> (<mode>): <text>` | `*** KD4AAA (APRS): QSL 1900Z` |
| Keyboard modes | `FM <call> (<mode>): <text>` | `FM KD4AAA (APRS): QSL 1900Z` |

JS8 can't send `:` or `(`, which is why its form differs. A line that is **only** `BYE`, `73`, `QRT`, `SK` or `END`
ends the relay. The reference implementation also stops after 10 lines or 10 minutes, passes lines of up to 60
characters, and relays only between US calls (its reading of §97.115). Those limits are its own; another station
must make its own third-party traffic check.

## 6. "You have mail"

When a ham with waiting mail is heard on APRS, a hamlet may tell him:

```text
2 msgs for you at W4ERJ. R=read or C W4ERJ-1 145.010
```

`R=read` (send `R` by APRS message) and `C <call> <freq>` (connect by packet there) are the parts a ham or program
acts on.

## 7. HELLO: hamlets finding each other

One line, sent by an attended operator as a probe, and answered automatically by other hamlets:

```text
probe    HAMLET HELLO? DE W4ERJ EM93 M=JS8,PSK31,VARA,PKT,APRS
answer   HAMLET HELLO DE K4QRS EM84 M=JS8,APRS H=W4ERJ
```

| Field | Meaning |
|---|---|
| `HAMLET HELLO?` / `HAMLET HELLO` | A probe ("I'm here, who else is?") / an answer |
| `DE <call>` | Who sent it (left out on JS8, which carries the sender itself) |
| 4-character grid | Optional |
| `M=` | Modes this hamlet runs: `APRS`, `PKT`, `JS8`, `VARA`, `PSK31`, `PSK63`, `OLIVIA`, `RTTY`, `MFSK16`, `THOR16`, … |
| `H=` | Calls whose HELLO it heard (in an answer: the prober) |

On **JS8**, whose alphabet has no `=` or `,`, the same line uses `-` and `+`:
`HAMLET HELLO? EM93 M-JS8+PSK31 H-W4ERJ`. A probe may be followed by a short "how to visit" for humans
(`. Visit: C W4ERJ-1`, or on keyboard modes `To visit, send: W4ERJ DE YOURCALL MENU K`). Unknown fields must be
ignored, so the line can grow.

!!! note "Draft / Open"
    Regular HELLOs, a link-quality field (`Q=`) and "linked" status are designed but not built. **Open:** a version
    field (`V=1`) so stations know which draft the other speaks.

## 8. How HAMLET rides each mode

### APRS

Standard APRS messages (APRS101 chapter 14), including acks and the reply-ack form `{MM}AA`. A visitor sends a
command as an ordinary APRS message to the hamlet's call. Replies longer than 67 characters are split on word
boundaries, each part ending ` (1/3)`, ` (2/3)`, … Every part is a separate acked message.

!!! note "Open"
    Earlier design notes wrote the split as `1/3` without brackets. The reference implementation sends `(1/3)`.

### Keyboard modes (PSK31, Olivia, RTTY, MFSK, THOR)

The usual ham framing:

```text
W4ERJ DE KD4AAA MENU K                   a visitor's over to W4ERJ
KD4AAA DE W4ERJ                          the answer, identified at both ends
<reply text>
KD4AAA DE W4ERJ K
```

An over ends with `K`, `KN`, `BK`, `SK` or `AR`, or after about 6 seconds without text. Slow modes (Olivia) get the
card tier, fast ones (PSK31, RTTY) the menu.

### JS8

Ordinary JS8 directed messages to the hamlet's call:

| Visitor sends | Hamlet does |
|---|---|
| `W4ERJ MENU` (or any command from section 3) | Answers in the card tier |
| `W4ERJ MSG <text>` / `W4ERJ MSG TO:W3ABC <text>` | Stores it (JS8's own store-and-forward command) and confirms with `ACK MSG STORED` if the JS8 program doesn't |
| `W4ERJ INFO?` | `INFO HAMLET <version> <grid>. SEND W4ERJ MENU` |
| `W4ERJ SNR?`, `GRID?`, `STATUS?`, `HEARING?` | Answers in JS8Call's own wording (`SNR -05`, `GRID EM93`, `STATUS HAMLET ON`, `HEARING <up to 4 calls>` or `HEARING NONE`) when the JS8 program doesn't |

Text sent on JS8 is first fitted to JS8's alphabet (`A–Z 0–9 space . - + ? ! / \`): capitals, `=` → `-`, `&` → `+`,
`, : ;` → space, anything else left out. A hamlet that is "visible" may also acknowledge a station's
`@HB HEARTBEAT` with JS8Call's `HEARTBEAT SNR <±nn>`.

### Packet (AX.25 connected) and VARA

A connected session gets a greeting, then the main page as a menu:

```text
W4ERJ-1 HAMLET de W4ERJ (EM93)
<main page menu>
```

The greeting line is how a program knows it has reached a hamlet: **`<call> HAMLET de <call>`** at the start.
Lines from the hamlet itself, rather than a page, start with `*** ` (for example `*** W4ERJ: closing. 73`).

!!! note "Draft"
    A session may switch to a structured "full form" for hamlet-to-hamlet mail (`HAMLET/1 MSG`, with message IDs,
    time to live and receipts). Designed, not built.

## 9. The shared map

Hamlets may opt in to the map at [w4erj.com/map](../map.md). A station posts a small JSON report over HTTPS to
`https://report.w4erj.com/api/report.php` every 10 minutes, and whenever it changes:

```json
{"v": 1, "call": "W4ERJ", "grid": "EM93", "version": "0.6.3", "ts": 1798300000,
 "channels": [{"mode": "APRS", "mhz": [144.39], "visit": "APRS message to W4ERJ: ?", "on": true}],
 "live": {"mode": "JS8", "mhz": 14.078}, "listen_only": false}
```

The first report registers the call and returns a key. Every later report carries `X-Hamlet-Signature`, the
HMAC-SHA256 of the body with that key, so nobody else can move or remove the station. `{"v": 1, "call": …,
"ts": …, "leave": true}` takes the station off. Grid is 4 characters unless the operator chooses 6. Nothing else is sent.

## 10. Open questions for draft 0.2

- One callsign grammar everywhere, and whether `/P`-style suffixes count.
- A version on the air: `V=1` in HELLO, `HAMLET/1` in CAPS.
- The final shape of `CAPS`.
- `(1/3)` or `1/3` for split APRS replies.
- When `MSG call@node`, expiring `QRV` and home records go from draft to required.
- A shared set of **test cases** ("receive this line, send back that one") that any implementation can run to show
  it's compatible.

*Reference implementation: [HAMLET on GitHub](https://github.com/2richjohnson/hamlet). Design background:
[What is HAMLET](../hamlet/index.md).*
