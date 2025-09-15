<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'config.php';

// ----- Search & Pagination Settings -----
$limit  = 5;
$page   = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;
$keyword = trim($_GET['q'] ?? '');

$limit  = (int)$limit;
$offset = (int)$offset;

// ----- Build Query -----
if ($keyword !== '') {
    $sql = "SELECT posts.*, user.username
            FROM posts
            JOIN user ON posts.user_id = user.id
            WHERE posts.title   LIKE CONCAT('%', ?, '%')
               OR posts.content LIKE CONCAT('%', ?, '%')
            ORDER BY posts.id DESC
            LIMIT $limit OFFSET $offset";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('ss', $keyword, $keyword);
    $stmt->execute();
    $result = $stmt->get_result();

    $countStmt = $mysqli->prepare(
        "SELECT COUNT(*)
         FROM posts
         WHERE title LIKE CONCAT('%', ?, '%')
            OR content LIKE CONCAT('%', ?, '%')"
    );
    $countStmt->bind_param('ss', $keyword, $keyword);
    $countStmt->execute();
    $total = $countStmt->get_result()->fetch_row()[0];
} else {
    $sql = "SELECT posts.*, user.username
            FROM posts
            JOIN user ON posts.user_id = user.id
            ORDER BY posts.id DESC
            LIMIT $limit OFFSET $offset";
    $result = $mysqli->query($sql);

    $total = $mysqli->query("SELECT COUNT(*) FROM posts")->fetch_row()[0];
}

$totalPages = (int)ceil($total / $limit);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Blog</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

    <h1 class="mb-3">Welcome to My Blog</h1>

    <!-- Search Form -->
    <form method="get" action="" class="mb-4">
        <div class="input-group">
            <input type="text" name="q" class="form-control"
                   placeholder="Search posts"
                   value="<?php echo htmlspecialchars($keyword); ?>">
            <button class="btn btn-primary" type="submit">Search</button>
        </div>
    </form>

    <!-- Menu depending on login -->
    <?php if (!empty($_SESSION['username'])): ?>
        <p>
            Hello, <b><?= htmlspecialchars($_SESSION['username']) ?></b> |
            <a href="create.php" class="btn btn-sm btn-success">Add Post</a> |
            <a href="logout.php" class="btn btn-sm btn-secondary">Logout</a>
        </p>
    <?php else: ?>
        <p>
            <a href="login.php" class="btn btn-sm btn-primary">Login</a>
            <a href="register.php" class="btn btn-sm btn-outline-primary">Register</a>
        </p>
    <?php endif; ?>

    <h2>All Posts</h2>

    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="card mb-3">
            <div class="card-body">
                <h3 class="card-title"><?= htmlspecialchars($row['title']) ?></h3>
                <p class="card-text"><?= nl2br(htmlspecialchars($row['content'])) ?></p>
                <small class="text-muted">
                    By <?= htmlspecialchars($row['username']) ?>
                    on <?= $row['created_at'] ?>
                </small>
                <?php if (!empty($_SESSION['user_id']) && $_SESSION['user_id'] == $row['user_id']): ?>
                    <div class="mt-2">
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <!-- Secure delete form -->
                        <form method="post" action="delete.php"
                              style="display:inline;" onsubmit="return confirm('Delete this post?');">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endwhile; ?>

    <!-- Pagination Links -->
    <?php if ($totalPages > 1): ?>
        <nav>
            <ul class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
                        <a class="page-link"
                           href="?page=<?= $i ?>&q=<?= urlencode($keyword) ?>">
                           <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>

</body>
</html>