<?php
/*
 * Router used ONLY when the site is deployed on Vercel (see vercel.json).
 * Vercel does not run PHP by itself, so every request is sent here, and this
 * file runs the right .php page or serves the right CSS/image file.
 * On XAMPP or a normal PHP host this file is not needed.
 *
 * Locally you can try it with:  php -S localhost:8000 api/index.php
 */
$root = dirname(__DIR__);
$uri  = $_SERVER['REQUEST_URI'] ?? '/';
$path = '/' . ltrim(rawurldecode(parse_url($uri, PHP_URL_PATH) ?? '/'), '/');
$query = parse_url($uri, PHP_URL_QUERY);

function not_found(): void
{
    http_response_code(404);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><title>Not found</title><p style="font-family:sans-serif;padding:2rem">Page not found. <a href="/">Go home</a></p>';
    exit;
}

// Never serve private or internal files.
if (str_contains($path, '..') || str_contains($path, "\0")
    || preg_match('#(^|/)(api|data|\.git)(/|$)#', $path)
    || preg_match('#(^|/)\.[^/]*$#', $path)
    || preg_match('#/(config|lib|security)\.php$#', $path)) {
    not_found();
}

$file = $root . $path;

// Folders: add a trailing slash (so relative links work), then use index.php
if (is_dir($file)) {
    if (!str_ends_with($path, '/')) {
        header('Location: ' . $path . '/' . ($query ? '?' . $query : ''), true, 301);
        exit;
    }
    $file .= 'index.php';
}
if (!is_file($file)) not_found();

$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

if ($ext === 'php') {
    chdir(dirname($file));
    $script = substr($file, strlen($root));
    $_SERVER['SCRIPT_FILENAME'] = $file;
    $_SERVER['SCRIPT_NAME'] = $_SERVER['PHP_SELF'] = $script;
    require $file;
    return;
}

$types = [
    'css' => 'text/css; charset=utf-8', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png',
    'gif' => 'image/gif', 'webp' => 'image/webp', 'svg' => 'image/svg+xml', 'ico' => 'image/x-icon',
    'txt' => 'text/plain; charset=utf-8', 'pdf' => 'application/pdf',
];
if (!isset($types[$ext])) not_found();

header('Content-Type: ' . $types[$ext]);
header('Content-Length: ' . filesize($file));
header('Cache-Control: public, max-age=3600');
header('X-Content-Type-Options: nosniff');
readfile($file);
