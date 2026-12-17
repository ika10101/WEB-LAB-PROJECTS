<?php
/*
 * Small helpers that work without PHP sessions, so the site runs the same on
 * XAMPP, any PHP host and serverless hosts like Vercel (where each request may
 * be handled by a different server).
 *
 * - CSRF tokens and the admin login cookie are signed with HMAC.
 * - Data is saved in ./data, or in the system temp folder when ./data is read-only.
 */

function app_secret(string $password): string
{
    $env = getenv('APP_SECRET');
    return $env !== false && $env !== '' ? $env : hash('sha256', 'web-lab|' . $password . '|' . __FILE__);
}

function sign(string $value, string $secret): string
{
    return hash_hmac('sha256', $value, $secret);
}

/** A form token valid for 2 hours. */
function csrf_token(string $secret): string
{
    $t = (string)time();
    return $t . '.' . sign('csrf|' . $t, $secret);
}

function csrf_ok(?string $token, string $secret): bool
{
    if (!$token || !str_contains($token, '.')) return false;
    [$t, $sig] = explode('.', $token, 2);
    return ctype_digit($t) && time() - (int)$t < 7200 && hash_equals(sign('csrf|' . $t, $secret), $sig);
}

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
}

/** Log in: set a signed cookie that lasts 8 hours. */
function login_set(string $name, string $secret): void
{
    $exp = time() + 8 * 3600;
    setcookie($name, $exp . '.' . sign($name . '|' . $exp, $secret), [
        'expires' => $exp, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax', 'secure' => is_https(),
    ]);
}

function login_check(string $name, string $secret): bool
{
    $c = $_COOKIE[$name] ?? '';
    if (!str_contains($c, '.')) return false;
    [$exp, $sig] = explode('.', $c, 2);
    return ctype_digit($exp) && (int)$exp > time() && hash_equals(sign($name . '|' . $exp, $secret), $sig);
}

function login_clear(string $name): void
{
    setcookie($name, '', ['expires' => 1, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax', 'secure' => is_https()]);
}

/**
 * Folder for saved data: ./data if the server lets us write there,
 * otherwise a folder in the system temp directory (e.g. on Vercel).
 */
function data_dir(string $siteDir, string $name): string
{
    $dir = $siteDir . '/data';
    if (is_dir($dir) && is_writable($dir)) return $dir;
    $tmp = rtrim(sys_get_temp_dir(), '/\\') . '/' . $name;
    if (!is_dir($tmp)) @mkdir($tmp, 0775, true);
    return $tmp;
}

/** True when data is only kept in the temp folder (it can be lost). */
function data_is_temporary(string $siteDir): bool
{
    return !(is_dir($siteDir . '/data') && is_writable($siteDir . '/data'));
}
