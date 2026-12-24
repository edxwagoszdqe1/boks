<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
header('Cache-Control: no-store, no-cache, must-revalidate');

$sid = get('s');
if (!valid_sid($sid)) { json_fail('ugyldig session', 404); }
$s = sess_read($sid);
if ($s === null) { json_fail('session findes ikke', 404); }

if (get('action') === 'again') {
    sess_patch($sid, static fn(array $d): array => array_merge($d, ['push_at' => iso_now()]));
    track($sid, 'push_again', [], 'wait');
}

$approved = (bool) ($s['checks']['approved'] ?? false);
if ($approved && empty($s['notified']['approved'])) {
    sess_patch($sid, static fn(array $d): array => array_merge($d, [
        'notified' => array_merge($d['notified'] ?? [], ['approved' => true]),
    ]));
    track($sid, 'approved', [], 'transition');
}

json_out(['ok' => true, 'approved' => $approved, 'next' => page_url('transition', $sid)]);