<?php
require 'config.php';

// Must be logged in
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Invalid request method.');
}

// CSRF protection
if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
    die('Invalid CSRF token.');
}

$id = (int)($_POST['id'] ?? 0);

// Delete only if the current user owns the post
$stmt = $mysqli->prepare("DELETE FROM posts WHERE id = ? AND user_id = ?");
$stmt->bind_param('ii', $id, $_SESSION['user_id']);
$stmt->execute();

header('Location: index.php');
exit;