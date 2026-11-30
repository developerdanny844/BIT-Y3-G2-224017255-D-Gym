<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/../../models/db.php';

// If someone tries to open this file directly, send them back
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /gym-booking-v10/views/pages/login.php');
    exit;
}

// ==========================================
// CSRF TOKEN VALIDATION
// ==========================================
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die("Security Error: CSRF token validation failed. Please go back and try again.");
}

$email    = trim($_POST['loginEmail'] ?? '');
$password = $_POST['loginPassword']   ?? '';

try {
    // 1. Find the user
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // 2. If user doesn't exist
    if (!$user) {
        header('Location: /gym-booking-v10/views/pages/login.php?error=' . urlencode('No account found with that email.'));
        exit;
    }

    // 3. Verify the password
    if (!password_verify($password, $user['password'])) {
        header('Location: /gym-booking-v10/views/pages/login.php?error=' . urlencode('Incorrect password.'));
        exit;
    }

    // 4. Success! Set session
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['user_name'] = $user['full_name'];
    $_SESSION['user_role'] = $user['role'];

    // 5. Redirect
    if ($user['role'] === 'admin') {
        header('Location: /gym-booking-v10/views/pages/admin.php');
    } else {
        header('Location: /gym-booking-v10/views/pages/dashboard.php');
    }
    exit;

} catch (Exception $e) {
    // If something goes wrong with the database, SHOW IT ON SCREEN
    die("<h1>PHP Login Error</h1><p>" . $e->getMessage() . "</p>");
}