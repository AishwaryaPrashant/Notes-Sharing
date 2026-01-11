<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: index.php");
include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];

// Fetch file name to delete
$stmt = $conn->prepare("SELECT file FROM notes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$note = $result->fetch_assoc();

if ($note) {
    // Delete file from uploads folder
    $filePath = "uploads/" . $note['file']; 
    if (file_exists($filePath)) unlink($filePath);

    // Delete note from database
    $stmt2 = $conn->prepare("DELETE FROM notes WHERE id = ?");
    $stmt2->bind_param("i", $id);
    $stmt2->execute();
}

header("Location: dashboard.php");
exit();
?>
