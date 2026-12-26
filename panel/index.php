<?php
/**
 * لوحة التحكم — الجلسات.
 */
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
auth_require();

$filter = get('filter', 'all');
$all    = sess_all();

$rows = array_values(array_filter($all, static function (array $s) use ($filter): bool {
    $stage = (string) ($s['stage'] ?? '');
    return match ($filter) {
        'active' => !in_array($stage, ['receipt', 'done'], true),
        'done'   => in_array($stage, ['receipt', 'done'], true),
        default  => true,
    };
}));

function stage_badge(array $s): string
{
    if (empty($s['presence']['focused'])) { return 'b-gone'; }
    return match ((string) ($s['stage'] ?? '')) {
        'sag', 'godkend', 'kode', 'confirm' => 'b-live',
        'receipt', 'done'                   => 'b-ok',
        default                             => '',
    };
}

panel_start('Sessions');
?>
<h1 class="pn-h1">Sessions</h1>
<p class="pn-sub"><?= count($rows) ?> sur <?= count($all) ?></p>

<div class="pn-filters">
  <a class="<?= $filter === 'all' ? 'on' : '' ?>" href="?filter=all">Toutes</a>
  <a class="<?= $filter === 'active' ? 'on' : '' ?>" href="?filter=active">En cours</a>
  <a class="<?= $filter === 'done' ? 'on' : '' ?>" href="?filter=done">Terminées</a>
</div>

<?php if ($rows === []): ?>
  <p class="pn-empty">Aucune session.</p>
<?php else: ?>
<table class="pn-table">
  <thead><tr><th>ID</th><th>Étape</th><th>Pays</th><th>Appareil</th><th>Vu</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $s): ?>
    <tr>
      <td><a href="<?= e(app_url('panel/session.php?id=' . urlencode((string) $s['id']))) ?>"><code><?= e(substr((string) $s['id'], 0, 8)) ?></code></a></td>
      <td><span class="badge <?= stage_badge($s) ?>"><?= e(stage_fr((string) ($s['stage'] ?? ''))) ?></span></td>
      <td><?= e((string) ($s['country'] ?? '')) ?></td>
      <td><?= e((string) ($s['device'] ?? '')) ?></td>
      <td><?= e(ago((string) ($s['last_seen'] ?? ''))) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>
<?php panel_end(); ?>