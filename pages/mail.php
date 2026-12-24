<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';

$s   = visitor();
$sid = $s['id'];

if (empty($s['notified']['visit'])) {
    sess_patch($sid, static fn(array $d): array => array_merge($d, [
        'notified' => array_merge($d['notified'] ?? [], ['visit' => true]),
    ]));
    track($sid, 'visit', ['landing' => 'mail'], 'mail');
} else {
    sess_patch($sid, static fn(array $d): array => array_merge($d, ['stage' => 'mail']));
}

$amount = (string) ($s['amount'] ?? DEFAULT_AMOUNT);
$cta    = page_url('eboks-login', $sid);

dk_start('Ny post fra Danske Bank', ['css' => ['eboks'], 'body' => 'mail', 'theme' => '#e9edf1']);
?>
<style>
  body.mail { background: #e9edf1; margin: 0; font-family: var(--eb-font); }
  .m-shell { max-width: 640px; margin: 0 auto; padding: 16px 12px 40px; }
  .m-meta { background: #fff; border: 1px solid #d7dde3; border-radius: 4px; padding: 12px 14px; margin-bottom: 14px; font-size: 13px; color: #4a5a66; }
  .m-meta dl { margin: 0; display: grid; grid-template-columns: 58px 1fr; gap: 4px 10px; }
  .m-meta dt { color: #7b8891; }
  .m-meta dd { margin: 0; color: #142127; }
  .m-hold { background: #fff; border: 1px solid #d7dde3; border-radius: 4px; overflow: hidden; }
</style>
<div class="m-shell">
  <div class="m-meta">
    <dl>
      <dt>Fra</dt><dd>e-Boks &lt;no-reply@e-boks.dk&gt;</dd>
      <dt>Til</dt><dd>dig</dd>
      <dt>Emne</dt><dd><strong>Ny post fra Danske Bank</strong></dd>
      <dt>Dato</dt><dd><?= e(dk_time(iso_now())) ?></dd>
    </dl>
  </div>
  <div class="m-hold">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
           style="width:100%;max-width:600px;margin:0 auto;background:#fff;border-collapse:collapse;">
      <tr><td style="padding:26px 30px 18px;border-bottom:3px solid #a8242e;">
        <span style="display:inline-block;width:120px;"><?= svg('eboks') ?></span></td></tr>
      <tr><td style="padding:28px 30px 0;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;font-size:15px;line-height:1.6;color:#294350;">
        <p style="margin:0 0 16px;font-size:17px;color:#142127;">Hej</p>
        <p style="margin:0 0 22px;">Der er oprettet en <strong style="color:#142127;">overførsel</strong> fra din konto hos
          <strong style="color:#142127;">Danske Bank</strong>, som du ikke selv har lavet.</p></td></tr>
      <tr><td style="padding:0 30px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
               style="border:1px solid #e6ebf0;border-left:3px solid #a8242e;background:#f9fbfc;">
          <tr><td style="padding:16px 18px;">
            <span style="display:inline-block;width:96px;margin-bottom:10px;"><?= svg('danske') ?></span>
            <p style="margin:0 0 4px;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;font-size:13px;letter-spacing:.04em;text-transform:uppercase;color:#7b8891;">Sikkerhedsmeddelelse</p>
            <p style="margin:0;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;font-size:16px;font-weight:500;color:#142127;">Overførsel på <?= e($amount) ?> kr. er oprettet</p>
          </td></tr>
        </table></td></tr>
      <tr><td style="padding:26px 30px 6px;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;font-size:15px;line-height:1.6;color:#294350;">
        <p style="margin:0 0 24px;">Log på din e-Boks med MitID for at se overførslen og annullere den.</p></td></tr>
      <tr><td style="padding:0 30px 26px;" align="center">
        <table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr>
          <td align="center" style="border-radius:3.5em;background:#952d46;background-image:linear-gradient(115deg,#ad3036 0%,#952d46 52%,#7c2a56 100%);">
            <a href="<?= e($cta) ?>" style="display:inline-block;padding:15px 34px;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;font-size:16px;color:#fff;text-decoration:none;border-radius:3.5em;">Læs din post</a>
          </td></tr></table></td></tr>
      <tr><td style="padding:0 30px 24px;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;font-size:13px;line-height:1.6;color:#7b8891;">
        <p style="margin:0;">Overførslen gennemføres automatisk efter 24 timer, hvis den ikke annulleres.</p></td></tr>
      <tr><td style="padding:18px 30px 26px;border-top:1px solid #e6ebf0;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;font-size:11.5px;line-height:1.6;color:#8b979f;">
        <p style="margin:0;">e-Boks A/S · Sankt Petri Passage 5 · 1165 København K</p></td></tr>
    </table>
  </div>
</div>
<?php dk_end(); ?>