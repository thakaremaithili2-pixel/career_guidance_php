<?php
require_once '../config.php';
requireAdmin();

$errors = [];


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_career'])) {
    $name = trim($_POST['career_name'] ?? '');
    $skills = trim($_POST['required_skills'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $courses = trim($_POST['recommended_courses'] ?? '');

    if ($name === '') {
        $errors[] = "Career name is required.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO careers (career_name, required_skills, description, recommended_courses) VALUES (?, ?, ?, ?)");
        try {
            $stmt->execute([$name, $skills, $desc, $courses]);
        } catch (PDOException $e) {
            $errors[] = "A career with that name already exists.";
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM careers WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: careers.php");
    exit();
}

$careers = $pdo->query("SELECT * FROM careers ORDER BY career_name ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Careers - Career Guidance System</title>
<link rel="stylesheet" href="../../css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>try{if(localStorage.getItem("cg-theme")==="dark")document.documentElement.dataset.theme="dark"}catch(e){}</script>
<script src="../../js/script.js" defer></script>
</head>
<body>
<?php include '../partials_navbar.php'; ?>

<div class="container">
    <h1>Manage Careers</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $err): ?><p><?= clean($err) ?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <h2>Add New Career</h2>
        <form method="POST" action="careers.php">
            <label>Career Name</label>
            <input type="text" name="career_name" required>

            <label>Required Skills (comma-separated)</label>
            <input type="text" name="required_skills" placeholder="Python, SQL, Statistics">

            <label>Description</label>
            <textarea name="description" rows="2"></textarea>

            <label>Recommended Courses (comma-separated)</label>
            <input type="text" name="recommended_courses" placeholder="Python for Data Analysis, SQL">

            <button type="submit" name="add_career" class="btn btn-primary">Add Career</button>
        </form>
    </div>

    <div class="card">
        <h2>Existing Careers (<?= count($careers) ?>)</h2>
        <table class="data-table">
            <thead><tr><th>Name</th><th>Required Skills</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($careers as $c): ?>
                <tr>
                    <td><?= clean($c['career_name']) ?></td>
                    <td><?= clean($c['required_skills']) ?></td>
                    <td>
                        <a href="careers.php?delete=<?= $c['id'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Delete this career?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
