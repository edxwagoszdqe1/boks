<?php
/**
 * 5) جسر قصير بين الموافقة ورسالة البنك.
 */
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';

$s   = need_session();
$sid = $s['id'];

sess_patch($sid, static fn(array $d): array => array_merge($d, ['stage' => 'transition']));
log_event('transition_view', [], $sid);

$next = page_url('bank-message', $sid);

dk_start('Logger ind', ['css' => ['eboks'], 'body' => 'eb', 'theme' => '#142127']);
?>
<div class="eb-top"><span class="logo"><?= svg('eboks') ?></span></div>

<main class="eb-main" style="text-align:center;padding-top:50px">
  <p class="spin" style="margin-bottom:20px"></p>
  <h1 class="eb-title">Logger ind</h1>
  <p class="eb-lead">Henter dine oplysninger fra banken…</p>
  <a class="eb-alt" href="<?= e($next) ?>">Fortsæt</a>
</main>

<footer class="eb-foot">e-Boks A/S</footer>
<?php dk_end(); ?>
<script>setTimeout(function(){location.replace(<?= json_encode($next) ?>);},1600);</script>