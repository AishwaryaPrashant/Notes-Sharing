<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Notes Sharing System</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="header">
    <div class="logo">
        <strong>Notes Sharing System</strong>
    </div>

    <div class="nav">
        <a href="view_notes.php">View Notes</a>

        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="index.php">Login</a>
            <a href="registeration.php">Register</a>
        <?php endif; ?>
    </div>
</div>
