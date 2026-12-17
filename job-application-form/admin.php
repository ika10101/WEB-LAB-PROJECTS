<?php
// Admin page: view, search, update, export and delete applications.
// Password is ADMIN_PASSWORD in config.php.
require __DIR__ . '/lib.php';

const STATUSES = ['New', 'Shortlisted', 'Interview', 'Rejected', 'Hired'];

$loginError = '';

// ---------- Login / logout ----------
if (isset($_GET['logout'])) {
    login_clear('job_admin');
    header('Location: admin.php');
    exit;
}
if (isset($_POST['password'])) {
    if (hash_equals(ADMIN_PASSWORD, $_POST['password'])) {
        login_set('job_admin', $secret);
        header('Location: admin.php');
        exit;
    }
    $loginError = 'Wrong password.';
}
$isAdmin = login_check('job_admin', $secret);

if ($isAdmin) {
    $apps = load_applications();
    $byRef = array_column($apps, null, 'reference');

    // ---------- Download a resume ----------
    if (isset($_GET['resume'])) {
        $a = $byRef[$_GET['resume']] ?? null;
        $path = $a ? UPLOAD_DIR . '/' . basename($a['resume_stored']) : '';
        if (!$a || !is_file($path)) { http_response_code(404); exit('File not found.'); }
        $ext = strtolower(pathinfo($a['resume_original'], PATHINFO_EXTENSION));
        $types = ['pdf' => 'application/pdf', 'doc' => 'application/msword',
                  'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        $name = preg_replace('/[^A-Za-z0-9._-]/', '_', $a['first_name'] . '_' . $a['last_name'] . '_resume.' . $ext);
        header('Content-Type: ' . ($types[$ext] ?? 'application/octet-stream'));
        header('Content-Disposition: attachment; filename="' . $name . '"');
        header('Content-Length: ' . filesize($path));
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        exit;
    }

    // ---------- Export CSV (opens in Excel) ----------
    if (isset($_GET['export'])) {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="applications-' . date('Y-m-d') . '.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows ₹ and accents correctly
        $cols = array_diff(COLUMNS, ['resume_stored']);
        fputcsv($out, $cols, ',', '"', '');
        foreach ($apps as $a) {
            $row = [];
            foreach ($cols as $c) {
                $cell = $a[$c];
                // Prevent spreadsheet formula injection
                if ($cell !== '' && in_array($cell[0], ['=', '+', '-', '@'], true) && !is_numeric($cell)) $cell = "'" . $cell;
                $row[] = $cell;
            }
            fputcsv($out, $row, ',', '"', '');
        }
        exit;
    }

    // ---------- Change status / delete ----------
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ref'])) {
        if (!csrf_ok($_POST['csrf'] ?? null, $secret)) { http_response_code(400); exit('This page expired, go back and try again.'); }
        $ref = $_POST['ref'];
        foreach ($apps as $i => $a) {
            if ($a['reference'] !== $ref) continue;
            if (isset($_POST['delete'])) {
                @unlink(UPLOAD_DIR . '/' . basename($a['resume_stored']));
                unset($apps[$i]);
                $flashMsg = 'deleted';
            } elseif (in_array($_POST['status'] ?? '', STATUSES, true)) {
                $apps[$i]['status'] = $_POST['status'];
                $flashMsg = 'updated';
            }
        }
        write_all_applications(array_values($apps));
        $back = $_POST['back'] ?? 'admin.php';
        if (!str_starts_with($back, 'admin.php')) $back = 'admin.php';
        if (!empty($flashMsg)) $back .= (str_contains($back, '?') ? '&' : '?') . 'msg=' . $flashMsg;
        header('Location: ' . $back);
        exit;
    }

    // ---------- Filters ----------
    $q       = trim($_GET['q'] ?? '');
    $fPos    = $_GET['position'] ?? '';
    $fStatus = $_GET['status'] ?? '';
    $list = array_filter($apps, function ($a) use ($q, $fPos, $fStatus) {
        if ($fPos !== '' && $a['position'] !== $fPos) return false;
        if ($fStatus !== '' && $a['status'] !== $fStatus) return false;
        if ($q !== '') {
            $hay = mb_strtolower($a['reference'] . ' ' . $a['first_name'] . ' ' . $a['last_name'] . ' ' . $a['email'] . ' ' . $a['city'] . ' ' . $a['skills']);
            if (!str_contains($hay, mb_strtolower($q))) return false;
        }
        return true;
    });
    $view = isset($_GET['view']) ? ($byRef[$_GET['view']] ?? null) : null;
    $counts = array_count_values(array_column($apps, 'status'));
    $flash = ['deleted' => 'Application deleted.', 'updated' => 'Status updated.'][$_GET['msg'] ?? ''] ?? '';
}
$qs = $_GET; unset($qs['msg']);
$self = 'admin.php' . ($qs ? '?' . http_build_query($qs) : '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex">
  <title>Admin | Job Applications</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="admin">
<header class="banner small">
  <div class="wrap wide">
    <p class="eyebrow"><?= h(COMPANY_NAME) ?> · Admin</p>
    <h1>Job Applications</h1>
    <?php if ($isAdmin): ?>
      <p><a href="index.php">View form</a> · <a href="?export=1">Export CSV</a> · <a href="?logout=1">Sign out</a></p>
    <?php endif; ?>
  </div>
</header>

<main class="wrap wide">
<?php if (!$isAdmin): ?>
  <form method="post" class="login">
    <h2>Sign in</h2>
    <?php if ($loginError): ?><p class="alert"><?= h($loginError) ?></p><?php endif; ?>
    <?php if (ADMIN_PASSWORD === 'change-me'): ?>
      <p class="hint">The password is still <code>change-me</code>. Change <code>ADMIN_PASSWORD</code> in <code>config.php</code>.</p>
    <?php endif; ?>
    <div class="field">
      <label for="pw">Password</label>
      <input id="pw" type="password" name="password" required autofocus>
    </div>
    <button class="btn" type="submit">Sign in</button>
  </form>

<?php elseif ($view): ?>
  <section class="success left">
    <p><a href="admin.php">&larr; All applications</a></p>
    <?php if ($flash): ?><p class="alert ok"><?= h($flash) ?></p><?php endif; ?>
    <h2><?= h($view['first_name'] . ' ' . $view['last_name']) ?> <span class="badge s-<?= h(strtolower($view['status'])) ?>"><?= h($view['status']) ?></span></h2>
    <p class="muted"><?= h($view['reference']) ?> · submitted <?= h($view['submitted_at']) ?></p>
    <dl class="summary">
      <?php
      $labels = ['email' => 'Email', 'phone' => 'Phone', 'dob' => 'Date of birth', 'city' => 'City', 'gender' => 'Gender',
                 'position' => 'Position', 'employment_type' => 'Employment type', 'work_mode' => 'Work mode',
                 'start_date' => 'Start date', 'experience' => 'Experience (years)', 'salary' => 'Expected salary',
                 'education' => 'Education', 'institution' => 'Institution', 'skills' => 'Skills',
                 'portfolio' => 'Portfolio', 'source' => 'Heard via'];
      foreach ($labels as $k => $label): ?>
        <dt><?= h($label) ?></dt>
        <dd><?php if ($k === 'portfolio' && $view[$k] !== ''): ?><a href="<?= h($view[$k]) ?>" target="_blank" rel="noopener noreferrer"><?= h($view[$k]) ?></a><?php else: ?><?= $view[$k] === '' ? '—' : h($view[$k]) ?><?php endif; ?></dd>
      <?php endforeach; ?>
      <dt>Resume</dt><dd><a href="?resume=<?= urlencode($view['reference']) ?>">Download <?= h($view['resume_original']) ?></a></dd>
    </dl>
    <h3>Cover letter</h3>
    <p class="letter"><?= nl2br(h($view['cover_letter'])) ?></p>
    <form method="post" class="inline">
      <input type="hidden" name="csrf" value="<?= h(csrf_token($secret)) ?>">
      <input type="hidden" name="ref" value="<?= h($view['reference']) ?>">
      <input type="hidden" name="back" value="<?= h($self) ?>">
      <label for="st">Status</label>
      <select id="st" name="status"><?php foreach (STATUSES as $s): ?><option<?= $s === $view['status'] ? ' selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select>
      <button class="btn" type="submit">Save</button>
    </form>
    <form method="post" class="inline danger-zone">
      <input type="hidden" name="csrf" value="<?= h(csrf_token($secret)) ?>">
      <input type="hidden" name="ref" value="<?= h($view['reference']) ?>">
      <input type="hidden" name="back" value="admin.php">
      <label><input type="checkbox" name="delete" value="1" required> Yes, delete this application and its resume</label>
      <button class="btn btn-danger" type="submit">Delete</button>
    </form>
  </section>

<?php else: ?>
  <?php if (data_is_temporary(__DIR__)): ?>
    <p class="alert">This server does not allow saving files (for example Vercel), so applications are kept only temporarily and can disappear. Use XAMPP or a PHP host to keep them permanently.</p>
  <?php endif; ?>
  <?php if ($flash): ?><p class="alert ok"><?= h($flash) ?></p><?php endif; ?>
  <div class="stat-row">
    <div class="stat"><b><?= count($apps) ?></b><span>Total</span></div>
    <?php foreach (STATUSES as $s): ?>
      <div class="stat"><b><?= $counts[$s] ?? 0 ?></b><span><?= $s ?></span></div>
    <?php endforeach; ?>
  </div>

  <form method="get" class="filters">
    <input type="search" name="q" placeholder="Search name, email, city, skill, reference" value="<?= h($q) ?>">
    <select name="position"><option value="">All positions</option><?php foreach (POSITIONS as $p): ?><option<?= $p === $fPos ? ' selected' : '' ?>><?= h($p) ?></option><?php endforeach; ?></select>
    <select name="status"><option value="">All statuses</option><?php foreach (STATUSES as $s): ?><option<?= $s === $fStatus ? ' selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select>
    <button class="btn" type="submit">Filter</button>
    <a class="btn btn-ghost" href="admin.php">Reset</a>
  </form>

  <?php if (!$list): ?>
    <p class="empty">No applications<?= ($q || $fPos || $fStatus) ? ' match these filters' : ' yet' ?>.</p>
  <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Submitted</th><th>Name</th><th>Position</th><th>Exp.</th><th>City</th><th>Status</th><th>Resume</th></tr></thead>
        <tbody>
        <?php foreach ($list as $a): ?>
          <tr>
            <td><?= h(substr($a['submitted_at'], 0, 16)) ?></td>
            <td><a href="?view=<?= urlencode($a['reference']) ?>"><?= h($a['first_name'] . ' ' . $a['last_name']) ?></a><br><small class="muted"><?= h($a['email']) ?></small></td>
            <td><?= h($a['position']) ?><br><small class="muted"><?= h($a['employment_type']) ?> · <?= h($a['work_mode']) ?></small></td>
            <td><?= h($a['experience']) ?></td>
            <td><?= h($a['city']) ?></td>
            <td><span class="badge s-<?= h(strtolower($a['status'])) ?>"><?= h($a['status']) ?></span></td>
            <td><a href="?resume=<?= urlencode($a['reference']) ?>">Download</a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
<?php endif; ?>
</main>
</body>
</html>
