<?php
include 'db.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $newPassword = $_POST['password'];
    $confirm = $_POST['confirm'];

    if ($newPassword !== $confirm) {
        $message = "Passwords do not match!";
    } else {
        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE users SET password=? WHERE email=?");
        $stmt->bind_param("ss", $hashed, $email);

        if ($stmt->execute() && $stmt->affected_rows > 0) {
            $message = "Password reset successful. <a href='index.php'>Login</a>";
        } else {
            $message = "Email not found!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">
    <h2>Forgot Password</h2>

    <?php if ($message) echo "<p class='info'>$message</p>"; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Registered Email" required>
        <input type="password" name="password" placeholder="New Password" required>
        <input type="password" name="confirm" placeholder="Confirm Password" required>
        <button type="submit">Reset Password</button>
    </form>

    <p><a href="index.php">Back to Login</a></p>
</div>

</body>
</html>
