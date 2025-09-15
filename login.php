<?php
require 'config.php'; // include database connection

// If form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Find user in DB
    $stmt = $mysqli->prepare("SELECT id, password FROM users WHERE username = ?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $stmt->bind_result($id, $hash);

    if ($stmt->fetch()) {
        // Verify password
        if (password_verify($password, $hash)) {
            // Save session
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $username;

            header("Location: index.php"); // go to home
            exit;
        } else {
            $error = "⚠ Invalid password.";
        }
    } else {
        $error = "⚠ Username not found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h2>User Login</h2>

    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="post">
        <label>Username:</label><br>
        <input name="username" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>

    <p>No account? <a href="register.php">Register here</a></p>
</body>
</html>