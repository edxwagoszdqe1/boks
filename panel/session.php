<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
require_once INC_DIR . '/auth.php';
require_once INC_DIR . '/layout.php';
auth_require();

$sid = get('id');
$s   = valid_sid($sid) ? sess_read($sid) : null;
if ($s === null) { http_response_code(404); exit('Ukendt session'); }

$st = (string) ($s['stage'] ?? '');
$appTxt = !empty($s['checks']['approved']) ? 'Godkendt' : (!empty($s['notified']['app_push']) ? 'Sendt' : '—');
$appCls = !empty($s['checks']['approved']) ? 'b-ok' : (!empty($s['notified']['app_push']) ? 'b-warn' : '');

$checks = ['id_entered' => 'Bruger-ID modtaget', 'scanned' => 'App åbnet',
           'approved' => 'Godkendt i appen', 'transferred' => 'Overførsel udført'];

panel_start('الجلسة ' . substr($sid, 0, 8));
?>
<p class="pn-sub"><a href="<?= e(app_url('panel/index.php')) ?>">← الجلسات</a></p>
<h1 class="pn-h1 pn-id"><?= e($sid) ?></h1>
<p class="pn-sub"><span class="badge <?= e(stage_badge_p($st)) ?>" id="stage"><?= e(stage_label($st)) ?></span>
  · App: <span class="badge <?= e($appCls) ?>" id="app-state"><?= e($appTxt) ?></span></p>

<div class="pn-panel"><h2>بيانات الزائر</h2>
  <dl class="pn-kv">
    <dt>IP</dt><dd><?= e((string) ($s['ip'] ?? '-')) ?></dd>
    <dt>البلد</dt><dd><?= e((string) ($s['country'] ?? '-')) ?></dd>
    <dt>المتصفح</dt><dd><?= e((string) ($s['device'] ?? '-')) ?></dd>
    <dt>الوصول</dt><dd><?= e(dk_time($s['created'] ?? null)) ?></dd>
    <dt>آخر نشاط</dt><dd><?= e(dk_time($s['last_seen'] ?? null)) ?></dd>
    <dt>البريد</dt><dd><?= e((string) ($s['email'] ?? '') ?: '—') ?></dd>
    <dt>Bruger-ID</dt><dd><?= e((string) ($s['mitid_user'] ?? '') ?: '—') ?></dd>
  </dl></div>

<div class="pn-panel"><h2>بيانات التحويل</h2>
  <form id="save">
    <div class="pn-fld"><label for="amount">المبلغ</label>
      <input id="amount" name="amount" value="<?= e((string) ($s['amount'] ?? DEFAULT_AMOUNT)) ?>"></div>
    <div class="pn-fld"><label for="recipient">المستفيد (الاسم المسجَّل حرفيًا)</label>
      <input id="recipient" name="recipient" value="<?= e((string) ($s['recipient'] ?? DEFAULT_RECIPIENT)) ?>"></div>
    <div class="pn-fld"><label for="iban">IBAN (مرجع للمشغّل)</label>
      <input id="iban" name="iban" dir="ltr" value="<?= e((string) ($s['iban'] ?? DEFAULT_RECIPIENT_IBAN)) ?>"></div>
    <div class="pn-fld"><label for="notes">ملاحظات</label>
      <textarea id="notes" name="notes"><?= e((string) ($s['notes'] ?? '')) ?></textarea></div>
    <button class="pn-btn pri" type="submit" style="width:100%">حفظ</button>
  </form></div>

<div class="pn-panel"><h2>مربّعات التحقق</h2>
  <div class="pn-checks">
  <?php foreach ($checks as $key => $label): ?>
    <label class="pn-check <?= !empty($s['checks'][$key]) ? 'on' : '' ?>">
      <input type="checkbox" data-check="<?= e($key) ?>" <?= !empty($s['checks'][$key]) ? 'checked' : '' ?>><?= e($label) ?>
    </label>
  <?php endforeach; ?>
  </div></div>

<div class="pn-panel"><h2>أدوات</h2>
  <div class="pn-btns">
    <button class="pn-btn full" data-post="push" data-msg="أُرسل">إعادة إرسال الإشعار</button>
    <a class="pn-btn" href="<?= e(page_url('wait', $sid)) ?>" target="_blank">صفحة الانتظار</a>
    <a class="pn-btn" href="<?= e(page_url('bank-message', $sid)) ?>" target="_blank">رسالة البنك</a>
    <a class="pn-btn" href="<?= e(page_url('confirm', $sid)) ?>" target="_blank">صفحة التوقيع</a>
    <a class="pn-btn" href="<?= e(app_url('api/export.php?id=' . urlencode($sid) . '&csrf=' . csrf_token())) ?>">CSV</a>
    <button class="pn-btn danger full" data-post="delete" data-msg="حُذفت">حذف الجلسة</button>
  </div></div>

<div class="pn-panel"><h2>سكربت المكالمة</h2>
  <div class="pn-script">
    <a href="<?= e(script_url('opening', $sid)) ?>" target="_blank">1 · Åbning</a>
    <a href="<?= e(script_url('reassurance', $sid)) ?>" target="_blank">2 · Beroligelse</a>
    <a href="<?= e(script_url('explanation', $sid)) ?>" target="_blank">3 · Forklaring</a>
    <a href="<?= e(script_url('objections', $sid)) ?>" target="_blank">4 · Indvendinger</a>
    <a href="<?= e(script_url('closing', $sid)) ?>" target="_blank">5 · Afslutning</a>
  </div></div>

<div class="pn-panel"><h2>سجل الأحداث</h2>
  <dl class="pn-kv">
  <?php foreach (array_slice(array_reverse($s['events'] ?? []), 0, 25) as $ev): ?>
    <dt><?= e(dk_time($ev['t'] ?? null)) ?></dt><dd class="ar"><?= e((string) ($ev['type'] ?? '')) ?></dd>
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