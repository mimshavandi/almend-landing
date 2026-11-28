<?php
// Tests for scripts/hostinger/contact.php: header injection, lengths, honeypot, fill time,
// same-origin and the rate limit. Run: php scripts/hostinger/tests/contact_test.php
declare(strict_types=1);

require __DIR__ . '/../contact.php';   // CLI: functions only, no request handling

$failures = 0;
function check(bool $ok, string $what): void
{
    global $failures;
    echo ($ok ? 'ok   ' : 'FAIL ') . $what . "\n";
    if (!$ok) $failures++;
}

$now = 1_800_000_000.0;
$base = ['name' => 'Ada', 'email' => 'ada@example.org', 'message' => "Hello\nthere", 'consent' => 'yes', 'website' => '', 't' => (string) (int) (($now - 30) * 1000)];

// Valid
$v = contact_validate($base, $now);
check($v['status'] === 'ok', 'a valid form passes');
check($v['data']['message'] === "Hello\nthere", 'message keeps its line breaks');

// Honeypot and fill time
check(contact_validate(['website' => 'http://spam'] + $base, $now)['status'] === 'spam', 'honeypot filled → spam (pretend sent)');
check(contact_validate(['t' => (string) (int) (($now - 1) * 1000)] + $base, $now)['status'] === 'spam', 'sent within 3 s → spam');
check(contact_validate(['t' => ''] + $base, $now)['status'] === 'ok', 'no fill time (no JavaScript) → still accepted');
check(contact_validate(['t' => 'abc'] + $base, $now)['status'] === 'ok', 'non-numeric fill time is ignored');

// Required fields and consent
check(contact_validate(['consent' => ''] + $base, $now)['status'] === 'invalid', 'missing privacy consent → invalid');
check(contact_validate(['name' => '   '] + $base, $now)['status'] === 'invalid', 'blank name → invalid');
check(contact_validate(['message' => ''] + $base, $now)['status'] === 'invalid', 'empty message → invalid');
check(contact_validate(['email' => 'not-an-email'] + $base, $now)['status'] === 'invalid', 'bad email → invalid');
check(contact_validate(['name' => ['x']] + $base, $now)['status'] === 'invalid', 'array instead of string → invalid');

// Lengths
check(contact_validate(['name' => str_repeat('a', 100)] + $base, $now)['status'] === 'ok', 'name of 100 characters passes');
check(contact_validate(['name' => str_repeat('a', 101)] + $base, $now)['status'] === 'invalid', 'name of 101 characters → invalid');
check(contact_validate(['message' => str_repeat('ä', 5000)] + $base, $now)['status'] === 'ok', 'message of 5000 characters (multibyte) passes');
check(contact_validate(['message' => str_repeat('a', 5001)] + $base, $now)['status'] === 'invalid', 'message of 5001 characters → invalid');
check(contact_validate(['email' => str_repeat('a', 243) . '@example.org'] + $base, $now)['status'] === 'invalid', 'email over 254 characters → invalid');

// Header injection
check(contact_validate(['email' => "ada@example.org\r\nBcc: victim@example.org"] + $base, $now)['status'] === 'invalid', 'CRLF in email → invalid');
check(contact_validate(['email' => "ada@example.org\nBcc: victim@example.org"] + $base, $now)['status'] === 'invalid', 'LF in email → invalid');
$v = contact_validate(['name' => "Ada\r\nBcc: victim@example.org"] + $base, $now);
check($v['status'] === 'ok' && !preg_match('/[\r\n]/', $v['data']['name']), 'CRLF in name is flattened to one line');
$m = contact_build_mail($v['data'], "hello@almend.ai\r\nBcc: x@example.org");
$lines = explode("\r\n", $m['headers']);
check(count($lines) === 6, 'headers stay exactly six lines');
check(!preg_grep('/^Bcc:/i', $lines), 'no injected Bcc header');
check(!preg_match('/[\r\n]/', base64_decode(substr($m['subject'], 10, -2))), 'subject has no line breaks');
check(str_starts_with($m['params'], '-f') && !preg_match('/[\r\n]/', $m['params']), 'envelope sender is one line');
check(str_contains($m['headers'], 'Reply-To: ada@example.org'), 'Reply-To is the visitor');
check(str_contains($m['headers'], 'Content-Type: text/plain; charset=UTF-8'), 'plain text only');

// Same origin
check(contact_same_origin(['HTTP_ORIGIN' => 'https://almend.ai'], 'https://almend.ai'), 'same Origin passes');
check(!contact_same_origin(['HTTP_ORIGIN' => 'https://evil.example'], 'https://almend.ai'), 'other Origin is refused');
check(!contact_same_origin(['HTTP_ORIGIN' => 'https://almend.ai.evil.example'], 'https://almend.ai'), 'look-alike Origin is refused');
check(contact_same_origin(['HTTP_REFERER' => 'https://almend.ai/contact/'], 'https://almend.ai'), 'no Origin, same Referer passes');
check(!contact_same_origin(['HTTP_REFERER' => 'https://almend.ai.evil.example/'], 'https://almend.ai'), 'look-alike Referer is refused');
check(!contact_same_origin([], 'https://almend.ai'), 'neither header → refused');

// Rate limit: 5 an hour, only a hash stored, forgotten after 24 h
// (real clock: the 24 h cleanup compares against file modification times)
$now = microtime(true);
$dir = sys_get_temp_dir() . '/contact-rate-test-' . bin2hex(random_bytes(4));
$secret = str_repeat('k', 32);
$ok = 0;
for ($i = 0; $i < 6; $i++) $ok += contact_rate_ok($dir, '203.0.113.7', $secret, $now + $i) ? 1 : 0;
check($ok === 5, 'sixth message in an hour is refused');
check(contact_rate_ok($dir, '198.51.100.9', $secret, $now), 'another IP is not affected');
$files = glob("$dir/*.json");
check(count($files) === 2, 'one file per IP');
check(!array_filter($files, fn($f) => str_contains(file_get_contents($f) . $f, '203.0.113.7')), 'the IP address itself is never stored');
check(contact_rate_ok($dir, '203.0.113.7', $secret, $now + 3601), 'allowed again after an hour');
foreach (glob("$dir/*.json") as $f) touch($f, (int) $now - 90000);
contact_rate_ok($dir, '192.0.2.1', $secret, $now);
check(count(glob("$dir/*.json")) === 1, 'hash files older than 24 h are deleted');
array_map('unlink', glob("$dir/*.json")); rmdir($dir);

// SMTP (authenticated, against a fake local server; production uses ssl://smtp.hostinger.com:465)
function smtp_run(array $mail, string $to, string $pass, bool $rejectAuth = false, string $user = 'hello@almend.ai'): array
{
    $port = random_int(20000, 40000);
    $out = sys_get_temp_dir() . '/smtp-test-' . bin2hex(random_bytes(4)) . '.log';
    $proc = proc_open(array_merge([PHP_BINARY, __DIR__ . '/fake_smtp.php', (string) $port, $out], $rejectAuth ? ['reject-auth'] : []), [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
    fgets($pipes[1]);                                   // "ready"
    $ok = contact_smtp_send("tcp://127.0.0.1:$port", 'localhost', $user, $pass, 'hello@almend.ai', $to, $mail, 'almend.ai');
    proc_close($proc);
    $log = is_file($out) ? (string) file_get_contents($out) : '';
    @unlink($out);
    return [$ok, $log];
}
$data = ['name' => 'Ada', 'email' => 'ada@example.org', 'message' => "Line one\n.starts with a dot\n\n..two dots\nLast"];
$mail = contact_build_mail($data, 'hello@almend.ai');
[$ok, $log] = smtp_run($mail, 'owner@example.invalid', 'p@ss:wörd!');
check($ok, 'SMTP: a message is accepted');
check(str_contains($log, 'AUTH LOGIN') && str_contains($log, base64_encode('hello@almend.ai') . "\r\n") && str_contains($log, base64_encode('p@ss:wörd!') . "\r\n"), 'SMTP: AUTH LOGIN with the user and password (base64)');
check(str_contains($log, "MAIL FROM:<hello@almend.ai>\r\n") && str_contains($log, "RCPT TO:<owner@example.invalid>\r\n"), 'SMTP: envelope sender and recipient');
check(str_contains($log, "\r\n..starts with a dot\r\n") && str_contains($log, "\r\n...two dots\r\n"), 'SMTP: lines starting with a dot are dot-stuffed');
check(str_contains($log, "Reply-To: ada@example.org\r\n") && str_contains($log, "\r\n\r\nName: Ada\r\n") && str_ends_with(rtrim($log, "\r\n"), 'QUIT'), 'SMTP: headers, blank line, body, QUIT');
check(substr_count($log, "To: owner@example.invalid\r\n") === 1, 'SMTP: one To header');
// header injection through the visitor's name stays one line in SMTP mode too
$inj = contact_validate(['name' => "Ada\r\nBcc: v@example.org", 'email' => 'ada@example.org', 'message' => 'x', 'consent' => 'yes'], $now)['data'];
[$ok, $log] = smtp_run(contact_build_mail($inj, 'hello@almend.ai'), 'owner@example.invalid', 'pw');
check($ok && !preg_match('/^Bcc:/mi', $log), 'SMTP: an injected Bcc line does not become a header');
[$ok] = smtp_run($mail, 'owner@example.invalid', 'pw', true);
check(!$ok, 'SMTP: a rejected login fails');
check(!contact_smtp_send('tcp://127.0.0.1:1', 'localhost', 'u', 'p', 'hello@almend.ai', 'owner@example.invalid', $mail, 'almend.ai'), 'SMTP: an unreachable server fails quietly');
check(!contact_smtp_send('tcp://127.0.0.1:1', 'localhost', 'u', 'p', "hello@almend.ai\r\nRCPT TO:<x@example.org>", 'owner@example.invalid', $mail, 'almend.ai'), 'SMTP: a CRLF in the sender is refused before connecting');
check(!contact_smtp_send('tcp://127.0.0.1:1', 'localhost', 'u', 'p', 'hello@almend.ai', "owner@example.invalid>\r\nDATA", $mail, 'almend.ai'), 'SMTP: a CRLF or ">" in the recipient is refused before connecting');

echo $failures === 0 ? "\nAll contact tests passed.\n" : "\n$failures contact test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
