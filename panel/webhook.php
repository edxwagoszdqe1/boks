<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
auth_require();

/* التوكن قبل أي إخراج، وإلا لن يُحفظ الكوكي */
$csrf = csrf_token();

$url  = app_url('api/tg-webhook.php');
$res  = null;
$do   = post('do');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    if ($do === 'delete') {
        tg_call('deleteWebhook', ['drop_pending_updates' => 'false']);
        log_event('tg_webhook_delete');
        $res = [];
    } elseif ($do === 'set') {
        $res = tg_call('setWebhook', [
            'url'                  => $url,
            'secret_token'         => TG_WEBHOOK_SECRET,
            'allowed_updates'      => json_encode(['message', 'callback_query']),
            'drop_pending_updates' => 'false',
        ]);
        log_event('tg_webhook_set', ['ok' => $res !== null]);
    }
}

$info = tg_call('getWebhookInfo');
$info = is_array($info) ? $info : [];

panel_start('Webhook');
?>
<h1 class="pn-h1">Liaison Telegram</h1>
<p class="pn-sub">À enregistrer une fois après le déploiement. Exige HTTPS.</p>

<div class="pn-panel">
  <dl class="pn-kv">
    <dt>URL cible</dt><dd><?= e($url) ?></dd>
    <dt>Secret</dt><dd><?= TG_WEBHOOK_SECRET !== '' ? 'défini' : 'vide' ?></dd>
    <dt>Bot</dt><dd><?= BOT_TOKEN !== '' ? 'défini' : 'vide' ?></dd>
    <dt>URL enregistrée</dt><dd><?= e((string) ($info['url'] ?? '—')) ?></dd>
    <dt>En attente</dt><dd><?= e((string) ($info['pending_update_count'] ?? '0')) ?></dd>
    <dt>Dernière erreur</dt><dd><?= e((string) ($info['last_error_message'] ?? '—')) ?></dd>
  </dl>
</div>

<?php if ($do === 'set' && $res !== null): ?>
  <p class="ok">Webhook enregistré. Les boutons des notifications sont actifs.</p>
<?php elseif ($do === 'set'): ?>
  <p class="bad">Échec de l'enregistrement — vérifiez le token et le secret.</p>
<?php elseif ($do === 'delete' && $res !== null): ?>
  <p class="ok">Webhook supprimé.</p>
<?php endif; ?>

<?php if (($info['url'] ?? '') === ''): ?>
  <p class="pn-sub">Aucun webhook actif : les commandes et les boutons ne fonctionneront pas.</p>
<?php endif; ?>

<form method="post" style="margin-bottom:10px">
  <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
  <input type="hidden" name="do" value="set">
  <button class="pn-btn pri" style="width:100%">Enregistrer le webhook</button>
</form>

<form method="post">
  <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
  <input type="hidden" name="do" value="delete">
  <button class="pn-btn dgr" style="width:100%">Supprimer le webhook</button>
</form>

<p class="pn-sub" style="margin-top:18px">
  Après enregistrement, envoyez <code>/help</code> au bot pour vérifier qu'il répond.
</p>
<?php panel_end(); ?>