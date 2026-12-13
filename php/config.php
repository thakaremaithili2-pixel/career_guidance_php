<?php
/**
 * config.php
 * Database connection + shared session helpers.
 * Include this at the top of every PHP page.
 */

session_start();

// ---------------- Database credentials ----------------
define('DB_HOST', 'localhost');
define('DB_NAME', 'career_guidance');
define('DB_USER', 'root');
define('DB_PASS', ''); // set your MySQL root password if any

// ---------------- Flask AI API URL ----------------
define('FLASK_API_URL', 'http://127.0.0.1:5000/predict');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . htmlspecialchars($e->getMessage()));
}

// ---------------- Auth helpers ----------------
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isLoggedIn() && $_SESSION['role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        $prefix = (basename(dirname($_SERVER['SCRIPT_NAME'])) === 'admin') ? '../' : '';
        header("Location: " . $prefix . "login.php");
        exit();
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header("Location: ../dashboard.php");
        exit();
    }
}

// Basic input sanitizer for output
function clean($str) {
    return htmlspecialchars(trim($str ?? ''), ENT_QUOTES, 'UTF-8');
}