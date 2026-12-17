<?php
// Resume website - Rishika Debnath
// All my details are in this array, so I only have to change them here.

$name     = "Rishika Debnath";
$role     = "Computer Science Student | Full Stack Web Developer";
$tagline  = "I build full stack websites and like turning ideas into things people can actually use.";
$email    = "rishika.cse24@cmrit.ac.in";
$location = "Bengaluru, India";
$college  = "CMR Institute of Technology";
$github   = "https://github.com/ika10101";
$linkedin = "https://www.linkedin.com/in/rishika-debnath-09766731b";
$photo    = "images/profile.jpg";

$about = "I am a Computer Science and Engineering student at CMR Institute of Technology, Bengaluru.
I enjoy building full stack web applications, from the design and front end to the backend, database
and deployment. I have built a gym planner with serverless APIs, a website with a student portal and admin
dashboard for a dance academy, and PHP projects for my web lab. I also enjoy solving DSA problems at
hackathons. I am looking for internships where I can learn and work on real products.";

// course, college, years, extra info
$education = [
    ["B.E. in Computer Science and Engineering", "CMR Institute of Technology, Bengaluru", "2024 - 2028", "Currently in 5th semester"],
];

// skills in groups (no percentages)
$skills = [
    "Languages" => ["HTML", "CSS", "JavaScript", "TypeScript", "PHP", "Python", "Java", "SQL"],
    "Frameworks and Libraries" => ["React", "Next.js", "Tailwind CSS", "Node.js", "Flask"],
    "Backend and Databases" => ["Supabase", "PostgreSQL", "MySQL", "REST APIs", "Serverless Functions"],
    "Tools and Deployment" => ["Git", "GitHub", "Vercel", "XAMPP", "VS Code"],
    "Concepts" => ["Data Structures and Algorithms", "Responsive Design", "Form Validation", "Authentication"],
];

$soft_skills = ["Teamwork", "Communication", "Problem Solving", "Quick Learner"];

// title, description, tech used, link
$projects = [
    [
        "The Fit Journal - Gym Planner",
        "Full stack gym planner with a dashboard, 7 day workout planner, library of 74 exercises, workout log,
        progress charts (drawn with canvas) and a nutrition calculator. Backend is made with Vercel serverless functions.",
        "HTML, CSS, JavaScript, Vercel Serverless, Node.js",
        "https://github.com/ika10101/GYM-PLANNER-FSD-PROJECT-",
    ],
    [
        "Nrithya Dhama - Dance Academy Website",
        "Website for a dance academy with an enquiry form, a student portal and an admin area to manage
        enquiries, students, classes, attendance and announcements. Uses row level security in Supabase.",
        "Next.js, React, TypeScript, Supabase, Tailwind CSS",
        "https://github.com/ika10101/Entrepreneur-project-5sem",
    ],
    [
        "Job Application Portal",
        "Job application form with server side validation in PHP, resume upload, and an admin panel to search,
        filter, change status and export applications as CSV.",
        "PHP, HTML, CSS, Vercel",
        "https://github.com/ika10101/WEB-LAB-PROJECTS",
    ],
    [
        "DSA Hackathon Solutions",
        "Solved 4 problems at the CSE department hackathon: maze with keys and doors (BFS with bitmask),
        closest pair of points (divide and conquer), budget traveller (DP) and exam timetable scheduling (graph colouring).",
        "Python, Java",
        "https://github.com/ika10101/CSE-DEPT-Hackathon-",
    ],
];

// role, organisation, time, what I did
$experience = [
    [
        "Team Member - Team Null-Variance",
        "Smart India Hackathon",
        "2026",
        "Worked with my team on software that generates test reports for non-automatic weighing instruments as per OIML R-76.",
    ],
    [
        "Participant",
        "CSE Department Hackathon, CMRIT",
        "2026",
        "Solved algorithm problems on graphs, dynamic programming and scheduling in Python and Java.",
    ],
];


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
                <p><b>College:</b> <?php echo $college; ?></p>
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
            </div>
        </div>
    </section>

    <section id="skills">
        <h2 class="title"><span>03.</span> Skills</h2>
        <div class="skills-grid">
            <?php foreach ($skills as $group => $list) { ?>
            <div class="card">
                <h3 class="sub-title"><?php echo $group; ?></h3>
                <div class="chips">
                    <?php foreach ($list as $skill) { ?>
                        <span class="chip"><?php echo $skill; ?></span>
                    <?php } ?>
                </div>
            </div>
            <?php } ?>
            <div class="card">
                <h3 class="sub-title">Soft Skills</h3>
                <div class="chips">
                    <?php foreach ($soft_skills as $skill) { ?>
                        <span class="chip"><?php echo $skill; ?></span>
                    <?php } ?>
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
                <a href="<?php echo $p[3]; ?>" target="_blank" class="code-link">View on GitHub &rarr;</a>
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
