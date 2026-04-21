<?php
require_once __DIR__ . '/bootstrap.php';

$search = trim((string) ($_GET['q'] ?? ''));
$perPage = 10;
$rawPage = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
$page = ($rawPage !== false && $rawPage !== null && $rawPage > 0) ? $rawPage : 1;

$where = '';
$params = [];
if ($search !== '') {
    $where = ' WHERE name LIKE :term OR email LIKE :term OR course LIKE :term';
    $params['term'] = '%' . $search . '%';
}

$countSql = 'SELECT COUNT(*) FROM students' . $where;
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$totalStudents = (int) $countStmt->fetchColumn();

$totalPages = (int) max(1, (int) ceil($totalStudents / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $perPage;
$listSql = 'SELECT id, name, email, course FROM students' . $where . ' ORDER BY id DESC LIMIT :limit OFFSET :offset';
$listStmt = $pdo->prepare($listSql);

if (isset($params['term'])) {
    $listStmt->bindValue(':term', $params['term'], PDO::PARAM_STR);
}

$listStmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$listStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$listStmt->execute();
$students = $listStmt->fetchAll();

$flash = getFlash();
$token = csrfToken();

function buildPageLink(int $targetPage, string $search): string
{
    $query = ['page' => $targetPage];
    if ($search !== '') {
        $query['q'] = $search;
    }

    return 'index.php?' . http_build_query($query);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
</head>
<body>
    <h1>Students</h1>

    <?php if ($flash): ?>
        <p><?= e($flash['message']) ?></p>
    <?php endif; ?>

    <p><a href="create.php">Add New Student</a></p>

    <form method="GET" action="index.php">
        <label for="q">Search</label>
        <input id="q" type="text" name="q" value="<?= e($search) ?>" placeholder="Name, email, or course">
        <button type="submit">Find</button>
        <a href="index.php">Clear</a>
    </form>

    <p>Total results: <?= (int) $totalStudents ?></p>

    <table border="1" style="border-collapse:collapse">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Actions</th>
        </tr>
        <?php if (empty($students)): ?>
            <tr>
                <td colspan="5">No students found.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><?= (int) $student['id'] ?></td>
                    <td><?= e((string) $student['name']) ?></td>
                    <td><?= e((string) $student['email']) ?></td>
                    <td><?= e((string) $student['course']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= (int) $student['id'] ?>">Edit</a>
                        <form method="POST" action="delete.php" style="display:inline">
                            <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                            <input type="hidden" name="id" value="<?= (int) $student['id'] ?>">
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>

    <p>
        <?php if ($page > 1): ?>
            <a href="<?= e(buildPageLink($page - 1, $search)) ?>">Previous</a>
        <?php endif; ?>

        Page <?= (int) $page ?> of <?= (int) $totalPages ?>

        <?php if ($page < $totalPages): ?>
            <a href="<?= e(buildPageLink($page + 1, $search)) ?>">Next</a>
        <?php endif; ?>
    </p>
</body>
</html>
