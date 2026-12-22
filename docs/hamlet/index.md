# What is HAMLET?

**HAMLET**, short for ***HAM Local Exchange & Transport***, **is an open, any-mode microsite and messaging system for amateur radio.** Like a hamlet, a small village, each station is a little place others can visit. Your station hosts a few pages
(news, station info, whatever you like) and a mailbox. Other hams reach it with the radio and mode they already use,
and each mode gets the same pages at the size it can carry.

![One site.txt, served as a 67-character APRS card, short JS8 lines, a numbered packet menu, or the full page over VARA](../assets/art/what.svg){ .wide-art }

## Any mode in, any mode out

A message left by JS8 can be read on APRS. One left over VARA can be picked up from a packet terminal. HAMLET holds
it and hands it over on whatever mode the other ham shows up on.

![A JS8 station leaves a message for a mobile; when the mobile's APRS beacon is heard, the message goes out live](../assets/art/across.svg){ .wide-art }

## What's inside

![Pages written once, messages for you or anyone, and paging the operator for a chat](../assets/art/inside.svg){ .wide-art }

- **Pages**, written once in a plain text file and sized for each mode.
- **Messages and mail**, held for pickup and delivered live when the other ham is heard.
- **Paging:** a visitor sends `CHAT` and your console rings.
- **Hamlet to hamlet:** stations find each other with a short `HELLO` *(new in 0.3.0)*.

## What you run

![Your radio, HAMLET on a Raspberry Pi or PC, and the console on your phone](../assets/art/run.svg){ .wide-art }

HAMLET runs on a Raspberry Pi or a Windows PC next to your radio. You manage it from a browser on your phone or
computer. It drives programs hams already trust (Direwolf, Hamlib, JS8, VARA, fldigi) rather than replacing them.

## Where the idea comes from

> *"Anytime, anywhere using any device, any ham can send a text message to any other ham by callsign alone."*
>
> Bob Bruninga, WB4APR (SK), inventor of APRS, in his
> [Universal Ham Radio Text Messaging Initiative](https://aprs.org/aprs-messaging.html)

Bob counted some 26 separate texting systems hams already had, and asked for software to tie them together. HAMLET
is one try at that, with a twist: he saw the APRS internet system as the backbone, and HAMLET tries to do it radio to
radio first. Several of his other ideas are on our list: [APRStt touch tone](ideas.md#any-radio-not-just-a-digital-one-ideas)
for any HT, and his Local Info Initiative (a hamlet showing up as an object on APRS radio screens).

## The principles

- **People first.** The network introduces hams and then gets out of the way. Messages are the fallback, not the goal.
- **An integration, not a replacement.** HAMLET connects APRS, packet, Winlink, JS8, VARA and fldigi. It never tries to supplant them.
- **Quiet by default.** It beacons only where beaconing is already the custom, and answers everywhere else.
- **Off-grid first.** No internet, central server or mains power in the critical path.
- **Part 97 by design.** Plain text, identified, and every transmission passes one compliance check. See [Part 97](../wiki/part97.md).

[Take the tour](tour.md){ .md-button .md-button--primary } [Watch the demo](../explore/demo/){ .md-button } [Download](../download.md){ .md-button }
