<?php
// A tiny fake SMTP server for contact_test.php: accepts one connection on 127.0.0.1:PORT, speaks
// just enough SMTP (EHLO, AUTH LOGIN, MAIL, RCPT, DATA, QUIT) and writes everything it received
// to OUTFILE. Usage: php fake_smtp.php PORT OUTFILE [reject-auth]
declare(strict_types=1);
[$self, $port, $out] = $argv;
$rejectAuth = ($argv[3] ?? '') === 'reject-auth';
$srv = stream_socket_server("tcp://127.0.0.1:$port", $e, $es);
fwrite(STDOUT, "ready\n");
$c = stream_socket_accept($srv, 20);
$log = '';
$say = fn(string $s) => fwrite($c, $s . "\r\n");
$say('220 fake ESMTP');
$state = 'cmd';
while (($line = fgets($c)) !== false) {
    $log .= $line;
    $l = rtrim($line, "\r\n");
    if ($state === 'data') {
        if ($l === '.') { $say('250 queued'); $state = 'cmd'; }
        continue;
    }
    if ($state === 'user') { $say('334 UGFzc3dvcmQ6'); $state = 'pass'; continue; }
    if ($state === 'pass') { $say($rejectAuth ? '535 auth failed' : '235 ok'); $state = 'cmd'; continue; }
    $u = strtoupper($l);
    if (str_starts_with($u, 'EHLO')) { fwrite($c, "250-fake\r\n250 AUTH LOGIN\r\n"); }
    elseif ($u === 'AUTH LOGIN') { $say('334 VXNlcm5hbWU6'); $state = 'user'; }
    elseif (str_starts_with($u, 'MAIL FROM')) { $say('250 ok'); }
    elseif (str_starts_with($u, 'RCPT TO')) { $say('250 ok'); }
    elseif ($u === 'DATA') { $say('354 go'); $state = 'data'; }
    elseif ($u === 'QUIT') { $say('221 bye'); break; }
    else { $say('500 what'); }
}
file_put_contents($out, $log);
