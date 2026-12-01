<?php
/* BirthdayBox short-link store.
   Saves ONLY the already-encrypted card text (the PIN never leaves the browser),
   and hands back a short id so links look like card.html#c=a8Kx92 . */
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

$dir   = __DIR__ . '/cards';
$MAX   = 1500000;   // max bytes per card
$DAILY = 300;       // max saves per visitor (IP) per day

function out($code, $arr) { http_response_code($code); echo json_encode($arr); exit; }

if (!is_dir($dir)) { @mkdir($dir, 0755, true); }
if (!is_file($dir . '/.htaccess')) {
    @file_put_contents($dir . '/.htaccess',
        "<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nOrder allow,deny\nDeny from all\n</IfModule>\n");
}
if (!is_dir($dir) || !is_writable($dir)) { out(500, ['error' => 'storage']); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = file_get_contents('php://input', false, null, 0, $MAX + 1000);
    $j = json_decode($raw, true);
    $c = (is_array($j) && isset($j['c']) && is_string($j['c'])) ? $j['c'] : '';
    if ($c === '' || strlen($c) > $MAX || !preg_match('/^[A-Za-z0-9_-]+$/', $c)) { out(400, ['error' => 'bad']); }

    $ip = preg_replace('/[^0-9a-fA-F:.]/', '_', isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '0');
    $today = date('Ymd');
    $rf = $dir . '/rl_' . md5($ip) . '_' . $today . '.cnt';
    $n = is_file($rf) ? (int)@file_get_contents($rf) : 0;
    if ($n >= $DAILY) { out(429, ['error' => 'limit']); }
    @file_put_contents($rf, (string)($n + 1), LOCK_EX);
    if (mt_rand(1, 40) === 1) {            // tidy old counters now and then
        foreach (glob($dir . '/rl_*.cnt') ?: [] as $f) { if (strpos($f, '_' . $today . '.cnt') === false) @unlink($f); }
    }

    $abc = 'abcdefghijkmnopqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    for ($t = 0; $t < 25; $t++) {
        $id = '';
        for ($i = 0; $i < 6; $i++) { $id .= $abc[random_int(0, strlen($abc) - 1)]; }
        $h = @fopen($dir . '/' . $id . '.txt', 'x');   // 'x' = never overwrite an existing card
        if ($h) { fwrite($h, $c); fclose($h); out(200, ['id' => $id]); }
    }
    out(500, ['error' => 'id']);
}

$id = isset($_GET['id']) ? $_GET['id'] : '';
if (!is_string($id) || !preg_match('/^[A-Za-z0-9]{4,12}$/', $id)) { out(400, ['error' => 'bad']); }
$f = $dir . '/' . $id . '.txt';
if (!is_file($f)) { out(404, ['error' => 'none']); }
out(200, ['c' => file_get_contents($f)]);
