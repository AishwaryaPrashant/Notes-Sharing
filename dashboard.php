<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
include 'db.php';
$notesResult = $conn->query("SELECT * FROM notes ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard - Notes Sharing</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'header.php'; ?>

<h2>Welcome, <?= $_SESSION['email']; ?></h2>
<a href="add_note.php">Add New Note</a> | <a href="view_notes.php">View Notes</a> | <a href="logout.php">Logout</a>
<hr>

<h3>All Notes</h3>
<table>
<tr>
    <th>Title</th>
    <th>Faculty</th>
    <th>Semester</th>
    <th>Subject</th>
    <th>File</th>
    <th>Actions</th>
</tr>
<?php while($note = $notesResult->fetch_assoc()): ?>
<tr>
    <td><?= $note['title']; ?></td>
    <td><?= $note['faculty']; ?></td>
    <td><?= $note['semester']; ?></td>
    <td><?= $note['subject']; ?></td>
    <td><a href="uploads/<?= $note['file']; ?>" target="_blank">Download</a></td>
    <td>
        <a href="edit_note.php?id=<?= $note['id']; ?>">Edit</a> |
        <a href="delete_note.php?id=<?= $note['id']; ?>" onclick="return confirm('Delete this note?')">Delete</a>
    </td>
</tr>
<?php include 'footer.php'; ?>

<?php endwhile; ?>
</table>
</body>
</html>
