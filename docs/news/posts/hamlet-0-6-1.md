---
date: 2026-12-22
categories:
  - Releases
slug: hamlet-0-6-1
---

# HAMLET 0.6.1: CALL, first version

0.6.1 adds one word for visitors: `CALL`. Send `CALL W4C` to a hamlet and it tries to reach W4C for you. If it
can't, it offers to take a message.

<!-- more -->

## How a call goes

- **The hamlet answers right away** with what it knows: `Looking for W4C: heard 12 min ago on APRS 144.390. Asking him, stand by.`
- **If W4C was just heard on your own mode,** it says so, and you call him direct.
- **Otherwise it asks W4C** `Y, N or SKED <when>?` and passes his answer back to you. It asks over APRS first, or
  into his session if he's connected. On JS8 or PSK31 it asks only when the rules allow the hamlet to start a
  transmission there, which on most of HF means its operator is at the keyboard.
- **No answer, or no way to ask:** `Leave a message? Y/N`. Type one line and it's stored for him, like `MSG`.

Three calls an hour per caller, and if W4C says `N`, nobody can call him through that hamlet for an hour. This first
version introduces you; it doesn't relay your conversation or ask other hamlets yet. The details are in
[Visiting a hamlet](../../wiki/visiting.md#calling-a-station-through-a-hamlet-in-testing).

## What you need to do

- **Pi / Linux on 0.6.0:** the console's **Upgrade now** button (Software tile), or `hamlet upgrade`.
- **Windows:** run the new installer from [Download](../../download.md) over your current install.
- Nothing to change in your settings.

This is still early software, and `CALL` hasn't had much time on the air. Try it and
[tell us how it went](../../comments.md).
