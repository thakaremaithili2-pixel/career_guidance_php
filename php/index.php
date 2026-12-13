<?php
require_once 'config.php';
if (isLoggedIn()) {
    header("Location: " . (isAdmin() ? "admin/dashboard.php" : "dashboard.php"));
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Career Guidance System</title>
<link rel="stylesheet" href="../css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>try{if(localStorage.getItem("cg-theme")==="dark")document.documentElement.dataset.theme="dark"}catch(e){}</script>
<script src="../js/script.js" defer></script>
</head>
<body>
<div class="landing">
    <div class="bg-aurora"><span></span><span></span><span></span><span></span></div>

    <div class="landing-nav">
        <div class="nav-brand"><span class="nav-logo"><i>🧭</i></span> Career Guidance System</div>
        <div>
            <a class="link" href="feedback.php">Reviews</a>
            <a class="link" href="login.php">Login</a>
        </div>
    </div>

    <div class="landing-inner">
        <div class="landing-content">
            <div class="eyebrow">AI skill-matching engine</div>
            <h1>Find the career your skills are already pointing to.</h1>
            <p class="subtitle">Rate seven skills, watch your live skill radar take shape, and get an AI-matched career in seconds — trained on real skill-to-career patterns, not guesswork.</p>
            <div class="landing-buttons">
                <a href="register.php" class="btn btn-primary">🚀 Start free assessment</a>
                <a href="login.php" class="btn btn-secondary">I have an account</a>
            </div>
            <div class="trust-row">
                <div><strong>8+</strong><span>Career paths</span></div>
                <div><strong>7</strong><span>Skills analysed</span></div>
                <div><strong>&lt;10s</strong><span>To your match</span></div>
            </div>
        </div>

        <div class="compass-wrap">
            <div class="compass-card">
                <div class="compass-label">Live sample</div>
                <div class="compass-title">Skill compass</div>
                <svg viewBox="0 0 260 220" width="100%">
                    <defs>
                        <linearGradient id="heroGrad" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0%" stop-color="#E0972E"/><stop offset="100%" stop-color="#E0529C"/>
                        </linearGradient>
                    </defs>
                    <polygon points="130,20 220,80 190,180 70,180 40,80" fill="none" stroke="#2C2D52" stroke-width="1"/>
                    <polygon points="130,55 189,97 168,157 92,157 71,97" fill="none" stroke="#2C2D52" stroke-width="1"/>
                    <polygon points="130,90 158,113 147,145 113,145 102,113" fill="none" stroke="#2C2D52" stroke-width="1"/>
                    <line x1="130" y1="20" x2="130" y2="180" stroke="#2C2D52" stroke-width="1"/>
                    <line x1="40" y1="80" x2="220" y2="80" stroke="#2C2D52" stroke-width="1"/>
                    <line x1="70" y1="180" x2="190" y2="180" stroke="#2C2D52" stroke-width="1"/>
                    <g class="shape-anim">
                        <polygon points="130,30 205,82 178,168 90,170 55,88" fill="url(#heroGrad)" fill-opacity="0.3" stroke="#E0972E" stroke-width="2"/>
                        <circle cx="130" cy="30" r="3.5" fill="#E0972E"/>
                        <circle cx="205" cy="82" r="3.5" fill="#E0972E"/>
                        <circle cx="178" cy="168" r="3.5" fill="#E0972E"/>
                        <circle cx="90" cy="170" r="3.5" fill="#E0972E"/>
                        <circle cx="55" cy="88" r="3.5" fill="#E0972E"/>
                    </g>
                    <text x="130" y="12" text-anchor="middle" font-family="IBM Plex Mono" font-size="9" fill="#7A7BAF">PYTHON</text>
                    <text x="228" y="84" text-anchor="start" font-family="IBM Plex Mono" font-size="9" fill="#7A7BAF">SQL</text>
                    <text x="180" y="198" text-anchor="middle" font-family="IBM Plex Mono" font-size="9" fill="#7A7BAF">MATH</text>
                    <text x="80" y="198" text-anchor="middle" font-family="IBM Plex Mono" font-size="9" fill="#7A7BAF">LOGIC</text>
                    <text x="32" y="84" text-anchor="end" font-family="IBM Plex Mono" font-size="9" fill="#7A7BAF">COMM.</text>
                </svg>
                <div class="compass-readout">
                    <div><span>Best match</span><span id="compassMatch">Data Analyst</span></div>
                    <div><span>Confidence</span><span id="compassConf">87%</span></div>
                </div>
            </div>
        </div>
    </div>

    <div class="marquee">
        <div class="marquee-track">
            <?php $paths = ['Data Analyst', 'Data Scientist', 'Web Developer', 'Software Developer', 'Database Administrator', 'UI/UX Designer', 'Business Analyst', 'AI/ML Engineer'];
            for ($r = 0; $r < 1; $r++) foreach ($paths as $p) echo '<span>' . $p . '</span>'; ?>
        </div>
    </div>

    <div class="process-strip">
        <div class="process-step">
            <div class="step-icon">🎚️</div>
            <div class="step-num">01 — ASSESS</div>
            <h3>Rate your skills</h3>
            <p>Seven quick sliders: Python, Java, SQL, web dev, math, communication, problem solving — with a live radar as you go.</p>
        </div>
        <div class="process-step">
            <div class="step-icon">🤖</div>
            <div class="step-num">02 — MATCH</div>
            <h3>AI finds your fit</h3>
            <p>A model trained on skill-to-career patterns scores you against real career profiles.</p>
        </div>
        <div class="process-step">
            <div class="step-icon">🗺️</div>
            <div class="step-num">03 — LEARN</div>
            <h3>Get a learning path</h3>
            <p>See your strengths, your focus areas, and the specific courses that close the gap.</p>
        </div>
    </div>
    <p class="landing-footer">© <?= date('Y') ?> Career Guidance System · Built with PHP, MySQL &amp; Python AI</p>
</div>
</body>
</html>
