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
<h1 class="pn-h1">Liaison Telegram</h1>
<p class="pn-sub">À enregistrer une seule fois, après le déploiement. HTTPS requis.</p>
<div class="pn-panel"><dl class="pn-kv">
  <dt>URL</dt><dd class="mono"><?= e($url) ?></dd>
  <dt>Secret</dt><dd><?= TG_WEBHOOK_SECRET !== '' ? 'défini' : 'vide' ?></dd>
  <dt>Bot</dt><dd><?= BOT_TOKEN !== '' ? 'défini' : 'vide' ?></dd>
</dl></div>
<?php if ($res !== null): ?><p class="ok">Enregistré.</p><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<button class="pn-btn pri" style="width:100%">Enregistrer le webhook</button></form>
<?php panel_end(); ?>