<?php
// Resume website - Rishika Debnath
// All my details are in this array, so I only have to change them here.

$name     = "Rishika Debnath";
$role     = "Computer Science Student | Software Development and AI";
$tagline  = "Exploring software development and AI, motivated by hands-on projects, continuous learning and real-world impact.";
$email    = "rishika.cse24@cmrit.ac.in";
$location = "Bengaluru, India";
$college  = "CMR Institute of Technology";
$github   = "https://github.com/ika10101";
$linkedin = "https://www.linkedin.com/in/rishika-debnath-09766731b";
$photo    = "images/profile.jpg";

$about = "I am a Computer Science student at CMR Institute of Technology, Bengaluru, exploring software
development and AI. I am the Treasurer of IEEE Women in Engineering CMRIT and Secretary of ACE Club CMRIT.
I enjoy building full stack web applications, from the front end to the backend, database and deployment,
and I have also worked with C++, Rust, machine learning and AWS. I was a National Finalist at PackEdge,
Techfest IIT Bombay, and I believe in continuous learning while building practical and impactful solutions. I am open to
internships and roles in Bengaluru (on-site, hybrid or remote).";

// course, college, years, extra info
$education = [
    ["Bachelor of Technology (B.Tech), Computer Science", "CMR Institute of Technology, Bengaluru", "Sep 2024 - Aug 2028", "Currently in 5th semester"],
];

// skills in groups (no percentages)
$skills = [
    "Languages" => ["C++", "Python", "Java", "JavaScript", "TypeScript", "Rust", "PHP", "SQL", "HTML", "CSS"],
    "Frameworks and Libraries" => ["ReactJS", "Next.js", "FastAPI", "Node.js", "Flask", "Tailwind CSS", "Plotly.js"],
    "Data and Machine Learning" => ["NumPy", "Pandas", "scikit-learn", "TF-IDF", "Data Visualisation"],
    "Databases" => ["PostgreSQL", "Supabase", "MySQL"],
    "Cloud and Tools" => ["AWS EC2", "Vercel", "Git", "GitHub", "Linux", "XAMPP", "VS Code"],
    "Concepts" => ["Data Structures and Algorithms", "Machine Learning", "REST APIs", "Socket Programming", "Responsive Design"],
];

$soft_skills = ["Leadership", "Teamwork", "Communication", "Problem Solving", "Quick Learner"];

// title, description, tech used, link (can be empty), small badge (can be empty)
$projects = [
    [
        "NAWI Test Report Automation System",
        "Team project to automate test reports for Non-Automatic Weighing Instruments as per the OIML R76 legal
        metrology standard. Built the React frontend and the compliance calculations that decide whether a
        weighing scale passes or fails.",
        "ReactJS, FastAPI, PostgreSQL, NumPy, Pandas",
        "https://github.com/danpaul2/Null-Variance_SIH",
        "SIH 2026",
    ],
    [
        "Gravitational N-Body Particle Simulation",
        "Simulated gravitational interaction between particles in C++ with a web canvas visualizer supporting play,
        pause and timeline scrubbing. Deployed on AWS EC2: ported Windows socket code to POSIX and configured
        Security Groups and server bind addresses.",
        "C++, JavaScript, AWS EC2",
        "",
        "",
    ],
    [
        "Stock Analytics Engine",
        "Command-line tool with fetch, analyse, render and run commands computing SMA, EMA, Bollinger Bands,
        RSI and MACD.",
        "Rust, Clap, Plotly.js",
        "",
        "",
    ],
    [
        "Fake News Detection",
        "ML pipeline with TF-IDF features comparing four classifiers, plus an interactive dashboard with a
        live predictor.",
        "Python, scikit-learn, HTML, JavaScript",
        "",
        "",
    ],
    [
        "Git Simulator - Interactive Learning Tool",
        "Browser-based Git simulator with a live SVG commit graph and 13 guided lessons for beginners.",
        "HTML, JavaScript, SVG",
        "",
        "",
    ],
    [
        "The Fit Journal - Gym Planner",
        "Full stack gym planner with a dashboard, 7 day workout planner, library of 74 exercises, workout log,
        progress charts and a nutrition calculator. Backend is made with Vercel serverless functions.",
        "HTML, CSS, JavaScript, Vercel Serverless",
        "https://github.com/ika10101/GYM-PLANNER-FSD-PROJECT-",
        "",
    ],
    [
        "Nrithya Dhama - Dance Academy Website",
        "Website for a dance academy with an enquiry form, a student portal and an admin area to manage
        enquiries, students, classes, attendance and announcements.",
        "Next.js, React, TypeScript, Supabase, Tailwind CSS",
        "https://github.com/ika10101/Entrepreneur-project-5sem",
        "",
    ],
];

// achievements and hackathons: title, event, highlight it or not
$achievements = [
    ["National Finalist", "PackEdge, Techfest, IIT Bombay", true],
    ["Participant", "Aarohan, Techfest, IIT Bombay", false],
    ["Participant", "Smart India Hackathon (SIH) 2026 - NAWI Test Report Automation System", false],
    ["Participant", "InnovateX and InsightX, NextGen Convergence", false],
    ["Participant", "CSE Department Hackathon, CMR Institute of Technology", false],
];

// role, organisation, time, what I did (can be left empty)
$experience = [
    [
        "Treasurer",
        "IEEE WIE Society - CMR Institute of Technology, Bengaluru",
        "Nov 2026 - Present",
        "",
    ],
    [
        "Secretary",
        "ACE Club - CMR Institute of Technology, Bengaluru",
        "Jul 2026 - Present",
        "",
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
            <a href="#achievements">Achievements</a>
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
        <h2 class="title"><span>02.</span> Education &amp; Leadership</h2>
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
                <h3 class="sub-title">Leadership and Activities</h3>
                <div class="timeline">
                    <?php foreach ($experience as $e) { ?>
                    <div class="timeline-item">
                        <span class="year"><?php echo $e[2]; ?></span>
                        <h4><?php echo $e[0]; ?></h4>
                        <p><?php echo $e[1]; ?></p>
                        <?php if ($e[3] != "") { ?><p class="desc"><?php echo $e[3]; ?></p><?php } ?>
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
                <?php if ($p[4] != "") { ?><span class="badge"><?php echo $p[4]; ?></span><?php } ?>
                <p><?php echo $p[1]; ?></p>
                <div class="chips">
                    <?php foreach (explode(",", $p[2]) as $t) { ?>
                        <span class="chip small"><?php echo trim($t); ?></span>
                    <?php } ?>
                </div>
                <?php if ($p[3] != "") { ?>
                    <a href="<?php echo $p[3]; ?>" target="_blank" class="code-link">View on GitHub &rarr;</a>
                <?php } ?>
            </div>
            <?php } ?>
        </div>
    </section>

    <section id="achievements">
        <h2 class="title"><span>05.</span> Achievements &amp; Hackathons</h2>
        <div class="achievements">
            <?php foreach ($achievements as $a) { ?>
            <div class="achievement<?php echo $a[2] ? " highlight" : ""; ?>">
                <span class="trophy"><?php echo $a[2] ? "&#9733;" : "&#10022;"; ?></span>
                <div>
                    <h4><?php echo $a[0]; ?></h4>
                    <p><?php echo $a[1]; ?></p>
                </div>
            </div>
            <?php } ?>
        </div>
    </section>

    <section id="contact">
        <h2 class="title"><span>06.</span> Contact</h2>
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
