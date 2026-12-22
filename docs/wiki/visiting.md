# Visiting a hamlet, mode by mode

*Written for HAMLET 0.6.0.*

You don't need HAMLET to use a hamlet: you use the radio and program you already have. **Talk to the hamlet, say who,
say what.** The words are the same on every mode; only the way you reach the hamlet changes. The examples use
W4ERJ's hamlet. Other hamlets use their own calls.

## The words

![The words: ?, MSG, R, WHERE, QRV, CHAT, 73, and CALL (in testing), with how to reach a hamlet on APRS, JS8, packet, VARA and PSK31](../assets/ideas/the-words.svg){ .wide-art }

| Send | Does | |
|---|---|---|
| `?` or `MENU` | the menu (then a number opens a page, `0` goes back to the top) | |
| `MSG text` | leaves a message for the hamlet's operator | |
| `MSG W4C text` | leaves a message for W4C; he's told when the hamlet hears him | |
| `R` | reads your messages | |
| `WHERE W4C` | where and when W4C was last heard, and his QRV note | |
| `QRV text` | says where you can be found, e.g. `QRV 7.078 evenings` | |
| `CHAT` | pages the operator for a live chat | |
| `73` | leaves (`B` also works on packet) | |
| `CALL W4C` | asks the hamlet to reach W4C for you, live | **new: in testing at W4ERJ, in the next release** |

## Mode by mode

=== "APRS"

    Send an **APRS message** to the hamlet's APRS call (W4ERJ: `W4ERJ-10`, 144.390), from any APRS radio or app.
    The message text is the word:

    ```text
    To: W4ERJ-10    MSG W4C QRV 40M 2100Z
    ```

    Answers come back as APRS messages of up to 67 characters, and they're acknowledged like any APRS message.

=== "JS8"

    In JS8Call, select the hamlet's call (W4ERJ) and type the word. On the air it reads:

    ```text
    W4A: W4ERJ MSG W4C QRV 40M 2100Z
    ```

    W4ERJ listens on 7.078 or 14.078. JS8Call's own form, `W4ERJ MSG TO:W4C …`, works too. An unattended hamlet only
    answers on JS8; it never starts a conversation there.

=== "Packet"

    Connect to the hamlet's packet call from any packet terminal, then type the words:

    ```text
    C W4ERJ-7
    MSG W4C QRV 40M 2100Z
    B
    ```

    W4ERJ: 145.010 (VHF), or 14.105 LSB (HF, Net 105, 300 baud).

=== "VARA"

    Connect to the hamlet's call (W4ERJ) from a VARA terminal, then type the words as on packet. W4ERJ: 7.105 or
    14.105 USB, 500 Hz.

=== "PSK31 and other fldigi modes"

    Frame your over the usual way, with the word in the middle:

    ```text
    W4ERJ DE W4A MSG W4C QRV 40M 2100Z K
    ```

    W4ERJ: PSK31 on 7.070 or 14.070 USB. The hamlet answers `W4A DE W4ERJ … K`.

=== "CW"

    **Not built yet.** The plan is the same framing (`W4ERJ DE W4A MSG W4C … K`). HAMLET could decode CW unattended,
    but it may only answer in CW while its operator is at the keyboard.

!!! note "One mode at a time"
    A hamlet's HF radio is on **one mode at a time**. Check the [map](../map.md) or W4ERJ's home page for the mode it's
    on now. Its APRS and VHF packet doors are usually always open.

## Calling a station through a hamlet *(in testing)*

`CALL W4C` asks the hamlet to reach W4C for you. It's running at W4ERJ now and comes in the next HAMLET release.

1. **The hamlet answers right away** with what it knows: `Looking for W4C: heard 12 min ago on APRS 144.390. Asking him, stand by.`
2. **If W4C can be asked,** the hamlet sends him: `W4A (JS8 7.078) wants you via W4ERJ. Y, N or SKED <when>?`
   It asks over APRS first, or into his session if he's connected, or on JS8 or PSK31 when the rules allow the
   hamlet to start a transmission there (on most HF frequencies that means its operator is at the keyboard).
3. **W4C answers** `Y`, `N` or `SKED 2100Z 7.078`, and the hamlet passes it back to you:
   `W4C says YES. He's on APRS 144.390: meet him there.`
4. **If he was heard on your own mode a moment ago,** the hamlet just says so: call him direct.
5. **If he doesn't answer, or can't be asked:** `Leave a message? Y/N`. Say `Y`, type one line, and it's stored for him.

Limits: three calls an hour per caller, and if W4C says `N`, nobody can call him through that hamlet for an hour.
This first version introduces you; it doesn't relay your conversation. Tell us what you think on the
[comments page](../comments.md).
