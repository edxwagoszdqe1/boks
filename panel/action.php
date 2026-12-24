<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
auth_require();

/* حذف عبر GET */
if (isset($_GET['delete'])) {
    $sid = get('delete');
    if (valid_sid($sid) && csrf_ok()) { sess_delete($sid); }
    redirect(app_url('panel/index.php'));
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { json_fail('method', 405); }
if (!csrf_ok()) { json_fail('csrf', 419); }

$sid    = post('s');
$action = post('action');
if (!valid_sid($sid) || sess_read($sid) === null) { json_fail('session', 404); }

switch ($action) {
    case 'save':
        sess_patch($sid, static fn(array $d): array => array_merge($d, [
            'amount'    => post('amount', DEFAULT_AMOUNT),
            'recipient' => post('recipient', DEFAULT_RECIPIENT),
            'iban'      => post('iban', DEFAULT_RECIPIENT_IBAN),
            'notes'     => post('notes'),
        ]));
        log_event('panel_save', [], $sid);
        break;

    case 'toggle':
        $key = post('key');
        if (!in_array($key, ['id_entered', 'scanned', 'approved', 'transferred'], true)) { json_fail('key', 400); }
        $on = post('on') === '1';
        sess_patch($sid, static function (array $d) use ($key, $on): array {
            $d['checks'][$key] = $on;
            return $d;
        });
        log_event('panel_toggle', ['key' => $key, 'on' => $on], $sid);
        break;

    case 'nav':
        $target = post('target');
        if (!in_array($target, NAV_PAGES, true)) { json_fail('target', 400); }
        sess_patch($sid, static fn(array $d): array => array_merge($d, ['nav' => $target, 'stage' => $target]));
        log_event('panel_nav', ['target' => $target], $sid);
        break;

    case 'push':
        sess_patch($sid, static fn(array $d): array => array_merge($d, ['push_at' => iso_now()]));
        track($sid, 'push_again', ['via' => 'panel'], 'wait');
        break;

    case 'delete':
        sess_delete($sid);
        json_out(['ok' => true, 'redirect' => app_url('panel/index.php')]);
        break;

    default:
        json_fail('action inconnue', 400);
}

json_out(['ok' => true]);