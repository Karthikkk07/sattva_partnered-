<?php
// Local preview only (PHP's built-in server ignores .htaccess): php -S 127.0.0.1:8090 router.php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (preg_match('#^/(inc|data)/|/\.#', $path)) { http_response_code(403); echo 'Forbidden'; return true; }
if ($path === '/' || $path === '') { require __DIR__ . '/public_html/index.php'; return true; }
$f = __DIR__ . '/public_html' . $path;
if (is_file($f) && substr($f, -4) !== '.php') return false;
if (is_file($f)) { chdir(dirname($f)); require $f; return true; }
if (is_file($f . '.php')) { require $f . '.php'; return true; }
http_response_code(404); echo 'Not found'; return true;
