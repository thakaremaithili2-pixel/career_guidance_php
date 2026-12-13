<?php
require_once 'config.php';
requireLogin();
if (isAdmin()) { header("Location: admin/dashboard.php"); exit(); }

// Fetch latest recommendation
$stmt = $pdo->prepare("SELECT * FROM recommendations WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
$stmt->execute([$_SESSION['user_id']]);
$latest = $stmt->fetch();

// Fetch assessment history (last 5)
$stmt = $pdo->prepare("SELECT * FROM recommendations WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$_SESSION['user_id']]);
$history = $stmt->fetchAll();

// Skills from the latest assessment (for the radar)
$latestSkills = null;
if ($latest && !empty($latest['assessment_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM assessments WHERE id = ? AND user_id = ?");
    $stmt->execute([$latest['assessment_id'], $_SESSION['user_id']]);
    $latestSkills = $stmt->fetch();
}

// Quick stats
$stmt = $pdo->prepare("SELECT COUNT(*) AS total, MAX(confidence) AS best FROM recommendations WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$myStats = $stmt->fetch();

// Time-based greeting
$hour = (int) date('G');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

// Career tip of the day (changes daily)
$tips = [
    "Build one small project a week — a portfolio beats a list of certificates.",
    "Learn SQL well. Almost every tech career touches a database.",
    "Explain what you learn to someone else; it's the fastest way to master it.",
    "Contribute to open source — even fixing documentation counts.",
    "Your communication skills multiply the value of your technical skills.",
    "Pick one skill from your focus areas and practise it for 20 minutes today.",
    "Follow people working in your target career and study how they got there.",
    "Internships and hackathons count as real experience — list them proudly.",
    "Consistency beats intensity: small daily progress compounds fast.",
    "Retake the assessment every few weeks to track how your skills grow.",
];
$tip = $tips[(int) date('z') % count($tips)];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard - Career Guidance System</title>
<link rel="stylesheet" href="../css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>try{if(localStorage.getItem("cg-theme")==="dark")document.documentElement.dataset.theme="dark"}catch(e){}</script>
<script src="../js/script.js" defer></script>
</head>
<body>
<?php include 'partials_navbar.php'; ?>

<div class="container">
    <h1><?= $greeting ?>, <span class="grad-text"><?= clean($_SESSION['name']) ?></span> <span class="greeting-wave">👋</span></h1>
    <p class="subtitle">Here's your personalized career guidance overview</p>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">📝</div>
            <div class="stat-number"><?= (int) $myStats['total'] ?></div>
            <div class="stat-label">Assessments taken</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🏆</div>
            <div class="stat-number"><?= $myStats['best'] !== null ? clean($myStats['best']) . '%' : '0' ?></div>
            <div class="stat-label">Best match score</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🎯</div>
            <div style="font-family:var(--font-display);font-size:1.25rem;font-weight:700;margin-top:6px"><?= $latest ? clean($latest['career_name']) : '—' ?></div>
            <div class="stat-label">Current career match</div>
        </div>
    </div>

    <div class="dash-grid">
        <div class="card action-card">
            <div>
                <h2>✨ Skills Assessment</h2>
                <p>Take (or retake) the assessment to get an updated AI-powered career recommendation.</p>
            </div>
            <a href="assessment.php" class="btn btn-primary">Start Assessment →</a>
        </div>
        <div class="card tip-card">
            <div class="tip-label">💡 Tip of the day</div>
            <p class="tip"><?= clean($tip) ?></p>
        </div>
    </div>

    <div class="card">
        <h2>My Latest Recommendation</h2>
        <?php if ($latest): ?>
            <div class="insight-grid">
                <div class="recommendation-box highlight">
                    <div class="rec-header">
                        <span class="career-name"><?= clean($latest['career_name']) ?></span>
                        <div class="ring sm" data-p="<?= (float) $latest['confidence'] ?>"><span><?= clean(round($latest['confidence'])) ?>%</span></div>
                    </div>
                    <p><strong>Recommended Skills:</strong></p>
                    <ul class="skill-list">
                        <?php foreach (explode(',', $latest['recommended_skills']) as $skill): ?>
                            <li>✓ <?= clean(trim($skill)) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="timestamp">Generated on <?= date('d M Y, h:i A', strtotime($latest['created_at'])) ?></p>
                </div>
                <?php if ($latestSkills): ?>
                    <div style="text-align:center">
                        <svg class="radar" viewBox="0 0 260 250"
                             data-values="<?= (int) $latestSkills['python_skill'] ?>,<?= (int) $latestSkills['java_skill'] ?>,<?= (int) $latestSkills['sql_skill'] ?>,<?= (int) $latestSkills['web_dev_skill'] ?>,<?= (int) $latestSkills['mathematics_skill'] ?>,<?= (int) $latestSkills['communication_skill'] ?>,<?= (int) $latestSkills['problem_solving_skill'] ?>"
                             data-labels="Python,Java,SQL,Web,Math,Comm.,Logic"></svg>
                        <p class="hint">Your latest skill radar</p>
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <p>You haven't taken the assessment yet. Click "Start Assessment" above to get your first recommendation. 🚀</p>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2>Assessment History</h2>
        <?php if (count($history) > 0): ?>
            <table class="data-table">
                <thead>
                    <tr><th>Date</th><th>Career</th><th>Match %</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($history as $row): ?>
                        <tr>
                            <td><?= date('d M Y, h:i A', strtotime($row['created_at'])) ?></td>
                            <td><?= clean($row['career_name']) ?></td>
                            <td><span class="pill"><?= clean($row['confidence']) ?>%</span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No history yet.</p>
        <?php endif; ?>
    </div>

    <p class="footer-note">Curious about other paths? <a href="careers.php">Explore all careers →</a> &nbsp;·&nbsp; Have thoughts on the platform? <a href="feedback.php">Leave feedback →</a></p>
</div>
</body>
</html>