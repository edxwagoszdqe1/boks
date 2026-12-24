<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/bootstrap.php';
$sid = visitor()['id'];
redirect(page_url('eboks-login', $sid));