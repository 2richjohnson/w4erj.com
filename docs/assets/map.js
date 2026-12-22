// w4erj.com/map: hamlets that report in (api/report.php writes api/map.json).
(function () {
  "use strict";
  var el = document.getElementById("hmap");
  if (!el || !window.L) return;
  var onSite = /(^|\.)w4erj\.com$/.test(location.hostname);
  var DATA = new URLSearchParams(location.search).get("data") || (onSite ? "/api/map.json" : "https://report.w4erj.com/api/map.json");  // report.: straight to the server, no Cloudflare
  var COL = {"APRS": "#8e5bb0", "JS8": "#b89200", "HF packet": "#2f8f84", "Packet": "#2f8f84", "Packet 9600": "#2f8f84",
             "VARA HF": "#2f6fb4", "VARA FM": "#2f6fb4"};
  var ST = {up: ["on the air", "#2f8f4e"], quiet: ["quiet", "#e0952a"], down: ["not heard lately", "#8b8f94"]};
  var F = {mode: "All", status: "All"}, H = [], NOW = 0;

  function esc(s) { return String(s == null ? "" : s).replace(/[&<>"]/g, function (c) { return {"&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;"}[c]; }); }
  function grid2ll(g) {
    g = String(g || ""); if (!/^[A-R]{2}\d\d/i.test(g)) return null;
    var lon = (g.toUpperCase().charCodeAt(0) - 65) * 20 - 180 + +g[2] * 2, lat = (g.toUpperCase().charCodeAt(1) - 65) * 10 - 90 + +g[3];
    if (/^[A-R]{2}\d\d[A-X]{2}/i.test(g)) { lon += (g.toLowerCase().charCodeAt(4) - 97) / 12 + 1 / 24; lat += (g.toLowerCase().charCodeAt(5) - 97) / 24 + 1 / 48; }
    else { lon += 1; lat += 0.5; }
    return [lat, lon];
  }
  function status(h) { var a = NOW - h.last_seen; return a < 1800 ? "up" : a < 86400 ? "quiet" : "down"; }
  function ago(t) {
    var s = Math.max(0, NOW - t);
    return s < 90 ? "just now" : s < 3600 ? Math.round(s / 60) + " min ago" : s < 172800 ? Math.round(s / 3600) + " h ago" : Math.round(s / 86400) + " days ago";
  }
  function col(m) { return COL[m] || "#55606b"; }
  function onNow(h) { return (h.channels || []).filter(function (c) { return c.on !== false; }); }  // reports before 0.6 have no "on"
  function mhz(list) { return (list || []).map(function (f) { return (+f).toFixed(3).replace(/0+$/, "").replace(/\.$/, ""); }).join(", "); }

  var map = L.map(el, {scrollWheelZoom: false, worldCopyJump: true}).setView([38, -90], 4);
  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {maxZoom: 10, attribution: "&copy; OpenStreetMap contributors"}).addTo(map);
  var layer = L.layerGroup().addTo(map), marks = {};

  function popup(h) {
    var s = status(h);
    return '<div class="hpop"><b class="c">' + esc(h.call) + "</b> · " + esc(h.grid) + " · HAMLET " + esc(h.version)
      + '<br><span class="hst ' + s + '">' + ST[s][0] + "</span> " + ago(h.last_seen)
      + (h.live && s === "up" ? "<br>Radio on <b>" + esc(h.live.mode) + " " + mhz([h.live.mhz]) + "</b>" : "")
      + (h.listen_only ? "<br><i>Listening only (not transmitting yet)</i>" : "")
      + '<table class="hch">' + onNow(h).map(function (c) {
          return '<tr><td><span class="sw" style="background:' + col(c.mode) + '"></span>' + esc(c.mode) + "</td><td>" + esc(mhz(c.mhz))
            + "</td></tr>" + (c.visit ? '<tr><td></td><td class="visit">send: ' + esc(c.visit) + "</td></tr>" : "");
        }).join("") + "</table>"
      + ((h.channels || []).some(function (c) { return c.on === false; })
          ? '<div class="hoff">Also set up, off right now: ' + (h.channels || []).filter(function (c) { return c.on === false; }).map(function (c) { return esc(c.mode); }).join(", ") + "</div>" : "")
      + "</div>";
  }
  function shown(h) {
    return (F.mode === "All" || onNow(h).some(function (c) { return c.mode === F.mode; })) && (F.status === "All" || status(h) === F.status);
  }
  function render() {
    layer.clearLayers(); marks = {};
    var rows = "", order = {up: 0, quiet: 1, down: 2};
    // hamlets in the same grid square share one spot: spread them on a small ring (in screen pixels, so it works at any zoom)
    var spot = {}, idx = {};
    H.forEach(function (h) { var ll = grid2ll(h.grid); if (ll && shown(h)) { var k = ll.join(","); spot[k] = (spot[k] || []).concat([h.call]); } });
    Object.keys(spot).forEach(function (k) { spot[k].sort().forEach(function (c, i) { idx[c] = [i, spot[k].length]; }); });
    function place(ll, call) {
      var n = idx[call][1]; if (n < 2) return ll;
      var a = 2 * Math.PI * idx[call][0] / n - Math.PI / 2, r = n < 7 ? 13 : 20;
      var p = map.project(ll, map.getZoom()).add([r * Math.cos(a), r * Math.sin(a)]);
      return map.unproject(p, map.getZoom());
    }
    H.slice().sort(function (a, b) { return order[status(a)] - order[status(b)] || a.call.localeCompare(b.call); }).forEach(function (h) {
      var ll = grid2ll(h.grid); if (!ll || !shown(h)) return;
      ll = place(ll, h.call);
      var s = status(h);
      marks[h.call] = L.circleMarker(ll, {radius: 9, color: "#fff", weight: 2, fillColor: ST[s][1], fillOpacity: 0.95}).bindPopup(popup(h), {autoPanPaddingTopLeft: [20, 70], maxWidth: 340}).addTo(layer);
      rows += '<button class="hrow" data-c="' + esc(h.call) + '"><span class="c">' + esc(h.call) + '</span><span class="g">' + esc(h.grid)
        + '</span><span class="hst ' + s + '">' + ST[s][0] + '</span><span class="m">' + onNow(h).map(function (c) { return esc(c.mode); }).join(" · ")
        + " · " + ago(h.last_seen) + "</span></button>";
    });
    document.getElementById("hlist").innerHTML = rows || (H.length ? '<p class="hnone">No stations match these filters.</p>'
      : '<p class="hnone">No hamlets have reported yet. <b>Be the first:</b> see how to join below.</p>');
    document.querySelectorAll(".hrow").forEach(function (b) {
      b.onclick = function () { var c = b.dataset.c, m = marks[c]; m.openPopup(); map.setView(m.getLatLng(), Math.max(map.getZoom(), 6)); };
    });
    var n = function (s) { return H.filter(function (h) { return status(h) === s; }).length; };
    var modes = {}; H.forEach(function (h) { onNow(h).forEach(function (c) { modes[c.mode] = 1; }); });
    if (F.mode !== "All") modes[F.mode] = 1;  // keep the chosen chip even if nobody's on it right now
    document.getElementById("hcounts").innerHTML = '<div class="hcount"><b>' + n("up") + "</b>on the air now</div>"
      + '<div class="hcount"><b>' + H.length + "</b>hamlets on the map</div>" + '<div class="hcount"><b>' + Object.keys(modes).length + "</b>modes</div>";
    chips(Object.keys(modes).sort());
  }
  function chips(modes) {
    var b = function (k, x, label) { return '<button class="hchip' + (F[k] === x ? " on" : "") + '" data-k="' + k + '" data-x="' + esc(x) + '">' + esc(label || x) + "</button>"; };
    document.getElementById("hfilters").innerHTML = "<span>Mode</span>" + ["All"].concat(modes).map(function (m) { return b("mode", m); }).join("")
      + "<span>Status</span>" + b("status", "All") + b("status", "up", "on the air") + b("status", "quiet", "quiet") + b("status", "down", "not heard lately");
    document.querySelectorAll(".hchip").forEach(function (c) { c.onclick = function () { F[c.dataset.k] = c.dataset.x; render(); }; });
  }
  map.on("zoomend", function () {  // re-spread shared spots; keep an open popup open
    if (!H.length) return;
    var open = Object.keys(marks).filter(function (c) { return marks[c].isPopupOpen(); })[0];
    render();
    if (open && marks[open]) marks[open].openPopup();
  });
  function load() {
    fetch(DATA, {cache: "no-store"}).then(function (r) { if (!r.ok) throw new Error("HTTP " + r.status); return r.json(); })
      .then(function (d) { NOW = d.now || Date.now() / 1000; H = d.hamlets || []; document.getElementById("herr").textContent = ""; render(); })
      .catch(function (e) { document.getElementById("herr").textContent = "Couldn't load the map data (" + e.message + "). Try reloading the page."; });
  }
  load();
  setInterval(load, 120000);
})();
