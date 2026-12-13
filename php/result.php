<?php
require_once 'config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: assessment.php");
    exit();
}

// ---------------- Collect & sanitize input ----------------
function score($val) {
    $v = (int) $val;
    return max(0, min(5, $v)); // clamp between 0 and 5
}

$python = score($_POST['python'] ?? 0);
$java = score($_POST['java'] ?? 0);
$sql = score($_POST['sql'] ?? 0);
$web = score($_POST['web_development'] ?? 0);
$math = score($_POST['mathematics'] ?? 0);
$comm = score($_POST['communication'] ?? 0);
$prob = score($_POST['problem_solving'] ?? 0);
$interest = trim($_POST['interest'] ?? '');

// ---------------- Save assessment to DB ----------------
$stmt = $pdo->prepare("INSERT INTO assessments
    (user_id, python_skill, java_skill, sql_skill, web_dev_skill, mathematics_skill, communication_skill, problem_solving_skill, interest)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->execute([$_SESSION['user_id'], $python, $java, $sql, $web, $math, $comm, $prob, $interest]);
$assessmentId = $pdo->lastInsertId();

// ---------------- Call Flask AI API ----------------
$payload = json_encode([
    "python" => $python,
    "java" => $java,
    "sql" => $sql,
    "web_development" => $web,
    "mathematics" => $math,
    "communication" => $comm,
    "problem_solving" => $prob,
]);

$ch = curl_init(FLASK_API_URL);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$response = curl_exec($ch);
$curlError = curl_error($ch);
curl_close($ch);

$apiError = null;
$career = null;
$confidence = null;
$recommendedSkills = '';

if ($response === false) {
    $apiError = "Could not reach the AI prediction service. Make sure the Flask API (python_ai/app.py) is running on port 5000. ($curlError)";
} else {
    $result = json_decode($response, true);
    if (isset($result['career'])) {
        $career = $result['career'];
        $confidence = round($result['confidence'], 2);

        // Look up recommended skills / description from careers table
        $stmt = $pdo->prepare("SELECT required_skills, description, recommended_courses FROM careers WHERE career_name = ?");
        $stmt->execute([$career]);
        $careerInfo = $stmt->fetch();
        $recommendedSkills = $careerInfo['required_skills'] ?? '';

        // Save recommendation
        $stmt = $pdo->prepare("INSERT INTO recommendations (user_id, assessment_id, career_name, confidence, recommended_skills) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $assessmentId, $career, $confidence, $recommendedSkills]);
    } else {
        $apiError = "The AI service returned an unexpected response.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Your Recommendation - Career Guidance System</title>
<link rel="stylesheet" href="../css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>try{if(localStorage.getItem("cg-theme")==="dark")document.documentElement.dataset.theme="dark"}catch(e){}</script>
<script src="../js/script.js" defer></script>
</head>
<body>
<?php include 'partials_navbar.php'; ?>

<div class="container">
    <?php if ($apiError): ?>
        <h1>Your Career Recommendation</h1>
        <div class="alert alert-error">
            <p><?= clean($apiError) ?></p>
        </div>
        <a href="assessment.php" class="btn btn-primary">Try Again</a>
    <?php else: ?>
        <?php
        $skillMap = [
            'Python' => $python, 'Java' => $java, 'SQL' => $sql, 'Web Dev' => $web,
            'Math' => $math, 'Communication' => $comm, 'Problem Solving' => $prob,
        ];
        $sorted = $skillMap;
        arsort($sorted);
        $strengths = array_slice($sorted, 0, 3, true);
        asort($sorted);
        $focus = array_slice($sorted, 0, 3, true);
        $shareText = "My AI career match: " . $career . " (" . $confidence . "% match) - Career Guidance System";
        ?>
        <p class="subtitle" style="margin-bottom:6px">🎉 Your AI-powered result is ready</p>
        <h1>You're a great fit for <span class="grad-text"><?= clean($career) ?></span></h1>
        <p class="subtitle">Based on your 7 skill ratings<?= $interest !== '' ? ' and your interest in ' . clean($interest) : '' ?>.</p>

        <div class="card">
            <div class="result-hero">
                <div class="ring" data-p="<?= (float) $confidence ?>"><span><?= clean($confidence) ?>%<small>MATCH</small></span></div>
                <div>
                    <div class="rec-header" style="margin-bottom:8px">
                        <span class="career-name"><?= clean($career) ?></span>
                        <span class="match-score">AI confidence</span>
                    </div>
                    <?php if (!empty($careerInfo['description'])): ?>
                        <p><?= clean($careerInfo['description']) ?></p>
                    <?php endif; ?>
                    <div class="btn-row" style="margin-top:14px">
                        <button type="button" class="btn btn-secondary btn-sm" data-print>🖨️ Save as PDF</button>
                        <button type="button" class="btn btn-secondary btn-sm" data-copy="<?= clean($shareText) ?>">🔗 Copy &amp; share</button>
                        <a href="careers.php" class="btn btn-secondary btn-sm">🔭 Compare careers</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="insight-grid">
            <div class="card" style="text-align:center">
                <h2>Your skill radar</h2>
                <svg class="radar" viewBox="0 0 260 250"
                     data-values="<?= implode(',', array_values($skillMap)) ?>"
                     data-labels="Python,Java,SQL,Web,Math,Comm.,Logic"></svg>
            </div>
            <div class="card">
                <h2>💪 Top strengths</h2>
                <?php foreach ($strengths as $name => $val): ?>
                    <div class="bar-row"><span><?= $name ?></span><div class="bar-track"><div class="bar-fill" data-w="<?= $val * 20 ?>"></div></div><b><?= $val ?>/5</b></div>
                <?php endforeach; ?>
                <h2 style="margin-top:20px">🎯 Focus areas to grow</h2>
                <?php foreach ($focus as $name => $val): ?>
                    <div class="bar-row"><span><?= $name ?></span><div class="bar-track"><div class="bar-fill warm" data-w="<?= max($val * 20, 4) ?>"></div></div><b><?= $val ?>/5</b></div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card">
            <h2>🧩 Skills this career needs</h2>
            <ul class="skill-list">
                <?php foreach (explode(',', $recommendedSkills) as $skill): ?>
                    <li>✓ <?= clean(trim($skill)) ?></li>
                <?php endforeach; ?>
            </ul>

            <?php if (!empty($careerInfo['recommended_courses'])): ?>
                <h2>🗺️ Suggested learning path</h2>
                <ul class="skill-list courses">
                    <?php $n = 1; foreach (explode(',', $careerInfo['recommended_courses']) as $course): ?>
                        <li><b><?= $n++ ?>.</b> <?= clean(trim($course)) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <div class="btn-row">
            <a href="dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
            <a href="assessment.php" class="btn btn-secondary">↺ Retake assessment</a>
            <a href="feedback.php" class="btn btn-primary">⭐ Rate this recommendation</a>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
