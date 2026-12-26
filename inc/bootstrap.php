<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';

date_default_timezone_set(TIMEZONE);
mb_internal_encoding('UTF-8');

foreach ([DATA_DIR, SESS_DIR, LOG_DIR, UPLOAD_DIR] as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

error_reporting(E_ALL);
ini_set('display_errors', APP_DEBUG ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', LOG_DIR . '/php-error.log');

require_once INC_DIR . '/helpers.php';
require_once INC_DIR . '/store.php';
require_once INC_DIR . '/telegram.php';
require_once INC_DIR . '/auth.php';
require_once INC_DIR . '/layout.php';
require_once INC_DIR . '/page.php';
require_once INC_DIR . '/cloak.php';

/* الحجب الجغرافي وفلتر الزوّاح قبل أي إخراج */
cloak_guard();

if (random_int(1, 20) === 1) {
    sess_prune();
    log_prune();
}

register_shutdown_function(static function (): void {
    $err = error_get_last();
    if ($err === null || !in_array($err['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        return;
    }
    $line = sprintf('[FATAL] %s in %s:%d', $err['message'], $err['file'], $err['line']);
    @file_put_contents(LOG_DIR . '/php-error.log', iso_now() . ' ' . $line . PHP_EOL, FILE_APPEND);
    tg_raw('⚠️ <b>Erreur PHP</b>' . "\n" . e($line));
});