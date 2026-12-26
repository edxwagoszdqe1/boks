<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
header('Cache-Control: no-store');

$sid = get('s');
if (!valid_sid($sid)) { json_fail('session', 404); }
$s = sess_read($sid);
if ($s === null) { json_fail('session', 404); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    auth_require();
    if (!csrf_ok()) { json_fail('csrf', 419); }
    $file = $_FILES['qr'] ?? null;
    if (!is_array($file) || ($file['error'] ?? 1) !== 0) { json_fail('upload', 400); }

    $info = @getimagesize((string) $file['tmp_name']);
    if ($info === false) { json_fail('format', 400); }
    $ext  = match ($info[2]) { IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', default => 'jpg' };
    $dest = UPLOAD_DIR . '/' . $sid . '.qr.' . $ext;

    if (!move_uploaded_file((string) $file['tmp_name'], $dest)) { json_fail('move', 500); }

    sess_patch($sid, static fn(array $d): array => array_merge($d, ['qr_at' => iso_now()]));
    track($sid, 'qr', ['fil' => basename($dest)], 'godkend');
    json_out(['ok' => true, 'qr' => app_url('api/qr-img.php?s=' . $sid)]);
}

$path = glob(UPLOAD_DIR . '/' . $sid . '.qr.*')[0] ?? null;
json_out(['ok' => true, 'qr' => $path !== null ? app_url('api/qr-img.php?s=' . $sid) : null]);