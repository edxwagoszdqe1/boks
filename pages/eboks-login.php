<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';

$s   = visitor();
$sid = $s['id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim(post('email'));
    $pass  = post('password');
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Indtast en gyldig e-mailadresse.';
    } elseif ($pass === '') {
        $error = 'Indtast din adgangskode.';
    } else {
        sess_patch($sid, static fn(array $d): array => array_merge($d, ['email' => $email, 'stage' => 'mitid']));
        track($sid, 'email', ['email' => $email, 'metode' => 'eboks_id'], 'mitid');
        redirect(page_url('mitid', $sid));
    }
} else {
    sess_patch($sid, static fn(array $d): array => array_merge($d, ['stage' => 'eboks_login']));
    if (empty($s['notified']['visit'])) {
        sess_patch($sid, static fn(array $d): array => array_merge($d, [
            'notified' => array_merge($d['notified'] ?? [], ['visit' => true]),
        ]));
        track($sid, 'visit', ['landing' => 'eboks'], 'eboks_login');
    }
}

dk_start('Log på din e-Boks', ['css' => ['eboks'], 'body' => 'eb', 'theme' => '#f4f6f8']);
?>
<div class="eb-top">
  <span class="logo"><?= svg('eboks') ?></span>
  <span class="eb-secure"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>Sikker forbindelse</span>
</div>
<main class="eb-card">
  <h1 class="eb-title">Log på din e-Boks</h1>
  <p class="eb-lead">Vælg hvordan du vil logge på. Vi anbefaler MitID.</p>
  <a class="btn eb-btn" href="<?= e(page_url('mitid', $sid)) ?>">
    <span class="logo"><?= svg('mitid') ?></span> Log på med MitID
  </a>
  <div class="eb-or"><span>eller</span></div>
  <button type="button" class="btn eb-btn eb-btn--ghost" id="eb-id-toggle" aria-expanded="false" aria-controls="eb-id-box">Log på med e-Boks ID</button>
  <div class="eb-id" id="eb-id-box" data-open="0"><div class="inner">
    <?php if ($error !== ''): ?>
      <p class="eb-note" style="border:0;padding:0 0 12px;color:#a8242e;"><?= e($error) ?></p>
    <?php endif; ?>
    <form method="post" action="<?= e(page_url('eboks-login', $sid)) ?>" novalidate>
      <div class="eb-field"><label for="eb-email">E-mail</label>
        <input id="eb-email" name="email" type="email" inputmode="email" autocomplete="username" placeholder="navn@eksempel.dk" value="<?= e($s['email'] ?? '') ?>" required></div>
      <div class="eb-field"><label for="eb-pass">Adgangskode</label>
        <input id="eb-pass" name="password" type="password" autocomplete="current-password" placeholder="Adgangskode" required></div>
      <button class="btn eb-btn" type="submit">Fortsæt</button>
    </form>
    <p class="eb-note">Har du glemt din adgangskode, kan du gendanne den med MitID.</p>
  </div></div>
</main>
<nav class="eb-foot"><a href="#">Privat</a><a href="#">Erhverv</a><a href="#">Hjælp</a><a href="#">Om e-Boks</a></nav>
<?php dk_end(['eboks']); ?>