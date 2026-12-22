---
hide:
  - navigation
  - toc
---

# Hamlets on the air

Stations running HAMLET that chose to report in. Click a station for its modes, its frequencies and **what to send
to visit it**.

<link rel="stylesheet" href="assets/leaflet/leaflet.css">

<div class="hcounts" id="hcounts"></div>
<div class="hfilters" id="hfilters"></div>
<div class="hgrid">
  <div id="hmap"></div>
  <div class="hside"><h3>Stations</h3><div id="hlist"><p class="hnone">Loading …</p></div></div>
</div>
<p class="herr" id="herr"></p>
<div class="hlegend">
  <span><span class="sw" style="background:#2f8f4e"></span>On the air (reported in the last 30 minutes)</span>
  <span><span class="sw" style="background:#e0952a"></span>Quiet (in the last day)</span>
  <span><span class="sw" style="background:#8b8f94"></span>Not heard for over a day</span>
</div>

<script src="assets/leaflet/leaflet.js"></script>
<script src="assets/map.js"></script>

## Put your hamlet on the map

In the HAMLET console (**0.6.0 or later**): **Workflow → Network map → Show this hamlet on w4erj.com/map**. That's all.

- The panel shows **exactly what gets sent**: your callsign, grid square, HAMLET version, the modes and frequencies
  visitors can use, and what they should send. Nothing else: no street address, messages or logs.
- Your dot sits in the middle of your **grid square** (4 characters, about 70 × 100 miles, unless you choose 6).
- Your hamlet reports every 10 minutes and when you change mode or band. Untick the box and the dot goes away.
- **The Mode filter shows the hamlets on that mode right now.** A hamlet runs one mode per radio, so one that has PSK31
  set up but is on packet at the moment shows under Packet, not PSK31. Its popup lists the other modes as "off right now".
- The first report gives your station a secret key, so nobody else can report as you. If someone has taken your
  callsign, or you lost your key, [contact W4ERJ](about.md).
- Nothing on the air depends on the map. A hamlet without internet just has no dot.

Your own console's **Heard map** shows everything your radios hear, map or no map.
