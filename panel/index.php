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
    if (!empty($s['checks']['approved'])) { return ['Godkendt', 'b-ok']; }
    if (!empty($s['notified']['app_push'])) { return ['Sendt', 'b-warn']; }
    return ['—', ''];
}

$active = count(array_filter($all, static fn(array $s): bool
    => !in_array((string) ($s['stage'] ?? ''), ['receipt', 'done'], true)));

panel_start('الجلسات');
?>
<div class="pn-stats">
  <div class="pn-stat"><b><?= count($all) ?></b><span>إجمالي</span></div>
  <div class="pn-stat"><b><?= $active ?></b><span>نشطة</span></div>
  <div class="pn-stat"><b><?= count($all) - $active ?></b><span>منتهية</span></div>
</div>
<div class="pn-filters">
  <a href="?filter=all" class="<?= $filter === 'all' ? 'on' : '' ?>">الكل</a>
  <a href="?filter=active" class="<?= $filter === 'active' ? 'on' : '' ?>">نشطة</a>
  <a href="?filter=done" class="<?= $filter === 'done' ? 'on' : '' ?>">منتهية</a>
</div>
<?php if ($rows === []): ?>
  <p class="pn-empty">لا توجد جلسات.</p>
<?php else: ?>
<div class="pn-desktop"><table class="pn-table">
<thead><tr><th>المعرّف</th><th>الوقت</th><th>IP</th><th>البلد</th><th>المتصفح</th><th>المرحلة</th><th>Bruger-ID</th><th>App</th><th>آخر حدث</th></tr></thead>
<tbody>
<?php foreach ($rows as $s): ?>
  <?php $st = (string) ($s['stage'] ?? ''); [$at, $ac] = app_state($s); $last = end($s['events']) ?: null; ?>
  <tr onclick="location.href='<?= e(app_url('panel/session.php?id=' . urlencode((string) $s['id']))) ?>'" style="cursor:pointer">
    <td class="pn-id"><?= e(substr((string) $s['id'], 0, 8)) ?></td>
    <td class="pn-when"><?= e(dk_time($s['created'] ?? null)) ?></td>
    <td><?= e((string) ($s['ip'] ?? '-')) ?></td>
    <td><?= e((string) ($s['country'] ?? '-')) ?></td>
    <td><?= e((string) ($s['device'] ?? '-')) ?></td>
    <td><span class="badge <?= e(stage_badge_p($st)) ?>"><?= e(stage_label($st)) ?></span></td>
    <td class="pn-id"><?= e((string) ($s['mitid_user'] ?? '') ?: '—') ?></td>
    <td><span class="badge <?= e($ac) ?>"><?= e($at) ?></span></td>
    <td class="pn-when"><?= e($last['type'] ?? '—') ?> · <?= e(ago($s['last_seen'] ?? null)) ?></td>
  </tr>
<?php endforeach; ?>
</tbody></table></div>
<div id="list">
<?php foreach ($rows as $s): ?>
  <?php $st = (string) ($s['stage'] ?? ''); [$at, $ac] = app_state($s); $last = end($s['events']) ?: null; ?>
  <a class="pn-card" href="<?= e(app_url('panel/session.php?id=' . urlencode((string) $s['id']))) ?>">
    <div class="pn-row1"><span class="pn-id"><?= e(substr((string) $s['id'], 0, 8)) ?></span>
      <span class="badge <?= e(stage_badge_p($st)) ?>"><?= e(stage_label($st)) ?></span></div>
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