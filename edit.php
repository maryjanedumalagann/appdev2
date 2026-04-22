<?php
require 'db.php';
require 'ui.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    http_response_code(404);
    renderPageStart('Student Not Found', 'The requested record could not be found. You can return to the dashboard to continue managing students.');
    ?>
    <section class="card panel">
        <div class="empty-state">
            <h2>Record Not Found</h2>
            <p class="muted">No student record exists for ID #<?= htmlspecialchars((string) $id) ?>.</p>
            <div class="form-actions">
                <a class="button" href="index.php">Back to Dashboard</a>
            </div>
        </div>
    </section>
    <?php
    renderPageEnd();
    exit;
}

$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');

    // Validation
    $errors = [];
    if (empty($name)) {
        $errors[] = 'Student name is required.';
    }
    if (empty($email)) {
        $errors[] = 'Email address is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (empty($course)) {
        $errors[] = 'Course name is required.';
    }

    if (empty($errors)) {
        $sql = "UPDATE students SET name = ?, email = ?, course = ? WHERE id = ?";
        $result = $pdo->prepare($sql)->execute([
            $name,
            $email,
            $course,
            $id
        ]);

        if ($result) {
            $successMessage = 'Student record updated successfully. Redirecting to dashboard...';
            $student = ['id' => $id, 'name' => $name, 'email' => $email, 'course' => $course];
            echo '<script>setTimeout(function() { window.location.href = "index.php"; }, 2000);</script>';
        } else {
            $errorMessage = 'An error occurred while updating the student. Please try again.';
        }
    } else {
        $errorMessage = count($errors) > 1 ? 'Please fix the following errors:' : 'Please fix the error:';
    }
}

renderPageStart('Edit Student Record', 'Update the selected student\'s information and save the changes back to the database.');
?>

<?php if ($successMessage !== ''): ?>
    <div class="alert" style="margin-bottom: 18px;"><?= htmlspecialchars($successMessage) ?></div>
<?php endif; ?>

<?php if ($errorMessage !== ''): ?>
    <div class="alert error" style="margin-bottom: 18px;">
        <div>
            <strong><?= htmlspecialchars($errorMessage) ?></strong>
            <?php if (isset($errors) && count($errors) > 1): ?>
                <ul style="margin: 8px 0 0 0; padding-left: 20px;">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php elseif (isset($errors) && count($errors) === 1): ?>
                <p style="margin: 4px 0 0 0;"><?= htmlspecialchars($errors[0]) ?></p>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<?php
$formValues = $_SERVER['REQUEST_METHOD'] == 'POST' ? $_POST : $student;
renderStudentForm('Save Changes', $formValues);
?>

<?php renderPageEnd(); ?>
