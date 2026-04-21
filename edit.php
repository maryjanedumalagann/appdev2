<?php
require_once __DIR__ . '/bootstrap.php';

$id = getIntQueryParam('id');
if ($id === null || $id < 1) {
    http_response_code(400);
    exit('Invalid student ID.');
}

$stmt = $pdo->prepare('SELECT id, name, email, course FROM students WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$student = $stmt->fetch();

if (!$student) {
    http_response_code(404);
    exit('Student not found.');
}

$errors = [];
$input = [
    'name' => (string) $student['name'],
    'email' => (string) $student['email'],
    'course' => (string) $student['course'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Security validation failed. Please try again.';
    }

    $validated = validateStudentInput($_POST);
    $input = $validated['data'];
    $errors = array_merge($errors, $validated['errors']);

    if (empty($errors)) {
        $sql = 'UPDATE students SET name = :name, email = :email, course = :course WHERE id = :id';
        $updated = $pdo->prepare($sql)->execute([
            'name' => $input['name'],
            'email' => $input['email'],
            'course' => $input['course'],
            'id' => $id,
        ]);

        if ($updated) {
            setFlash('success', 'Student updated successfully.');
            redirect('index.php');
        }

        $errors[] = 'Unable to update student right now. Please try again.';
    }
}

$token = csrfToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
</head>
<body>
    <h1>Edit Student</h1>

    <p><a href="index.php">Back to Student List</a></p>

    <?php if (!empty($errors)): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST" action="edit.php?id=<?= (int) $id ?>">
        <input type="hidden" name="csrf_token" value="<?= e($token) ?>">

        <label for="name">Full Name</label><br>
        <input id="name" type="text" name="name" maxlength="100" value="<?= e($input['name']) ?>" required><br><br>

        <label for="email">Email</label><br>
        <input id="email" type="email" name="email" maxlength="190" value="<?= e($input['email']) ?>" required><br><br>

        <label for="course">Course</label><br>
        <input id="course" type="text" name="course" maxlength="100" value="<?= e($input['course']) ?>" required><br><br>

        <button type="submit">Update Student</button>
    </form>
</body>
</html>
