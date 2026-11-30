<?php
$page_title = "D Gym — Admin Dashboard";
$base       = "../";
$active     = "dashboard";

require_once __DIR__ . '/../../models/db.php';
include __DIR__ . '/../header.php'; 

if (!$is_logged_in || $user_role !== 'admin') {
  header("Location: login.php?error=" . urlencode("Access denied."));
  exit;
}

// Fetch Statistics
$total_users    = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_classes  = $pdo->query("SELECT COUNT(*) FROM classes")->fetchColumn();
$total_bookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$total_messages = $pdo->query("SELECT COUNT(*) FROM messages")->fetchColumn();

// Fetch Recent Bookings
$stmt = $pdo->query("
    SELECT bookings.id, users.full_name, classes.title, bookings.booking_date 
    FROM bookings 
    JOIN users ON bookings.user_id = users.id 
    JOIN classes ON bookings.class_id = classes.id 
    ORDER BY bookings.booking_date DESC LIMIT 5
");
$recent_bookings = $stmt->fetchAll();
?>

<section class="section bg-light">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="section-title mb-0">Admin Dashboard</h2>
      <span class="badge bg-primary fs-6">Logged in as <?= htmlspecialchars($user_name) ?></span>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-5">
      <div class="col-md-3">
        <div class="card text-center p-4 border-primary h-100">
          <h1 class="display-5 text-primary fw-bold"><?= $total_users ?></h1>
          <h6 class="text-muted mb-0">Users</h6>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center p-4 border-success h-100">
          <h1 class="display-5 text-success fw-bold"><?= $total_classes ?></h1>
          <h6 class="text-muted mb-0">Classes</h6>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center p-4 border-warning h-100">
          <h1 class="display-5 text-warning fw-bold"><?= $total_bookings ?></h1>
          <h6 class="text-muted mb-0">Bookings</h6>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center p-4 border-danger h-100">
          <h1 class="display-5 text-danger fw-bold"><?= $total_messages ?></h1>
          <h6 class="text-muted mb-0">Messages</h6>
        </div>
      </div>
    </div>

    <div class="row g-4 mb-5">
      <!-- Management Links -->
      <div class="col-md-3">
        <div class="card h-100 shadow-sm text-center p-3">
          <h6 class="card-title mt-2">Manage Classes</h6>
          <a href="manage_classes.php" class="btn btn-sm btn-outline-primary w-100 mt-auto">Go to Classes</a>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card h-100 shadow-sm text-center p-3">
          <h6 class="card-title mt-2">Manage Trainers</h6>
          <a href="manage_trainers.php" class="btn btn-sm btn-outline-primary w-100 mt-auto">Go to Trainers</a>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card h-100 shadow-sm text-center p-3">
          <h6 class="card-title mt-2">Manage Bookings</h6>
          <a href="manage_bookings.php" class="btn btn-sm btn-outline-primary w-100 mt-auto">Go to Bookings</a>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card h-100 shadow-sm text-center p-3 border-danger">
          <h6 class="card-title mt-2 text-danger">Customer Messages</h6>
          <a href="manage_messages.php" class="btn btn-sm btn-danger w-100 mt-auto">View Inbox</a>
        </div>
      </div>
    </div>

    <!-- Recent Bookings Table -->
    <div class="card mt-5 shadow-sm">
      <div class="card-header bg-white">
        <h5 class="mb-0">Recent Bookings</h5>
      </div>
      <div class="card-body">
        <?php if (count($recent_bookings) > 0): ?>
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>Customer</th>
                <th>Class</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($recent_bookings as $b): ?>
                <tr>
                  <td><?= htmlspecialchars($b['full_name']) ?></td>
                  <td><?= htmlspecialchars($b['title']) ?></td>
                  <td><?= date('M d, Y', strtotime($b['booking_date'])) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php else: ?>
          <p class="text-muted mb-0">No bookings yet.</p>
        <?php endif; ?>
      </div>
    </div>

  </div>
</section>

<?php include __DIR__ . '/../footer.php'; ?>