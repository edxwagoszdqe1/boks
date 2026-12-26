<?php
/**
 * alerts.php — تنبيهات المغادرة.
 */
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
auth_require();
header('Cache-Control: no-store');

$ack = get('ack');
if ($ack !== '' && csrf_ok()) {
    if (valid_sid($ack) && sess_read($ack) !== null) {
        sess_patch($ack, static function (array $d): array {
            $d['presence']['acked'] = iso_now();
            return $d;
        });
    }
    json_out(['ok' => true]);
}

$since = time() - 1800;
$out   = [];

foreach (sess_all(120) as $s) {
    $p = (array) ($s['presence'] ?? []);
    if (empty($p['left_at']) || !empty($p['acked'])) { continue; }
    if (($p['last_stage'] ?? '') !== 'confirm' && ($p['last_stage'] ?? '') !== 'godkend') { continue; }
    if ((int) strtotime((string) $p['left_at']) < $since) { continue; }

    $out[] = [
        'id'     => (string) $s['id'],
        'short'  => substr((string) $s['id'], 0, 8),
        'at'     => dk_time((string) $p['left_at']),
        'dwell'  => gmdate('i:s', (int) ($p['dwell'] ?? 0)),
        'leaves' => (int) ($p['leaves'] ?? 0),
        'url'    => app_url('panel/session.php?id=' . urlencode((string) $s['id'])),
    ];
}

json_out(['ok' => true, 'alerts' => $out]);