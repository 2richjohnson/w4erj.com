<?php
// w4erj.com "Ideas and comments": hams send comments on HAMLET's ideas; W4ERJ reviews them (admin.php "comments").
// Nothing is published automatically. Stores no IP address (a salted hash only, for rate limits).
// POST, form-encoded (works without JavaScript) or JSON: call, name, topic, text, contact, website (honeypot), t (form time).
declare(strict_types=1);
require __DIR__ . '/lib.php';

const CMT_PER_IP_HOUR = 5;
const CMT_PER_DAY = 200;
const CMT_MAX = 3000;
const TOPICS = ['general', 'cross-mode', 'calls-messages', 'radios-setup', 'map', 'website', 'other'];

function cmt_db(): PDO {
    $pdo = db();
    $pdo->exec('CREATE TABLE IF NOT EXISTS comment (
        id INTEGER PRIMARY KEY, at INTEGER NOT NULL, call TEXT NOT NULL, name TEXT NOT NULL, topic TEXT NOT NULL,
        text TEXT NOT NULL, contact TEXT NOT NULL, who TEXT NOT NULL, status TEXT NOT NULL DEFAULT "new")');
    return $pdo;
}

function body_text($s, int $max): string {  // keep line breaks, drop other control characters
    $s = str_replace(["\r\n", "\r"], "\n", (string) $s);
    $s = preg_replace('/[\x00-\x09\x0B-\x1F\x7F]+/u', ' ', $s) ?? '';
    $s = preg_replace("/\n{3,}/", "\n\n", $s) ?? '';
    return trim(mb_substr($s, 0, $max));
}

function done(bool $form, int $code, array $body): void {
    global $in;
    if ($form) {  // a plain HTML form post: back to the page it came from, with the result
        $page = (string) ($in['back'] ?? '');
        if (!preg_match('~^/[a-z0-9/_-]{0,80}$~', $page)) $page = '/comments/';
        $back = ($code === 200) ? '?sent=1' : '?error=' . rawurlencode((string) ($body['error'] ?? 'error'));
        header('Location: ' . $page . $back . '#form', true, 303);
        exit;
    }
    header('Access-Control-Allow-Origin: *');   // the page may be on GitHub's staging copy
    reply($code, $body);
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {  // CORS preflight (not needed for form posts)
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST');
    header('Access-Control-Allow-Headers: Content-Type');
    http_response_code(204);
    exit;
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    reply(405, ['error' => 'POST a comment']);
}
$ctype = strtolower((string) ($_SERVER['CONTENT_TYPE'] ?? ''));
$json = str_starts_with($ctype, 'application/json');
$raw = (string) file_get_contents('php://input', false, null, 0, 16384);
$in = $json ? (array) (json_decode($raw, true) ?: []) : $_POST;
$form = !$json && empty($in['js']);

if (trim((string) ($in['website'] ?? '')) !== '') {   // the honeypot: people never see this field
    done($form, 200, ['ok' => true]);
}
$t = (int) ($in['t'] ?? 0);
if ($t > 0 && time() - $t < 3) {                       // filled in faster than a person can
    done($form, 400, ['error' => 'That was quick. Please try again.']);
}
$call = strtoupper(clean_text($in['call'] ?? '', 12));
if ($call !== '' && !preg_match('/^[A-Z0-9]{1,3}[0-9][A-Z0-9]{0,3}[A-Z](\/[A-Z0-9]{1,4})?$/', $call)) {
    done($form, 400, ['error' => 'That callsign doesn\'t look right (leave it empty if you are not licensed yet).']);
}
$name = clean_text($in['name'] ?? '', 60);
$topic = (string) ($in['topic'] ?? 'general');
if (!in_array($topic, TOPICS, true)) $topic = 'other';
$text = body_text($in['text'] ?? '', CMT_MAX);
if (mb_strlen($text) < 10) {
    done($form, 400, ['error' => 'Please write a little more (10 characters or more).']);
}
$contact = clean_text($in['contact'] ?? '', 100);

$pdo = cmt_db();
$who = client_id();
$st = $pdo->prepare('SELECT COUNT(*) FROM comment WHERE who = ? AND at > ?');
$st->execute([$who, time() - 3600]);
if ((int) $st->fetchColumn() >= CMT_PER_IP_HOUR) {
    done($form, 429, ['error' => 'Thanks! That\'s a lot of comments in one hour: please try again later.']);
}
$st = $pdo->prepare('SELECT COUNT(*) FROM comment WHERE at > ?');
$st->execute([time() - 86400]);
if ((int) $st->fetchColumn() >= CMT_PER_DAY) {
    done($form, 429, ['error' => 'The comment box is full for today. Please try again tomorrow.']);
}
$pdo->prepare('INSERT INTO comment (at, call, name, topic, text, contact, who) VALUES (?,?,?,?,?,?,?)')
    ->execute([time(), $call, $name, $topic, $text, $contact, $who]);
done($form, 200, ['ok' => true]);
