<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
// Go up TWO levels to find the models folder
require_once __DIR__ . '/../../models/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /gym-booking-v10/views/pages/contact.php');
    exit;
}

// CSRF TOKEN VALIDATION
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die("Security Error: CSRF token validation failed. Please go back and try again.");
}

$name    = trim($_POST['contactName'] ?? '');
$email   = trim($_POST['contactEmail'] ?? '');
$message = trim($_POST['contactMessage'] ?? '');

if (strlen($name) < 3) {
    header('Location: /gym-booking-v10/views/pages/contact.php?error=' . urlencode('Please enter your name.'));
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: /gym-booking-v10/views/pages/contact.php?error=' . urlencode('Please enter a valid email address.'));
    exit;
}
if (strlen($message) < 10) {
    header('Location: /gym-booking-v10/views/pages/contact.php?error=' . urlencode('Message must be at least 10 characters.'));
    exit;
}

try {
    // Save the message to the database
    $stmt = $pdo->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $message]);
    
    // Redirect back to the contact page with success message
    header('Location: /gym-booking-v10/views/pages/contact.php?status=success');
    exit;

} catch (Exception $e) {
    die("<h1>Contact Error</h1><p>" . $e->getMessage() . "</p>");
}