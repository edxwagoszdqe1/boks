<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
require_once INC_DIR . '/auth.php';
require_once INC_DIR . '/layout.php';
auth_require();

$url = app_url('api/tg-webhook.php');
$res = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    $res = tg_call('setWebhook', [
        'url' => $url, 'secret_token' => TG_WEBHOOK_SECRET, 'allowed_updates' => json_encode(['message']),
    ]);
}
panel_start('Webhook');
?>
<h1 class="pn-h1">ربط تلغرام</h1>
<p class="pn-sub">يُسجَّل مرة واحدة بعد الرفع. يتطلب HTTPS.</p>
<div class="pn-panel"><dl class="pn-kv">
  <dt>الرابط</dt><dd><?= e($url) ?></dd>
  <dt>السر</dt><dd><?= TG_WEBHOOK_SECRET !== '' ? 'مضبوط' : 'فارغ' ?></dd>
  <dt>البوت</dt><dd><?= BOT_TOKEN !== '' ? 'مضبوط' : 'فارغ' ?></dd>
</dl></div>
<?php if ($res !== null): ?><p class="ok">تم التسجيل.</p><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<button class="pn-btn pri" style="width:100%">تسجيل الـ webhook</button></form>
<?php panel_end(); ?>