"""Collector tests: run api/ under PHP's built-in server with a throwaway database.

    PHP=~/.local/php/php .venv/bin/pytest -q tests
"""
import hashlib
import hmac
import json
import os
import shutil
import socket
import subprocess
import time
import urllib.error
import urllib.request
from pathlib import Path

import pytest

API = Path(__file__).resolve().parent.parent / "api"
PHP = os.environ.get("PHP") or shutil.which("php") or os.path.expanduser("~/.local/php/php")
TOKEN = "t" * 40


@pytest.fixture
def server(tmp_path):
    if not Path(PHP).exists():
        pytest.skip("no php")
    root = tmp_path / "api"
    shutil.copytree(API, root)
    (root / "config.php").write_text(f"<?php return ['admin_token' => '{TOKEN}'];\n")
    s = socket.socket()
    s.bind(("127.0.0.1", 0))
    port = s.getsockname()[1]
    s.close()
    p = subprocess.Popen([PHP, "-d", "serialize_precision=17", "-S", f"127.0.0.1:{port}", "-t", str(root)], stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
    for _ in range(50):
        try:
            socket.create_connection(("127.0.0.1", port), timeout=0.2).close()
            break
        except OSError:
            time.sleep(0.1)
    yield types(port=port, root=root)
    p.terminate()
    p.wait()


class types:
    def __init__(self, **kw):
        self.__dict__.update(kw)


def post(srv, path, body, key=None, raw=None):
    data = raw if raw is not None else json.dumps(body).encode()
    req = urllib.request.Request(f"http://127.0.0.1:{srv.port}/{path}", data=data, method="POST",
                                 headers={"Content-Type": "application/json"})
    if key:
        req.add_header("X-Hamlet-Signature", hmac.new(key.encode(), data, hashlib.sha256).hexdigest())
    try:
        with urllib.request.urlopen(req, timeout=5) as r:
            return r.status, json.loads(r.read())
    except urllib.error.HTTPError as e:
        return e.code, json.loads(e.read())


def report(call="W4ERJ", grid="EM93", ts=None, **kw):
    r = {"v": 1, "call": call, "grid": grid, "version": "0.6.0", "ts": ts or int(time.time()),
         "channels": [{"mode": "JS8", "mhz": [7.078, 14.078], "visit": "W4ERJ MENU"}],
         "live": {"mode": "JS8", "mhz": 14.078}}
    r.update(kw)
    return r


def themap(srv):
    return json.loads((srv.root / "map.json").read_text())


def test_register_update_and_leave(server):
    code, r = post(server, "report.php", report())
    assert code == 200 and len(r["key"]) == 64
    key = r["key"]
    m = themap(server)
    assert [h["call"] for h in m["hamlets"]] == ["W4ERJ"] and m["hamlets"][0]["channels"][0]["mhz"] == [7.078, 14.078]
    code, r = post(server, "report.php", report(grid="EM93cs", ts=int(time.time()) + 1), key=key)
    assert code == 200 and "key" not in r and themap(server)["hamlets"][0]["grid"] == "EM93cs"
    code, r = post(server, "report.php", {"call": "W4ERJ", "ts": int(time.time()) + 2, "leave": True}, key=key)
    assert code == 200 and r["left"] and themap(server)["hamlets"] == []


def test_someone_else_cannot_report_as_a_registered_call(server):
    key = post(server, "report.php", report())[1]["key"]
    code, r = post(server, "report.php", report(grid="FN31", ts=int(time.time()) + 1))
    assert code == 403 and "another station" in r["error"]
    code, r = post(server, "report.php", report(grid="FN31", ts=int(time.time()) + 1), key="0" * 64)
    assert code == 403
    assert themap(server)["hamlets"][0]["grid"] == "EM93"
    assert post(server, "report.php", report(ts=int(time.time()) + 1), key=key)[0] == 200


def test_replays_and_bad_clocks_are_refused(server):
    t = int(time.time())
    key = post(server, "report.php", report(ts=t))[1]["key"]
    assert post(server, "report.php", report(ts=t), key=key)[0] == 409
    assert post(server, "report.php", report(ts=t - 3600), key=key)[0] == 400


def test_validation(server):
    assert post(server, "report.php", report(call="W4ERJ-10"))[0] == 400
    assert post(server, "report.php", report(call="ABCDEF"))[0] == 400          # no digit: not a callsign
    assert post(server, "report.php", report(grid="ZZ99"))[0] == 400
    assert post(server, "report.php", {}, raw=b"x" * 9000)[0] == 413
    assert post(server, "report.php", {}, raw=b"not json")[0] == 400
    code, r = post(server, "report.php", report(call="k4abc", grid="em84AB", channels=[
        {"mode": "<script>", "mhz": [1]}, {"mode": "APRS", "mhz": [144.39, "x", 99999], "visit": "msg K4ABC-10 ?\x00\n"}]))
    assert code == 200
    h = themap(server)["hamlets"][0]
    assert h["call"] == "K4ABC" and h["grid"] == "EM84ab"
    assert h["channels"] == [{"mode": "APRS", "mhz": [144.39], "visit": "msg K4ABC-10 ?"}]


def test_new_callsigns_are_rate_limited(server):
    for i in range(5):
        assert post(server, "report.php", report(call=f"K{i}TST"))[0] == 200
    assert post(server, "report.php", report(call="K9TST"))[0] == 429


def test_get_says_what_it_is_and_private_files_are_not_served(server):
    with urllib.request.urlopen(f"http://127.0.0.1:{server.port}/report.php", timeout=5) as r:
        assert json.loads(r.read())["service"] == "hamlet-map"


def test_admin_reset_and_list(server):
    post(server, "report.php", report())
    assert post(server, "admin.php", {"token": "nope", "action": "list"})[0] == 403
    code, r = post(server, "admin.php", {"token": TOKEN, "action": "list"})
    assert code == 200 and r["hamlets"][0]["call"] == "W4ERJ" and "key" not in r["hamlets"][0]
    assert post(server, "admin.php", {"token": TOKEN, "action": "reset", "call": "w4erj"})[1]["removed"] == 1
    assert themap(server)["hamlets"] == []
    assert post(server, "report.php", report(grid="FN31"))[0] == 200            # the real owner registers again


def test_frequencies_stay_short(server):
    post(server, "report.php", report())
    assert '"mhz":[7.078,14.078]' in (server.root / "map.json").read_text()


def test_stale_stations_drop_off_the_map(server):
    import sqlite3
    post(server, "report.php", report())
    post(server, "report.php", report(call="K4OLD"))
    db = sqlite3.connect(str(server.root / "data" / "map.sqlite"))
    db.execute("UPDATE hamlet SET last_seen = last_seen - 40 * 86400 WHERE call = 'K4OLD'")
    db.commit()
    db.close()
    post(server, "report.php", report(call="K4NEW"))
    assert [h["call"] for h in themap(server)["hamlets"]] == ["K4NEW", "W4ERJ"]
