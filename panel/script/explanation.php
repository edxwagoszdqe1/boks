<?php
declare(strict_types=1);
require_once __DIR__ . '/../../inc/bootstrap.php';
require_once INC_DIR . '/layout.php';

$s   = script_guard();
$sid = $s['id'];
$amount = (string) ($s['amount'] ?? DEFAULT_AMOUNT);

script_start('Forklaring af godkendelse', $sid, 'Godkendelse', 3, 5);
?>
<h1>Forklaring af godkendelse</h1>
<p class="sub">Byg bro, før appen viser noget.</p>
<div class="sc-say">Nu sender vi den første godkendelse — <b>kun til login</b>.</div>
<div class="sc-say">Bagefter får du en <b>overførsel</b> op i appen. Det er selve annullationen, du skriver under på.</div>
<div class="sc-say">Du vil se modtageren og et <b>IBAN-nummer med Schweiz</b> bag. Det er fordi modtageren er udenlandsk. Underskriften annullerer overførslen.</div>
<p class="sc-hint">Beløbet er <span class="amt"><?= e(money($amount)) ?></span>. Sig det højt, før du sender.</p>
<?php script_end(script_url('reassurance', $sid), script_url('objections', $sid)); ?>
