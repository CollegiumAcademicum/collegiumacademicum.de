<?php
// ALTCHA challenge endpoint (legacy "v1" SHA-256 proof-of-work format, which
// the ALTCHA 3.x widget supports). The widget fetches a fresh challenge here.
// The HMAC secret lives outside the web root (see send.php).
$secret = require __DIR__ . '/../../php_libs/altcha-secret.php';

$max_number = 100000;    // difficulty: the browser tries up to this many hashes
$valid_for  = 600;       // seconds a challenge stays valid

$salt = bin2hex(random_bytes(12)) . '?expires=' . (time() + $valid_for);
$number = random_int(0, $max_number);
$challenge = hash('sha256', $salt . $number);

header('Content-Type: application/json');
header('Cache-Control: no-store');
echo json_encode([
    'algorithm' => 'SHA-256',
    'challenge' => $challenge,
    'maxnumber' => $max_number,
    'salt'      => $salt,
    'signature' => hash_hmac('sha256', $challenge, $secret),
]);
