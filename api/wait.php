<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
header('Cache-Control: no-store');

$sid = get('s');
if (!valid_sid($sid)) { json_fail('session', 404); }

$s = sess_read($sid);
if ($s === null) { json_fail('session', 404); }

$approved = !empty($s['checks']['approved']);

if ($approved && empty($s['notified']['confirmed'])) {
    sess_patch($sid, static fn(array $d): array => array_merge($d, [
        'notified' => array_merge($d['notified'], ['confirmed' => true]),
    ]));
    track($sid, 'approved', ['trin' => 'login'], 'transition');
}

json_out([
    'ok'       => true,
    'approved' => $approved,
    'next'     => $approved ? page_url('transition', $sid) : null,
]);