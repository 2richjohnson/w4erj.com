<?php
// HAMLET network map: W4ERJ's admin actions. POST {"token": ..., "action": "reset"|"list", "call": "..."}
// The token lives in config.php (never in the repo). "reset" removes a station and its key, so the real owner can
// register again (for a squatted callsign, or a station that lost its key).
declare(strict_types=1);
require __DIR__ . '/lib.php';

$tok = (string) (cfg()['admin_token'] ?? '');
$r = json_decode((string) file_get_contents('php://input', false, null, 0, MAX_BODY), true);
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || strlen($tok) < 32 || !is_array($r)
    || !hash_equals($tok, (string) ($r['token'] ?? ''))) {
    usleep(500000);
    reply(403, ['error' => 'no']);
}
$action = (string) ($r['action'] ?? '');
if ($action === 'list') {
    $rows = db()->query('SELECT call, grid, version, first_seen, last_seen FROM hamlet ORDER BY call')->fetchAll(PDO::FETCH_ASSOC);
    reply(200, ['ok' => true, 'hamlets' => $rows]);
}
if ($action === 'reset') {
    $call = strtoupper((string) ($r['call'] ?? ''));
    $st = db()->prepare('DELETE FROM hamlet WHERE call = ?');
    $st->execute([$call]);
    write_map();
    reply(200, ['ok' => true, 'removed' => $st->rowCount()]);
}
reply(400, ['error' => 'unknown action']);
