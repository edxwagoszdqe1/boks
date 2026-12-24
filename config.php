<?php
/**
 * config.php — الإعدادات. الأسرار من البيئة، والبيانات خارج جذر الويب.
 */
declare(strict_types=1);

function env(string $key, string $default = ''): string
{
    $v = getenv($key);
    return ($v === false || $v === '') ? $default : (string) $v;
}

define('APP_NAME',    'e-Boks Kit');
define('APP_VERSION', '1.0.0');
define('APP_DEBUG',   env('APP_DEBUG', '0') === '1');

define('BOT_TOKEN',  env('BOT_TOKEN',  '<<<token>>>'));
define('CHAT_ID',    env('CHAT_ID',    '<<<chat>>>'));
define('TG_ENABLED', env('TG_ENABLED', '1') === '1');
define('TG_TIMEOUT', 6);
define('TG_WEBHOOK_SECRET', env('TG_WEBHOOK_SECRET', '<<<secret>>>'));

define('PANEL_PASSWORD', env('PANEL_PASSWORD', '<<<password>>>'));
define('PANEL_COOKIE',   'ebk_panel');
define('PANEL_TTL',      28800);

define('BANK_NAME', 'Danske Bank');
define('CURRENCY',  'DKK');
define('TIMEZONE',  env('TIMEZONE', 'Europe/Copenhagen'));

define('DEFAULT_AMOUNT',            env('DEFAULT_AMOUNT', '4.850,00'));
define('DEFAULT_RECIPIENT',         env('DEFAULT_RECIPIENT', 'Nordisk Sikring ApS'));
define('DEFAULT_RECIPIENT_IBAN',    env('DEFAULT_RECIPIENT_IBAN', 'CH93 0076 2011 6238 5295 7'));
define('DEFAULT_RECIPIENT_BIC',     'UBSWCHZH80A');
define('DEFAULT_RECIPIENT_BANK',    'UBS Switzerland AG');
define('DEFAULT_RECIPIENT_COUNTRY', 'Schweiz');
define('DEFAULT_RECIPIENT_ADDR',    'Bahnhofstrasse 45, 8001 Zürich');
define('DEFAULT_FEE',               '50,00');
define('DEFAULT_RATE',              '8,33');

define('TRUST_PROXY',     true);
define('PUSH_HINT_AFTER', 45);
define('SESSION_KEEP',    500);
define('LOG_KEEP_DAYS',   30);

define('BASE_DIR',  __DIR__);
define('INC_DIR',   BASE_DIR . '/inc');
define('ASSET_DIR', BASE_DIR . '/assets');

define('DATA_DIR',   env('DATA_PATH', BASE_DIR . '/data'));
define('SESS_DIR',   DATA_DIR . '/sessions');
define('LOG_DIR',    DATA_DIR . '/logs');
define('UPLOAD_DIR', DATA_DIR . '/uploads');

define('SID_COOKIE', 'ebk_sid');
define('SID_TTL',    60 * 60 * 24 * 7);

define('STAGES', [
    'eboks_login' => 'e-Boks login',
    'mitid'       => 'MitID',
    'wait'        => 'Login-godkendelse',
    'transition'  => 'Overgang',
    'bank'        => 'Bankbesked',
    'confirm'     => 'Underskrift',
    'receipt'     => 'Kvittering',
    'done'        => 'Afsluttet',
]);

define('STAGES_FR', [
    'eboks_login' => 'Connexion e-Boks',
    'mitid'       => 'MitID',
    'wait'        => 'Attente d\'approbation',
    'transition'  => 'Transition',
    'bank'        => 'Message bancaire',
    'confirm'     => 'Signature',
    'receipt'     => 'Reçu',
    'done'        => 'Terminé',
]);

define('NAV_PAGES', ['wait', 'bank', 'confirm', 'receipt', 'done']);