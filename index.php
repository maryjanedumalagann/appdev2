<?php
require 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php

$stmt = $pdo->query("SELECT * FROM students");
$students = $stmt->fetchAll();
?>

<script>
function deleteRecord(id) {
    const confirmDelete = confirm("Are you sure you want to delete this record?");

    if(confirmDelete) {
        window.location.href = 'delete.php?id=' + id;
    }
}
</script>

<h1>Student List</h1>
<p><a href="create.php">Add New Student</a></p>
<table border="1">
    <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Actions</th>
    </tr>
    <?php foreach ($students as $s): ?>
    <tr>
        <td><?= $s['id'] ?></td>
        <td><?= htmlspecialchars($s['name']) ?></td>
        <td><?= htmlspecialchars($s['email']) ?></td>
        <td><?= htmlspecialchars($s['course']) ?></td>
        <td>
            <a href="edit.php?id=<?= $s['id'] ?>">Edit</a>
            <a href="#" onclick="deleteRecord(<?= $s['id'] ?>); return false;">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>