<?php
// HAMLET network map collector: shared code. Not reachable from the web (api/.htaccess denies it).
declare(strict_types=1);
ini_set('serialize_precision', '-1');   // 144.39, not 144.38999999999998636 (Bluehost's default is 17)

const MAP_VERSION = 1;
const MAX_BODY = 8192;
const CLOCK_SLACK = 900;          // a report's ts may be this far from the server's clock (seconds)
const KEEP_DAYS = 30;             // stations not heard for this long drop off map.json
const FORGET_DAYS = 120;          // ... and their key is forgotten after this long
const REG_PER_IP_HOUR = 5;        // new callsigns registered from one address per hour

function cfg(): array {
    static $c = null;
    if ($c === null) {
        $c = ['db' => __DIR__ . '/data/map.sqlite', 'admin_token' => '', 'map_json' => __DIR__ . '/map.json'];
        if (is_file(__DIR__ . '/config.php')) {
            $c = array_merge($c, (array) require __DIR__ . '/config.php');
        }
    }
    return $c;
}

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $path = cfg()['db'];
        if (!is_dir(dirname($path))) {
            mkdir(dirname($path), 0750, true);
        }
        $pdo = new PDO('sqlite:' . $path, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $pdo->exec('PRAGMA busy_timeout = 5000');
        $pdo->exec('CREATE TABLE IF NOT EXISTS hamlet (
            call TEXT PRIMARY KEY, key TEXT NOT NULL, grid TEXT NOT NULL, version TEXT NOT NULL,
            report TEXT NOT NULL, ts INTEGER NOT NULL, first_seen INTEGER NOT NULL, last_seen INTEGER NOT NULL)');
        $pdo->exec('CREATE TABLE IF NOT EXISTS reg (who TEXT NOT NULL, at INTEGER NOT NULL)');
    }
    return $pdo;
}

function reply(int $code, array $body): void {
    http_response_code($code);
    header('Content-Type: application/json');
    header('Cache-Control: no-store');
    echo json_encode($body, JSON_UNESCAPED_SLASHES);
    exit;
}

function client_id(): string {
    $ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? '?';
    return hash('sha256', 'hamlet-map|' . $ip);   // never store the address itself
}

function clean_text($s, int $max): string {
    $s = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', (string) $s);
    return trim(mb_substr($s ?? '', 0, $max));
}

/** Check a report and keep only the fields the map shows. Returns [report, error]. */
function validate(array $r): array {
    $call = strtoupper((string) ($r['call'] ?? ''));
    if (!preg_match('/^(?=.*\d)[A-Z0-9]{3,7}$/', $call)) {
        return [null, 'call must be a callsign without SSID, e.g. W4ERJ'];
    }
    $grid = (string) ($r['grid'] ?? '');
    if (!preg_match('/^[A-Ra-r]{2}[0-9]{2}([A-Xa-x]{2})?$/', $grid)) {
        return [null, 'grid must be a 4 or 6 character Maidenhead locator'];
    }
    $grid = strtoupper(substr($grid, 0, 4)) . strtolower(substr($grid, 4));
    $version = (string) ($r['version'] ?? '');
    if (!preg_match('/^\d+(\.\d+){1,3}[a-z0-9.+-]{0,12}$/i', $version)) {
        return [null, 'bad version'];
    }
    $chans = [];
    foreach (array_slice((array) ($r['channels'] ?? []), 0, 12) as $c) {
        if (!is_array($c)) continue;
        $mode = clean_text($c['mode'] ?? '', 24);
        if ($mode === '' || !preg_match('/^[A-Za-z0-9 .+\/-]+$/', $mode)) continue;
        $mhz = [];
        foreach (array_slice((array) ($c['mhz'] ?? []), 0, 8) as $f) {
            if (is_numeric($f) && $f >= 0.1 && $f <= 3000) $mhz[] = round((float) $f, 4);
        }
        // 'on': false = configured but switched off right now (one mode per radio, HAMLET 0.6+); older reports have no flag
        $chans[] = ['mode' => $mode, 'mhz' => $mhz, 'visit' => clean_text($c['visit'] ?? '', 80),
                    'on' => !array_key_exists('on', $c) || !empty($c['on'])];
    }
    $live = null;
    if (is_array($r['live'] ?? null) && is_numeric($r['live']['mhz'] ?? null)) {
        $live = ['mode' => clean_text($r['live']['mode'] ?? '', 24), 'mhz' => round((float) $r['live']['mhz'], 4)];
    }
    return [['call' => $call, 'grid' => $grid, 'version' => $version, 'channels' => $chans, 'live' => $live,
             'listen_only' => !empty($r['listen_only'])], null];
}

/** Rewrite map.json from the database (atomic rename, so readers never see half a file). */
function write_map(): void {
    $now = time();
    db()->prepare('DELETE FROM hamlet WHERE last_seen < ?')->execute([$now - FORGET_DAYS * 86400]);
    db()->prepare('DELETE FROM reg WHERE at < ?')->execute([$now - 86400]);
    $st = db()->prepare('SELECT report, first_seen, last_seen FROM hamlet WHERE last_seen >= ? ORDER BY call');
    $st->execute([$now - KEEP_DAYS * 86400]);
    $out = [];
    foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $out[] = json_decode($row['report'], true) + ['first_seen' => (int) $row['first_seen'], 'last_seen' => (int) $row['last_seen']];
    }
    $file = cfg()['map_json'];
    $tmp = $file . '.' . getmypid() . '.tmp';
    file_put_contents($tmp, json_encode(['v' => MAP_VERSION, 'now' => $now, 'hamlets' => $out], JSON_UNESCAPED_SLASHES));
    chmod($tmp, 0644);
    rename($tmp, $file);
}
