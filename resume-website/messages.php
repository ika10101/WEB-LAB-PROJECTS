<?php
// page to read the messages from the contact form
// change the password before uploading the site!
$password = "change-me";

// login is saved in a cookie (sessions don't work on vercel)
$cookie_value = hash("sha256", "resume-messages-" . $password);

if (isset($_GET["logout"])) {
    setcookie("messages_login", "", time() - 3600, "/");
    header("Location: messages.php");
    exit;
}

$wrong = false;
if (isset($_POST["password"])) {
    if ($_POST["password"] === $password) {
        setcookie("messages_login", $cookie_value, time() + 3600 * 8, "/", "", false, true);
        header("Location: messages.php");
        exit;
    }
    $wrong = true;
}

$logged_in = isset($_COOKIE["messages_login"]) && $_COOKIE["messages_login"] === $cookie_value;

// read the saved messages
$messages = [];
$file = __DIR__ . "/data/messages.php";
if (!is_writable(__DIR__ . "/data")) {
    $file = sys_get_temp_dir() . "/resume-data/messages.php";
}
if ($logged_in && file_exists($file)) {
    $f = fopen($file, "r");
    fgets($f); // skip the first line
    while (($row = fgetcsv($f, null, ",", "\"", "")) !== false) {
        $messages[] = $row;
    }
    fclose($f);
    $messages = array_reverse($messages); // newest first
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
    <title>Messages</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- css is added straight into the page so it loads on every server -->
    <style><?php include __DIR__ . "/style.css"; ?></style>
</head>
<body>
<nav>
    <div class="nav-inner">
        <a href="index.php" class="logo">Messages<span>.</span></a>
        <div class="links">
            <a href="index.php">Back to resume</a>
            <?php if ($logged_in) { ?><a href="?logout=1" class="nav-btn">Logout</a><?php } ?>
        </div>
    </div>
</nav>

<main>
<?php if (!$logged_in) { ?>
    <section>
        <h2 class="title">Login</h2>
        <form method="post" class="card" style="max-width: 420px">
            <?php if ($wrong) { ?><p class="error">Wrong password</p><?php } ?>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            <button type="submit" class="btn">Login</button>
        </form>
    </section>
<?php } else { ?>
    <section>
        <h2 class="title">Messages (<?php echo count($messages); ?>)</h2>
        <?php if (count($messages) == 0) { ?>
            <p>No messages yet.</p>
        <?php } ?>
        <div class="timeline">
        <?php foreach ($messages as $m) { ?>
            <div class="timeline-item">
                <span class="year"><?php echo $m[0]; ?></span>
                <h4><?php echo htmlspecialchars($m[1]); ?></h4>
                <p><a href="mailto:<?php echo htmlspecialchars($m[2]); ?>"><?php echo htmlspecialchars($m[2]); ?></a></p>
                <p style="color: var(--text)"><?php echo nl2br(htmlspecialchars($m[3])); ?></p>
            </div>
        <?php } ?>
        </div>
    </section>
<?php } ?>
</main>
</body>
</html>
