# Operating

*Written for HAMLET 0.3.0.*

You run HAMLET from the **console** in a browser, on your phone or computer, on your home network.

## The console's tabs

| Tab | For |
|---|---|
| **Dashboard** | Channel status, the radio panel, the waterfall, recent activity |
| **Heard map** | Every station your radios decode, by mode, with conversations in progress |
| **Monitor** | Everything on the air, filtered by channel or to your own traffic |
| **Messages** | Messages for you and for others, with a choice of route |
| **Chat** | Live chats when a visitor pages you |
| **Operate** | Send and receive JS8 or PSK31 by hand |
| **Terminal** | Connect out to packet and VARA stations |
| **Site editor** | Write your pages, with a preview for every mode |
| **Radios** | Add and change radios and channels |

## Your pages

Your pages live in one plain text file, edited in the **Site editor**. You write each page once and HAMLET sizes it
for each mode. The preview shows exactly what an APRS, JS8, packet or VARA visitor will see.

## Messages

- Visitors leave messages with `MSG`. Ones for you show in **Messages** and on the dashboard.
- Messages for other hams are held. If that ham is heard on APRS, short ones go out live; otherwise they wait for `R`.
- You can send a message yourself, choosing the route or letting HAMLET pick.

## Attended and unattended

The header shows **ATTENDED** while you're at the console. Some transmissions, such as JS8 announcements and the
`HELLO` probe, only go out while you're attended. See [Part 97](part97.md).
