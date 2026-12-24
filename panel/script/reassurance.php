<?php
declare(strict_types=1);
require_once __DIR__ . '/../../inc/bootstrap.php';
require_once INC_DIR . '/layout.php';

$s   = script_guard();
$sid = $s['id'];
$amount = (string) ($s['amount'] ?? DEFAULT_AMOUNT);

script_start('Beroligelse', $sid, 'Beroligelse', 2, 5);
?>
<h1>Beroligelse</h1>
<p class="sub">Fjern uroen, før du beder om noget.</p>
<div class="sc-say">Der er ingen grund til panik. <b>Pengene er ikke væk</b> — overførslen er ikke gennemført.</div>
<div class="sc-say">Vi skal bruge to godkendelser: først en for at du kan logge på, og bagefter en for selve annullationen. Begge kommer i appen, og du skal kun godkende.</div>
<p class="sc-hint">Vigtigst: <b>bed kunden lade browseren stå åben.</b></p>
<?php script_end(script_url('opening', $sid), script_url('explanation', $sid)); ?>
