<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Generate CSRF Token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../models/db.php';

$page_title = $page_title ?? 'D Gym';
$base       = $base ?? '';
$active     = $active ?? '';

function nav_active($key, $active) {
  return $key === $active ? ' active' : '';
}

$is_logged_in = isset($_SESSION['user_id']);
$user_role    = $_SESSION['user_role'] ?? 'customer';
$user_name    = $_SESSION['user_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($page_title) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <!-- PREVENT BROWSER CACHING -->
  <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
  <meta http-equiv="Pragma" content="no-cache">
  <meta http-equiv="Expires" content="0">

  <!-- Absolute path to CSS -->
  <link rel="stylesheet" href="/gym-booking-v10/css/style.css">
</head>
<body>

  <nav class="navbar">
    <div class="container navbar-container">
      <!-- LOGO -->
      <a class="navbar-brand" href="/gym-booking-v10/index.php"><?= SITE_NAME ?></a>
      
      <!-- MOBILE TOGGLE -->
      <button class="navbar-toggler" onclick="document.getElementById('navMenu').classList.toggle('show')">☰</button>
      
      <!-- NAVIGATION LINKS -->
      <ul class="navbar-nav" id="navMenu">
        <li><a class="nav-link<?= nav_active('home', $active) ?>" href="/gym-booking-v10/index.php">Home</a></li>
        <li><a class="nav-link<?= nav_active('classes', $active) ?>" href="/gym-booking-v10/views/pages/classes.php">Classes</a></li>
        <li><a class="nav-link<?= nav_active('trainers', $active) ?>" href="/gym-booking-v10/views/pages/trainers.php">Trainers</a></li>
        <li><a class="nav-link<?= nav_active('contact', $active) ?>" href="/gym-booking-v10/views/pages/contact.php">Contact</a></li>
        
        <?php if ($is_logged_in): ?>
          <!-- Logged in links -->
          <li><a class="nav-link" href="/gym-booking-v10/views/pages/<?= $user_role === 'admin' ? 'admin.php' : 'dashboard.php' ?>">Dashboard (<?= htmlspecialchars($user_name) ?>)</a></li>
          <li><a class="nav-link logout" href="/gym-booking-v10/controllers/process/logout.php">Logout</a></li>
        <?php else: ?>
          <!-- Logged out links -->
          <li><a class="nav-link<?= nav_active('login', $active) ?>" href="/gym-booking-v10/views/pages/login.php">Login</a></li>
          <li><a class="nav-link<?= nav_active('register', $active) ?>" href="/gym-booking-v10/views/pages/register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </nav>

  <!-- Main content wrapper to push footer down -->
  <main style="flex: 1;"></main>