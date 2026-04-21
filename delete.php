<?php
require_once __DIR__ . '/bootstrap.php';

requirePost();

if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    setFlash('error', 'Security validation failed.');
    redirect('index.php');
}

$id = getIntPostParam('id');
if ($id === null || $id < 1) {
    setFlash('error', 'Invalid student ID.');
    redirect('index.php');
}

$stmt = $pdo->prepare('DELETE FROM students WHERE id = :id');
$stmt->execute(['id' => $id]);

if ($stmt->rowCount() > 0) {
    setFlash('success', 'Student deleted successfully.');
} else {
    setFlash('error', 'Student not found.');
}

redirect('index.php');

