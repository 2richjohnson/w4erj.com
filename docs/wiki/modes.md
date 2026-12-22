# Modes

*Written for HAMLET 0.6.0.*

Every mode gets the same pages, sized to what it can carry. Visitors send `?` or `MENU`, reply with a number to
open a page, `0` for the top, and `73` to leave.

| Mode | Visitors use | What they get | Notes |
|---|---|---|---|
| **APRS** | Any APRS radio or app | 67-character cards, acked | Answers messages to your APRS call. Never beacons onto 144.390 beyond your normal status. |
| **Packet** (VHF or HF) | A packet terminal: `C YOURCALL-7` | The numbered menu, mail, chat | Via Direwolf. HF packet uses 300 baud on the existing nets. |
| **JS8** | JS8Call: `YOURCALL MENU` | Short lines | Through JS8Call or JF8Call. Only answers; announcements need you at the console. |
| **VARA HF** | A VARA terminal: connect to your call | The full pages | Through VARA or XARA, 500 Hz. Sends a CW ID during long sessions. |
| **PSK31** (fldigi) | `YOURCALL DE THEIRCALL MENU K` | Typed replies | New in 0.3.0. HAMLET listens at dial + 1500 Hz. |
| **CW** | | | *Coming.* |

## Commands everywhere

![The words: ?, MSG, R, WHERE, QRV, CHAT, 73, and CALL (in testing)](../assets/ideas/the-words.svg){ .wide-art }

Mode by mode, with examples: [Visiting a hamlet](visiting.md).

| Send | Does |
|---|---|
| `?` or `MENU` | The top menu |
| a number | Opens that page; `0` goes back to the top |
| `MSG text` | Leaves a message for the station's operator |
| `MSG CALL text` | Leaves a message for any ham, held until they show up. From JS8Call, its own `MSG TO:CALL text` works too |
| `R` | Reads your messages |
| `QRV text` | Says where you can be found ("QRV 7.078 evenings") |
| `WHERE CALL` | Asks where another ham was last heard |
| `CHAT` | Pages the operator for a live chat |
| `73` | Leaves |

## Hamlet to hamlet

A hamlet can send a short `HELLO` that other hamlets answer, so stations find each other. From the console only, so
an operator is always present for the first call. *New in 0.3.0.*
