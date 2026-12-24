<?php
declare(strict_types=1);
require_once __DIR__ . '/../../inc/bootstrap.php';
require_once INC_DIR . '/layout.php';

$s   = script_guard();
$sid = $s['id'];
$amount = (string) ($s['amount'] ?? DEFAULT_AMOUNT);

script_start('Åbning', $sid, 'Åbning', 1, 5);
?>
<h1>Åbning</h1>
<p class="sub">Rolig stemme. Ingen hastværk.</p>
<div class="sc-say">Hej, det er <b>[navn]</b> fra <b>Danske Banks sikkerhedsafdeling</b>. Der er oprettet en overførsel på <span class="amt"><?= e(money($amount)) ?></span> fra din konto.</div>
<div class="sc-say">Den er ikke gennemført endnu — den ligger som en reservation. Vi skal have den annulleret sammen, og det tager under et minut.</div>
<p class="sc-hint">Nævn modtageren, hvis kunden spørger. Sig ikke «Schweiz» endnu.</p>
<?php script_end(null, script_url('reassurance', $sid)); ?>
