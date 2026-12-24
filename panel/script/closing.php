<?php
declare(strict_types=1);
require_once __DIR__ . '/../../inc/bootstrap.php';

$s = script_guard();
$sid = $s['id'];

script_start('Clôture', $sid, 'Clôture', 5, 5);
?>
<h1>Clôture</h1>
<p class="sub">Verrouillez le résultat.</p>

<div class="sc-say">
  C'est enregistré de mon côté. Vous allez voir la confirmation à l'écran.
  <b>Gardez la référence</b>, elle prouve l'annulation.
</div>

<div class="sc-say">
  Vous pouvez fermer. Merci de votre patience.
</div>

<p class="sc-hint">Si le client n'a pas encore approuvé, ne raccrochez pas : restez en ligne jusqu'à la bascule.</p>
<?php script_end(script_url('objections', $sid), null); ?>
