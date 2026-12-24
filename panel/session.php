<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
require_once INC_DIR . '/auth.php';
require_once INC_DIR . '/layout.php';
auth_require();

$sid = get('id');
$s   = valid_sid($sid) ? sess_read($sid) : null;
if ($s === null) { http_response_code(404); exit('Session inconnue'); }

$st = (string) ($s['stage'] ?? '');
$appTxt = !empty($s['checks']['approved']) ? 'Approuvé' : (!empty($s['notified']['app_push']) ? 'Envoyé' : '—');
$appCls = !empty($s['checks']['approved']) ? 'b-ok' : (!empty($s['notified']['app_push']) ? 'b-warn' : '');

$checks = ['id_entered' => 'Identifiant reçu', 'scanned' => 'App ouverte',
           'approved' => 'Approuvé dans l\'app', 'transferred' => 'Virement exécuté'];

panel_start('Session ' . substr($sid, 0, 8));
?>
<p class="pn-sub"><a href="<?= e(app_url('panel/index.php')) ?>">← Sessions</a></p>
<h1 class="pn-h1 pn-id"><?= e($sid) ?></h1>
<p class="pn-sub"><span class="badge <?= e(stage_badge_p($st)) ?>" id="stage"><?= e(stage_fr($st)) ?></span>
  · App : <span class="badge <?= e($appCls) ?>" id="app-state"><?= e($appTxt) ?></span></p>

<div class="pn-panel"><h2>Contrôle du parcours</h2>
  <div class="pn-remote">
    <button class="pn-btn wide pri" data-post="nav" data-target="bank" data-msg="Envoyé à la banque">Envoyer au message bancaire</button>
    <button class="pn-btn" data-post="nav" data-target="wait">Page d'attente</button>
    <button class="pn-btn" data-post="nav" data-target="confirm">Signature</button>
    <button class="pn-btn" data-post="nav" data-target="receipt">Reçu</button>
    <button class="pn-btn" data-post="nav" data-target="done">Terminer</button>
    <button class="pn-btn" data-post="nav" data-target="transition" data-msg="Approbation forcée">Forcer l'approbation</button>
  </div>
  <p class="pn-sub" style="margin:10px 0 0">Le client suit automatiquement, délai 1,5 s.</p>
</div>

<div class="pn-panel"><h2>Données du visiteur</h2>
  <dl class="pn-kv">
    <dt>IP</dt><dd class="mono"><?= e((string) ($s['ip'] ?? '-')) ?></dd>
    <dt>Pays</dt><dd><?= e((string) ($s['country'] ?? '-')) ?></dd>
    <dt>Navigateur</dt><dd><?= e((string) ($s['device'] ?? '-')) ?></dd>
    <dt>Arrivée</dt><dd><?= e(dk_time($s['created'] ?? null)) ?></dd>
    <dt>Dernière activité</dt><dd><?= e(dk_time($s['last_seen'] ?? null)) ?></dd>
    <dt>E-mail</dt><dd class="mono"><?= e((string) ($s['email'] ?? '') ?: '—') ?></dd>
    <dt>Bruger-ID</dt><dd class="mono"><?= e((string) ($s['mitid_user'] ?? '') ?: '—') ?></dd>
  </dl></div>

<div class="pn-panel"><h2>Virement</h2>
  <form id="save">
    <div class="pn-fld"><label for="amount">Montant</label>
      <input id="amount" name="amount" value="<?= e((string) ($s['amount'] ?? DEFAULT_AMOUNT)) ?>"></div>
    <div class="pn-fld"><label for="recipient">Bénéficiaire (nom enregistré)</label>
      <input id="recipient" name="recipient" value="<?= e((string) ($s['recipient'] ?? DEFAULT_RECIPIENT)) ?>"></div>
    <div class="pn-fld"><label for="iban">IBAN (référence)</label>
      <input id="iban" name="iban" value="<?= e((string) ($s['iban'] ?? DEFAULT_RECIPIENT_IBAN)) ?>"></div>
    <div class="pn-fld"><label for="notes">Notes</label>
      <textarea id="notes" name="notes"><?= e((string) ($s['notes'] ?? '')) ?></textarea></div>
    <button class="pn-btn pri" type="submit" style="width:100%">Enregistrer</button>
  </form></div>

<div class="pn-panel"><h2>Vérifications</h2>
  <div class="pn-checks">
  <?php foreach ($checks as $key => $label): ?>
    <label class="pn-check <?= !empty($s['checks'][$key]) ? 'on' : '' ?>">
      <input type="checkbox" data-check="<?= e($key) ?>" <?= !empty($s['checks'][$key]) ? 'checked' : '' ?>><?= e($label) ?>
    </label>
  <?php endforeach; ?>
  </div></div>

<div class="pn-panel"><h2>Outils</h2>
  <div class="pn-btns">
    <button class="pn-btn full" data-post="push" data-msg="Notification renvoyée">Renvoyer la notification</button>
    <a class="pn-btn" href="<?= e(page_url('wait', $sid)) ?>" target="_blank">Page d'attente</a>
    <a class="pn-btn" href="<?= e(page_url('bank-message', $sid)) ?>" target="_blank">Message bancaire</a>
    <a class="pn-btn" href="<?= e(page_url('confirm', $sid)) ?>" target="_blank">Signature</a>
    <a class="pn-btn" href="<?= e(app_url('api/export.php?id=' . urlencode($sid) . '&csrf=' . csrf_token())) ?>">CSV</a>
    <button class="pn-btn danger full" data-post="delete" data-msg="Session supprimée">Supprimer la session</button>
  </div></div>

<div class="pn-panel"><h2>Script d'appel</h2>
  <div class="pn-script">
    <a href="<?= e(script_url('opening', $sid)) ?>" target="_blank">1 · Ouverture</a>
    <a href="<?= e(script_url('reassurance', $sid)) ?>" target="_blank">2 · Rassurance</a>
    <a href="<?= e(script_url('explanation', $sid)) ?>" target="_blank">3 · Explication</a>
    <a href="<?= e(script_url('objections', $sid)) ?>" target="_blank">4 · Objections</a>
    <a href="<?= e(script_url('closing', $sid)) ?>" target="_blank">5 · Clôture</a>
  </div></div>

<div class="pn-panel"><h2>Journal</h2>
  <dl class="pn-kv">
  <?php foreach (array_slice(array_reverse($s['events'] ?? []), 0, 30) as $ev): ?>
    <dt><?= e(dk_time($ev['t'] ?? null)) ?></dt><dd class="mono"><?= e((string) ($ev['type'] ?? '')) ?></dd>
  <?php endforeach; ?>
  </dl></div>

<div class="pn-toast" id="toast"></div>
<?php panel_end(); ?>
<script>
  document.body.dataset.mode = 'session';
  document.body.dataset.sid = <?= json_encode($sid) ?>;
  document.body.dataset.list = <?= json_encode(app_url('api/panel.php')) ?>;
  document.body.dataset.action = <?= json_encode(app_url('panel/action.php')) ?>;
  document.body.dataset.csrf = <?= json_encode(csrf_token()) ?>;
</script>