<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';

if (auth_ok()) { redirect(app_url('panel/index.php')); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (auth_login(post('password'))) { redirect(app_url('panel/index.php')); }
    $error = 'Mot de passe incorrect.';
    log_event('panel_login_fail', ['ip' => client_ip()]);
}
?>
<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Connexion — <?= e(APP_NAME) ?></title>
<link rel="stylesheet" href="<?= e(app_url('assets/css/panel.css')) ?>">
<style>body{display:grid;place-items:center;min-height:100vh;padding:20px}.box{width:100%;max-width:340px}</style>
</head>
<body class="pn">
<main class="box">
  <h1 class="pn-h1">Panneau</h1>
  <?php if ($error !== ''): ?><p class="bad" style="font-size:13px;margin:0 0 10px"><?= e($error) ?></p><?php endif; ?>
  <form method="post">
    <div class="pn-fld">
      <label for="pw">Mot de passe</label>
      <input id="pw" name="password" type="password" autocomplete="current-password" autofocus required>
    </div>
    <button class="pn-btn pri" style="width:100%">Entrer</button>
  </form>
</main>
</body>
</html>