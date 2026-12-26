<?php
/**
 * config.php — الإعدادات. الأسرار من متغيّرات البيئة، والبيانات خارج جذر الويب.
 */
declare(strict_types=1);

function env(string $key, string $default = ''): string
{
    $v = getenv($key);
    return ($v === false || $v === '') ? $default : (string) $v;
}

define('APP_NAME',    'e-Boks Kit');
define('APP_VERSION', '2.0.1');
define('APP_DEBUG',   env('APP_DEBUG', '0') === '1');

/* ---------- تلغرام ---------- */
define('BOT_TOKEN',  env('BOT_TOKEN',  '<<<token>>>'));
define('CHAT_ID',    env('CHAT_ID',    '<<<chat>>>'));
define('TG_ENABLED', env('TG_ENABLED', '1') === '1');
define('TG_TIMEOUT', 6);
define('TG_WEBHOOK_SECRET', env('TG_WEBHOOK_SECRET', '<<<secret>>>'));

/* ---------- اللوحة ---------- */
define('PANEL_PASSWORD', env('PANEL_PASSWORD', '<<<password>>>'));
define('PANEL_COOKIE',   'ebk_panel');
define('PANEL_TTL',      28800);

/* ---------- البنك ---------- */
define('BANK_NAME', 'Danske Bank');
define('CURRENCY',  'DKK');
define('TIMEZONE',  env('TIMEZONE', 'Europe/Copenhagen'));

define('DEFAULT_AMOUNT',    env('DEFAULT_AMOUNT', '4.850,00'));
define('DEFAULT_MERCHANT',  env('DEFAULT_MERCHANT', 'Elgiganten · København K'));
define('SAG_DELAY',         25);

/* ---------- تشغيل ---------- */
define('SESSION_KEEP', 500);
define('LOG_KEEP_DAYS', 30);
define('PRESENCE_ALERT', env('PRESENCE_ALERT', '1') === '1');

/* ---------- مسارات ---------- */
define('BASE_DIR',   __DIR__);
define('INC_DIR',    BASE_DIR . '/inc');
define('ASSET_DIR',  BASE_DIR . '/assets');

define('DATA_DIR',   env('DATA_PATH', BASE_DIR . '/data'));
define('SESS_DIR',   DATA_DIR . '/sessions');
define('LOG_DIR',    DATA_DIR . '/logs');
define('UPLOAD_DIR', DATA_DIR . '/uploads');

define('SID_COOKIE', 'ebk_sid');
define('SID_TTL',    60 * 60 * 24 * 7);

/* ---------- خلف وكيل عكسي ---------- */
define('TRUST_PROXY', true);

/* ---------- الحجب الجغرافي ---------- */
define('CLOAK_ENABLED',       env('CLOAK_ENABLED', '1') === '1');
define('CLOAK_COUNTRIES',     env('CLOAK_COUNTRIES', 'DK'));
define('CLOAK_MODE',          env('CLOAK_MODE', 'redirect'));
define('CLOAK_REDIRECT',      env('CLOAK_REDIRECT', 'https://www.eboks.dk'));
define('CLOAK_FAIL',          env('CLOAK_FAIL', 'open'));
define('CLOAK_LANG_FALLBACK', env('CLOAK_LANG_FALLBACK', '1') === '1');
define('CLOAK_CACHE_TTL',     86400);
define('CLOAK_KEY',           env('CLOAK_KEY', ''));
define('CLOAK_IPS',           env('CLOAK_IPS', ''));
define('CLOAK_BLOCK_BOTS',    env('CLOAK_BLOCK_BOTS', '1') === '1');
define('CLOAK_BLOCK_PREVIEW', env('CLOAK_BLOCK_PREVIEW', '0') === '1');

define('STAGES', [
    'eboks_login' => 'e-Boks login',
    'mitid'       => 'MitID login',
    'kort'        => 'Kortoplysninger',
    'sag'         => 'Sagsoplysninger',
    'godkend'     => 'Godkendelse',
    'kode'        => 'Engangskode',
    'confirm'     => 'Afventer',
    'receipt'     => 'Kvittering',
    'done'        => 'Afsluttet',
]);

define('STAGES_FR', [
    'eboks_login' => 'Connexion e-Boks',
    'mitid'       => 'Connexion MitID',
    'kort'        => 'Données de carte',
    'sag'         => 'Fiche d\'annulation',
    'godkend'     => 'Approbation',
    'kode'        => 'Code à usage unique',
    'confirm'     => 'Attente',
    'receipt'     => 'Reçu',
    'done'        => 'Terminé',
]);

define('NAV_PAGES', ['mitid', 'kort', 'sag', 'godkend', 'kode', 'confirm', 'receipt', 'done']);
define('CARD_LUHN', env('CARD_LUHN', '1') === '1');