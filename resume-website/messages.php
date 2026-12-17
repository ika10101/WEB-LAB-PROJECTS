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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
    <span class="logo">Messages</span>
    <a href="index.php">Back to resume</a>
    <?php if ($logged_in) { ?><a href="?logout=1">Logout</a><?php } ?>
</nav>

<div class="container">
<?php if (!$logged_in) { ?>
    <section>
        <h2>Login</h2>
        <form method="post">
            <?php if ($wrong) { ?><p class="error">Wrong password</p><?php } ?>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            <button type="submit">Login</button>
        </form>
    </section>
<?php } else { ?>
    <section>
        <h2>Messages (<?php echo count($messages); ?>)</h2>
        <?php if (count($messages) == 0) { ?>
            <p>No messages yet.</p>
        <?php } ?>
        <?php foreach ($messages as $m) { ?>
            <div class="job">
                <h3><?php echo htmlspecialchars($m[1]); ?></h3>
                <p class="small"><?php echo htmlspecialchars($m[2]); ?> | <?php echo $m[0]; ?></p>
                <p><?php echo nl2br(htmlspecialchars($m[3])); ?></p>
            </div>
        <?php } ?>
    </section>
<?php } ?>
</div>
</body>
</html>
