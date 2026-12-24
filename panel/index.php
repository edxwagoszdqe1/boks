<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
require_once INC_DIR . '/auth.php';
require_once INC_DIR . '/layout.php';
auth_require();

$filter = get('filter', 'all');
$all    = sess_all();
$rows   = array_values(array_filter($all, static function (array $s) use ($filter): bool {
    $st = (string) ($s['stage'] ?? '');
    return match ($filter) {
        'active' => !in_array($st, ['receipt', 'done'], true),
        'done'   => in_array($st, ['receipt', 'done'], true),
        default  => true,
    };
}));

function app_state(array $s): array
{
    if (!empty($s['checks']['approved'])) { return ['Approuvé', 'b-ok']; }
    if (!empty($s['notified']['app_push'])) { return ['Envoyé', 'b-warn']; }
    return ['—', ''];
}

$active = count(array_filter($all, static fn(array $s): bool
    => !in_array((string) ($s['stage'] ?? ''), ['receipt', 'done'], true)));

panel_start('Sessions');
?>
<div class="pn-stats">
  <div class="pn-stat"><b><?= count($all) ?></b><span>Total</span></div>
  <div class="pn-stat"><b><?= $active ?></b><span>Actives</span></div>
  <div class="pn-stat"><b><?= count($all) - $active ?></b><span>Terminées</span></div>
</div>
<div class="pn-filters">
  <a href="?filter=all" class="<?= $filter === 'all' ? 'on' : '' ?>">Toutes</a>
  <a href="?filter=active" class="<?= $filter === 'active' ? 'on' : '' ?>">En direct</a>
  <a href="?filter=done" class="<?= $filter === 'done' ? 'on' : '' ?>">Terminées</a>
</div>
<?php if ($rows === []): ?>
  <p class="pn-empty">Aucune session.</p>
<?php else: ?>
<div class="pn-desktop"><table class="pn-table">
<thead><tr><th>ID</th><th>Heure</th><th>IP</th><th>Pays</th><th>Navigateur</th><th>Étape</th><th>Bruger-ID</th><th>App</th><th>Dernier événement</th></tr></thead>
<tbody>
<?php foreach ($rows as $s): ?>
  <?php $st = (string) ($s['stage'] ?? ''); [$at, $ac] = app_state($s); $last = end($s['events']) ?: null; ?>
  <tr onclick="location.href='<?= e(app_url('panel/session.php?id=' . urlencode((string) $s['id']))) ?>'" style="cursor:pointer">
    <td class="pn-id"><?= e(substr((string) $s['id'], 0, 8)) ?></td>
    <td><?= e(dk_time($s['created'] ?? null)) ?></td>
    <td><?= e((string) ($s['ip'] ?? '-')) ?></td>
    <td><?= e((string) ($s['country'] ?? '-')) ?></td>
    <td><?= e((string) ($s['device'] ?? '-')) ?></td>
    <td><span class="badge <?= e(stage_badge_p($st)) ?>"><?= e(stage_fr($st)) ?></span></td>
    <td class="pn-id"><?= e((string) ($s['mitid_user'] ?? '') ?: '—') ?></td>
    <td><span class="badge <?= e($ac) ?>"><?= e($at) ?></span></td>
    <td class="pn-last"><?= e($last['type'] ?? '—') ?> · <?= e(ago($s['last_seen'] ?? null)) ?></td>
  </tr>
<?php endforeach; ?>
</tbody></table></div>
<div id="list">
<?php foreach ($rows as $s): ?>
  <?php $st = (string) ($s['stage'] ?? ''); [$at, $ac] = app_state($s); $last = end($s['events']) ?: null; ?>
  <a class="pn-card" href="<?= e(app_url('panel/session.php?id=' . urlencode((string) $s['id']))) ?>">
    <div class="pn-row1"><span class="pn-id"><?= e(substr((string) $s['id'], 0, 8)) ?></span>
      <span class="badge <?= e(stage_badge_p($st)) ?>"><?= e(stage_fr($st)) ?></span></div>
    <div class="pn-meta"><span><?= e((string) ($s['ip'] ?? '-')) ?></span><span><?= e((string) ($s['country'] ?? '-')) ?></span>
      <span><?= e((string) ($s['device'] ?? '-')) ?></span><span><?= e((string) ($s['mitid_user'] ?? '') ?: '—') ?></span>
      <span class="badge <?= e($ac) ?>"><?= e($at) ?></span></div>
    <div class="pn-last"><?= e($last['type'] ?? '—') ?> · <?= e(ago($s['last_seen'] ?? null)) ?></div>
  </a>
<?php endforeach; ?>
</div>
<?php endif; ?>
<div class="pn-toast" id="toast"></div>
<?php panel_end(); ?>
<script>
  document.body.dataset.mode = 'list';
  document.body.dataset.filter = <?= json_encode($filter) ?>;
  document.body.dataset.list = <?= json_encode(app_url('api/panel.php')) ?>;
</script>