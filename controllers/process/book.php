<?php
session_start();
require_once __DIR__ . '/../../models/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /gym-booking-v10/views/pages/login.php?error=' . urlencode('You must be logged in to book.'));
    exit;
}

$class_id = $_POST['class_id'] ?? null;
$user_id  = $_SESSION['user_id'];

if (!$class_id) {
    header('Location: /gym-booking-v10/views/pages/classes.php');
    exit;
}

// 1. Check if seats are available
$stmt = $pdo->prepare("SELECT seats FROM classes WHERE id = ?");
$stmt->execute([$class_id]);
$class = $stmt->fetch();

if (!$class || $class['seats'] <= 0) {
    header('Location: /gym-booking-v10/views/pages/classes.php?error=' . urlencode('Sorry, this class is fully booked.'));
    exit;
}

// 2. Check if already booked
$stmt = $pdo->prepare("SELECT id FROM bookings WHERE user_id = ? AND class_id = ?");
$stmt->execute([$user_id, $class_id]);
if ($stmt->fetch()) {
    header('Location: /gym-booking-v10/views/pages/classes.php?error=' . urlencode('You have already booked this class.'));
    exit;
}

// 3. Insert Booking and Deduct Seat (Using a Transaction for safety)
try {
    $pdo->beginTransaction();

    // Insert booking
    $stmt = $pdo->prepare("INSERT INTO bookings (user_id, class_id) VALUES (?, ?)");
    $stmt->execute([$user_id, $class_id]);

    // Deduct seat
    $stmt = $pdo->prepare("UPDATE classes SET seats = seats - 1 WHERE id = ?");
    $stmt->execute([$class_id]);

    $pdo->commit();
    header('Location: /gym-booking-v10/views/pages/classes.php?status=booked');
} catch (Exception $e) {
    $pdo->rollBack();
    header('Location: /gym-booking-v10/views/pages/classes.php?error=' . urlencode('Booking failed. Please try again.'));
}
exit;