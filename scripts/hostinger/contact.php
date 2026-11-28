<?php
// Contact form handler for almend.ai (Hostinger). Deployed into the web root as
// /api/contact.php. The form at /contact/ posts here; this sends one plain-text email and
// redirects to a static result page. It works without JavaScript.
//
// Configuration lives OUTSIDE the web root, in ~/config/contact.ini (the account home, not the
// web root), chmod 600, installed by the Hostinger session and never committed. Plain
// KEY = VALUE lines, no inline comments (the file is read raw, so a password may contain any
// character; wrap a value in double quotes if it has leading or trailing spaces):
//
//   to     = RECIPIENT@example.invalid
//   from   = hello@almend.ai
//   secret = a-random-string-of-32-or-more-characters
//   origin = https://almend.ai
//   mode   = mail
//
// to:     the mailbox that receives messages. Never public.
// from:   the From address, on the site's own domain.
// secret: key for hashing visitor IPs in the rate limit.
// origin: optional; the only origin allowed to post (default https://almend.ai).
// mode:   "mail" (default) sends with PHP mail(); "smtp" sends with authenticated SMTP over
//         TLS to smtp_host:smtp_port, using these extra keys:
//           smtp_host = smtp.hostinger.com   (default)
//           smtp_port = 465                  (default; implicit TLS, certificate verified)
//           smtp_user = hello@almend.ai      (default: the from address)
//           smtp_pass = the mailbox password
//
// The recipient and the password are read only from that file. They, and the message, are
// never written to a response, an error page, error_log or the repository. Every failure
// ends in the same generic "couldn't send" page.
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

// --- Authenticated SMTP (minimal, no dependencies) -------------------------------------------

// One reply, possibly several lines ("250-..." continues, "250 ..." ends). Returns the code.
function contact_smtp_reply($fp): int
{
    $first = '';
    while (($line = fgets($fp, 515)) !== false) {
        if ($first === '') $first = $line;
        if (strlen($line) < 4 || $line[3] !== '-') break;
    }
    return ctype_digit(substr($first, 0, 3)) ? (int) substr($first, 0, 3) : 0;
}

function contact_smtp_cmd($fp, string $cmd, array $ok): bool
{
    if (fwrite($fp, $cmd . "\r\n") === false) return false;
    return in_array(contact_smtp_reply($fp), $ok, true);
}

// The full message for DATA: headers, a blank line, the body with CRLF line ends and
// dot-stuffing, and the end marker. $headers is the CRLF-joined header block.
function contact_smtp_message(string $to, string $subject, string $headers, string $body, string $domain): string
{
    $head = 'Date: ' . gmdate('D, d M Y H:i:s') . " +0000\r\n"
        . 'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . $domain . ">\r\n"
        . 'To: ' . $to . "\r\n"
        . 'Subject: ' . $subject . "\r\n"
        . $headers . "\r\n\r\n";
    $body = str_replace("\n", "\r\n", str_replace("\r\n", "\n", $body));
    $body = preg_replace('/^\./m', '..', $body) ?? '';
    return $head . $body . "\r\n.\r\n";
}

// Sends one message. $endpoint is "ssl://host:port" in production. Returns true only if the
// server accepted it. Nothing is logged and no error text leaves this function.
function contact_smtp_send(string $endpoint, string $host, string $user, string $pass, string $from, string $to, array $m, string $domain): bool
{
    foreach ([$user, $from, $to] as $v) if (preg_match('/[\x00-\x1F\x7F<>\s]/', $v)) return false;
    $ctx = stream_context_create(['ssl' => ['verify_peer' => true, 'verify_peer_name' => true, 'peer_name' => $host, 'allow_self_signed' => false]]);
    $fp = @stream_socket_client($endpoint, $errno, $errstr, 10, STREAM_CLIENT_CONNECT, $ctx);
    if (!is_resource($fp)) return false;
    stream_set_timeout($fp, 15);
    try {
        if (contact_smtp_reply($fp) !== 220) return false;
        if (!contact_smtp_cmd($fp, 'EHLO ' . $domain, [250])) return false;
        if (!contact_smtp_cmd($fp, 'AUTH LOGIN', [334])) return false;
        if (!contact_smtp_cmd($fp, base64_encode($user), [334])) return false;
        if (!contact_smtp_cmd($fp, base64_encode($pass), [235])) return false;
        if (!contact_smtp_cmd($fp, 'MAIL FROM:<' . $from . '>', [250])) return false;
        if (!contact_smtp_cmd($fp, 'RCPT TO:<' . $to . '>', [250, 251])) return false;
        if (!contact_smtp_cmd($fp, 'DATA', [354])) return false;
        if (fwrite($fp, contact_smtp_message($to, $m['subject'], $m['headers'], $m['body'], $domain)) === false) return false;
        $ok = contact_smtp_reply($fp) === 250;
        @fwrite($fp, "QUIT\r\n");
        return $ok;
    } finally {
        @fclose($fp);
    }
}

// The account home, not the web root: the passwd entry first, then $HOME.
function contact_home(): ?string
{
    if (function_exists('posix_getpwuid') && function_exists('posix_geteuid')) {
        $pw = @posix_getpwuid(posix_geteuid());
        if (is_array($pw) && !empty($pw['dir']) && is_dir($pw['dir'])) return $pw['dir'];
    }
    $h = getenv('HOME');
    return is_string($h) && $h !== '' && is_dir($h) ? $h : null;
}

function contact_redirect(string $page): never
{
    header('Location: /contact/' . $page . '/', true, 303);
    header('Cache-Control: no-store');
    exit;
}

if (PHP_SAPI !== 'cli') {
    // No error text may reach a visitor or a log: it could carry the recipient, the password or
    // the message. Every failure is the generic "couldn't send" page.
    ini_set('display_errors', '0');
    ini_set('log_errors', '0');
    error_reporting(0);
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit;
    }
    try {
        $home = contact_home();
        $cfg = $home === null ? null : @parse_ini_file($home . '/config/contact.ini', false, INI_SCANNER_RAW);
        $mode = is_array($cfg) ? (string) ($cfg['mode'] ?? 'mail') : '';
        if (!is_array($cfg) || strlen((string) ($cfg['secret'] ?? '')) < 32
            || filter_var($cfg['to'] ?? '', FILTER_VALIDATE_EMAIL) === false
            || filter_var($cfg['from'] ?? '', FILTER_VALIDATE_EMAIL) === false
            || !in_array($mode, ['mail', 'smtp'], true)
            || ($mode === 'smtp' && (string) ($cfg['smtp_pass'] ?? '') === '')) {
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
        if ($mode === 'smtp') {
            $host = (string) ($cfg['smtp_host'] ?? 'smtp.hostinger.com');
            $port = (int) ($cfg['smtp_port'] ?? 465);
            $okHost = preg_match('/^[A-Za-z0-9.-]{1,253}$/', $host) === 1 && $port >= 1 && $port <= 65535;
            $domain = substr((string) strrchr((string) $cfg['from'], '@'), 1);
            $ok = $okHost && contact_smtp_send('ssl://' . $host . ':' . $port, $host, (string) ($cfg['smtp_user'] ?? $cfg['from']), (string) $cfg['smtp_pass'], (string) $cfg['from'], (string) $cfg['to'], $m, $domain);
        } else {
            $ok = mail((string) $cfg['to'], $m['subject'], $m['body'], $m['headers'], $m['params']);
        }
        contact_redirect($ok ? 'sent' : 'error');
    } catch (Throwable $e) {
        contact_redirect('error');
    }
}
