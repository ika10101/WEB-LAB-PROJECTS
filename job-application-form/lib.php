<?php
// Shared helpers: escaping, file storage and validation.
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/security.php';

define('DATA_DIR', data_dir(__DIR__, 'job-application-data'));
define('DATA_FILE', DATA_DIR . '/applications.php');
define('UPLOAD_DIR', DATA_DIR . '/uploads');
$secret = app_secret(ADMIN_PASSWORD);

// Column order used in the data file and CSV export
const COLUMNS = [
    'reference', 'submitted_at', 'first_name', 'last_name', 'email', 'phone', 'dob', 'city', 'gender',
    'position', 'start_date', 'experience', 'salary', 'employment_type', 'work_mode',
    'education', 'institution', 'skills', 'portfolio', 'cover_letter', 'source',
    'resume_original', 'resume_stored', 'status',
];

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

/** Save one application (array keyed by COLUMNS). */
function save_application(array $app): bool
{
    if (!is_dir(dirname(DATA_FILE))) mkdir(dirname(DATA_FILE), 0775, true);
    if (!file_exists(DATA_FILE)) {
        // The .php extension and this first line stop anyone from downloading the data in a browser.
        file_put_contents(DATA_FILE, "<?php http_response_code(404); exit; ?>\n");
    }
    $fh = fopen(DATA_FILE, 'a');
    if (!$fh || !flock($fh, LOCK_EX)) return false;
    $row = [];
    foreach (COLUMNS as $c) $row[] = str_replace(["\r\n", "\r"], "\n", (string)($app[$c] ?? ''));
    $ok = fputcsv($fh, $row, ",", "\"", "") !== false;
    flock($fh, LOCK_UN);
    fclose($fh);
    return $ok;
}

/** Read all applications, newest first. */
function load_applications(): array
{
    if (!is_file(DATA_FILE)) return [];
    $fh = fopen(DATA_FILE, 'r');
    flock($fh, LOCK_SH);
    fgets($fh); // skip protection line
    $rows = [];
    while (($r = fgetcsv($fh, null, ",", "\"", "")) !== false) {
        if (count($r) === count(COLUMNS)) $rows[] = array_combine(COLUMNS, $r);
    }
    flock($fh, LOCK_UN);
    fclose($fh);
    return array_reverse($rows);
}

/** Rewrite the whole data file (used for status changes and deletes). */
function write_all_applications(array $rowsNewestFirst): bool
{
    $tmp = DATA_FILE . '.tmp';
    $fh = fopen($tmp, 'w');
    if (!$fh) return false;
    fwrite($fh, "<?php http_response_code(404); exit; ?>\n");
    foreach (array_reverse($rowsNewestFirst) as $app) {
        $row = [];
        foreach (COLUMNS as $c) $row[] = $app[$c] ?? '';
        fputcsv($fh, $row, ",", "\"", "");
    }
    fclose($fh);
    return rename($tmp, DATA_FILE);
}

function make_reference(): string
{
    return 'APP-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
}

/**
 * Validate the submitted form. Returns [$clean, $errors].
 */
function validate_application(array $in, ?array $file): array
{
    $s = fn($k, $max = 200) => mb_substr(trim((string)($in[$k] ?? '')), 0, $max);
    $d = [
        'first_name'      => $s('first_name', 50),
        'last_name'       => $s('last_name', 50),
        'email'           => strtolower($s('email', 120)),
        'phone'           => $s('phone', 20),
        'dob'             => $s('dob', 10),
        'city'            => $s('city', 60),
        'gender'          => $s('gender', 30),
        'position'        => $s('position', 60),
        'start_date'      => $s('start_date', 10),
        'experience'      => $s('experience', 5),
        'salary'          => $s('salary', 12),
        'employment_type' => $s('employment_type', 30),
        'work_mode'       => $s('work_mode', 30),
        'education'       => $s('education', 60),
        'institution'     => $s('institution', 120),
        'skills'          => array_values(array_intersect(SKILLS, (array)($in['skills'] ?? []))),
        'portfolio'       => $s('portfolio', 300),
        'cover_letter'    => $s('cover_letter', 2000),
        'source'          => $s('source', 60),
        'consent'         => !empty($in['consent']),
    ];

    $e = [];
    if (mb_strlen($d['first_name']) < 2)  $e['first_name'] = 'First name is required (at least 2 letters).';
    if ($d['last_name'] === '')           $e['last_name'] = 'Last name is required.';
    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $e['email'] = 'Enter a valid email address.';
    if (!preg_match('/^\+?[0-9\s-]{10,15}$/', $d['phone'])) $e['phone'] = 'Enter a valid phone number (10–15 digits).';
    if (mb_strlen($d['city']) < 2)        $e['city'] = 'City is required.';

    $dob = DateTime::createFromFormat('!Y-m-d', $d['dob']);
    if (!$dob || $dob->format('Y-m-d') !== $d['dob']) {
        $e['dob'] = 'Enter your date of birth.';
    } elseif ($dob > new DateTime('-18 years')) {
        $e['dob'] = 'You must be at least 18 years old.';
    } elseif ($dob < new DateTime('1940-01-01')) {
        $e['dob'] = 'Please check your date of birth.';
    }

    if ($d['gender'] !== '' && !in_array($d['gender'], GENDERS, true)) $e['gender'] = 'Choose an option.';
    if (!in_array($d['position'], POSITIONS, true)) $e['position'] = 'Choose a position.';

    $start = DateTime::createFromFormat('!Y-m-d', $d['start_date']);
    if (!$start || $start->format('Y-m-d') !== $d['start_date']) {
        $e['start_date'] = 'Enter your earliest start date.';
    } elseif ($d['start_date'] < date('Y-m-d')) {
        $e['start_date'] = 'Start date cannot be in the past.';
    }

    if (!is_numeric($d['experience']) || $d['experience'] < 0 || $d['experience'] > 50) $e['experience'] = 'Experience must be between 0 and 50 years.';
    if ($d['salary'] !== '' && (!ctype_digit($d['salary']))) $e['salary'] = 'Enter the salary as a whole number, e.g. 600000.';
    if (!in_array($d['employment_type'], EMPLOYMENT_TYPES, true)) $e['employment_type'] = 'Choose an employment type.';
    if (!in_array($d['work_mode'], WORK_MODES, true)) $e['work_mode'] = 'Choose a work mode.';
    if (!in_array($d['education'], QUALIFICATIONS, true)) $e['education'] = 'Choose your highest qualification.';
    if (mb_strlen($d['institution']) < 2) $e['institution'] = 'College / University is required.';
    if (!$d['skills']) $e['skills'] = 'Choose at least one skill.';
    if ($d['portfolio'] !== '' && (!filter_var($d['portfolio'], FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $d['portfolio']))) {
        $e['portfolio'] = 'Enter a full link starting with https://';
    }
    if (mb_strlen($d['cover_letter']) < 50) $e['cover_letter'] = 'Please write at least 50 characters.';
    if ($d['source'] !== '' && !in_array($d['source'], SOURCES, true)) $e['source'] = 'Choose an option.';
    if (!$d['consent']) $e['consent'] = 'You must accept the declaration.';

    // Resume upload
    if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        $e['resume'] = 'Please attach your resume (PDF, DOC or DOCX).';
    } elseif ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE || $file['size'] > MAX_RESUME_BYTES) {
        $e['resume'] = 'Resume must be smaller than ' . (MAX_RESUME_BYTES / 1024 / 1024) . ' MB.';
    } elseif ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        $e['resume'] = 'The upload failed. Please try again.';
    } else {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $mime = function_exists('mime_content_type') ? (mime_content_type($file['tmp_name']) ?: '') : '';
        if (!isset(RESUME_TYPES[$ext])) {
            $e['resume'] = 'Only PDF, DOC or DOCX files are allowed.';
        } elseif ($mime !== '' && !in_array($mime, RESUME_TYPES[$ext], true)) {
            $e['resume'] = 'That file does not look like a real ' . strtoupper($ext) . ' document.';
        }
    }

    return [$d, $e];
}

/** Move the uploaded resume to private storage. Returns the stored file name or null. */
function store_resume(array $file, string $reference): ?string
{
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0775, true);
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    // Random name + ".upload" so it can never be guessed or run as a script.
    $stored = $reference . '-' . bin2hex(random_bytes(12)) . '.' . $ext . '.upload';
    return move_uploaded_file($file['tmp_name'], UPLOAD_DIR . '/' . $stored) ? $stored : null;
}
