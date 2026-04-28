<?php
require 'db.php';

$id = isset($_GET['id']) ? $_GET['id'] : null;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);
}

header('Location: index.php');
exit;
