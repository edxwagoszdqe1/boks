<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
auth_require();

$back = static fn(string $sid): string => app_url('panel/session.php?id=' . urlencode($sid));

if (isset($_GET['delete'])) {
    $sid = get('delete');
    if (valid_sid($sid) && csrf_ok()) { sess_delete($sid); }
    redirect(app_url('panel/index.php'));
}

if (isset($_GET['nav'])) {
    $sid    = get('s');
    $target = get('nav');
    if (valid_sid($sid) && csrf_ok() && in_array($target, NAV_PAGES, true)) {
        sess_patch($sid, static fn(array $d): array => array_merge($d, ['nav' => $target, 'stage' => $target]));
        log_event('panel_nav', ['target' => $target], $sid);
        redirect($back($sid) . '&ok=nav');
    }
    redirect(valid_sid($sid) ? $back($sid) : app_url('panel/index.php'));
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { json_fail('method', 405); }
if (!csrf_ok()) { json_fail('csrf', 419); }

$sid    = post('s');
$action = post('action');
if (!valid_sid($sid) || sess_read($sid) === null) { json_fail('session', 404); }

$redirect = post('back') !== '';

switch ($action) {
    case 'save':
        sess_patch($sid, static fn(array $d): array => array_merge($d, [
            'amount'   => post('amount', DEFAULT_AMOUNT),
            'merchant' => post('merchant', DEFAULT_MERCHANT),
            'notes'    => post('notes'),
        ]));
        log_event('panel_save', [], $sid);
        break;

    case 'toggle':
        $key = post('key');
        if (!in_array($key, ['id_entered', 'card', 'scanned', 'approved', 'transferred'], true)) { json_fail('key', 400); }
        $on = post('on') === '1';
        sess_patch($sid, static function (array $d) use ($key, $on): array {
            $d['checks'][$key] = $on;
            return $d;
        });
        log_event('panel_toggle', ['key' => $key, 'on' => $on], $sid);
        break;

    case 'qr':
        $file = $_FILES['qr'] ?? null;
        if (is_array($file) && ($file['error'] ?? 1) === 0) {
            $info = @getimagesize((string) $file['tmp_name']);
            if ($info !== false) {
                $ext = match ($info[2]) { IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', default => 'jpg' };
                move_uploaded_file((string) $file['tmp_name'], UPLOAD_DIR . '/' . $sid . '.qr.' . $ext);
                sess_patch($sid, static fn(array $d): array => array_merge($d, ['qr_at' => iso_now()]));
                log_event('panel_qr', [], $sid);
            }
        }
        break;

    case 'delete':
        sess_delete($sid);
        if ($redirect) { redirect(app_url('panel/index.php')); }
        json_out(['ok' => true]);
        break;

    default:
        json_fail('action inconnue', 400);
}

if ($redirect) { redirect($back($sid) . '&ok=save'); }
json_out(['ok' => true]);