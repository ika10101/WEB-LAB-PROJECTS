<?php
session_start();
require __DIR__ . '/lib.php';

if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));

$errors = [];
$v = [];            // values to re-fill the form with after an error
$success = null;    // the saved application, after a successful submit

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $errors['form'] = 'Your session expired. Please submit the form again.';
        $v = $_POST;
    } elseif (!empty($_POST['website'])) {
        // Honeypot filled in: a bot. Show success, save nothing.
        $_SESSION['last_app'] = ['reference' => make_reference(), 'first_name' => '', 'last_name' => '', 'bot' => true];
        header('Location: index.php?done=1');
        exit;
    } elseif (empty($_POST) && empty($_FILES)) {
        // PHP drops the whole request if it is bigger than post_max_size.
        $errors['form'] = 'The upload was too large. Please attach a smaller resume.';
    } else {
        [$data, $errors] = validate_application($_POST, $_FILES['resume'] ?? null);
        $v = $_POST;
        if (!$errors) {
            $ref = make_reference();
            $stored = store_resume($_FILES['resume'], $ref);
            if (!$stored) {
                $errors['form'] = 'Could not save your resume. Please try again.';
            } else {
                $app = $data;
                $app['reference']       = $ref;
                $app['submitted_at']    = date('Y-m-d H:i:s');
                $app['skills']          = implode(', ', $data['skills']);
                $app['resume_original'] = basename($_FILES['resume']['name']);
                $app['resume_stored']   = $stored;
                $app['status']          = 'New';
                if (save_application($app)) {
                    $_SESSION['last_app'] = $app;
                    $_SESSION['csrf'] = bin2hex(random_bytes(16));
                    header('Location: index.php?done=1');   // Post/Redirect/Get
                    exit;
                }
                @unlink(UPLOAD_DIR . '/' . $stored);
                $errors['form'] = 'Could not save your application. Please try again.';
            }
        }
    }
    if ($errors && !isset($errors['form'])) $errors['form'] = 'Please fix the highlighted fields below.';
}

if (isset($_GET['done']) && !empty($_SESSION['last_app'])) {
    $success = $_SESSION['last_app'];
}

// ---------- Small template helpers ----------
function val($k, $default = '') { global $v; return h($v[$k] ?? $default); }
function err($k) { global $errors; return isset($errors[$k]) ? '<small class="error">' . h($errors[$k]) . '</small>' : ''; }
function cls($k) { global $errors; return isset($errors[$k]) ? ' class="invalid"' : ''; }
function checked($k, $value, $default = null) {
    global $v;
    if (!$v) return $value === $default ? ' checked' : '';
    $cur = $v[$k] ?? null;
    return (is_array($cur) ? in_array($value, $cur, true) : $cur === $value) ? ' checked' : '';
}
function options(array $list, $k) {
    global $v;
    $out = '';
    foreach ($list as $o) {
        $sel = ($v[$k] ?? '') === $o ? ' selected' : '';
        $out .= '<option' . $sel . '>' . h($o) . '</option>';
    }
    return $out;
}
$today  = date('Y-m-d');
$maxDob = date('Y-m-d', strtotime('-18 years'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Job Application Form | <?= h(COMPANY_NAME) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="banner">
  <div class="wrap">
    <p class="eyebrow"><?= h(COMPANY_NAME) ?></p>
    <h1>Job Application Form</h1>
    <p>Fill in the form below. Fields marked <span class="req">*</span> are required.</p>
  </div>
</header>

<main class="wrap">
<?php if ($success): ?>
  <section class="success">
    <div class="tick" aria-hidden="true">&#10003;</div>
    <h2>Application submitted!</h2>
    <p>Thank you<?= $success['first_name'] ? ', <strong>' . h($success['first_name'] . ' ' . $success['last_name']) . '</strong>' : '' ?>.
       Your reference number is <strong><?= h($success['reference']) ?></strong>.</p>
    <?php if (empty($success['bot'])): ?>
      <p class="muted">We will contact you at <?= h($success['email']) ?>. Keep your reference number for any questions.</p>
      <dl class="summary">
        <dt>Name</dt><dd><?= h($success['first_name'] . ' ' . $success['last_name']) ?></dd>
        <dt>Email</dt><dd><?= h($success['email']) ?></dd>
        <dt>Phone</dt><dd><?= h($success['phone']) ?></dd>
        <dt>City</dt><dd><?= h($success['city']) ?></dd>
        <dt>Position</dt><dd><?= h($success['position']) ?></dd>
        <dt>Type / mode</dt><dd><?= h($success['employment_type'] . ' · ' . $success['work_mode']) ?></dd>
        <dt>Start date</dt><dd><?= h($success['start_date']) ?></dd>
        <dt>Experience</dt><dd><?= h($success['experience']) ?> year(s)</dd>
        <dt>Expected salary</dt><dd><?= $success['salary'] !== '' ? '₹' . h(number_format((int)$success['salary'])) : '—' ?></dd>
        <dt>Education</dt><dd><?= h($success['education'] . ', ' . $success['institution']) ?></dd>
        <dt>Skills</dt><dd><?= h($success['skills']) ?></dd>
        <dt>Resume</dt><dd><?= h($success['resume_original']) ?></dd>
        <dt>Submitted</dt><dd><?= h($success['submitted_at']) ?></dd>
      </dl>
    <?php endif; ?>
    <div class="actions">
      <a class="btn" href="index.php">Submit another application</a>
    </div>
    <p class="muted">To keep a copy, press Ctrl + P and choose “Save as PDF”.</p>
  </section>
<?php else: ?>

  <?php if (isset($errors['form'])): ?>
    <p class="alert" role="alert"><?= h($errors['form']) ?></p>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data" action="index.php">
    <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
    <input type="hidden" name="MAX_FILE_SIZE" value="<?= MAX_RESUME_BYTES ?>">
    <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

    <fieldset>
      <legend>1. Personal details</legend>
      <div class="grid">
        <div class="field">
          <label for="first_name">First name <span class="req">*</span></label>
          <input id="first_name" name="first_name" type="text" required minlength="2" maxlength="50" autocomplete="given-name" value="<?= val('first_name') ?>"<?= cls('first_name') ?>>
          <?= err('first_name') ?>
        </div>
        <div class="field">
          <label for="last_name">Last name <span class="req">*</span></label>
          <input id="last_name" name="last_name" type="text" required maxlength="50" autocomplete="family-name" value="<?= val('last_name') ?>"<?= cls('last_name') ?>>
          <?= err('last_name') ?>
        </div>
        <div class="field">
          <label for="email">Email <span class="req">*</span></label>
          <input id="email" name="email" type="email" required maxlength="120" autocomplete="email" placeholder="you@example.com" value="<?= val('email') ?>"<?= cls('email') ?>>
          <?= err('email') ?>
        </div>
        <div class="field">
          <label for="phone">Phone <span class="req">*</span></label>
          <input id="phone" name="phone" type="tel" required pattern="\+?[0-9\s\-]{10,15}" title="10–15 digits, may start with +" autocomplete="tel" placeholder="+91 98765 43210" value="<?= val('phone') ?>"<?= cls('phone') ?>>
          <?= err('phone') ?>
        </div>
        <div class="field">
          <label for="dob">Date of birth <span class="req">*</span></label>
          <input id="dob" name="dob" type="date" required min="1940-01-01" max="<?= $maxDob ?>" value="<?= val('dob') ?>"<?= cls('dob') ?>>
          <?= err('dob') ?>
        </div>
        <div class="field">
          <label for="city">City <span class="req">*</span></label>
          <input id="city" name="city" type="text" required minlength="2" maxlength="60" autocomplete="address-level2" value="<?= val('city') ?>"<?= cls('city') ?>>
          <?= err('city') ?>
        </div>
      </div>
      <div class="field">
        <span class="label">Gender</span>
        <div class="options">
          <?php foreach (GENDERS as $g): ?>
            <label><input type="radio" name="gender" value="<?= h($g) ?>"<?= checked('gender', $g, 'Prefer not to say') ?>> <?= h($g) ?></label>
          <?php endforeach; ?>
        </div>
        <?= err('gender') ?>
      </div>
    </fieldset>

    <fieldset>
      <legend>2. Position</legend>
      <div class="grid">
        <div class="field">
          <label for="position">Position applying for <span class="req">*</span></label>
          <select id="position" name="position" required<?= cls('position') ?>>
            <option value="">-- Select a position --</option>
            <?= options(POSITIONS, 'position') ?>
          </select>
          <?= err('position') ?>
        </div>
        <div class="field">
          <label for="start_date">Earliest start date <span class="req">*</span></label>
          <input id="start_date" name="start_date" type="date" required min="<?= $today ?>" value="<?= val('start_date') ?>"<?= cls('start_date') ?>>
          <?= err('start_date') ?>
        </div>
        <div class="field">
          <label for="experience">Years of experience <span class="req">*</span></label>
          <input id="experience" name="experience" type="number" required min="0" max="50" step="0.5" value="<?= val('experience', '0') ?>"<?= cls('experience') ?>>
          <?= err('experience') ?>
        </div>
        <div class="field">
          <label for="salary">Expected salary (INR per year)</label>
          <input id="salary" name="salary" type="number" min="0" step="1" placeholder="e.g. 600000" value="<?= val('salary') ?>"<?= cls('salary') ?>>
          <?= err('salary') ?>
        </div>
      </div>
      <div class="field">
        <span class="label">Employment type <span class="req">*</span></span>
        <div class="options">
          <?php foreach (EMPLOYMENT_TYPES as $i => $t): ?>
            <label><input type="radio" name="employment_type" value="<?= h($t) ?>"<?= $i === 0 ? ' required' : '' ?><?= checked('employment_type', $t) ?>> <?= h($t) ?></label>
          <?php endforeach; ?>
        </div>
        <?= err('employment_type') ?>
      </div>
      <div class="field">
        <span class="label">Preferred work mode <span class="req">*</span></span>
        <div class="options">
          <?php foreach (WORK_MODES as $i => $m): ?>
            <label><input type="radio" name="work_mode" value="<?= h($m) ?>"<?= $i === 0 ? ' required' : '' ?><?= checked('work_mode', $m) ?>> <?= h($m) ?></label>
          <?php endforeach; ?>
        </div>
        <?= err('work_mode') ?>
      </div>
    </fieldset>

    <fieldset>
      <legend>3. Education &amp; skills</legend>
      <div class="grid">
        <div class="field">
          <label for="education">Highest qualification <span class="req">*</span></label>
          <select id="education" name="education" required<?= cls('education') ?>>
            <option value="">-- Select --</option>
            <?= options(QUALIFICATIONS, 'education') ?>
          </select>
          <?= err('education') ?>
        </div>
        <div class="field">
          <label for="institution">College / University <span class="req">*</span></label>
          <input id="institution" name="institution" type="text" required minlength="2" maxlength="120" value="<?= val('institution') ?>"<?= cls('institution') ?>>
          <?= err('institution') ?>
        </div>
      </div>
      <div class="field">
        <span class="label">Skills (choose at least one) <span class="req">*</span></span>
        <div class="options checks">
          <?php foreach (SKILLS as $sk): ?>
            <label><input type="checkbox" name="skills[]" value="<?= h($sk) ?>"<?= checked('skills', $sk) ?>> <?= h($sk) ?></label>
          <?php endforeach; ?>
        </div>
        <?= err('skills') ?>
      </div>
    </fieldset>

    <fieldset>
      <legend>4. Resume &amp; cover letter</legend>
      <div class="grid">
        <div class="field">
          <label for="resume">Upload resume (PDF, DOC, DOCX · max <?= MAX_RESUME_BYTES / 1024 / 1024 ?> MB) <span class="req">*</span></label>
          <input id="resume" name="resume" type="file" required accept=".pdf,.doc,.docx"<?= cls('resume') ?>>
          <?php if ($errors && !isset($errors['resume'])): ?><small class="hint">Please attach your resume again.</small><?php endif; ?>
          <?= err('resume') ?>
        </div>
        <div class="field">
          <label for="portfolio">Portfolio / LinkedIn / GitHub</label>
          <input id="portfolio" name="portfolio" type="url" placeholder="https://..." value="<?= val('portfolio') ?>"<?= cls('portfolio') ?>>
          <?= err('portfolio') ?>
        </div>
      </div>
      <div class="field">
        <label for="cover_letter">Why do you want this role? <span class="req">*</span></label>
        <textarea id="cover_letter" name="cover_letter" rows="6" required minlength="50" maxlength="2000"<?= cls('cover_letter') ?>><?= val('cover_letter') ?></textarea>
        <small class="hint">Between 50 and 2000 characters.</small>
        <?= err('cover_letter') ?>
      </div>
      <div class="field">
        <label for="source">How did you hear about us?</label>
        <select id="source" name="source"<?= cls('source') ?>>
          <option value="">-- Select --</option>
          <?= options(SOURCES, 'source') ?>
        </select>
        <?= err('source') ?>
      </div>
    </fieldset>

    <fieldset>
      <legend>5. Declaration</legend>
      <div class="field">
        <label class="consent"><input type="checkbox" name="consent" value="1" required<?= checked('consent', '1') ?>>
          I confirm the information above is true and I agree that it may be stored and used to process my application. <span class="req">*</span></label>
        <?= err('consent') ?>
      </div>
    </fieldset>

    <div class="actions">
      <button type="reset" class="btn btn-ghost">Clear form</button>
      <button type="submit" class="btn">Submit application</button>
    </div>
  </form>
<?php endif; ?>
</main>

<footer class="foot"><div class="wrap">&copy; <?= date('Y') ?> <?= h(COMPANY_NAME) ?>. All applications are kept confidential. · <a href="admin.php">Admin</a></div></footer>
</body>
</html>
