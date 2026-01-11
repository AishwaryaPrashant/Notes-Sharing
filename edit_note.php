<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: index.php");
include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];

// Fetch existing note
$stmt = $conn->prepare("SELECT * FROM notes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$note = $result->fetch_assoc();

if (!$note) {
    header("Location: dashboard.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $faculty = $_POST['faculty'];
    $semester = $_POST['semester'];
    $subject = $_POST['subject'];

    $fileName = $note['file']; // Keep existing file if no new upload
    if (isset($_FILES['file']) && $_FILES['file']['name'] != '') {
        $fileName = $_FILES['file']['name'];
        $target = "uploads/" . basename($fileName);
        if (!move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
            $error = "Failed to upload new file.";
        }
    }

    if (empty($error)) {
        $stmt = $conn->prepare("UPDATE notes SET title=?, description=?, faculty=?, semester=?, subject=?, file=? WHERE id=?");
        $stmt->bind_param("ssssssi", $title, $description, $faculty, $semester, $subject, $fileName, $id);
        $stmt->execute();
        $success = "Note updated successfully!";
        // Refresh note data
        $stmt2 = $conn->prepare("SELECT * FROM notes WHERE id = ?");
        $stmt2->bind_param("i", $id);
        $stmt2->execute();
        $note = $stmt2->get_result()->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Note</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<h2>Edit Note</h2>
<?php if(!empty($error)) echo "<p class='error'>$error</p>"; ?>
<?php if(!empty($success)) echo "<p class='success'>$success</p>"; ?>
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" value="<?= $note['title']; ?>" required>
    <textarea name="description" required><?= $note['description']; ?></textarea>
    <input type="text" name="faculty" value="<?= $note['faculty']; ?>" required>
    <input type="text" name="semester" value="<?= $note['semester']; ?>" required>
    <input type="text" name="subject" value="<?= $note['subject']; ?>" required>
    <p>Current File: <a href="uploads/<?= $note['file']; ?>" target="_blank"><?= $note['file']; ?></a></p>
    <input type="file" name="file">
    <button type="submit">Update Note</button>
</form>
<a href="dashboard.php">Back to Dashboard</a>
</body>
</html>
