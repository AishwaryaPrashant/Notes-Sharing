<?php
include 'db.php';

// Fetch distinct filters
$faculties = $conn->query("SELECT DISTINCT faculty FROM notes");
$semesters = $conn->query("SELECT DISTINCT semester FROM notes");
$subjects = $conn->query("SELECT DISTINCT subject FROM notes");

$faculty_filter = isset($_GET['faculty']) ? $_GET['faculty'] : '';
$semester_filter = isset($_GET['semester']) ? $_GET['semester'] : '';
$subject_filter = isset($_GET['subject']) ? $_GET['subject'] : '';

$query = "SELECT * FROM notes WHERE 1=1";
$params = [];
$types = "";

if ($faculty_filter != "") { $query .= " AND faculty = ?"; $params[] = $faculty_filter; $types .= "s"; }
if ($semester_filter != "") { $query .= " AND semester = ?"; $params[] = $semester_filter; $types .= "s"; }
if ($subject_filter != "") { $query .= " AND subject = ?"; $params[] = $subject_filter; $types .= "s"; }

$stmt = $conn->prepare($query);
if (!empty($params)) { $stmt->bind_param($types, ...$params); }
$stmt->execute();
$notes = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Notes</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<h2>All Notes</h2>

<div class="container">
<form method="GET">
    <select name="faculty">
        <option value="">--Select Faculty--</option>
        <?php while($row = $faculties->fetch_assoc()): ?>
            <option value="<?= $row['faculty']; ?>" <?= $faculty_filter==$row['faculty']?'selected':''; ?>><?= $row['faculty']; ?></option>
        <?php endwhile; ?>
    </select>
    <select name="semester">
        <option value="">--Select Semester--</option>
        <?php while($row = $semesters->fetch_assoc()): ?>
            <option value="<?= $row['semester']; ?>" <?= $semester_filter==$row['semester']?'selected':''; ?>><?= $row['semester']; ?></option>
        <?php endwhile; ?>
    </select>
    <select name="subject">
        <option value="">--Select Subject--</option>
        <?php while($row = $subjects->fetch_assoc()): ?>
            <option value="<?= $row['subject']; ?>" <?= $subject_filter==$row['subject']?'selected':''; ?>><?= $row['subject']; ?></option>
        <?php endwhile; ?>
    </select>
    <button type="submit">Filter</button>
    <a href="view_notes.php"><button type="button">Reset</button></a>
</form>
</div>

<table>
<tr>
    <th>Title</th>
    <th>Faculty</th>
    <th>Semester</th>
    <th>Subject</th>
    <th>Download</th>
</tr>
<?php if($notes->num_rows > 0): ?>
    <?php while($note = $notes->fetch_assoc()): ?>
        <tr>
            <td><?= $note['title']; ?></td>
            <td><?= $note['faculty']; ?></td>
            <td><?= $note['semester']; ?></td>
            <td><?= $note['subject']; ?></td>
            <td><a href="uploads/<?= $note['file']; ?>" target="_blank">Download</a></td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr><td colspan="5">No notes found.</td></tr>
<?php endif; ?>
</table>
</body>
</html>
