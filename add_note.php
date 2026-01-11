<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: index.php");
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $faculty = $_POST['faculty'];
    $semester = $_POST['semester'];
    $subject = $_POST['subject'];
    $fileName = $_FILES['file']['name'];
    $target = "uploads/" . basename($fileName);

    if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
        $stmt = $conn->prepare("INSERT INTO notes (title, description, faculty, semester, subject, file) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $title, $description, $faculty, $semester, $subject, $fileName);
        $stmt->execute();
        $success = "Note added successfully!";
    } else { $error = "Failed to upload file."; }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Note</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<h2>Add New Note</h2>
<?php if(!empty($error)) echo "<p class='error'>$error</p>"; ?>
<?php if(!empty($success)) echo "<p class='success'>$success</p>"; ?>
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Note Title" required>
    <textarea name="description" placeholder="Description" required></textarea>
    <input type="text" name="faculty" placeholder="Faculty" required>
    <input type="text" name="semester" placeholder="Semester" required>
    <input type="text" name="subject" placeholder="Subject" required>
    <input type="file" name="file" required>
    <button type="submit">Add Note</button>
</form>
<a href="dashboard.php">Back to Dashboard</a>
</body>
</html>
