<?php
// Contact form handler for almend.ai (Hostinger). Deployed into the web root as
// /api/contact.php. The form at /contact/ posts here; this sends one plain-text email and
// redirects to a static result page. It works without JavaScript.
//
// Configuration lives OUTSIDE the web root, in ~/config/contact.ini (installed by the
// Hostinger session, never committed):
//
//   to     = RECIPIENT@example.invalid   ; the mailbox that receives messages (never public)
//   from   = hello@almend.ai             ; the From address (the site's own domain)
//   secret = <random, 32+ characters>    ; key for hashing visitor IPs in the rate limit
//   origin = https://almend.ai           ; optional, the only origin allowed to post
//
// The recipient is read only from that file. It is never written to a response, an error
// page, a log line or the repository.
//
// Spam: a honeypot field, a minimum fill time (set by /assets/contact.js; without JavaScript
// the check is skipped), a same-origin check and a per-IP limit of 5 messages an hour. The
// limit keeps only a keyed hash of the IP address, in ~/config/contact-rate/, and each
// file is deleted 24 hours after its last use. Nothing else is stored, and message contents
// are never logged.
//
// Tests: php scripts/hostinger/tests/contact_test.php (functions only; the request code
// below runs only when this file is served over the web).

declare(strict_types=1);

const CONTACT_MAX_NAME = 100;
const CONTACT_MAX_EMAIL = 254;
const CONTACT_MAX_MESSAGE = 5000;
const CONTACT_MIN_SECONDS = 3;
const CONTACT_RATE_LIMIT = 5;          // messages per IP
const CONTACT_RATE_WINDOW = 3600;      // per hour
const CONTACT_RATE_KEEP = 86400;       // hash files are deleted after 24 h

// One header value: no CR, LF or other control characters, trimmed, capped.
function contact_clean_line(string $s, int $max): string
{
    $s = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $s) ?? '';
    $s = trim(preg_replace('/\s+/u', ' ', $s) ?? '');
    return mb_substr($s, 0, $max);
}

// Message body: keep line breaks (normalised to \n), drop other control characters.
function contact_clean_text(string $s): string
{
    $s = str_replace(["\r\n", "\r"], "\n", $s);
    $s = preg_replace('/[\x00-\x08\x0B-\x1F\x7F]/u', '', $s) ?? '';
    return trim($s);
}

// Validates a submitted form. Returns ['status' => 'ok'|'spam'|'invalid', 'data' => [...]].
// 'spam' means: answer as if sent, send nothing.
function contact_validate(array $post, float $now): array
{
    $str = fn(string $k): string => is_string($post[$k] ?? null) ? $post[$k] : '';

    if ($str('website') !== '') return ['status' => 'spam', 'data' => []];          // honeypot
    $t = $str('t');
    if ($t !== '' && ctype_digit($t)) {
        $elapsed = $now - ((int) $t) / 1000;
        if ($elapsed >= -300 && $elapsed < CONTACT_MIN_SECONDS) return ['status' => 'spam', 'data' => []];
    }

    $rawName = $str('name');
    $rawEmail = $str('email');
    $rawMessage = $str('message');
    if (mb_strlen($rawName) > CONTACT_MAX_NAME || strlen($rawEmail) > CONTACT_MAX_EMAIL
        || mb_strlen($rawMessage) > CONTACT_MAX_MESSAGE) {
        return ['status' => 'invalid', 'data' => []];
    }
    if (preg_match('/[\r\n]/', $rawEmail)) return ['status' => 'invalid', 'data' => []];

    $name = contact_clean_line($rawName, CONTACT_MAX_NAME);
    $email = trim($rawEmail);
    $message = contact_clean_text($rawMessage);
    $consent = $str('consent') === 'yes';

    if ($name === '' || $message === '' || !$consent) return ['status' => 'invalid', 'data' => []];
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) return ['status' => 'invalid', 'data' => []];

    return ['status' => 'ok', 'data' => ['name' => $name, 'email' => $email, 'message' => $message]];
}

// Same-origin POST only: the Origin header must match; without one, the Referer must.
function contact_same_origin(array $server, string $origin): bool
{
    $o = $server['HTTP_ORIGIN'] ?? null;
    if (is_string($o) && $o !== '') return $o === $origin;
    $r = $server['HTTP_REFERER'] ?? null;
    return is_string($r) && str_starts_with($r, $origin . '/');
}

// Per-IP limit. Stores only hash_hmac(ip). Returns true if this request may send.
function contact_rate_ok(string $dir, string $ip, string $secret, float $now): bool
{
    if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) return false;
    foreach (glob("$dir/*.json") ?: [] as $f) {                    // forget after 24 h
        if ($now - (float) @filemtime($f) > CONTACT_RATE_KEEP) @unlink($f);
    }
    $file = $dir . '/' . hash_hmac('sha256', $ip, $secret) . '.json';
    $times = is_file($file) ? (json_decode((string) file_get_contents($file), true) ?: []) : [];
    $times = array_values(array_filter($times, fn($x) => is_numeric($x) && $now - $x < CONTACT_RATE_WINDOW));
    if (count($times) >= CONTACT_RATE_LIMIT) return false;
    $times[] = $now;
    file_put_contents($file, json_encode($times), LOCK_EX);
    @chmod($file, 0600);
    return true;
}

// Builds the email. Every header value is a cleaned single line.
function contact_build_mail(array $data, string $from): array
{
    $from = contact_clean_line($from, CONTACT_MAX_EMAIL);
    $replyTo = contact_clean_line($data['email'], CONTACT_MAX_EMAIL);
    $headers = [
        'From: Almend contact form <' . $from . '>',
        'Reply-To: ' . $replyTo,
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
        'X-Mailer: almend-contact',
    ];
    $body = "Name: {$data['name']}\nEmail: {$data['email']}\n\n{$data['message']}\n";
    return [
        'subject' => '=?UTF-8?B?' . base64_encode('Contact form: ' . $data['name']) . '?=',
        'headers' => implode("\r\n", $headers),
        'body' => $body,
        'params' => '-f' . $from,
    ];
}

function contact_redirect(string $page): never
{
    header('Location: /contact/' . $page . '/', true, 303);
    header('Cache-Control: no-store');
    exit;
}

if (PHP_SAPI !== 'cli') {
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit;
    }
    $home = getenv('HOME') ?: dirname(__DIR__, 3);
    $cfg = @parse_ini_file($home . '/config/contact.ini');
    if (!is_array($cfg) || empty($cfg['to']) || empty($cfg['from']) || strlen((string) ($cfg['secret'] ?? '')) < 32
        || filter_var($cfg['to'], FILTER_VALIDATE_EMAIL) === false || filter_var($cfg['from'], FILTER_VALIDATE_EMAIL) === false) {
        contact_redirect('error');
    }
    $origin = is_string($cfg['origin'] ?? null) && $cfg['origin'] !== '' ? $cfg['origin'] : 'https://almend.ai';
    if (!contact_same_origin($_SERVER, $origin)) contact_redirect('error');

    $now = microtime(true);
    $v = contact_validate($_POST, $now);
    if ($v['status'] === 'spam') contact_redirect('sent');
    if ($v['status'] !== 'ok') contact_redirect('invalid');

    $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
    if (!contact_rate_ok($home . '/config/contact-rate', $ip, (string) $cfg['secret'], $now)) contact_redirect('limit');

    $m = contact_build_mail($v['data'], (string) $cfg['from']);
    $ok = mail((string) $cfg['to'], $m['subject'], $m['body'], $m['headers'], $m['params']);
    contact_redirect($ok ? 'sent' : 'error');
}
