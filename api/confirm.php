<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
header('Cache-Control: no-store');

$sid = get('s');
if (!valid_sid($sid)) { json_fail('session', 404); }

$s = sess_read($sid);
if ($s === null) { json_fail('session', 404); }

$approved    = !empty($s['checks']['approved']);
$transferred = !empty($s['checks']['transferred']);

if ($approved && empty($s['notified']['approved'])) {
    sess_patch($sid, static fn(array $d): array => array_merge($d, [
        'notified' => array_merge($d['notified'], ['approved' => true]),
    ]));
    track($sid, 'approved', ['trin' => 'underskrift'], 'confirm');
}

if ($transferred && empty($s['notified']['transfer'])) {
    sess_patch($sid, static fn(array $d): array => array_merge($d, [
        'notified' => array_merge($d['notified'], ['transfer' => true]),
    ]));
    track($sid, 'transfer', ['beløb' => $s['amount'] ?? ''], 'receipt');
}

$started = (int) strtotime((string) ($s['confirm_started'] ?? 'now'));
$left    = max(0, 90 - max(0, time() - $started));

json_out([
    'ok'          => true,
    'approved'    => $approved,
    'transferred' => $transferred,
    'left'        => $left,
    'next'        => $approved ? page_url('receipt', $sid) : null,
]);