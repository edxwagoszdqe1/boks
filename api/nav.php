<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
header('Cache-Control: no-store');

$sid = get('s');
$own = get('stage');
if (!valid_sid($sid)) { json_fail('session', 404); }
$s = sess_read($sid);
if ($s === null) { json_fail('session', 404); }

$nav = $s['nav'] ?? null;

/* الصفحة وصلت إلى الهدف: نظّف الأمر — إلا إن كانت بلا مرحلة */
if ($nav !== null && $own !== '' && $nav === $own) {
    sess_patch($sid, static fn(array $d): array => array_merge($d, ['nav' => null]));
    $nav = null;
}

json_out([
    'ok'    => true,
    'stage' => (string) ($s['stage'] ?? ''),
    'nav'   => $nav,
    'url'   => $nav !== null ? page_url($nav, $sid) : null,
]);