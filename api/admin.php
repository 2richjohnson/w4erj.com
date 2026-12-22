<?php
// HAMLET network map + comments: W4ERJ's admin actions. POST {"token": ..., "action": ..., ...}
// Map: "list", "reset" (call). Comments: "comments" (status: new|done|all), "comment_status" (id, status: new|done|deleted).
// The comments-only review_token (config.php) may use just the comment actions.
// The token lives in config.php (never in the repo). "reset" removes a station and its key, so the real owner can
// register again (for a squatted callsign, or a station that lost its key).
declare(strict_types=1);
require __DIR__ . '/lib.php';

header('Access-Control-Allow-Origin: *');  // the review page lives on w4erj.com; this answers on report.w4erj.com
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    header('Access-Control-Allow-Methods: POST');
    header('Access-Control-Allow-Headers: Content-Type');
    http_response_code(204);
    exit;
}
$tok = (string) (cfg()['admin_token'] ?? '');
$rtok = (string) (cfg()['review_token'] ?? '');
$r = json_decode((string) file_get_contents('php://input', false, null, 0, MAX_BODY), true);
$given = is_array($r) ? (string) ($r['token'] ?? '') : '';
$admin = strlen($tok) >= 32 && hash_equals($tok, $given);
$review = $admin || (strlen($rtok) >= 32 && hash_equals($rtok, $given));
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !is_array($r) || !$review) {
    usleep(500000);
    reply(403, ['error' => 'no']);
}
$action = (string) ($r['action'] ?? '');
if ($action === 'comments' || $action === 'comment_status') {
    $pdo = db();
    $pdo->exec('CREATE TABLE IF NOT EXISTS comment (
        id INTEGER PRIMARY KEY, at INTEGER NOT NULL, call TEXT NOT NULL, name TEXT NOT NULL, topic TEXT NOT NULL,
        text TEXT NOT NULL, contact TEXT NOT NULL, who TEXT NOT NULL, status TEXT NOT NULL DEFAULT "new")');
    if ($action === 'comments') {
        $want = (string) ($r['status'] ?? 'new');
        $sql = 'SELECT id, at, call, name, topic, text, contact, status FROM comment'
             . ($want === 'all' ? " WHERE status != 'deleted'" : ' WHERE status = ?') . ' ORDER BY id DESC LIMIT 500';
        $st = $pdo->prepare($sql);
        $st->execute($want === 'all' ? [] : [$want]);
        $counts = $pdo->query('SELECT status, COUNT(*) n FROM comment GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);
        reply(200, ['ok' => true, 'comments' => $st->fetchAll(PDO::FETCH_ASSOC), 'counts' => $counts]);
    }
    $status = (string) ($r['status'] ?? '');
    if (!in_array($status, ['new', 'done', 'deleted'], true)) reply(400, ['error' => 'status: new, done or deleted']);
    $st = $pdo->prepare('UPDATE comment SET status = ? WHERE id = ?');
    $st->execute([$status, (int) ($r['id'] ?? 0)]);
    reply(200, ['ok' => true, 'changed' => $st->rowCount()]);
}
if (!$admin) {
    reply(403, ['error' => 'no']);
}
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
