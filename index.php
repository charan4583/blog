<?php
require 'config.php';

// Fetch posts with username of author
$result = $mysqli->query("
    SELECT posts.*, users.username 
    FROM posts 
    JOIN users ON posts.user_id = users.id 
    ORDER BY posts.id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Blog</title>
</head>
<body>
    <h1>Welcome to My Blog</h1>

    <!-- Show menu depending on login -->
    <?php if (!empty($_SESSION['username'])): ?>
        <p>
            Hello, <b><?= htmlspecialchars($_SESSION['username']) ?></b> |
            <a href="create.php">Add Post</a> |
            <a href="logout.php">Logout</a>
        </p>
    <?php else: ?>
        <p>
            <a href="login.php">Login</a> |
            <a href="register.php">Register</a>
        </p>
    <?php endif; ?>

    <h2>All Posts</h2>
    <?php while ($row = $result->fetch_assoc()): ?>
        <div style="border:1px solid #ccc; padding:10px; margin:10px 0;">
            <h3><?= htmlspecialchars($row['title']) ?></h3>
            <p><?= nl2br(htmlspecialchars($row['content'])) ?></p>
            <small>By <?= htmlspecialchars($row['username']) ?> on <?= $row['created_at'] ?></small>
            <br>
            <!-- Show edit/delete only for the post owner -->
            <?php if (!empty($_SESSION['user_id']) && $_SESSION['user_id'] == $row['user_id']): ?>
                <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
                <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this post?');">Delete</a>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
</body>
</html>