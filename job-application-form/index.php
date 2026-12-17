<?php
// Job Application Form
include "functions.php";

$errors = [];
$done = false;

// values typed by the user (so the form stays filled if there is an error)
$name = $email = $phone = $dob = $gender = $city = $position = $job_type = "";
$experience = $qualification = $college = $cover_letter = "";
$skills = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name          = trim($_POST["name"] ?? "");
    $email         = trim($_POST["email"] ?? "");
    $phone         = trim($_POST["phone"] ?? "");
    $dob           = $_POST["dob"] ?? "";
    $gender        = $_POST["gender"] ?? "";
    $city          = trim($_POST["city"] ?? "");
    $position      = $_POST["position"] ?? "";
    $job_type      = $_POST["job_type"] ?? "";
    $experience    = $_POST["experience"] ?? "";
    $qualification = $_POST["qualification"] ?? "";
    $college       = trim($_POST["college"] ?? "");
    $skills        = $_POST["skills"] ?? [];
    $cover_letter  = trim($_POST["cover_letter"] ?? "");

    // ---- validation ----
    if (!preg_match("/^[a-zA-Z .]{3,50}$/", $name)) {
        $errors["name"] = "Enter your full name (only letters)";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Enter a valid email address";
    }
    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        $errors["phone"] = "Phone number must be 10 digits";
    }
    $birth_date = date_create($dob);
    if ($dob == "" || !$birth_date) {
        $errors["dob"] = "Enter your date of birth";
    } else {
        $age = date_diff($birth_date, date_create("today"))->y;
        if ($age < 18 || $birth_date > date_create("today")) {
            $errors["dob"] = "You must be at least 18 years old";
        }
    }
    if ($gender == "") {
        $errors["gender"] = "Select your gender";
    }
    if ($city == "") {
        $errors["city"] = "Enter your city";
    }
    if (!in_array($position, $positions)) {
        $errors["position"] = "Select a position";
    }
    if (!in_array($job_type, $job_types)) {
        $errors["job_type"] = "Select job type";
    }
    if (!is_numeric($experience) || $experience < 0 || $experience > 40) {
        $errors["experience"] = "Enter experience in years (0 if fresher)";
    }
    if ($qualification == "") {
        $errors["qualification"] = "Select your qualification";
    }
    if ($college == "") {
        $errors["college"] = "Enter your college name";
    }
    $skills = array_intersect($skills, $all_skills);
    if (count($skills) == 0) {
        $errors["skills"] = "Select at least one skill";
    }
    if (strlen($cover_letter) < 30) {
        $errors["cover_letter"] = "Write at least 30 characters";
    }
    if (!isset($_POST["agree"])) {
        $errors["agree"] = "Please tick this box";
    }

    // resume file check
    $resume = $_FILES["resume"] ?? null;
    $ext = "";
    if (!$resume || $resume["error"] == UPLOAD_ERR_NO_FILE) {
        $errors["resume"] = "Please upload your resume";
    } elseif ($resume["error"] != UPLOAD_ERR_OK || $resume["size"] > 2 * 1024 * 1024) {
        $errors["resume"] = "File is too big (max 2 MB)";
    } else {
        $ext = strtolower(pathinfo($resume["name"], PATHINFO_EXTENSION));
        if (!in_array($ext, ["pdf", "doc", "docx"])) {
            $errors["resume"] = "Only PDF, DOC or DOCX files are allowed";
        }
    }

    // ---- save if everything is ok ----
    if (count($errors) == 0) {
        $id = "APP" . date("ymd") . rand(1000, 9999);

        // save the resume with a random name so nobody can guess it
        $resume_file = $id . "_" . bin2hex(random_bytes(8)) . "." . $ext;
        move_uploaded_file($resume["tmp_name"], upload_folder() . "/" . $resume_file);

        add_application([
            "id" => $id,
            "date" => date("d-m-Y H:i"),
            "name" => $name,
            "email" => $email,
            "phone" => $phone,
            "dob" => $dob,
            "gender" => $gender,
            "city" => $city,
            "position" => $position,
            "job_type" => $job_type,
            "experience" => $experience,
            "qualification" => $qualification,
            "college" => $college,
            "skills" => implode(", ", $skills),
            "cover_letter" => $cover_letter,
            "resume_name" => basename($resume["name"]),
            "resume_file" => $resume_file,
            "status" => "New",
        ]);
        $done = true;
    }
}

// small helpers for the form
function show_error($field)
{
    global $errors;
    if (isset($errors[$field])) {
        echo '<span class="error">' . $errors[$field] . '</span>';
    }
}
function selected($value, $current)
{
    return $value == $current ? "selected" : "";
}
function checked($value, $current)
{
    if (is_array($current)) {
        return in_array($value, $current) ? "checked" : "";
    }
    return $value == $current ? "checked" : "";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php
    // folder address of this page, so images, links and forms work
    // even when the url doesn't end with a /
    $base = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
    if (substr($base, -1) != "/") {
        $base = substr($base, -4) == ".php" ? rtrim(dirname($base), "/") . "/" : $base . "/";
    }
    ?>
    <base href="<?php echo htmlspecialchars($base); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Application Form</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- css is added straight into the page so it loads on every server -->
    <style><?php include __DIR__ . "/style.css"; ?></style>
</head>
<body>

<div class="header">
    <p class="tag">We are hiring!</p>
    <h1>Job Application Form</h1>
    <p>Fill in your details below. It only takes about 5 minutes.<br>Fields marked with <span class="star">*</span> are required.</p>
</div>

<div class="box">

<?php if ($done) { ?>

    <div class="thank-you">
        <div class="tick">&#10003;</div>
        <h2>Thank you, <?php echo e($name); ?>!</h2>
        <p>Your application has been submitted successfully.</p>
        <p>Your application ID is <b><?php echo $id; ?></b>. Please save it for future reference.</p>
        <table>
            <tr><td>Position</td><td><?php echo e($position); ?> (<?php echo e($job_type); ?>)</td></tr>
            <tr><td>Email</td><td><?php echo e($email); ?></td></tr>
            <tr><td>Phone</td><td><?php echo e($phone); ?></td></tr>
            <tr><td>Skills</td><td><?php echo e(implode(", ", $skills)); ?></td></tr>
            <tr><td>Resume</td><td><?php echo e($resume["name"]); ?></td></tr>
        </table>
        <p><a href="index.php" class="button">Fill another form</a></p>
    </div>

<?php } else { ?>

    <?php if (count($errors) > 0) { ?>
        <p class="error-box">Please correct the errors below.</p>
    <?php } ?>

    <form method="post" action="index.php" enctype="multipart/form-data">

        <h2><span class="step">1</span> Personal Details</h2>

        <label for="name">Full Name <span class="star">*</span></label>
        <input type="text" id="name" name="name" value="<?php echo e($name); ?>">
        <?php show_error("name"); ?>

        <div class="row">
            <div>
                <label for="email">Email <span class="star">*</span></label>
                <input type="email" id="email" name="email" value="<?php echo e($email); ?>">
                <?php show_error("email"); ?>
            </div>
            <div>
                <label for="phone">Phone Number <span class="star">*</span></label>
                <input type="tel" id="phone" name="phone" maxlength="10" placeholder="10 digit number" value="<?php echo e($phone); ?>">
                <?php show_error("phone"); ?>
            </div>
        </div>

        <div class="row">
            <div>
                <label for="dob">Date of Birth <span class="star">*</span></label>
                <input type="date" id="dob" name="dob" value="<?php echo e($dob); ?>">
                <?php show_error("dob"); ?>
            </div>
            <div>
                <label for="city">City <span class="star">*</span></label>
                <input type="text" id="city" name="city" value="<?php echo e($city); ?>">
                <?php show_error("city"); ?>
            </div>
        </div>

        <label>Gender <span class="star">*</span></label>
        <div class="pills">
        <label class="inline"><input type="radio" name="gender" value="Female" <?php echo checked("Female", $gender); ?>> Female</label>
        <label class="inline"><input type="radio" name="gender" value="Male" <?php echo checked("Male", $gender); ?>> Male</label>
        <label class="inline"><input type="radio" name="gender" value="Other" <?php echo checked("Other", $gender); ?>> Other</label>
        </div>
        <?php show_error("gender"); ?>

        <h2><span class="step">2</span> Job Details</h2>

        <div class="row">
            <div>
                <label for="position">Position <span class="star">*</span></label>
                <select id="position" name="position">
                    <option value="">-- Select --</option>
                    <?php foreach ($positions as $p) { ?>
                        <option <?php echo selected($p, $position); ?>><?php echo $p; ?></option>
                    <?php } ?>
                </select>
                <?php show_error("position"); ?>
            </div>
            <div>
                <label for="experience">Experience (years) <span class="star">*</span></label>
                <input type="number" id="experience" name="experience" min="0" max="40" value="<?php echo e($experience); ?>">
                <?php show_error("experience"); ?>
            </div>
        </div>

        <label>Job Type <span class="star">*</span></label>
        <div class="pills">
        <?php foreach ($job_types as $t) { ?>
            <label class="inline"><input type="radio" name="job_type" value="<?php echo $t; ?>" <?php echo checked($t, $job_type); ?>> <?php echo $t; ?></label>
        <?php } ?>
        </div>
        <?php show_error("job_type"); ?>

        <h2><span class="step">3</span> Education and Skills</h2>

        <div class="row">
            <div>
                <label for="qualification">Highest Qualification <span class="star">*</span></label>
                <select id="qualification" name="qualification">
                    <option value="">-- Select --</option>
                    <?php foreach (["12th Pass", "Diploma", "B.Tech / B.E.", "BCA / B.Sc", "M.Tech / MCA", "Other"] as $q) { ?>
                        <option <?php echo selected($q, $qualification); ?>><?php echo $q; ?></option>
                    <?php } ?>
                </select>
                <?php show_error("qualification"); ?>
            </div>
            <div>
                <label for="college">College / University <span class="star">*</span></label>
                <input type="text" id="college" name="college" value="<?php echo e($college); ?>">
                <?php show_error("college"); ?>
            </div>
        </div>

        <label>Skills <span class="star">*</span></label>
        <div class="pills">
            <?php foreach ($all_skills as $s) { ?>
                <label class="inline"><input type="checkbox" name="skills[]" value="<?php echo $s; ?>" <?php echo checked($s, $skills); ?>> <?php echo $s; ?></label>
            <?php } ?>
        </div>
        <?php show_error("skills"); ?>

        <h2><span class="step">4</span> Resume and Cover Letter</h2>

        <label for="resume">Upload Resume (PDF / DOC, max 2 MB) <span class="star">*</span></label>
        <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx">
        <?php show_error("resume"); ?>

        <label for="cover_letter">Why should we hire you? <span class="star">*</span></label>
        <textarea id="cover_letter" name="cover_letter" rows="5"><?php echo e($cover_letter); ?></textarea>
        <?php show_error("cover_letter"); ?>

        <label class="inline agree">
            <input type="checkbox" name="agree" <?php echo isset($_POST["agree"]) ? "checked" : ""; ?>>
            I confirm that the above information is correct.
        </label>
        <?php show_error("agree"); ?>

        <div class="buttons">
            <button type="submit">Submit Application</button>
            <button type="reset" class="grey">Reset</button>
        </div>
    </form>

<?php } ?>

</div>

<p class="footer"><a href="admin.php">Admin login</a></p>

</body>
</html>
