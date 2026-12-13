<?php
require_once '../config.php';
requireAdmin();

$totalStudents = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
$totalAssessments = $pdo->query("SELECT COUNT(*) FROM assessments")->fetchColumn();
$totalCareers = $pdo->query("SELECT COUNT(*) FROM careers")->fetchColumn();
$totalFeedback = $pdo->query("SELECT COUNT(*) FROM feedback")->fetchColumn();

$topCareers = $pdo->query("
    SELECT career_name, COUNT(*) as cnt
    FROM recommendations
    GROUP BY career_name
    ORDER BY cnt DESC
    LIMIT 5
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - Career Guidance System</title>
<link rel="stylesheet" href="../../css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>try{if(localStorage.getItem("cg-theme")==="dark")document.documentElement.dataset.theme="dark"}catch(e){}</script>
<script src="../../js/script.js" defer></script>
</head>
<body>
<?php include '../partials_navbar.php'; ?>

<div class="container">
    <h1>Admin <span class="grad-text">Dashboard</span> 📊</h1>
    <p class="subtitle">System overview and analytics</p>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">🎓</div>
            <div class="stat-number"><?= $totalStudents ?></div>
            <div class="stat-label">Registered Students</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">📝</div>
            <div class="stat-number"><?= $totalAssessments ?></div>
            <div class="stat-label">Assessments Taken</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">💼</div>
            <div class="stat-number"><?= $totalCareers ?></div>
            <div class="stat-label">Careers in Database</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">💬</div>
            <div class="stat-number"><?= $totalFeedback ?></div>
            <div class="stat-label">Feedback Submissions</div>
        </div>
    </div>

    <div class="card">
        <h2>Most Recommended Careers</h2>
        <?php if (count($topCareers) > 0): ?>
            <?php $maxCnt = max(array_column($topCareers, 'cnt')); ?>
            <?php foreach ($topCareers as $row): ?>
                <div class="bar-row" style="grid-template-columns:180px 1fr 40px">
                    <span><?= clean($row['career_name']) ?></span>
                    <div class="bar-track"><div class="bar-fill" data-w="<?= round($row['cnt'] / $maxCnt * 100) ?>"></div></div>
                    <b><?= clean($row['cnt']) ?></b>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No recommendations generated yet.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
