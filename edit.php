<?php
require 'config.php';

// Redirect if not logged in
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);

// --- Load the post and verify ownership ---
$stmt = $mysqli->prepare("SELECT * FROM posts WHERE id = ? AND user_id = ?");
$stmt->bind_param('ii', $id, $_SESSION['user_id']);
$stmt->execute();
$res = $stmt->get_result();
$post = $res->fetch_assoc();

if (!$post) {
    die('Post not found or you are not authorized to edit it.');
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
        // --- Update securely ---
        $upd = $mysqli->prepare(
            "UPDATE posts SET title = ?, content = ? WHERE id = ? AND user_id = ?"
        );
        $upd->bind_param('ssii', $title, $content, $id, $_SESSION['user_id']);

        if ($upd->execute()) {
            header('Location: index.php');
            exit;
        } else {
            $error = 'Could not update the post.';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <h1 class="mb-3">Edit Post</h1>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <!-- CSRF token -->
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control"
                   value="<?= htmlspecialchars($post['title']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea name="content" class="form-control" rows="6"
                      required><?= htmlspecialchars($post['content']) ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>
</body>
</html>