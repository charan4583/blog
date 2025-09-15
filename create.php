<?php
require 'config.php';

// Redirect if not logged in
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // --- CSRF check ---
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die('Invalid CSRF token');
    }

    $title   = trim($_POST['title'] ?? '');
    $content = $_POST['content'] ?? '';

    if ($title === '' || $content === '') {
        $error = 'Please fill in all fields.';
    } else {
        // --- Insert securely ---
        $stmt = $mysqli->prepare(
            "INSERT INTO posts (user_id, title, content) VALUES (?, ?, ?)"
        );
        $stmt->bind_param('iss', $_SESSION['user_id'], $title, $content);

        if ($stmt->execute()) {
            header('Location: index.php');
            exit;
        } else {
            $error = 'Could not create the post.';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <h1 class="mb-3">Create New Post</h1>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <!-- CSRF token -->
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control"
                   value="<?= htmlspecialchars($_POST['title'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea name="content" class="form-control" rows="6"
                      required><?= htmlspecialchars($_POST['content'] ?? '') ?></textarea>
        </div>

        <button type="submit" class="btn btn-success">Publish</button>
    </form>
</body>
</html>