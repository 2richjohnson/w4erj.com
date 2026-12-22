# Operating

*Written for HAMLET 0.6.0.*

You run HAMLET from the **console** in a browser, on your phone or computer, on your home network.

## The console's tabs

| Tab | For |
|---|---|
| **Workflow** | The first screen: set up radios, pick the long-haul mode, your direct links, and a status strip. *New in 0.4.0* |
| **Dashboard** | Your radios: pick a radio, mode and band and press **Go**; the radio panel, a waterfall per radio, the modes running, recent activity *(new in 0.6.0)* |
| **Heard map** | Every station your radios decode, by mode, with conversations in progress |
| **Monitor** | Everything on the air, filtered by mode or to your own traffic |
| **Messages** | Messages for you and for others, with a choice of route |
| **Chat** | Live chats when a visitor pages you |
| **Operate** | Send and receive JS8 or PSK31 by hand |
| **Terminal** | Connect out to packet and VARA stations |
| **Site editor** | Write your pages, with a preview for every mode |
| **Radios** | One card per radio: its modes, Detect, Test CAT and Tune *(new in 0.6.0)* |

## Your pages

Your pages live in one plain text file, edited in the **Site editor**. You write each page once and HAMLET sizes it
for each mode. The preview shows exactly what an APRS, JS8, packet or VARA visitor will see.

## Messages

- Visitors leave messages with `MSG`. Ones for you show in **Messages** and on the dashboard.
- Messages for other hams are held. If that ham is heard on APRS, short ones go out live; otherwise they wait for `R`.
- You can send a message yourself, choosing the route or letting HAMLET pick.

## Winlink last hop

*New in 0.4.0, early.* Messages for you that stay unread for a while (2 hours by default) can go to your Winlink
mailbox, so they reach you on your phone or Winlink client. It uses the **Pat** Winlink client over the internet,
send-only, and needs your own Winlink account. Add to your settings file:

```toml
[winlink]
enabled = true
to = "YOURCALL"     # your Winlink address, or an email
after_min = 120
```

Then put your Winlink password into Pat (`pat configure`; HAMLET never sees it) and press **Send a test** in the
**Messages** tab.

## Opening tab

At the bottom of the **Workflow** tab, **Open HAMLET on** sets which tab the console opens on, for every browser.

## Attended and unattended

The header shows **ATTENDED** while you're at the console. Some transmissions, such as JS8 announcements and the
`HELLO` probe, only go out while you're attended. See [Part 97](part97.md).
