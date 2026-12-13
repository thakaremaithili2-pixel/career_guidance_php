<?php
require_once '../config.php';
requireAdmin();

$entries = $pdo->query("SELECT * FROM feedback ORDER BY created_at DESC")->fetchAll();
$avgRow = $pdo->query("SELECT AVG(rating) as avg_rating, COUNT(*) as total FROM feedback")->fetch();
$avgRating = $avgRow['avg_rating'] !== null ? round($avgRow['avg_rating'], 2) : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Feedback - Career Guidance System</title>
<link rel="stylesheet" href="../../css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>try{if(localStorage.getItem("cg-theme")==="dark")document.documentElement.dataset.theme="dark"}catch(e){}</script>
<script src="../../js/script.js" defer></script>
</head>
<body>
<?php include '../partials_navbar.php'; ?>

<div class="container">
    <h1>Student Feedback</h1>
    <p class="subtitle">All feedback submitted through the site.</p>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?= (int) $avgRow['total'] ?></div>
            <div class="stat-label">Total Submissions</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $avgRating !== null ? $avgRating : '—' ?></div>
            <div class="stat-label">Average Rating (out of 5)</div>
        </div>
    </div>

    <div class="card">
        <?php if (count($entries) > 0): ?>
            <?php foreach ($entries as $e): ?>
                <div class="feedback-card">
                    <div class="avatar"><?= clean(strtoupper(substr(trim($e['name']), 0, 1))) ?></div>
                    <div class="feedback-body">
                    <div class="feedback-meta">
                        <span class="feedback-name">
                            <?= clean($e['name']) ?><?= !empty($e['email']) ? ' · ' . clean($e['email']) : '' ?>
                        </span>
                        <span class="feedback-stars"><?= str_repeat('★', $e['rating']) . str_repeat('☆', 5 - $e['rating']) ?></span>
                    </div>
                    <p class="feedback-msg"><?= clean($e['message']) ?></p>
                    <p class="feedback-date"><?= date('d M Y, h:i A', strtotime($e['created_at'])) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No feedback submitted yet.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
