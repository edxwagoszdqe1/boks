<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
require_once INC_DIR . '/auth.php';
auth_require();

if (!csrf_ok()) { http_response_code(419); exit('csrf'); }

$one  = get('id');
$list = $one !== '' ? array_filter([sess_read($one)]) : sess_all();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="sessions-' . date('Ymd-Hi') . '.csv"');

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF");
fputcsv($out, ['id','created','last_seen','ip','country','device','stage','email','mitid_user',
    'amount','recipient','iban','id_entered','scanned','approved','transferred','notes'], ';');

foreach ($list as $s) {
    if (!is_array($s)) { continue; }
    fputcsv($out, [
        $s['id'] ?? '', $s['created'] ?? '', $s['last_seen'] ?? '', $s['ip'] ?? '',
        $s['country'] ?? '', $s['device'] ?? '', $s['stage'] ?? '', $s['email'] ?? '',
        $s['mitid_user'] ?? '', $s['amount'] ?? '', $s['recipient'] ?? '', $s['iban'] ?? '',
        !empty($s['checks']['id_entered']) ? '1' : '0',
        !empty($s['checks']['scanned']) ? '1' : '0',
        !empty($s['checks']['approved']) ? '1' : '0',
        !empty($s['checks']['transferred']) ? '1' : '0',
        $s['notes'] ?? '',
    ], ';');
}
fclose($out);