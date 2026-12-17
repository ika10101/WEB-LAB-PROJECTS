<?php
// Admin page - see all applications
include "functions.php";

// logout
if (isset($_GET["logout"])) {
    setcookie("job_admin", "", time() - 3600, "/");
    header("Location: admin.php");
    exit;
}

// login
$wrong_password = false;
if (isset($_POST["password"])) {
    if ($_POST["password"] === $admin_password) {
        setcookie("job_admin", admin_cookie_value(), time() + 3600 * 8, "/", "", false, true);
        header("Location: admin.php");
        exit;
    }
    $wrong_password = true;
}

if (is_admin()) {
    $applications = get_applications();

    // download a resume
    if (isset($_GET["resume"])) {
        foreach ($applications as $app) {
            if ($app["id"] == $_GET["resume"]) {
                $path = upload_folder() . "/" . basename($app["resume_file"]);
                if (file_exists($path)) {
                    header("Content-Type: application/octet-stream");
                    header("Content-Disposition: attachment; filename=\"" . str_replace('"', "", $app["resume_name"]) . "\"");
                    readfile($path);
                    exit;
                }
            }
        }
        echo "File not found";
        exit;
    }

    // download everything as a csv file (opens in excel)
    if (isset($_GET["export"])) {
        header("Content-Type: text/csv");
        header("Content-Disposition: attachment; filename=\"applications.csv\"");
        $out = fopen("php://output", "w");
        fputcsv($out, $columns, ",", "\"", "");
        foreach ($applications as $app) {
            fputcsv($out, $app, ",", "\"", "");
        }
        exit;
    }

    // change status or delete
    if (isset($_POST["id"])) {
        foreach ($applications as $i => $app) {
            if ($app["id"] == $_POST["id"]) {
                if (isset($_POST["delete"])) {
                    @unlink(upload_folder() . "/" . basename($app["resume_file"]));
                    unset($applications[$i]);
                } elseif (in_array($_POST["status"], $statuses)) {
                    $applications[$i]["status"] = $_POST["status"];
                }
            }
        }
        save_applications($applications);
        header("Location: admin.php");
        exit;
    }

    // search and filter
    $search = trim($_GET["search"] ?? "");
    $filter = $_GET["position"] ?? "";
    $shown = [];
    foreach (array_reverse($applications) as $app) {
        if ($filter != "" && $app["position"] != $filter) {
            continue;
        }
        if ($search != "" && stripos($app["name"] . " " . $app["email"] . " " . $app["city"], $search) === false) {
            continue;
        }
        $shown[] = $app;
    }

    // one application opened in detail
    $view = null;
    if (isset($_GET["view"])) {
        foreach ($applications as $app) {
            if ($app["id"] == $_GET["view"]) {
                $view = $app;
            }
        }
    }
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
    <title>Admin - Job Applications</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- css is added straight into the page so it loads on every server -->
    <style><?php include __DIR__ . "/style.css"; ?></style>
</head>
<body>

<div class="header">
    <h1>Admin Panel</h1>
    <?php if (is_admin()) { ?>
        <p><a href="index.php">Form</a> | <a href="?export=1">Download CSV</a> | <a href="?logout=1">Logout</a></p>
    <?php } ?>
</div>

<div class="box wide">

<?php if (!is_admin()) { ?>

    <form method="post" class="login">
        <h2>Login</h2>
        <?php if ($wrong_password) { ?><p class="error-box">Wrong password!</p><?php } ?>
        <label for="password">Password</label>
        <input type="password" id="password" name="password">
        <button type="submit">Login</button>
    </form>

<?php } elseif ($view) { ?>

    <p><a href="admin.php">&laquo; Back to list</a></p>
    <h2><?php echo e($view["name"]); ?> <span class="status <?php echo strtolower($view["status"]); ?>"><?php echo $view["status"]; ?></span></h2>
    <table class="details">
        <?php
        $labels = ["id" => "Application ID", "date" => "Applied on", "email" => "Email", "phone" => "Phone",
                   "dob" => "Date of birth", "gender" => "Gender", "city" => "City", "position" => "Position",
                   "job_type" => "Job type", "experience" => "Experience (years)", "qualification" => "Qualification",
                   "college" => "College", "skills" => "Skills"];
        foreach ($labels as $key => $label) { ?>
            <tr><th><?php echo $label; ?></th><td><?php echo e($view[$key]); ?></td></tr>
        <?php } ?>
        <tr><th>Resume</th><td><a href="?resume=<?php echo e($view["id"]); ?>"><?php echo e($view["resume_name"]); ?></a></td></tr>
        <tr><th>Cover letter</th><td><?php echo nl2br(e($view["cover_letter"])); ?></td></tr>
    </table>

    <form method="post" class="small-form">
        <input type="hidden" name="id" value="<?php echo e($view["id"]); ?>">
        <label for="status">Change status:</label>
        <select id="status" name="status">
            <?php foreach ($statuses as $s) { ?>
                <option <?php echo $s == $view["status"] ? "selected" : ""; ?>><?php echo $s; ?></option>
            <?php } ?>
        </select>
        <button type="submit">Save</button>
    </form>

    <form method="post" class="small-form">
        <input type="hidden" name="id" value="<?php echo e($view["id"]); ?>">
        <label class="inline"><input type="checkbox" name="delete" required> Yes, delete this application</label>
        <button type="submit" class="red">Delete</button>
    </form>

<?php } else { ?>

    <?php if (data_is_temporary()) { ?>
        <p class="error-box">Note: this server (like Vercel) can't save files permanently, so applications may disappear after some time.</p>
    <?php } ?>

    <form method="get" class="small-form">
        <input type="text" name="search" placeholder="Search name, email or city" value="<?php echo e($search); ?>">
        <select name="position">
            <option value="">All positions</option>
            <?php foreach ($positions as $p) { ?>
                <option <?php echo $p == $filter ? "selected" : ""; ?>><?php echo $p; ?></option>
            <?php } ?>
        </select>
        <button type="submit">Search</button>
        <a href="admin.php">Clear</a>
    </form>

    <div class="counts">
        <div class="count-box"><b><?php echo count($applications); ?></b>Total</div>
        <?php foreach ($statuses as $s) {
            $c = 0;
            foreach ($applications as $app) {
                if ($app["status"] == $s) $c++;
            } ?>
            <div class="count-box"><b><?php echo $c; ?></b><?php echo $s; ?></div>
        <?php } ?>
    </div>

    <p class="showing">Showing <?php echo count($shown); ?> of <?php echo count($applications); ?> applications</p>

    <?php if (count($shown) == 0) { ?>
        <p>No applications found.</p>
    <?php } else { ?>
        <div class="table-scroll">
        <table>
            <tr>
                <th>ID</th>
                <th>Date</th>
                <th>Name</th>
                <th>Position</th>
                <th>Experience</th>
                <th>City</th>
                <th>Status</th>
                <th>Resume</th>
            </tr>
            <?php foreach ($shown as $app) { ?>
            <tr>
                <td><?php echo e($app["id"]); ?></td>
                <td><?php echo e($app["date"]); ?></td>
                <td><a href="?view=<?php echo e($app["id"]); ?>"><?php echo e($app["name"]); ?></a></td>
                <td><?php echo e($app["position"]); ?></td>
                <td><?php echo e($app["experience"]); ?> yrs</td>
                <td><?php echo e($app["city"]); ?></td>
                <td><span class="status <?php echo strtolower($app["status"]); ?>"><?php echo $app["status"]; ?></span></td>
                <td><a href="?resume=<?php echo e($app["id"]); ?>">Download</a></td>
            </tr>
            <?php } ?>
        </table>
        </div>
    <?php } ?>

<?php } ?>

</div>
</body>
</html>
