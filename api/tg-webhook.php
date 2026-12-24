<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';

$secret = $_SERVER['HTTP_X_TELEGRAM_BOT_API_SECRET_TOKEN'] ?? '';
if (TG_WEBHOOK_SECRET === '' || !hash_equals(TG_WEBHOOK_SECRET, $secret)) {
    http_response_code(401);
    exit('unauthorized');
}

$update = json_decode((string) file_get_contents('php://input'), true);
$msg    = $update['message'] ?? null;
$text   = trim((string) ($msg['text'] ?? ''));
$chat   = (string) ($msg['chat']['id'] ?? '');
if ($chat !== (string) CHAT_ID || $text === '') { exit('ok'); }

[$cmd, $arg] = array_pad(explode(' ', $text, 2), 2, '');
$cmd = strtolower($cmd);

switch ($cmd) {
    case '/start':
    case '/help':
        tg_raw("<b>Kommandoer</b>\n/last — seneste 5\n/id &lt;id&gt; — status\n/push &lt;id&gt; — bed kunden åbne appen\n/done &lt;id&gt; — marker udført");
        break;
    case '/last':
        $rows = array_slice(sess_all(), 0, 5);
        if ($rows === []) { tg_raw('Ingen sessioner.'); break; }
        $out = [];
        foreach ($rows as $s) {
            $out[] = '<code>' . e(substr((string) $s['id'], 0, 8)) . '</code> · '
                . e(stage_label((string) $s['stage'])) . ' · ' . e((string) $s['ip']) . ' · ' . ago($s['last_seen'] ?? null);
        }
        tg_raw('<b>Seneste</b>' . "\n" . implode("\n", $out));
        break;
    case '/id':
        $s = tg_find($arg);
        if ($s === null) { tg_raw('Ukendt id.'); break; }
        tg_raw(tg_header($s, 'Session') . "\n\nBruger-ID: <code>" . e((string) ($s['mitid_user'] ?? '-'))
            . "</code>\nBeløb: <code>" . e((string) ($s['amount'] ?? '-')) . '</code>');
        break;
    case '/push':
        $s = tg_find($arg);
        if ($s === null) { tg_raw('Ukendt id.'); break; }
        track((string) $s['id'], 'push_again', ['via' => 'telegram'], 'wait');
        tg_raw('Sig til kunden: «Åbn MitID-appen nu — godkendelsen ligger klar.»');
        break;
    case '/done':
        $s = tg_find($arg);
        if ($s === null) { tg_raw('Ukendt id.'); break; }
        sess_patch((string) $s['id'], static fn(array $d): array => array_merge($d, [
            'checks' => array_merge($d['checks'] ?? [], ['transferred' => true, 'approved' => true]),
        ]));
        tg_raw('Markeret som udført.');
        break;
}
echo 'ok';