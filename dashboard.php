<?php
require 'config.php';

// Protected page: only logged-in users can see this.
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $conn->prepare('SELECT name, email, created_at FROM users WHERE id = ?');
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard | PHP Authentication System</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="card">
    <h1>Hello, <?= e($user['name']) ?> 👋</h1>
    <p class="subtitle">You are logged in securely.</p>
    <div class="info">
        <p><strong>Email:</strong> <?= e($user['email']) ?></p>
        <p><strong>Account created:</strong> <?= e($user['created_at']) ?></p>
    </div>
    <a class="button" href="logout.php">Logout</a>
</div>
</body>
</html>
