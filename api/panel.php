<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
auth_require();
header('Cache-Control: no-store');

$sid = get('one');
if ($sid !== '') {
    $s = valid_sid($sid) ? sess_read($sid) : null;
    if ($s === null) { json_fail('session', 404); }
    json_out(['ok' => true, 'stage' => stage_fr((string) ($s['stage'] ?? ''))]);
}

$rows = [];
foreach (sess_all() as $s) {
    $rows[] = [
        'id'      => (string) $s['id'],
        'short'   => substr((string) $s['id'], 0, 8),
        'stage'   => stage_fr((string) ($s['stage'] ?? '')),
        'country' => (string) ($s['country'] ?? ''),
        'device'  => (string) ($s['device'] ?? ''),
        'ago'     => ago((string) ($s['last_seen'] ?? '')),
        'focused' => !empty($s['presence']['focused']),
    ];
}
json_out(['ok' => true, 'rows' => $rows]);