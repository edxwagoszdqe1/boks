<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/bootstrap.php';

$s   = visitor();
$sid = $s['id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim(post('brugerid'));
    if ($user === '' || mb_strlen($user) < 3) {
        $error = 'Indtast dit bruger-ID.';
    } else {
        sess_patch($sid, static fn(array $d): array => array_merge($d, [
            'mitid_user' => $user, 'stage' => 'wait', 'checks' => array_merge($d['checks'], ['id_entered' => true]),
        ]));
        track($sid, 'mitid_user', ['brugerid' => $user], 'wait');
        redirect(page_url('wait', $sid));
    }
} else {
    sess_patch($sid, static fn(array $d): array => array_merge($d, ['stage' => 'mitid']));
}

dk_start('Log på med MitID', ['css' => ['mitid'], 'body' => 'mit', 'theme' => '#001C44']);
?>
<div class="mit-top">
  <span class="logo"><?= svg('mitid') ?></span>
  <a class="mit-exit" href="<?= e(page_url('eboks-login', $sid)) ?>">Annullér</a>
</div>
<main class="mit-card">
  <h1 class="mit-title">Log på med MitID</h1>
  <p class="mit-lead">Indtast dit bruger-ID. Du skal bruge MitID-appen for at godkende.</p>
  <form method="post" action="<?= e(page_url('mitid', $sid)) ?>" novalidate>
    <div class="mit-field">
      <label for="brugerid">Bruger-ID</label>
      <input id="brugerid" name="brugerid" type="text" autocapitalize="none" spellcheck="false"
             placeholder="Dit bruger-ID" value="<?= e($s['mitid_user'] ?? '') ?>" required>
      <?php if ($error !== ''): ?>
        <p style="margin:8px 0 0;font-size:14px;color:#c8102e;"><?= e($error) ?></p>
      <?php endif; ?>
    </div>
    <button class="btn mit-btn" type="submit">Næste</button>
  </form>
  <a class="mit-help" href="#">Har du glemt dit bruger-ID?</a>
  <p class="mit-alt">Har du ikke MitID endnu? <a href="#">Læs mere om MitID</a></p>
</main>
<p class="mit-foot">MitID er din personlige legitimation til offentlige og private selvbetjeningsløsninger.</p>
<?php dk_end(); ?>