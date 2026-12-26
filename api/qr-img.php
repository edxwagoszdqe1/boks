<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';

$sid = get('s');
if (!valid_sid($sid)) { http_response_code(404); exit; }

$path = glob(UPLOAD_DIR . '/' . $sid . '.qr.*')[0] ?? null;
if ($path === null) { http_response_code(404); exit; }

$info = @getimagesize($path);
$mime = is_array($info) ? ($info['mime'] ?? 'image/jpeg') : 'image/jpeg';

header('Content-Type: ' . $mime);
header('Cache-Control: no-store');
readfile($path);