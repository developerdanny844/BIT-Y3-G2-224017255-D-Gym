<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/../../models/db.php';

// If someone tries to open this file directly, send them back
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /gym-booking-v10/views/pages/register.php');
    exit;
}

// ==========================================
// CSRF TOKEN VALIDATION
// ==========================================
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die("Security Error: CSRF token validation failed. Please go back and try again.");
}

$name     = trim($_POST['regName'] ?? '');
$email    = trim($_POST['regEmail'] ?? '');
$password = $_POST['regPassword'] ?? '';
$confirm  = $_POST['regConfirm'] ?? '';

if (strlen($name) < 3) {
    header('Location: /gym-booking-v10/views/pages/register.php?error=' . urlencode('Please enter your full name.'));
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: /gym-booking-v10/views/pages/register.php?error=' . urlencode('Please enter a valid email.'));
    exit;
}
if (strlen($password) < 6) {
    header('Location: /gym-booking-v10/views/pages/register.php?error=' . urlencode('Password must be 6+ characters.'));
    exit;
}
if ($password !== $confirm) {
    header('Location: /gym-booking-v10/views/pages/register.php?error=' . urlencode('Passwords do not match.'));
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->fetch()) {
        header('Location: /gym-booking-v10/views/pages/register.php?error=' . urlencode('Email already registered.'));
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, 'customer')");
    $stmt->execute([$name, $email, $hashed_password]);

    header('Location: /gym-booking-v10/views/pages/login.php?status=registered');
    exit;

} catch (Exception $e) {
    die("<h1>Registration Error</h1><p>" . $e->getMessage() . "</p>");
}