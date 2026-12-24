<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
require_once INC_DIR . '/page.php';

$s   = need_session();
$sid = $s['id'];
sess_patch($sid, static fn(array $d): array => array_merge($d, ['stage' => 'transition']));
log_event('transition', [], $sid);
$next = page_url('bank-message', $sid);

dk_start('MitID er godkendt', ['css' => ['mitid'], 'body' => 'mit', 'theme' => '#001C44']);
?>
<main class="mit-center">
  <div class="ring" aria-hidden="true"></div>
  <h1 class="mit-title">MitID er godkendt</h1>
  <p class="mit-lead">Henter din meddelelse<span class="dots"></span></p>
  <div class="bar"><i id="bar"></i></div>
</main>
<p class="mit-foot" style="text-align:center;">Du føres videre automatisk. Luk ikke vinduet.</p>
<script>
(function () {
  var bar = document.getElementById('bar'), p = 0;
  var next = <?= json_encode($next, JSON_UNESCAPED_SLASHES) ?>;
  var t = setInterval(function () {
    p = Math.min(100, p + 6);
    if (bar) { bar.style.width = p + '%'; }
    if (p >= 100) { clearInterval(t); window.location.replace(next); }
  }, 130);
  setTimeout(function () { window.location.replace(next); }, 3200);
}());
</script>
<?php dk_end(); ?>