<?php
require 'config.php';

// Only allow logged-in users
if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);

// Check if post exists and belongs to user
$stmt = $mysqli->prepare("SELECT user_id FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($user_id);

if ($stmt->fetch()) {
    if ($user_id == $_SESSION['user_id']) {
        // Delete the post
        $stmt = $mysqli->prepare("DELETE FROM posts WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}

// Go back to homepage
header("Location: index.php");
exit;