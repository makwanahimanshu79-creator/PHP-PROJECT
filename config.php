<?php
session_start();
$db = new PDO('mysql:host=localhost;dbname=notice_board;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
const CATEGORIES = ['General', 'Exam', 'Event', 'Holiday', 'Placement'];
if (empty($_SESSION['token'])) $_SESSION['token'] = bin2hex(random_bytes(16));

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function check_token() {
    if (!hash_equals($_SESSION['token'], $_POST['token'] ?? '')) exit('Form expired. Go back and reload the page.');
}
function page_top($title) { ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header><a class="brand" href="index.php">College Notice Board</a>
<nav><a href="index.php">Notices</a>
<?php if (!empty($_SESSION['admin'])): ?><a href="admin.php">Manage</a><a href="logout.php">Log out</a>
<?php else: ?><a href="login.php">Admin login</a><?php endif; ?></nav></header>
<main>
<?php }
function page_end() { echo '</main></body></html>'; }
