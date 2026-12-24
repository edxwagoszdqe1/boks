<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';
auth_logout();
redirect(app_url('panel/login.php'));