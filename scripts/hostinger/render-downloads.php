<?php
// Refreshes the Get it page's download counter on the server (Hostinger cron), so the
// counter stays current without a rebuild and redeploy. Same counting and markup as
// scripts/render-downloads.mjs, which still runs at build time; keep the two in step.
//
// It reads GitHub's public release statistics for the desktop repo, server side. Visitors'
// browsers still make no request to another origin. It rewrites, in place, the block
// between the downloads markers in download/index.html and data/downloads.json under the
// web root. If GitHub fails or answers oddly, it changes nothing and exits non-zero, and the
// page keeps the last good numbers.
//
//   php render-downloads.php /home/USER/domains/DOMAIN/public_html
//   php render-downloads.php WEBROOT --fixture releases.json     a saved /releases response, for tests
//
// Keep this file outside public_html, so it is never served. GitHub allows 60 unauthenticated
// calls an hour per IP, and a shared host's IP may use them up. A read-only token in
// ~/.config/demios/github-token (chmod 600, outside the web root) is then used if present.
// Never commit a token.

declare(strict_types=1);

const REPO = 'mimshavandi/almend-desktop';
const PAGE = 'download/index.html';
const OUT = 'data/downloads.json';
const CADENCE_KEY = 'cadenceHour'; // matches the cron schedule (the words come from counter-strings.json)
const STRINGS = 'data/counter-strings.json'; // written by build-locales.mjs; English is built in below
const EN = [
    'one' => '{n} download',
    'other' => '{n} downloads',
    'note' => "All releases, from GitHub's public release statistics. Updated {cadence}; last on {date}.",
    'cadenceHour' => 'every hour',
    'cadence6' => 'every 6 hours',
    'sep' => ',',
];

function fail(string $msg): never
{
    fwrite(STDERR, "render-downloads: $msg\n");
    exit(1);
}

// Installers only. Checksums, signatures and updater files (SHA256SUMS.txt, *.sig,
// latest.json, *.tar.gz) don't count.
function os_of(string $name): ?string
{
    if (preg_match('/\.dmg$/i', $name)) return 'macos';
    if (preg_match('/\.exe$/i', $name)) return 'windows';
    if (preg_match('/\.(AppImage|deb|rpm)$/i', $name)) return 'linux';
    return null;
}

function token(): ?string
{
    $home = getenv('HOME') ?: '';
    $file = "$home/.config/demios/github-token";
    if ($home === '' || !is_readable($file)) return null;
    $t = trim((string) file_get_contents($file));
    return $t === '' ? null : $t;
}

function releases(?string $fixture): array
{
    if ($fixture !== null) {
        $data = json_decode((string) file_get_contents($fixture), true);
        if (!is_array($data)) fail('fixture is not a JSON array');
        return $data;
    }
    $headers = [
        'Accept: application/vnd.github+json',
        'X-GitHub-Api-Version: 2022-11-28',
        'User-Agent: almend-landing-cron',
    ];
    $t = token();
    if ($t !== null) $headers[] = "Authorization: Bearer $t";
    $all = [];
    for ($page = 1; $page <= 50; $page++) {
        $ch = curl_init('https://api.github.com/repos/' . REPO . "/releases?per_page=100&page=$page");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_FOLLOWLOCATION => false,
        ]);
        $body = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
        if ($body === false || $status !== 200) fail("GitHub API $status on page $page");
        $batch = json_decode((string) $body, true);
        if (!is_array($batch) || !array_is_list($batch)) fail('unexpected API response');
        array_push($all, ...$batch);
        if (count($batch) < 100) return $all;
    }
    fail('too many release pages');
}

// A non-negative whole number, read the way the Node script's Number() and
// Number.isSafeInteger() read it (7, 7.0 and "7" count; -3, 1.5 and "x" don't).
function whole(mixed $v): ?int
{
    if ($v === null) return 0; // Number(undefined) is NaN, but adding 0 changes nothing either
    if (is_string($v)) {
        $s = trim($v);
        if ($s === '') return 0; // Number("") is 0
        if (!is_numeric($s)) return null;
        $v = $s + 0;
    }
    if (is_float($v) && is_finite($v) && floor($v) === $v && abs($v) <= 9007199254740991) $v = (int) $v;
    return is_int($v) && $v >= 0 && $v <= 9007199254740991 ? $v : null;
}

function tally(array $list): array
{
    $by = ['macos' => 0, 'windows' => 0, 'linux' => 0];
    $releases = 0;
    foreach ($list as $r) {
        if (!is_array($r) || !empty($r['draft'])) continue;
        $releases++;
        foreach (($r['assets'] ?? []) as $a) {
            if (!is_array($a)) continue;
            $os = os_of((string) ($a['name'] ?? ''));
            $n = whole($a['download_count'] ?? null);
            if ($os !== null && $n !== null) $by[$os] += $n;
        }
    }
    return ['total' => $by['macos'] + $by['windows'] + $by['linux'], 'by_os' => $by, 'releases' => $releases];
}

function fmt(int $n, string $sep): string
{
    return preg_replace('/\B(?=(\d{3})+(?!\d))/', $sep, (string) $n);
}

// $lang "en" keeps the long English date; other languages use the ISO date (2026-11-28).
function block(array $s, DateTimeImmutable $at, string $lang, array $S): string
{
    $iso = $at->format('Y-m-d\TH:i:s.v\Z');
    $day = $lang === 'en' ? $at->format('j F Y') : $at->format('Y-m-d');
    $o = $s['by_os'];
    $num = fn(int $n): string => '<span class="num">' . fmt($n, $S['sep']) . '</span>';
    $total = str_replace('{n}', $num($s['total']), $s['total'] === 1 ? $S['one'] : $S['other']);
    $note = str_replace(['{cadence}', '{date}'], [$S[CADENCE_KEY], "<time datetime=\"$iso\">$day</time>"], $S['note']);
    [$mac, $win, $lin] = [$num($o['macos']), $num($o['windows']), $num($o['linux'])];
    return <<<HTML
<section class="downloads" aria-labelledby="downloads-title">
      <h2 id="downloads-title" class="downloads-total">$total</h2>
      <ul class="downloads-split">
        <li>macOS $mac</li>
        <li>Windows $win</li>
        <li>Linux $lin</li>
      </ul>
      <p class="downloads-note">$note</p>
    </section>
HTML;
}

// Write next to the target, then rename, so a visitor never gets a half-written file.
function write_atomic(string $path, string $data): void
{
    $dir = dirname($path);
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) fail("cannot create $dir");
    $tmp = "$path.tmp-" . getmypid();
    if (file_put_contents($tmp, $data) === false) fail("cannot write $tmp");
    chmod($tmp, 0644);
    if (!rename($tmp, $path)) { @unlink($tmp); fail("cannot replace $path"); }
}

$args = array_slice($argv, 1);
$root = $args[0] ?? null;
if ($root === null || !is_dir($root)) fail('usage: php render-downloads.php WEBROOT [--fixture file.json]');
$root = rtrim($root, '/');
$fi = array_search('--fixture', $args, true);
$fixture = $fi !== false ? ($args[$fi + 1] ?? fail('--fixture needs a file')) : null;

$at = new DateTimeImmutable('now', new DateTimeZone('UTC'));
$stats = tally(releases($fixture));

$strings = ['en' => EN];
$sf = "$root/" . STRINGS;
if (is_readable($sf)) {
    $j = json_decode((string) file_get_contents($sf), true);
    if (is_array($j)) $strings = $j;
}
$re = '/(<!-- downloads:start -->)[\s\S]*?(<!-- downloads:end -->)/';
$targets = []; // [path, new html]
foreach ($strings as $lang => $S) {
    if (!is_string($lang) || !preg_match('/^[a-z]{2,3}$/', $lang) || !is_array($S)) continue;
    $page = "$root/" . ($lang === 'en' ? PAGE : "$lang/" . PAGE);
    if (!is_file($page)) continue;
    $html = @file_get_contents($page);
    if ($html === false) fail("cannot read $page");
    if (!preg_match($re, $html)) fail("$page has no downloads markers");
    $targets[] = [$page, preg_replace_callback($re, fn($m) => $m[1] . "\n    " . block($stats, $at, $lang, $S + EN) . "\n    " . $m[2], $html, 1)];
}
if (!$targets) fail('no download page found under ' . $root);

$json = json_encode(['updated_at' => $at->format('Y-m-d\TH:i:s.v\Z')] + $stats, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
// Two-space indent, like JSON.stringify(…, null, 2) in the Node script.
$json = preg_replace_callback('/^ +/m', fn($m) => str_repeat(' ', intdiv(strlen($m[0]), 2)), $json);
write_atomic("$root/" . OUT, $json . "\n");
foreach ($targets as [$path, $new]) write_atomic($path, $new);
printf("Downloads: %d (macOS %d, Windows %d, Linux %d) across %d releases.\n",
    $stats['total'], $stats['by_os']['macos'], $stats['by_os']['windows'], $stats['by_os']['linux'], $stats['releases']);
