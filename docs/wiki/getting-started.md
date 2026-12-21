# Getting started

*Written for HAMLET 0.5.0.*

The quickest way to see HAMLET is the **simulator**: it runs the whole console with pretend stations, so you can try
every feature without a radio.

## 1. Install

- **Windows:** run the installer from [Download](../download.md). If HAMLET started, stop it (Start menu → *Stop HAMLET*),
  then open a Command Prompt and run:

    ```bat
    "%LOCALAPPDATA%\Programs\HAMLET\HAMLET.exe" --sim
    ```

- **Raspberry Pi, Linux or a Mac:**

    ```bash
    pipx install hamlet-radio
    hamlet --sim
    ```

## 2. Open the console

Browse to **http://localhost:8090**. It opens on the **Workflow** tab, which shows what to set up next. The **Simulator** tab plays the other hams: send yourself an APRS message,
connect as a packet station, or page the operator for a chat.

## 3. Things to try

1. In **Simulator**, send `?` as an APRS station and watch the menu come back as a 67-character card.
2. Send `MSG hello from the sim`, then look in **Messages**.
3. Open **Site editor**, change a page, and preview how it looks on each mode.
4. Watch the **Heard map** fill with the simulated stations.

When you're ready for a real radio, see [Install](install.md) and [Radios](radios.md).
