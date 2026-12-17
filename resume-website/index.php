<?php
session_start();
require __DIR__ . '/config.php';

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

const MESSAGES_FILE = __DIR__ . '/data/messages.php';

// ---------- Theme (light / dark) remembered in a cookie ----------
if (isset($_GET['theme']) && in_array($_GET['theme'], ['light', 'dark'], true)) {
    setcookie('theme', $_GET['theme'], time() + 31536000, '/');
    $_COOKIE['theme'] = $_GET['theme'];
}
$theme = ($_COOKIE['theme'] ?? 'light') === 'dark' ? 'dark' : 'light';

// ---------- Project filter ----------
$allTags = [];
foreach ($profile['projects'] as $p) { $allTags = array_merge($allTags, $p['tags']); }
$allTags = array_values(array_unique($allTags));
$filter = $_GET['filter'] ?? 'all';
if ($filter !== 'all' && !in_array($filter, $allTags, true)) { $filter = 'all'; }

// ---------- Contact form ----------
if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }
$errors = [];
$old = ['name' => '', 'email' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name']    = trim($_POST['name'] ?? '');
    $old['email']   = trim($_POST['email'] ?? '');
    $old['message'] = trim($_POST['message'] ?? '');

    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $errors['form'] = 'Your session expired. Please send the message again.';
    } elseif (!empty($_POST['website'])) {
        // Honeypot filled in: a bot. Pretend success, save nothing.
        header('Location: ?sent=1#contact');
        exit;
    } else {
        if (mb_strlen($old['name']) < 2 || mb_strlen($old['name']) > 80) $errors['name'] = 'Please enter your name (2–80 characters).';
        if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL))            $errors['email'] = 'Please enter a valid email address.';
        if (mb_strlen($old['message']) < 10 || mb_strlen($old['message']) > 2000) $errors['message'] = 'Message must be 10–2000 characters.';

        if (!$errors) {
            if (!file_exists(MESSAGES_FILE)) {
                // The first line stops anyone from opening the data file in a browser.
                file_put_contents(MESSAGES_FILE, "<?php http_response_code(404); exit; ?>\n");
            }
            $fh = fopen(MESSAGES_FILE, 'a');
            if ($fh && flock($fh, LOCK_EX)) {
                fputcsv($fh, [date('Y-m-d H:i:s'), $old['name'], $old['email'], str_replace(["\r\n", "\r"], "\n", $old['message'])], ',', '"', '');
                flock($fh, LOCK_UN);
                fclose($fh);
                // Also try to email it (works only if the server has mail configured).
                @mail($profile['email'], 'Resume website message from ' . $old['name'],
                      $old['message'] . "\n\nFrom: {$old['name']} <{$old['email']}>");
                header('Location: ?sent=1#contact');   // Post/Redirect/Get: no resubmit on refresh
                exit;
            }
            $errors['form'] = 'Sorry, the message could not be saved. Please email me directly.';
        }
    }
}
$sent = isset($_GET['sent']);

// ---------- Helpers for the template ----------
$initials = '';
foreach (preg_split('/\s+/', trim($profile['name'])) as $part) { $initials .= mb_strtoupper(mb_substr($part, 0, 1)); }
$initials = mb_substr($initials, 0, 2);
$hasPhoto = is_file(__DIR__ . '/' . $profile['photo']);
$otherTheme = $theme === 'dark' ? 'light' : 'dark';
function link_with(array $params) {
    $q = array_merge($_GET, $params);
    unset($q['sent']);
    return '?' . http_build_query($q);
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $theme ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($profile['name']) ?> | Resume</title>
  <meta name="description" content="Resume of <?= h($profile['name']) ?>, <?= h($profile['title']) ?>.">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
  <nav class="nav container" aria-label="Main">
    <a href="#top" class="brand"><?= h($profile['name']) ?></a>
    <input type="checkbox" id="menu" class="menu-check">
    <label for="menu" class="nav-toggle" aria-label="Menu">&#9776;</label>
    <ul class="nav-links">
      <li><a href="#about">About</a></li>
      <li><a href="#skills">Skills</a></li>
      <li><a href="#experience">Experience</a></li>
      <li><a href="#projects">Projects</a></li>
      <li><a href="#education">Education</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
    <a class="icon-btn" href="<?= h(link_with(['theme' => $otherTheme])) ?>" title="Switch to <?= $otherTheme ?> mode"><?= $theme === 'dark' ? '&#9728;' : '&#9790;' ?></a>
  </nav>
</header>

<main id="top">
  <section class="hero container">
    <?php if ($hasPhoto): ?>
      <img class="avatar" src="<?= h($profile['photo']) ?>" alt="Photo of <?= h($profile['name']) ?>">
    <?php else: ?>
      <div class="avatar initials" aria-hidden="true"><?= h($initials) ?></div>
    <?php endif; ?>
    <div>
      <p class="eyebrow">Hello, I'm</p>
      <h1><?= h($profile['name']) ?></h1>
      <p class="role"><?= h($profile['title']) ?></p>
      <ul class="contact-line">
        <li>&#128205; <?= h($profile['location']) ?></li>
        <li>&#9993; <a href="mailto:<?= h($profile['email']) ?>"><?= h($profile['email']) ?></a></li>
        <li>&#128222; <a href="tel:<?= h(preg_replace('/[^0-9+]/', '', $profile['phone'])) ?>"><?= h($profile['phone']) ?></a></li>
        <?php if ($profile['github']): ?><li>&#128279; <a href="<?= h($profile['github']) ?>" target="_blank" rel="noopener">GitHub</a></li><?php endif; ?>
        <?php if ($profile['linkedin']): ?><li>&#128279; <a href="<?= h($profile['linkedin']) ?>" target="_blank" rel="noopener">LinkedIn</a></li><?php endif; ?>
      </ul>
      <div class="hero-buttons">
        <a href="#contact" class="btn">Contact me</a>
        <a href="#projects" class="btn btn-outline">See my work</a>
      </div>
      <p class="print-tip">Tip: press <kbd>Ctrl</kbd> + <kbd>P</kbd> and choose “Save as PDF” to download this resume.</p>
    </div>
  </section>

  <section id="about" class="section container">
    <h2>About Me</h2>
    <p><?= nl2br(h($profile['about'])) ?></p>
    <div class="stats">
      <?php foreach ($profile['stats'] as $label => $value): ?>
        <div class="stat"><span class="stat-num"><?= h($value) ?></span><span><?= h($label) ?></span></div>
      <?php endforeach; ?>
    </div>
  </section>

  <section id="skills" class="section container">
    <h2>Skills</h2>
    <div class="skills-grid">
      <div class="card">
        <h3>Languages</h3>
        <?php foreach ($profile['skills'] as $skill => $pct): $pct = max(0, min(100, (int)$pct)); ?>
          <div class="skill">
            <span><?= h($skill) ?> <small class="muted"><?= $pct ?>%</small></span>
            <div class="bar"><i style="width: <?= $pct ?>%"></i></div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="card">
        <h3>Tools</h3>
        <ul class="tags"><?php foreach ($profile['tools'] as $t): ?><li><?= h($t) ?></li><?php endforeach; ?></ul>
        <h3>Soft skills</h3>
        <ul class="tags"><?php foreach ($profile['soft_skills'] as $t): ?><li><?= h($t) ?></li><?php endforeach; ?></ul>
      </div>
    </div>
  </section>

  <section id="experience" class="section container">
    <h2>Experience</h2>
    <ol class="timeline">
      <?php foreach ($profile['experience'] as $job): ?>
        <li>
          <div class="time"><?= h($job['period']) ?></div>
          <h3><?= h($job['role']) ?> &middot; <?= h($job['org']) ?></h3>
          <ul><?php foreach ($job['points'] as $pt): ?><li><?= h($pt) ?></li><?php endforeach; ?></ul>
        </li>
      <?php endforeach; ?>
    </ol>
  </section>

  <section id="projects" class="section container">
    <h2>Projects</h2>
    <div class="filter" aria-label="Filter projects">
      <a class="chip<?= $filter === 'all' ? ' active' : '' ?>" href="<?= h(link_with(['filter' => 'all'])) ?>#projects">All</a>
      <?php foreach ($allTags as $tag): ?>
        <a class="chip<?= $filter === $tag ? ' active' : '' ?>" href="<?= h(link_with(['filter' => $tag])) ?>#projects"><?= h(ucfirst($tag)) ?></a>
      <?php endforeach; ?>
    </div>
    <div class="projects-grid">
      <?php foreach ($profile['projects'] as $p): if ($filter !== 'all' && !in_array($filter, $p['tags'], true)) continue; ?>
        <article class="card project">
          <h3><?= h($p['title']) ?></h3>
          <p><?= h($p['desc']) ?></p>
          <ul class="tags small"><?php foreach ($p['tech'] as $t): ?><li><?= h($t) ?></li><?php endforeach; ?></ul>
          <?php if (!empty($p['link'])): ?><a href="<?= h($p['link']) ?>" target="_blank" rel="noopener">View project &rarr;</a><?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section id="education" class="section container">
    <h2>Education</h2>
    <div class="edu-grid">
      <?php foreach ($profile['education'] as $e): ?>
        <div class="card">
          <h3><?= h($e['degree']) ?></h3>
          <p class="muted"><?= h($e['school']) ?> &middot; <?= h($e['period']) ?></p>
          <p><?= h($e['details']) ?></p>
        </div>
      <?php endforeach; ?>
      <?php if ($profile['certifications']): ?>
        <div class="card">
          <h3>Certifications</h3>
          <ul><?php foreach ($profile['certifications'] as $c): ?><li><?= h($c) ?></li><?php endforeach; ?></ul>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <section id="contact" class="section container">
    <h2>Contact</h2>
    <p>Have an opportunity or a question? Send me a message.</p>
    <?php if ($sent): ?>
      <p class="alert success">Thank you! Your message has been sent. I will get back to you soon.</p>
    <?php endif; ?>
    <?php if (isset($errors['form'])): ?>
      <p class="alert error-box"><?= h($errors['form']) ?></p>
    <?php endif; ?>
    <form method="post" action="#contact" class="card contact-form">
      <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
      <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <div class="field">
        <label for="c-name">Name</label>
        <input id="c-name" name="name" type="text" required minlength="2" maxlength="80" value="<?= h($old['name']) ?>" class="<?= isset($errors['name']) ? 'invalid' : '' ?>">
        <small class="error"><?= h($errors['name'] ?? '') ?></small>
      </div>
      <div class="field">
        <label for="c-email">Email</label>
        <input id="c-email" name="email" type="email" required maxlength="120" value="<?= h($old['email']) ?>" class="<?= isset($errors['email']) ? 'invalid' : '' ?>">
        <small class="error"><?= h($errors['email'] ?? '') ?></small>
      </div>
      <div class="field full">
        <label for="c-msg">Message</label>
        <textarea id="c-msg" name="message" rows="5" required minlength="10" maxlength="2000" class="<?= isset($errors['message']) ? 'invalid' : '' ?>"><?= h($old['message']) ?></textarea>
        <small class="error"><?= h($errors['message'] ?? '') ?></small>
      </div>
      <button type="submit" class="btn">Send message</button>
    </form>
  </section>
</main>

<footer class="site-footer">
  <div class="container">
    <p>&copy; <?= date('Y') ?> <?= h($profile['name']) ?></p>
    <a href="#top">Back to top &uarr;</a>
  </div>
</footer>
</body>
</html>
