<?php
// Resume website - Rishika Debnath
// All my details are in this array, so I only have to change them here.

$name     = "Rishika Debnath";
$role     = "Computer Science Student | Web Developer";
$tagline  = "I like making websites that look good and are easy to use.";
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
    <title><?php echo $name; ?> | Resume</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- css is added straight into the page so it loads on every server -->
    <style><?php include __DIR__ . "/style.css"; ?></style>
</head>
<body>

<nav>
    <div class="nav-inner">
        <a href="#home" class="logo"><?php echo $initials; ?><span>.</span></a>
        <div class="links">
            <a href="#about">About</a>
            <a href="#education">Education</a>
            <a href="#skills">Skills</a>
            <a href="#projects">Projects</a>
            <a href="#contact" class="nav-btn">Hire Me</a>
        </div>
    </div>
</nav>

<!-- top section -->
<header id="home">
    <div class="hero">
        <div class="hero-text">
            <p class="hello">Hi there, I'm</p>
            <h1><?php echo $name; ?></h1>
            <p class="role"><?php echo $role; ?></p>
            <p class="short-about"><?php echo $tagline; ?></p>
            <div class="hero-buttons">
                <a href="#contact" class="btn">Contact Me</a>
                <a href="#projects" class="btn btn-light">My Projects</a>
            </div>
            <div class="socials">
                <a href="<?php echo $github; ?>" target="_blank">GitHub</a>
                <a href="<?php echo $linkedin; ?>" target="_blank">LinkedIn</a>
                <a href="mailto:<?php echo $email; ?>">Email</a>
            </div>
        </div>
        <div class="hero-photo">
            <div class="blob"></div>
            <?php if (file_exists($photo)) { ?>
                <img src="<?php echo $photo; ?>" alt="<?php echo $name; ?>" class="photo">
            <?php } else { ?>
                <div class="photo no-photo"><?php echo $initials; ?></div>
            <?php } ?>
        </div>
    </div>
</header>

<main>

    <section id="about">
        <h2 class="title"><span>01.</span> About Me</h2>
        <div class="about-grid">
            <div class="card">
                <p><?php echo $about; ?></p>
            </div>
            <div class="card info-list">
                <p><b>Name:</b> <?php echo $name; ?></p>
                <p><b>Location:</b> <?php echo $location; ?></p>
                <p><b>Email:</b> <a href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a></p>
                <p><b>Phone:</b> <?php echo $phone; ?></p>
            </div>
        </div>
    </section>

    <section id="education">
        <h2 class="title"><span>02.</span> Education &amp; Experience</h2>
        <div class="two-columns">
            <div>
                <h3 class="sub-title">Education</h3>
                <div class="timeline">
                    <?php foreach ($education as $row) { ?>
                    <div class="timeline-item">
                        <span class="year"><?php echo $row[2]; ?></span>
                        <h4><?php echo $row[0]; ?></h4>
                        <p><?php echo $row[1]; ?></p>
                        <p class="score"><?php echo $row[3]; ?></p>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <div>
                <h3 class="sub-title">Experience</h3>
                <div class="timeline">
                    <?php foreach ($experience as $e) { ?>
                    <div class="timeline-item">
                        <span class="year"><?php echo $e[2]; ?></span>
                        <h4><?php echo $e[0]; ?></h4>
                        <p><?php echo $e[1]; ?></p>
                        <p class="desc"><?php echo $e[3]; ?></p>
                    </div>
                    <?php } ?>
                </div>
                <h3 class="sub-title">Certificates</h3>
                <ul class="cert-list">
                    <?php foreach ($certificates as $c) { ?>
                        <li><?php echo $c; ?></li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </section>

    <section id="skills">
        <h2 class="title"><span>03.</span> Skills</h2>
        <div class="two-columns">
            <div class="card">
                <h3 class="sub-title">Languages</h3>
                <?php foreach ($skills as $skill => $level) { ?>
                    <div class="skill">
                        <div class="skill-top">
                            <span><?php echo $skill; ?></span>
                            <span><?php echo $level; ?>%</span>
                        </div>
                        <div class="bar"><div class="fill" style="width: <?php echo $level; ?>%"></div></div>
                    </div>
                <?php } ?>
            </div>
            <div class="card">
                <h3 class="sub-title">Tools</h3>
                <div class="chips">
                    <?php foreach ($tools as $tool) { ?>
                        <span class="chip"><?php echo $tool; ?></span>
                    <?php } ?>
                </div>
                <h3 class="sub-title">Soft Skills</h3>
                <div class="chips">
                    <span class="chip">Teamwork</span>
                    <span class="chip">Communication</span>
                    <span class="chip">Problem Solving</span>
                    <span class="chip">Quick Learner</span>
                </div>
            </div>
        </div>
    </section>

    <section id="projects">
        <h2 class="title"><span>04.</span> Projects</h2>
        <div class="projects">
            <?php $n = 1; foreach ($projects as $p) { ?>
            <div class="project">
                <div class="project-top">
                    <span class="project-no"><?php echo str_pad($n++, 2, "0", STR_PAD_LEFT); ?></span>
                </div>
                <h3><?php echo $p[0]; ?></h3>
                <p><?php echo $p[1]; ?></p>
                <div class="chips">
                    <?php foreach (explode(",", $p[2]) as $t) { ?>
                        <span class="chip small"><?php echo trim($t); ?></span>
                    <?php } ?>
                </div>
            </div>
            <?php } ?>
        </div>
    </section>

    <section id="contact">
        <h2 class="title"><span>05.</span> Contact</h2>
        <div class="contact-grid">
            <div class="contact-info">
                <h3>Let's talk!</h3>
                <p>Have an internship, job or project in mind? Send me a message and I will reply as soon as I can.</p>
                <p><b>Email</b><br><a href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a></p>
                <p><b>Phone</b><br><?php echo $phone; ?></p>
                <p><b>Location</b><br><?php echo $location; ?></p>
            </div>

            <form method="post" action="#contact" class="card">
                <?php if ($sent) { ?>
                    <p class="success">Thank you! Your message has been sent.</p>
                <?php } ?>

                <label for="name">Your Name</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($form_name); ?>" required>
                <span class="error"><?php echo $errors["name"] ?? ""; ?></span>

                <label for="email">Your Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($form_email); ?>" required>
                <span class="error"><?php echo $errors["email"] ?? ""; ?></span>

                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" required><?php echo htmlspecialchars($form_message); ?></textarea>
                <span class="error"><?php echo $errors["message"] ?? ""; ?></span>

                <button type="submit" class="btn">Send Message</button>
            </form>
        </div>
    </section>

</main>

<footer>
    <p>Designed and built by <?php echo $name; ?> &copy; <?php echo date("Y"); ?></p>
</footer>

</body>
</html>
