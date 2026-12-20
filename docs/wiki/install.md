# Install

*Written for HAMLET 0.4.0.*

## Windows

1. Download the installer from [Download](../download.md) and run it. No administrator rights are needed.
2. It installs HAMLET with **Direwolf** (packet and APRS) and **Hamlib** (radio control). HAMLET starts and stops them itself.
3. The console opens in your browser at **http://localhost:8090**. Use Start menu → **Stop HAMLET** to stop it.

Notes:

- It starts **receive-only**. Set your callsign, then add radios in the **Radios** tab.
- Sound cards are chosen by name, e.g. `USB Audio CODEC`.
- Push-to-talk uses a COM port's RTS/DTR or a CM108 sound card, because Direwolf for Windows can't key through Hamlib.
- The installer isn't code-signed yet: SmartScreen will warn. Choose *More info → Run anyway*.
- Settings, messages and logs live in `%LOCALAPPDATA%\HAMLET`.

## Raspberry Pi and Linux

On Raspberry Pi OS, Debian or Ubuntu:

```bash
sudo apt install direwolf libhamlib-utils pipx
pipx install hamlet-radio        # the package is hamlet-radio; the command is hamlet
hamlet setup                     # config and background services; prints anything that needs sudo
```

Then open the address it prints (for example `http://192.168.1.50:8090`) from any phone or PC on your network.
A first-run banner walks you through your callsign and grid, then **Radios → Add a radio**.

- `hamlet setup --dry-run` shows what it would do without changing anything.
- New stations start **receive-only**. Tick *Transmit enabled* once audio and push-to-talk work.

### Upgrading

```bash
pipx upgrade hamlet-radio
systemctl --user restart hamlet
```

### Optional programs

HAMLET uses these if you add a channel for them:

| For | Program |
|---|---|
| JS8 | JS8Call, or JF8Call (runs without a screen) |
| VARA HF | VARA, or XARA on a Raspberry Pi |
| PSK31 and other keyboard modes | fldigi |

If you already run fldigi or JS8Call yourself, HAMLET notices and offers to take over or leave yours alone.
