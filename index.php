<?php
require 'db.php';
require 'ui.php';

$stmt = $pdo->query("SELECT * FROM students");
$students = $stmt->fetchAll();

// Calculate statistics
$totalStudents = count($students);
$uniqueCourses = count(array_unique(array_filter(array_column($students, 'course'))));
$latestId = $totalStudents > 0 ? max(array_column($students, 'id')) : 0;

// Search filtering
$searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';
if ($searchTerm !== '') {
    $students = array_filter($students, function ($student) use ($searchTerm) {
        $search = strtolower($searchTerm);
        return (
            stripos($student['name'], $search) !== false ||
            stripos($student['email'], $search) !== false ||
            stripos($student['course'], $search) !== false ||
            stripos((string) $student['id'], $search) !== false
        );
    });
}

renderPageStart('Student Directory', 'Manage and track all student records with ease. View, edit, and organize your complete student database.');
?>

<div class="stats">
    <div class="stat-card">
        <span>Total Students</span>
        <strong><?= $totalStudents ?></strong>
    </div>
    <div class="stat-card">
        <span>Unique Courses</span>
        <strong><?= $uniqueCourses ?></strong>
    </div>
    <div class="stat-card">
        <span>Latest Record ID</span>
        <strong><?= $latestId ?></strong>
    </div>
</div>

<section class="card panel">
    <div class="toolbar">
        <div>
            <h2 style="margin: 0 0 6px;">Student Records</h2>
            <div class="muted">Manage and track your complete student database</div>
        </div>
        <a class="button" href="create.php">Add New Student</a>
    </div>

    <?php if ($totalStudents > 0): ?>
        <div class="search-box">
            <form method="GET" style="display: flex; gap: 8px; width: 100%;">
                <input
                    type="text"
                    name="search"
                    placeholder="Search by name, email, course, or ID..."
                    value="<?= htmlspecialchars($searchTerm) ?>"
                    style="flex: 1; max-width: 400px;"
                >
                <button type="submit" class="button">Search</button>
                <?php if ($searchTerm !== ''): ?>
                    <a href="index.php" class="button button-secondary">Clear</a>
                <?php endif; ?>
            </form>
        </div>
    <?php endif; ?>

    <?php if (empty($students)): ?>
        <div class="empty-state">
            <h2>No students yet</h2>
            <?php if ($searchTerm !== ''): ?>
                <p class="muted">No results found for "<?= htmlspecialchars($searchTerm) ?>". Try a different search.</p>
                <a href="index.php" class="button">Clear Search</a>
            <?php else: ?>
                <p class="muted">Start by adding your first student record to populate the dashboard.</p>
                <a class="button" href="create.php">Create First Record</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $s): ?>
                        <tr>
                            <td data-label="#"><?= htmlspecialchars((string) $s['id']) ?></td>
                            <td data-label="Name">
                                <div class="student-name"><?= htmlspecialchars($s['name']) ?></div>
                            </td>
                            <td data-label="Email"><?= htmlspecialchars($s['email']) ?></td>
                            <td data-label="Course"><span class="pill"><?= htmlspecialchars($s['course']) ?></span></td>
                            <td data-label="Actions">
                                <div class="actions">
                                    <a class="button button-secondary" href="edit.php?id=<?= $s['id'] ?>" title="Edit this student">Edit</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid rgba(148, 163, 184, 0.15); color: var(--muted); font-size: 0.9rem;">
            Showing <?= count($students) ?> of <?= $totalStudents ?> student<?= $totalStudents !== 1 ? 's' : '' ?>
        </div>
    <?php endif; ?>
</section>
<?php renderPageEnd(); ?>
