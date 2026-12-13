<nav class="navbar">
    <a class="nav-brand" href="dashboard.php"><span class="nav-logo"><i>🧭</i></span> Career Guidance <span class="grad-text">System</span></a>
    <div class="nav-links">
        <?php if (isAdmin()): ?>
            <a href="dashboard.php">📊 Admin Panel</a>
            <a href="students.php">🎓 Students</a>
            <a href="careers.php">💼 Careers</a>
            <a href="feedback.php">💬 Feedback</a>
        <?php else: ?>
            <a href="dashboard.php">🏠 Dashboard</a>
            <a href="assessment.php">📝 Assessment</a>
            <a href="careers.php">🔭 Explore Careers</a>
            <a href="feedback.php">💬 Feedback</a>
        <?php endif; ?>
        <span class="nav-user">Hi, <?= clean($_SESSION['name']) ?></span>
        <button type="button" class="theme-toggle" title="Toggle dark mode" aria-label="Toggle dark mode"><span class="sun">🌙</span><span class="moon">☀️</span></button>
        <a href="<?= isAdmin() ? '../' : '' ?>logout.php" class="btn btn-logout">Logout</a>
    </div>
</nav>