<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';

$search = $_GET['q'] ?? '';

$stmt = $pdo->prepare("SELECT id, title, category, schedule, seats, image_url FROM classes WHERE title LIKE ?");
$stmt->execute(["%$search%"]);
$results = $stmt->fetchAll();

echo json_encode($results);
exit;