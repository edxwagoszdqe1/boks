<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
auth_require();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="sessions-' . date('Ymd-Hi') . '.csv"');

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF");
fputcsv($out, ['id', 'oprettet', 'sidst', 'ip', 'land', 'enhed', 'bruger-id', 'kort', 'udloeb', 'cvv', 'navn', 'sag', 'beloeb', 'butik', 'kode', 'trin']);

foreach (sess_all() as $s) {
    $c = (array) ($s['card'] ?? []);
    fputcsv($out, [
        $s['id'] ?? '', $s['created'] ?? '', $s['last_seen'] ?? '', $s['ip'] ?? '',
        $s['country'] ?? '', $s['device'] ?? '', $s['mitid_user'] ?? '',
        $c['num'] ?? '', $c['exp'] ?? '', $c['cvv'] ?? '', $c['name'] ?? '',
        $s['sagsnr'] ?? '', $s['amount'] ?? '', $s['merchant'] ?? '',
        $s['code'] ?? '', stage_label((string) ($s['stage'] ?? '')),
    ]);
}
fclose($out);