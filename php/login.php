<?php
require_once 'config.php';

if (isLoggedIn()) {
    header("Location: " . (isAdmin() ? "admin/dashboard.php" : "dashboard.php"));
    exit();
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = "Please enter both email and password.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: dashboard.php");
            }
            exit();
        } else {
            $errors[] = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - Career Guidance System</title>
<link rel="stylesheet" href="../css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>try{if(localStorage.getItem("cg-theme")==="dark")document.documentElement.dataset.theme="dark"}catch(e){}</script>
<script src="../js/script.js" defer></script>
</head>
<body>
<button type="button" class="theme-toggle floating" title="Toggle dark mode" aria-label="Toggle dark mode"><span class="sun">🌙</span><span class="moon">☀️</span></button>
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-badge">👋</div>
        <h1>Welcome <span class="grad-text">back</span></h1>
        <p class="subtitle">Login to view your career recommendations</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $err): ?>
                    <p><?= clean($err) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="<?= clean($email) ?>" required>

            <label for="password">Password</label>
            <div class="pw-wrap"><input type="password" id="password" name="password" required><button type="button" class="pw-toggle" aria-label="Show password">👁️</button></div>

            <button type="submit" class="btn btn-primary">Login →</button>
        </form>

        <p class="switch-link"><a href="index.php">← Home</a> · Don't have an account? <a href="register.php">Register here</a></p>
        <p class="hint">Admin demo login: admin@careerguidance.com / Admin@123</p>
    </div>
</div>
</body>
</html>