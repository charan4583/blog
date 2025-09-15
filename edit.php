<?php
require 'config.php';

// Only allow logged-in users
if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);

// Fetch the post
$stmt = $mysqli->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
    die("⚠ Post not found.");
}

// Check if current user owns the post
if ($post['user_id'] != $_SESSION['user_id']) {
    die("⚠ You are not allowed to edit this post.");
}

// If form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if ($title == '' || $content == '') {
        $error = "⚠ Please fill all fields.";
    } else {
        $stmt = $mysqli->prepare("UPDATE posts SET title=?, content=? WHERE id=?");
        $stmt->bind_param("ssi", $title, $content, $id);
        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $error = "⚠ Could not update post.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
</head>
<body>
    <h2>Edit Post</h2>

    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="post">
        <label>Title:</label><br>
        <input name="title" value="<?= htmlspecialchars($post['title']) ?>" required><br><br>

        <label>Content:</label><br>
        <textarea name="content" rows="5" cols="50" required><?= htmlspecialchars($post['content']) ?></textarea><br><br>

        <button type="submit">Update Post</button>
    </form>

    <p><a href="index.php">Back to Home</a></p>
</body>
</html>