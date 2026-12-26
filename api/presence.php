<?php
/**
 * presence.php — نبضة الحضور.
 */
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
header('Cache-Control: no-store');

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$sid    = $isPost ? post('s') : get('s');
$ev     = $isPost ? post('ev') : get('ev');
$stg    = $isPost ? post('stage') : get('stage');
$dwell  = (int) ($isPost ? post('dwell') : get('dwell'));

if (!valid_sid($sid)) { json_fail('session', 404); }
if (!in_array($ev, ['focus', 'blur', 'hidden', 'visible', 'pagehide'], true)) { json_fail('ev', 400); }
if (sess_read($sid) === null) { json_fail('session', 404); }

$first = false;

$s = sess_patch($sid, static function (array $d) use ($ev, $stg, $dwell, &$first): array {
    $p = $d['presence'];
    if ($dwell > 0) { $p['dwell'] = max((int) $p['dwell'], $dwell); }
    if ($stg !== '') { $p['last_stage'] = $stg; }

    if (in_array($ev, ['blur', 'hidden', 'pagehide'], true)) {
        $p['leaves']  = (int) $p['leaves'] + 1;
        $p['left_at'] = iso_now();
        $p['focused'] = false;
        $p['acked']   = null;
        $first = (int) $p['leaves'] === 1;
    } else {
        $p['focused'] = true;
    }
    $d['presence'] = $p;
    return $d;
});

if ($first && PRESENCE_ALERT) {
    log_event('presence_left', ['stage' => $stg, 'dwell' => $dwell], $sid);
    tg_event($s, 'left', ['phase' => stage_fr($stg), 'sur' => gmdate('i:s', (int) $dwell)]);
}

json_out(['ok' => true]);