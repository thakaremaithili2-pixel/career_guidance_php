<?php
require_once 'config.php';

if (isLoggedIn()) {
    header("Location: " . (isAdmin() ? "admin/dashboard.php" : "dashboard.php"));
    exit();
}

$errors = [];
$name = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        $errors[] = "All fields are required.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long.";
    }
    if ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "An account with this email already exists.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'student')");
            $stmt->execute([$name, $email, $hashed]);

            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['name'] = $name;
            $_SESSION['role'] = 'student';

            header("Location: dashboard.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - Career Guidance System</title>
<link rel="stylesheet" href="../css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>try{if(localStorage.getItem("cg-theme")==="dark")document.documentElement.dataset.theme="dark"}catch(e){}</script>
<script src="../js/script.js" defer></script>
</head>
<body>
<button type="button" class="theme-toggle floating" title="Toggle dark mode" aria-label="Toggle dark mode"><span class="sun">🌙</span><span class="moon">☀️</span></button>
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-badge">🚀</div>
        <h1>Create your <span class="grad-text">account</span></h1>
        <p class="subtitle">Start your personalized career journey</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $err): ?>
                    <p><?= clean($err) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" value="<?= clean($name) ?>" required>

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="<?= clean($email) ?>" required>

            <label for="password">Password</label>
            <div class="pw-wrap"><input type="password" id="password" name="password" required minlength="6" data-strength><button type="button" class="pw-toggle" aria-label="Show password">👁️</button></div>
            <div class="pw-meter"><div></div></div><div class="pw-label"></div>

            <label for="confirm_password">Confirm Password</label>
            <div class="pw-wrap"><input type="password" id="confirm_password" name="confirm_password" required minlength="6"><button type="button" class="pw-toggle" aria-label="Show password">👁️</button></div>

            <button type="submit" class="btn btn-primary">Create account →</button>
        </form>

        <p class="switch-link"><a href="index.php">← Home</a> · Already have an account? <a href="login.php">Login here</a></p>
    </div>
</div>
</body>
</html>
