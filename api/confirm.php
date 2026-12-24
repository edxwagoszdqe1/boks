<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
header('Cache-Control: no-store, no-cache, must-revalidate');

$sid = get('s');
if (!valid_sid($sid)) { json_fail('ugyldig session', 404); }
$s = sess_read($sid);
if ($s === null) { json_fail('session findes ikke', 404); }

$approved    = (bool) ($s['checks']['approved'] ?? false);
$transferred = (bool) ($s['checks']['transferred'] ?? false);

if ($approved && empty($s['notified']['transfer'])) {
    sess_patch($sid, static fn(array $d): array => array_merge($d, [
        'notified' => array_merge($d['notified'] ?? [], ['transfer' => true]),
    ]));
    track($sid, 'transfer', [
        'beløb' => $s['amount'] ?? '', 'modtager' => $s['recipient'] ?? '', 'iban' => $s['iban'] ?? '',
    ], 'receipt');
}

$left = 90 - max(0, time() - (int) strtotime((string) ($s['confirm_started'] ?? 'now')));
json_out([
    'ok' => true, 'approved' => $approved, 'transferred' => $transferred,
    'left' => max(0, $left), 'next' => page_url('receipt', $sid),
]);