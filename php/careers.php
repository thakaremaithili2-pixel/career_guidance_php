<?php
require_once 'config.php';
requireLogin();

// Admins have their own careers manager
if (isAdmin()) {
    header("Location: admin/careers.php");
    exit();
}

$careers = $pdo->query("SELECT * FROM careers ORDER BY career_name")->fetchAll();

// The student's current match (to highlight it)
$stmt = $pdo->prepare("SELECT career_name FROM recommendations WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
$stmt->execute([$_SESSION['user_id']]);
$myMatch = $stmt->fetchColumn();

$icons = [
    'data analyst' => '📊', 'data scientist' => '🔬', 'web developer' => '🌐',
    'software developer' => '💻', 'database administrator' => '🗄️', 'ui/ux designer' => '🎨',
    'business analyst' => '📈', 'ai/ml engineer' => '🤖',
];
$filters = ['Python', 'Java', 'SQL', 'Web', 'Math', 'Communication', 'Problem Solving', 'Machine Learning'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Explore Careers - Career Guidance System</title>
<link rel="stylesheet" href="../css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>try{if(localStorage.getItem("cg-theme")==="dark")document.documentElement.dataset.theme="dark"}catch(e){}</script>
<script src="../js/script.js" defer></script>
</head>
<body>
<?php include 'partials_navbar.php'; ?>

<div class="container">
    <h1>Explore <span class="grad-text">Careers</span> 🔭</h1>
    <p class="subtitle">Browse every career path in the system. Search, filter by skill, and tap a card to flip it and see the learning path.</p>

    <div class="explorer-tools">
        <input type="search" id="careerSearch" placeholder="🔍  Search careers, skills or courses…" aria-label="Search careers">
    </div>
    <div class="chips">
        <button type="button" class="chip active" data-filter="all">All</button>
        <?php foreach ($filters as $f): ?>
            <button type="button" class="chip" data-filter="<?= clean(strtolower($f)) ?>"><?= clean($f) ?></button>
        <?php endforeach; ?>
    </div>

    <div class="career-grid">
        <?php foreach ($careers as $c):
            $key = strtolower($c['career_name']);
            $icon = $icons[$key] ?? '💼';
            $search = strtolower($c['career_name'] . ' ' . $c['required_skills'] . ' ' . $c['description'] . ' ' . $c['recommended_courses']);
            $isMine = $myMatch && strcasecmp($myMatch, $c['career_name']) === 0;
        ?>
            <div class="career-card" tabindex="0" data-search="<?= clean($search) ?>">
                <div class="career-inner">
                    <div class="career-face">
                        <?php if ($isMine): ?><span class="your-match">⭐ Your match</span><?php endif; ?>
                        <div class="career-emoji"><?= $icon ?></div>
                        <h3><?= clean($c['career_name']) ?></h3>
                        <p><?= clean($c['description']) ?></p>
                        <div class="tag-row">
                            <?php foreach (explode(',', $c['required_skills']) as $sk): if (trim($sk) === '') continue; ?>
                                <span class="tag"><?= clean(trim($sk)) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <div class="flip-hint">↻ Tap to see learning path</div>
                    </div>
                    <div class="career-face back">
                        <h4>🗺️ Learning path</h4>
                        <ul>
                            <?php $n = 1; foreach (explode(',', $c['recommended_courses']) as $course): if (trim($course) === '') continue; ?>
                                <li><?= $n++ ?>. <?= clean(trim($course)) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="flip-hint" style="color:#C9CAE8;margin-top:auto">↻ Tap to flip back</div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="empty-state">😕 No careers match that search. Try another skill.</div>

    <p class="footer-note" style="margin-top:30px">Not sure which one fits you? <a href="assessment.php">Take the AI assessment →</a></p>
</div>
</body>
</html>
