<?php
// Shared ALTCHA verification for all form handlers (send.php files).
// Challenges come from /lib/altcha-challenge.php (SHA-256 "v1" format).
// The HMAC secret lives outside the web root: php_libs/altcha-secret.php

function altcha_valid($payload) {
    static $secret = null;
    if ($secret === null) {
        $secret = require __DIR__ . '/../../php_libs/altcha-secret.php';
    }
    $p = json_decode(base64_decode((string) $payload, true) ?: '', true);
    if (!is_array($p)) return false;
    foreach (['algorithm', 'challenge', 'number', 'salt', 'signature'] as $k) {
        if (!isset($p[$k]) || is_array($p[$k])) return false;
    }
    if ($p['algorithm'] !== 'SHA-256') return false;
    // the salt carries "?expires=<unix time>" and is covered by the signature below
    parse_str((string) parse_url('?' . (explode('?', $p['salt'], 2)[1] ?? ''), PHP_URL_QUERY), $q);
    if (!isset($q['expires']) || (int) $q['expires'] < time()) return false;
    if (!hash_equals(hash_hmac('sha256', $p['challenge'], $secret), (string) $p['signature'])) return false;
    return hash_equals($p['challenge'], hash('sha256', $p['salt'] . $p['number']));
}
