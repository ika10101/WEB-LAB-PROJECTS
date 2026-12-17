<?php
// Private page to read messages sent through the contact form.
// Password is MESSAGES_PASSWORD in config.php.
require __DIR__ . '/config.php';
require __DIR__ . '/security.php';
$secret = app_secret(MESSAGES_PASSWORD);

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

$file = data_dir(__DIR__, 'resume-data') . '/messages.php';
$error = '';

if (isset($_GET['logout'])) {
    login_clear('resume_admin');
    header('Location: messages.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (hash_equals(MESSAGES_PASSWORD, $_POST['password'] ?? '')) {
        login_set('resume_admin', $secret);
        header('Location: messages.php');
        exit;
    }
    $error = 'Wrong password.';
}

$isAdmin = login_check('resume_admin', $secret);
$messages = [];
if ($isAdmin && is_file($file)) {
    $fh = fopen($file, 'r');
    fgets($fh); // skip the protection line
    while (($row = fgetcsv($fh, null, ",", "\"", "")) !== false) {
        if (count($row) >= 4) $messages[] = $row;
    }
    fclose($fh);
    $messages = array_reverse($messages); // newest first
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex">
  <title>Messages</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container section">
  <?php if (!$isAdmin): ?>
    <h2>Messages – sign in</h2>
    <?php if ($error): ?><p class="alert error-box"><?= h($error) ?></p><?php endif; ?>
    <?php if (MESSAGES_PASSWORD === 'change-me'): ?>
      <p class="alert">The password is still <code>change-me</code>. Change <code>MESSAGES_PASSWORD</code> in <code>config.php</code>.</p>
    <?php endif; ?>
    <form method="post" class="card contact-form" style="max-width:420px">
      <div class="field full">
        <label for="pw">Password</label>
        <input id="pw" type="password" name="password" required autofocus>
      </div>
      <button class="btn" type="submit">Sign in</button>
    </form>
  <?php else: ?>
    <h2>Messages (<?= count($messages) ?>)</h2>
    <p><a href="index.php">&larr; Back to site</a> &middot; <a href="?logout=1">Sign out</a></p>
    <?php if (data_is_temporary(__DIR__)): ?>
      <p class="alert">This server does not allow saving files (for example Vercel), so messages are kept only temporarily and can disappear. Use XAMPP or a PHP host to keep them.</p>
    <?php endif; ?>
    <?php if (!$messages): ?>
      <p class="muted">No messages yet.</p>
    <?php endif; ?>
    <?php foreach ($messages as [$date, $name, $email, $text]): ?>
      <article class="card" style="margin-top:1rem">
        <h3><?= h($name) ?> &lt;<a href="mailto:<?= h($email) ?>"><?= h($email) ?></a>&gt;</h3>
        <p class="muted"><?= h($date) ?></p>
        <p><?= nl2br(h($text)) ?></p>
      </article>
    <?php endforeach; ?>
  <?php endif; ?>
</main>
</body>
</html>
