<?php
require 'config.php';

// Only allow logged-in users
if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// If form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if ($title == '' || $content == '') {
        $error = "⚠ Please fill all fields.";
    } else {
        $stmt = $mysqli->prepare("INSERT INTO posts (title, content, user_id) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $title, $content, $_SESSION['user_id']);
        if ($stmt->execute()) {
            header("Location: index.php"); // back to homepage
            exit;
        } else {
            $error = "⚠ Could not save post.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Post</title>
</head>
<body>
    <h2>Add New Post</h2>

    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="post">
        <label>Title:</label><br>
        <input name="title" required><br><br>

        <label>Content:</label><br>
        <textarea name="content" rows="5" cols="50" required></textarea><br><br>

        <button type="submit">Save Post</button>
    </form>

    <p><a href="index.php">Back to Home</a></p>
</body>
</html>