<?php
require_once '../config.php';
requireAdmin();

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'student'");
    $stmt->execute([$id]);
    header("Location: students.php");
    exit();
}

$students = $pdo->query("
    SELECT u.id, u.name, u.email, u.created_at,
           (SELECT COUNT(*) FROM assessments a WHERE a.user_id = u.id) as assessment_count,
           (SELECT r.career_name FROM recommendations r WHERE r.user_id = u.id ORDER BY r.created_at DESC LIMIT 1) as latest_career
    FROM users u
    WHERE u.role = 'student'
    ORDER BY u.created_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Students - Career Guidance System</title>
<link rel="stylesheet" href="../../css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>try{if(localStorage.getItem("cg-theme")==="dark")document.documentElement.dataset.theme="dark"}catch(e){}</script>
<script src="../../js/script.js" defer></script>
</head>
<body>
<?php include '../partials_navbar.php'; ?>

<div class="container">
    <h1>Manage Students</h1>

    <div class="card">
        <?php if (count($students) > 0): ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Name</th><th>Email</th><th>Joined</th>
                        <th>Assessments Taken</th><th>Latest Recommendation</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($students as $s): ?>
                    <tr>
                        <td><?= clean($s['name']) ?></td>
                        <td><?= clean($s['email']) ?></td>
                        <td><?= date('d M Y', strtotime($s['created_at'])) ?></td>
                        <td><?= clean($s['assessment_count']) ?></td>
                        <td><?= clean($s['latest_career'] ?? '—') ?></td>
                        <td>
                            <a href="students.php?delete=<?= $s['id'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this student and all their data?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No students registered yet.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
