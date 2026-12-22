// w4erj.com/comments: send the form with fetch when we can, as a plain form post when we can't.
(function () {
  "use strict";
  var f = document.getElementById("cform");
  if (!f) return;
  var onSite = /(^|\.)w4erj\.com$/.test(location.hostname);
  var URL_ = onSite ? "/api/comment.php" : "https://report.w4erj.com/api/comment.php";  // GitHub staging copy: straight to the server
  f.action = URL_;
  document.getElementById("ct").value = Math.floor(Date.now() / 1000);
  document.getElementById("cback").value = location.pathname;
  var msg = document.getElementById("cmsg");
  var q = new URLSearchParams(location.search);
  if (q.get("sent")) { msg.className = "cmsg ok"; msg.textContent = "Thanks! Your comment went to W4ERJ."; }
  if (q.get("error")) { msg.className = "cmsg bad"; msg.textContent = q.get("error"); }
  f.addEventListener("submit", function (e) {
    if (!window.fetch || !window.FormData) return;  // the plain form post does the job
    e.preventDefault();
    var b = f.querySelector("button"); b.disabled = true; msg.className = "cmsg"; msg.textContent = "Sending…";
    var data = new URLSearchParams(new FormData(f)); data.set("js", "1");
    fetch(URL_, {method: "POST", body: data}).then(function (r) { return r.json().then(function (j) { return [r.ok, j]; }); })
      .then(function (x) {
        if (x[0]) { f.reset(); document.getElementById("ct").value = Math.floor(Date.now() / 1000); document.getElementById("cback").value = location.pathname;
                    msg.className = "cmsg ok"; msg.textContent = "Thanks! Your comment went to W4ERJ."; }
        else { msg.className = "cmsg bad"; msg.textContent = x[1].error || "Something went wrong. Please try again."; }
      })
      .catch(function () { msg.className = "cmsg bad"; msg.textContent = "Couldn't reach the site. Please try again in a minute."; })
      .then(function () { b.disabled = false; });
  });
})();
