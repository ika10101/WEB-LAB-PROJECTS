<?php
// This file is only for Vercel.
// Vercel can't run .php files directly (it just downloads them), so vercel.json
// sends every request here and this file opens the correct page.
// On XAMPP this file is not used.

$root = dirname(__DIR__);
$url  = urldecode(parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH));

// don't let people open private files
if (strpos($url, "..") !== false
    || preg_match("#/(api|data|uploads)(/|$)#", $url)
    || preg_match("#/functions\.php$#", $url)
    || preg_match("#/\.#", $url)) {
    http_response_code(404);
    echo "Page not found";
    exit;
}

$file = $root . $url;

// folder -> open its index.php
if (is_dir($file)) {
    if (substr($url, -1) != "/") {
        header("Location: " . $url . "/");
        exit;
    }
    $file = $file . "index.php";
}

if (!file_exists($file)) {
    http_response_code(404);
    echo "Page not found";
    exit;
}

$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

// run php pages
if ($ext == "php") {
    chdir(dirname($file));
    require $file;
    exit;
}

// css and images
$types = [
    "css" => "text/css",
    "jpg" => "image/jpeg",
    "jpeg" => "image/jpeg",
    "png" => "image/png",
    "gif" => "image/gif",
    "webp" => "image/webp",
    "svg" => "image/svg+xml",
    "ico" => "image/x-icon",
];
if (!isset($types[$ext])) {
    http_response_code(404);
    echo "Page not found";
    exit;
}
header("Content-Type: " . $types[$ext]);
readfile($file);
