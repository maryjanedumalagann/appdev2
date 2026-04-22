<?php
require 'db.php';
require 'ui.php';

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
        $sql = "INSERT INTO students (name, email, course) VALUES (:name, :email, :course)";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute(['name' => $name, 'email' => $email, 'course' => $course])) {
            $successMessage = 'Great! Student record added successfully. Redirecting to dashboard...';
            // Clear form
            $_POST = [];
            // Redirect after a brief moment
            echo '<script>setTimeout(function() { window.location.href = "index.php"; }, 2000);</script>';
        } else {
            $errorMessage = 'An error occurred while adding the student. Please try again.';
        }
    } else {
        $errorMessage = count($errors) > 1 ? 'Please fix the following errors:' : 'Please fix the error:';
    }
}

renderPageStart('Add New Student', 'Create a new student record. Fill in all required fields to get started.');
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

<?php renderStudentForm('Create Student', $_POST); ?>
<?php renderPageEnd(); ?>
