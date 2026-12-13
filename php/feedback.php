<?php
require_once 'config.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $rating = (int) ($_POST['rating'] ?? 5);
    $rating = max(1, min(5, $rating));

    if ($name === '') {
        $errors[] = "Please enter your name.";
    }
    if ($message === '') {
        $errors[] = "Please enter your feedback message.";
    }

    if (empty($errors)) {
        $userId = isLoggedIn() ? $_SESSION['user_id'] : null;
        $stmt = $pdo->prepare("INSERT INTO feedback (user_id, name, email, rating, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$userId, $name, $email, $rating, $message]);
        $success = true;
        $name = $email = $message = '';
    }
} else {
    $name = isLoggedIn() ? $_SESSION['name'] : '';
    $email = '';
    $message = '';
}

$stmt = $pdo->query("SELECT * FROM feedback ORDER BY created_at DESC LIMIT 20");
$entries = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Feedback - Career Guidance System</title>
<link rel="stylesheet" href="../css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>try{if(localStorage.getItem("cg-theme")==="dark")document.documentElement.dataset.theme="dark"}catch(e){}</script>
<script src="../js/script.js" defer></script>
</head>
<body>
<?php if (isLoggedIn()): ?>
    <?php include 'partials_navbar.php'; ?>
<?php else: ?>
    <button type="button" class="theme-toggle floating" title="Toggle dark mode" aria-label="Toggle dark mode"><span class="sun">🌙</span><span class="moon">☀️</span></button>
<?php endif; ?>

<div class="container">
    <?php if (!isLoggedIn()): ?><p><a href="index.php" style="color:var(--violet);text-decoration:none;font-weight:600">← Back to home</a></p><?php endif; ?>
    <h1>Share Your <span class="grad-text">Feedback</span> 💬</h1>
    <p class="subtitle">Tell us what you think of your career recommendation or the platform in general.</p>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $err): ?>
                <p><?= clean($err) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <p>Thanks — your feedback was submitted successfully!</p>
        </div>
    <?php endif; ?>

    <div class="card">
        <form method="POST" action="feedback.php">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="<?= clean($name) ?>" required>

            <label for="email">Email (optional)</label>
            <input type="email" id="email" name="email" value="<?= clean($email) ?>" placeholder="you@example.com">

            <label>Rating</label>
            <div class="star-rating">
                <input type="radio" id="star5" name="rating" value="5" checked><label for="star5">★</label>
                <input type="radio" id="star4" name="rating" value="4"><label for="star4">★</label>
                <input type="radio" id="star3" name="rating" value="3"><label for="star3">★</label>
                <input type="radio" id="star2" name="rating" value="2"><label for="star2">★</label>
                <input type="radio" id="star1" name="rating" value="1"><label for="star1">★</label>
            </div>

            <label for="message">Your Feedback</label>
            <textarea id="message" name="message" rows="4" maxlength="1000" placeholder="What worked well? What could be better?" required><?= clean($message) ?></textarea>

            <button type="submit" class="btn btn-primary">📨 Submit Feedback</button>
        </form>
    </div>

    <div class="card">
        <h2>Recent Feedback</h2>
        <?php if (count($entries) > 0): ?>
            <?php foreach ($entries as $e): ?>
                <div class="feedback-card">
                    <div class="avatar"><?= clean(strtoupper(substr(trim($e['name']), 0, 1))) ?></div>
                    <div class="feedback-body">
                    <div class="feedback-meta">
                        <span class="feedback-name"><?= clean($e['name']) ?></span>
                        <span class="feedback-stars"><?= str_repeat('★', $e['rating']) . str_repeat('☆', 5 - $e['rating']) ?></span>
                    </div>
                    <p class="feedback-msg"><?= clean($e['message']) ?></p>
                    <p class="feedback-date"><?= date('d M Y, h:i A', strtotime($e['created_at'])) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No feedback yet — be the first to share yours!</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
