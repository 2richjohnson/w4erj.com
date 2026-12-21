<?php
// HAMLET network map: stations post a small JSON report here (see README.md in this folder).
//
//   POST, Content-Type: application/json, body {"v":1,"call","grid","version","ts","channels",...}
//   X-Hamlet-Signature: hex HMAC-SHA256 of the raw body with the station's key (every report after the first)
//
// The first report from a callsign registers it and returns {"key": "..."}; after that only a report signed with
// that key can change or remove (body {"leave": true}) the entry.
declare(strict_types=1);
require __DIR__ . '/lib.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    reply(200, ['service' => 'hamlet-map', 'v' => MAP_VERSION, 'post' => 'JSON reports; see https://w4erj.com/map/']);
}
$raw = file_get_contents('php://input', false, null, 0, MAX_BODY + 1);
if ($raw === false || strlen($raw) > MAX_BODY) {
    reply(413, ['error' => 'report too large']);
}
$r = json_decode($raw, true);
if (!is_array($r)) {
    reply(400, ['error' => 'not JSON']);
}
$ts = (int) ($r['ts'] ?? 0);
if (abs($ts - time()) > CLOCK_SLACK) {
    reply(400, ['error' => 'clock: this station\'s time is more than 15 minutes off', 'now' => time()]);
}
$call = strtoupper((string) ($r['call'] ?? ''));
$leave = !empty($r['leave']);
[$rep, $err] = $leave ? [['call' => $call], null] : validate($r);
if ($err !== null) {
    reply(400, ['error' => $err]);
}
if (!preg_match('/^(?=.*\d)[A-Z0-9]{3,7}$/', $call)) {
    reply(400, ['error' => 'bad call']);
}

$pdo = db();
$pdo->beginTransaction();
$st = $pdo->prepare('SELECT key, ts, first_seen FROM hamlet WHERE call = ?');
$st->execute([$call]);
$row = $st->fetch(PDO::FETCH_ASSOC);
$now = time();
$newKey = null;

if ($row) {
    $sig = strtolower((string) ($_SERVER['HTTP_X_HAMLET_SIGNATURE'] ?? ''));
    if (!hash_equals(hash_hmac('sha256', $raw, $row['key']), $sig)) {
        $pdo->rollBack();
        reply(403, ['error' => "$call is already on the map from another station. If that's you and you lost its key, ask W4ERJ to reset it."]);
    }
    if ($ts <= (int) $row['ts']) {
        $pdo->rollBack();
        reply(409, ['error' => 'old or repeated report']);
    }
    if ($leave) {
        $pdo->prepare('DELETE FROM hamlet WHERE call = ?')->execute([$call]);
    } else {
        $pdo->prepare('UPDATE hamlet SET grid = ?, version = ?, report = ?, ts = ?, last_seen = ? WHERE call = ?')
            ->execute([$rep['grid'], $rep['version'], json_encode($rep, JSON_UNESCAPED_SLASHES), $ts, $now, $call]);
    }
} else {
    if ($leave) {
        $pdo->rollBack();
        reply(200, ['ok' => true, 'left' => true]);
    }
    $who = client_id();
    $n = $pdo->prepare('SELECT COUNT(*) FROM reg WHERE who = ? AND at > ?');
    $n->execute([$who, $now - 3600]);
    if ((int) $n->fetchColumn() >= REG_PER_IP_HOUR) {
        $pdo->rollBack();
        reply(429, ['error' => 'too many new callsigns from this address; try again in an hour']);
    }
    $newKey = bin2hex(random_bytes(32));
    $pdo->prepare('INSERT INTO hamlet (call, key, grid, version, report, ts, first_seen, last_seen) VALUES (?,?,?,?,?,?,?,?)')
        ->execute([$call, $newKey, $rep['grid'], $rep['version'], json_encode($rep, JSON_UNESCAPED_SLASHES), $ts, $now, $now]);
    $pdo->prepare('INSERT INTO reg (who, at) VALUES (?, ?)')->execute([$who, $now]);
}
$pdo->commit();
write_map();
reply(200, ['ok' => true, 'left' => $leave] + ($newKey ? ['key' => $newKey] : []));
