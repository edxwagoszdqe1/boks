<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
require_once INC_DIR . '/auth.php';
auth_require();

function row_of(array $s): array
{
    $stage = (string) ($s['stage'] ?? '');
    $last  = end($s['events']) ?: null;
    return [
        'url' => app_url('panel/session.php?id=' . urlencode((string) $s['id'])),
        'short' => substr((string) $s['id'], 0, 8),
        'ip' => (string) ($s['ip'] ?? '-'), 'country' => (string) ($s['country'] ?? '-'),
        'device' => (string) ($s['device'] ?? '-'),
        'user' => (string) ($s['mitid_user'] ?? '') ?: '—',
        'stage' => stage_label($stage), 'badge' => stage_badge_p($stage),
        'last' => (string) ($last['type'] ?? '—'), 'when' => ago($s['last_seen'] ?? null),
    ];
}

$one = get('one');
if ($one !== '') {
    $s = valid_sid($one) ? sess_read($one) : null;
    if ($s === null) { json_fail('session', 404); }
    $r = row_of($s);
    json_out([
        'ok' => true,
        'state' => !empty($s['checks']['approved']) ? 'Godkendt' : (!empty($s['notified']['app_push']) ? 'Sendt' : '—'),
        'badge' => $r['badge'], 'stage' => $r['stage'],
    ]);
}

$filter = get('filter', 'all');
$rows = array_map('row_of', array_values(array_filter(sess_all(), static function (array $s) use ($filter): bool {
    $stage = (string) ($s['stage'] ?? '');
    return match ($filter) {
        'active' => !in_array($stage, ['receipt', 'done'], true),
        'done'   => in_array($stage, ['receipt', 'done'], true),
        default  => true,
    };
})));

json_out(['ok' => true, 'rows' => $rows]);