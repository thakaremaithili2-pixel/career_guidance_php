<?php
require_once 'config.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Skills Assessment - Career Guidance System</title>
<link rel="stylesheet" href="../css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>try{if(localStorage.getItem("cg-theme")==="dark")document.documentElement.dataset.theme="dark"}catch(e){}</script>
<script src="../js/script.js" defer></script>
</head>
<body>
<?php include 'partials_navbar.php'; ?>

<div class="container">
    <h1>Student Career <span class="grad-text">Assessment</span></h1>
    <p class="subtitle">Rate yourself honestly from 0 (no experience) to 5 (expert). Watch your skill radar update live as you move the sliders.</p>

    <form action="result.php" method="POST" id="assessmentForm">
    <div class="assess-grid">
        <div class="card">
            <?php
            $skills = [
                'python' => ['Python Programming', 'Python'],
                'java' => ['Java Programming', 'Java'],
                'sql' => ['SQL / Databases', 'SQL'],
                'web_development' => ['Web Development (HTML/CSS/JS)', 'Web'],
                'mathematics' => ['Mathematics / Statistics', 'Math'],
                'communication' => ['Communication Skills', 'Comm.'],
                'problem_solving' => ['Problem Solving / Logic', 'Logic'],
            ];
            foreach ($skills as $key => [$label, $short]): ?>
                <div class="range-group">
                    <label for="<?= $key ?>"><span style="color:var(--ink);font-family:var(--font-body)"><?= $label ?>: <b style="color:var(--violet)" id="<?= $key ?>_val">3</b>/5</span> <em class="level-chip" id="<?= $key ?>_lvl" style="font-style:normal">⚙️ Comfortable</em></label>
                    <input type="range" id="<?= $key ?>" name="<?= $key ?>" min="0" max="5" value="3" data-short="<?= $short ?>">
                </div>
            <?php endforeach; ?>

            <label for="interest">Primary Area of Interest</label>
            <select name="interest" id="interest" required>
                <option value="">-- Select an option --</option>
                <option value="Data & Analytics">📊 Data &amp; Analytics</option>
                <option value="Software Development">💻 Software Development</option>
                <option value="Web Development">🌐 Web Development</option>
                <option value="Artificial Intelligence">🤖 Artificial Intelligence</option>
                <option value="Databases">🗄️ Databases</option>
                <option value="Design">🎨 Design</option>
                <option value="Business">📈 Business</option>
            </select>

            <div class="btn-row">
                <button type="submit" class="btn btn-primary">✨ Get Career Recommendation</button>
                <button type="button" class="btn btn-secondary" id="resetSliders">↺ Reset</button>
            </div>
        </div>

        <div class="card radar-panel">
            <h2>Your live skill radar</h2>
            <p class="hint">Updates as you move the sliders</p>
            <svg class="radar" id="liveRadar" viewBox="0 0 260 250"></svg>
            <div><span class="profile-tag" id="profileTag">⚙️ Balanced Explorer</span></div>
            <p class="hint">Your skill personality</p>
        </div>
    </div>
    </form>
</div>
</body>
</html>
