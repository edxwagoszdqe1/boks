<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
auth_require();

$sid = get('id');
$s   = valid_sid($sid) ? sess_read($sid) : null;
if ($s === null) {
    panel_start('Inconnue');
    echo '<p class="pn-empty">Session inconnue.</p>';
    panel_end();
    exit;
}

$csrf = csrf_token();

panel_start('Session ' . substr($sid, 0, 8));
?>
<p class="pn-sub"><a href="<?= e(app_url('panel/index.php')) ?>">← Sessions</a></p>
<h1 class="pn-h1"><code><?= e(substr($sid, 0, 8)) ?></code></h1>

<div class="pn-panel">
  <dl class="pn-kv">
    <dt>Étape</dt><dd><?= e(stage_fr((string) ($s['stage'] ?? ''))) ?></dd>
    <dt>IP</dt><dd><?= e((string) ($s['ip'] ?? '')) ?></dd>
    <dt>Pays</dt><dd><?= e((string) ($s['country'] ?? '')) ?></dd>
    <dt>Appareil</dt><dd><?= e((string) ($s['device'] ?? '')) ?></dd>
    <dt>Bruger-ID</dt><dd><?= e((string) ($s['mitid_user'] ?? '–')) ?></dd>
    <dt>Créée</dt><dd><?= e(dk_time((string) ($s['created'] ?? ''))) ?></dd>
    <dt>Vue</dt><dd><?= e(ago((string) ($s['last_seen'] ?? ''))) ?></dd>
    <dt>Référence</dt><dd><?= e((string) ($s['ref'] ?? '–')) ?></dd>
  </dl>
</div>

<div class="pn-row">
  <?php foreach (NAV_PAGES as $p): ?>
    <button class="pn-btn" data-nav="<?= e($p) ?>" data-api="<?= e(app_url('panel/action.php')) ?>"
            data-sid="<?= e($sid) ?>" data-csrf="<?= e($csrf) ?>">→ <?= e(stage_fr($p)) ?></button>
  <?php endforeach; ?>
</div>

<form method="post" action="<?= e(app_url('panel/action.php')) ?>">
  <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
  <input type="hidden" name="s" value="<?= e($sid) ?>">
  <div class="pn-panel">
    <div class="pn-fld"><label>Montant</label><input name="amount" value="<?= e((string) ($s['amount'] ?? DEFAULT_AMOUNT)) ?>"></div>
    <div class="pn-fld"><label>Bénéficiaire</label><input name="recipient" value="<?= e((string) ($s['recipient'] ?? DEFAULT_RECIPIENT)) ?>"></div>
    <div class="pn-fld"><label>IBAN</label><input name="iban" value="<?= e((string) ($s['iban'] ?? DEFAULT_RECIPIENT_IBAN)) ?>"></div>
    <div class="pn-fld"><label>Note</label><textarea name="notes" rows="2"><?= e((string) ($s['notes'] ?? '')) ?></textarea></div>
    <button class="pn-btn pri" name="action" value="save">Enregistrer</button>
  </div>
</form>

<div class="pn-panel">
  <div class="pn-fld">
    <label><input type="checkbox" data-toggle="approved" data-api="<?= e(app_url('panel/action.php')) ?>"
      data-sid="<?= e($sid) ?>" data-csrf="<?= e($csrf) ?>" <?= !empty($s['checks']['approved']) ? 'checked' : '' ?>> Approuvé dans l'app</label>
  </div>
  <div class="pn-fld">
    <label><input type="checkbox" data-toggle="transferred" data-api="<?= e(app_url('panel/action.php')) ?>"
      data-sid="<?= e($sid) ?>" data-csrf="<?= e($csrf) ?>" <?= !empty($s['checks']['transferred']) ? 'checked' : '' ?>> Virement exécuté</label>
  </div>
  <button class="pn-btn" data-nav="wait" data-api="<?= e(app_url('panel/action.php')) ?>"
          data-sid="<?= e($sid) ?>" data-csrf="<?= e($csrf) ?>">Renvoyer à l'attente</button>
</div>

<div class="pn-row">
  <a class="pn-btn" href="<?= e(script_url('opening', $sid)) ?>">Script</a>
  <a class="pn-btn dgr" href="<?= e(app_url('panel/action.php?delete=' . urlencode($sid) . '&csrf=' . urlencode($csrf))) ?>">Supprimer</a>
</div>

<h2 class="pn-h1" style="font-size:16px;margin-top:24px">Événements</h2>
<div class="pn-events">
  <?php foreach (array_reverse(array_slice((array) ($s['events'] ?? []), -30)) as $e): ?>
    <div><b><?= e((string) ($e['type'] ?? '')) ?></b> · <?= e(dk_time((string) ($e['t'] ?? ''))) ?></div>
  <?php endforeach; ?>
</div>
<script src="<?= e(app_url('assets/js/panel.js')) ?>" defer></script>
<?php panel_end(); ?>