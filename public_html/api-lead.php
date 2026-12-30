<?php
// Prototype lead handler: validates, rate-limits, appends to data/leads.csv (blocked from web by data/.htaccess), optional email.
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/inc/data.php';

function out($ok, $msg, $code = 200) { http_response_code($code); echo json_encode(array('ok' => $ok, 'message' => $msg)); exit; }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(false, 'Method not allowed', 405);
if (!empty($_POST['website'])) out(true, 'Thank you.');

$name = trim((string)($_POST['name'] ?? ''));
$phone = preg_replace('/[^0-9+]/', '', (string)($_POST['phone'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$project = trim((string)($_POST['project'] ?? ''));
if ($name === '' || strlen($name) > 80) out(false, 'Please enter your name.', 422);
if (strlen($phone) < 10 || strlen($phone) > 14) out(false, 'Please enter a valid phone number.', 422);
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) out(false, 'Please enter a valid email.', 422);

$allowed = array_map(function ($p) { return $p['name']; }, $projects);
$allowed = array_merge($allowed, array_map(function ($p) { return $p['name']; }, $otherProjects));
$allowed = array_merge($allowed, array_map(function ($p) { return $p['name']; }, $completedProjects));
$allowed[] = 'Not sure yet';
if (!in_array($project, $allowed, true)) $project = 'Not sure yet';

$dir = __DIR__ . '/data';
if (!is_dir($dir)) mkdir($dir, 0755, true);
$file = $dir . '/leads.csv';
$ip = $_SERVER['REMOTE_ADDR'] ?? '';

$recent = 0;
if (is_file($file)) {
    foreach (file($file, FILE_IGNORE_NEW_LINES) as $line) {
        $r = str_getcsv($line);
        if (isset($r[5]) && $r[5] === $ip && strtotime($r[0]) > time() - 3600) $recent++;
    }
}
if ($recent >= 8) out(false, 'Too many requests. Please call us instead.', 429);

// Prefix cells that start with a formula character so the CSV is safe to open in Excel.
$safe = function ($v) { return preg_match('/^[=+\-@]/', $v) ? "'" . $v : $v; };
$fh = fopen($file, 'a');
flock($fh, LOCK_EX);
fputcsv($fh, array(date('c'), $safe($name), $safe($phone), $safe($email), $project, $ip));
flock($fh, LOCK_UN);
fclose($fh);

if (!empty($cfg['notify_enabled'])) {
    $body = "New Sattva enquiry\nName: $name\nPhone: $phone\nEmail: $email\nProject: $project\n";
    @mail($cfg['notify_email'], 'New Sattva enquiry - ' . $project, $body, 'From: no-reply@arninvest.in');
}
out(true, 'Thank you. We will call you shortly.');
