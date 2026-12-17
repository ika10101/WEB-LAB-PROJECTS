<?php
// Resume website - Rishika Debnath
// All my details are in this array, so I only have to change them here.

$name     = "Rishika Debnath";
$role     = "Computer Science Student | Web Developer";
$email    = "your.email@example.com";
$phone    = "+91 00000 00000";
$location = "Your City, India";
$github   = "https://github.com/ika10101";
$linkedin = "https://www.linkedin.com/in/your-profile";
$photo    = "images/profile.jpg";

$about = "I am a Computer Science student who likes building websites. Write a few lines here about
what you study, what you like working on and what kind of internship or job you are looking for.";

$education = [
    ["B.Tech in Computer Science", "Your College Name", "2023 - 2027", "CGPA: 0.0"],
    ["Class XII (Science)", "Your School Name", "2023", "Percentage: 0%"],
    ["Class X", "Your School Name", "2021", "Percentage: 0%"],
];

// skill => how good I am (out of 100)
$skills = [
    "HTML" => 90,
    "CSS" => 85,
    "PHP" => 75,
    "JavaScript" => 70,
    "C / C++" => 70,
    "SQL" => 65,
];

$tools = ["VS Code", "Git and GitHub", "XAMPP", "MySQL", "Figma"];

$projects = [
    ["Resume Website", "My personal resume website made with PHP, HTML and CSS.", "PHP, HTML, CSS"],
    ["Job Application Form", "A job application form with validation, resume upload and an admin page.", "PHP, HTML, CSS"],
];

$experience = [
    ["Role / Position", "Company or Club Name", "Month 2025 - Month 2025", "What you did there in one or two lines."],
];

$certificates = ["Certificate name - where you got it from"];


// ---------- contact form ----------
$errors = [];
$sent = false;
$form_name = $form_email = $form_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $form_name    = trim($_POST["name"]);
    $form_email   = trim($_POST["email"]);
    $form_message = trim($_POST["message"]);

    if (strlen($form_name) < 2) {
        $errors["name"] = "Please enter your name";
    }
    if (!filter_var($form_email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Please enter a valid email";
    }
    if (strlen($form_message) < 10) {
        $errors["message"] = "Message should be at least 10 characters";
    }

    if (count($errors) == 0) {
        // save the message in a file (see messages.php to read them)
        $folder = __DIR__ . "/data";
        if (!is_writable($folder)) {
            // vercel doesn't let us write files, so use the temp folder there
            $folder = sys_get_temp_dir() . "/resume-data";
            @mkdir($folder);
        }
        $file = $folder . "/messages.php";
        if (!file_exists($file)) {
            // this first line stops anyone from opening the file in the browser
            file_put_contents($file, "<?php exit; ?>\n");
        }
        $f = fopen($file, "a");
        fputcsv($f, [date("d-m-Y H:i"), $form_name, $form_email, $form_message], ",", "\"", "");
        fclose($f);

        $sent = true;
        $form_name = $form_email = $form_message = "";
    }
}

// first letters of my name, shown if there is no photo yet
$initials = "";
foreach (explode(" ", $name) as $word) {
    $initials .= strtoupper($word[0]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $name; ?> - Resume</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <span class="logo"><?php echo $name; ?></span>
    <a href="#about">About</a>
    <a href="#education">Education</a>
    <a href="#skills">Skills</a>
    <a href="#projects">Projects</a>
    <a href="#contact">Contact</a>
</nav>

<header>
    <?php if (file_exists($photo)) { ?>
        <img src="<?php echo $photo; ?>" alt="My photo" class="photo">
    <?php } else { ?>
        <div class="photo no-photo"><?php echo $initials; ?></div>
    <?php } ?>
    <h1><?php echo $name; ?></h1>
    <p class="role"><?php echo $role; ?></p>
    <p class="contact-info">
        <?php echo $location; ?> |
        <a href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a> |
        <?php echo $phone; ?>
    </p>
    <p>
        <a class="button" href="<?php echo $github; ?>" target="_blank">GitHub</a>
        <a class="button" href="<?php echo $linkedin; ?>" target="_blank">LinkedIn</a>
    </p>
</header>

<div class="container">

    <section id="about">
        <h2>About Me</h2>
        <p><?php echo $about; ?></p>
    </section>

    <section id="education">
        <h2>Education</h2>
        <table>
            <tr>
                <th>Course</th>
                <th>Institute</th>
                <th>Year</th>
                <th>Score</th>
            </tr>
            <?php foreach ($education as $row) { ?>
            <tr>
                <td><?php echo $row[0]; ?></td>
                <td><?php echo $row[1]; ?></td>
                <td><?php echo $row[2]; ?></td>
                <td><?php echo $row[3]; ?></td>
            </tr>
            <?php } ?>
        </table>
    </section>

    <section id="skills">
        <h2>Skills</h2>
        <div class="two-columns">
            <div>
                <?php foreach ($skills as $skill => $level) { ?>
                    <p class="skill-name"><?php echo $skill; ?></p>
                    <div class="bar"><div class="fill" style="width: <?php echo $level; ?>%"></div></div>
                <?php } ?>
            </div>
            <div>
                <h3>Tools I use</h3>
                <ul>
                    <?php foreach ($tools as $tool) { ?>
                        <li><?php echo $tool; ?></li>
                    <?php } ?>
                </ul>
                <h3>Certificates</h3>
                <ul>
                    <?php foreach ($certificates as $c) { ?>
                        <li><?php echo $c; ?></li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </section>

    <section id="projects">
        <h2>Projects</h2>
        <div class="cards">
            <?php foreach ($projects as $p) { ?>
            <div class="card">
                <h3><?php echo $p[0]; ?></h3>
                <p><?php echo $p[1]; ?></p>
                <p class="small"><b>Made with:</b> <?php echo $p[2]; ?></p>
            </div>
            <?php } ?>
        </div>
    </section>

    <section id="experience">
        <h2>Experience</h2>
        <?php foreach ($experience as $e) { ?>
            <div class="job">
                <h3><?php echo $e[0]; ?> - <?php echo $e[1]; ?></h3>
                <p class="small"><?php echo $e[2]; ?></p>
                <p><?php echo $e[3]; ?></p>
            </div>
        <?php } ?>
    </section>

    <section id="contact">
        <h2>Contact Me</h2>

        <?php if ($sent) { ?>
            <p class="success">Thank you! Your message has been sent.</p>
        <?php } ?>

        <form method="post" action="#contact">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($form_name); ?>" required>
            <span class="error"><?php echo $errors["name"] ?? ""; ?></span>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($form_email); ?>" required>
            <span class="error"><?php echo $errors["email"] ?? ""; ?></span>

            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5" required><?php echo htmlspecialchars($form_message); ?></textarea>
            <span class="error"><?php echo $errors["message"] ?? ""; ?></span>

            <button type="submit">Send</button>
        </form>
    </section>

</div>

<footer>
    <p>&copy; <?php echo date("Y") . " " . $name; ?></p>
</footer>

</body>
</html>
