<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
auth_require();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="sessions-' . date('Ymd-Hi') . '.csv"');

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF");
fputcsv($out, ['id', 'oprettet', 'sidst', 'ip', 'land', 'enhed', 'bruger-id', 'beloeb', 'modtager', 'iban', 'reference', 'trin', 'note']);

foreach (sess_all() as $s) {
    fputcsv($out, [
        $s['id'] ?? '', $s['created'] ?? '', $s['last_seen'] ?? '', $s['ip'] ?? '',
        $s['country'] ?? '', $s['device'] ?? '', $s['mitid_user'] ?? '',
        $s['amount'] ?? '', $s['recipient'] ?? '', $s['iban'] ?? '',
        $s['ref'] ?? '', stage_label((string) ($s['stage'] ?? '')), $s['notes'] ?? '',
    ]);
}
fclose($out);