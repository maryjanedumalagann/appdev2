<?php
require_once __DIR__ . '/bootstrap.php';

$errors = [];
$input = [
    'name' => '',
    'email' => '',
    'course' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Security validation failed. Please try again.';
    }

    $validated = validateStudentInput($_POST);
    $input = $validated['data'];
    $errors = array_merge($errors, $validated['errors']);

    if (empty($errors)) {
        $sql = 'INSERT INTO students (name, email, course) VALUES (:name, :email, :course)';
        $stmt = $pdo->prepare($sql);

        $saved = $stmt->execute([
            'name' => $input['name'],
            'email' => $input['email'],
            'course' => $input['course'],
        ]);

        if ($saved) {
            setFlash('success', 'Student added successfully.');
            redirect('index.php');
        }

        $errors[] = 'Unable to save student right now. Please try again.';
    }
}

$flash = getFlash();
$token = csrfToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
</head>
<body>
    <h1>Add Student</h1>

    <p><a href="index.php">Back to Student List</a></p>

    <?php if ($flash): ?>
        <p><?= e($flash['message']) ?></p>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST" action="create.php">
        <input type="hidden" name="csrf_token" value="<?= e($token) ?>">

        <label for="name">Full Name</label><br>
        <input id="name" type="text" name="name" maxlength="100" value="<?= e($input['name']) ?>" required><br><br>

        <label for="email">Email</label><br>
        <input id="email" type="email" name="email" maxlength="190" value="<?= e($input['email']) ?>" required><br><br>

        <label for="course">Course</label><br>
        <input id="course" type="text" name="course" maxlength="100" value="<?= e($input['course']) ?>" required><br><br>

        <button type="submit">Add Student</button>
    </form>
</body>
</html>
