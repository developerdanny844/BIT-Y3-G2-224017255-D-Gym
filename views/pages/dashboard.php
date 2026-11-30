<?php
$page_title = "D Gym — Dashboard";
$base       = "../../";
$active     = "dashboard";

require_once __DIR__ . '/../../models/db.php';
include __DIR__ . '/../header.php';

// Protect page
if (!$is_logged_in) {
  header("Location: /gym-booking-v10/views/pages/login.php?error=" . urlencode("You must be logged in."));
  exit;
}

// Redirect Admin to Admin Dashboard
if ($user_role === 'admin') {
    header("Location: /gym-booking-v10/views/pages/admin.php");
    exit;
}

$msg   = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';

// Fetch the customer's bookings
$stmt = $pdo->prepare("
    SELECT bookings.id, bookings.booking_date, classes.title, classes.schedule, trainers.name AS trainer_name 
    FROM bookings 
    JOIN classes ON bookings.class_id = classes.id 
    JOIN trainers ON classes.trainer_id = trainers.id 
    WHERE bookings.user_id = ? 
    ORDER BY bookings.booking_date DESC
");
$stmt->execute([$_SESSION['user_id']]);
$my_bookings = $stmt->fetchAll();
?>

<section class="section">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title">Welcome, <?= htmlspecialchars($user_name) ?>!</h2>
      <p class="section-subtitle">You are logged in as a <strong>Customer</strong>.</p>
    </div>

    <div class="row justify-content-center">
      <div class="col-md-10">
        
        <?php if ($msg === 'BookingCancelled'): ?>
          <div class="alert alert-success">Booking cancelled successfully.</div>
        <?php elseif (!empty($error)): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="card p-4">
          <h4 class="mb-3">My Booked Classes</h4>
          
          <?php if (count($my_bookings) > 0): ?>
            <div class="table-responsive">
              <table class="table">
                <thead>
                  <tr>
                    <th>Class Name</th>
                    <th>Trainer</th>
                    <th>Schedule</th>
                    <th>Booked On</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($my_bookings as $booking): ?>
                    <tr>
                      <td><strong><?= htmlspecialchars($booking['title']) ?></strong></td>
                      <td><?= htmlspecialchars($booking['trainer_name']) ?></td>
                      <td><?= htmlspecialchars($booking['schedule']) ?></td>
                      <td><?= date('M d, Y', strtotime($booking['booking_date'])) ?></td>
                      <td>
                        <!-- FIXED: Action points to controllers/process -->
                        <form action="/gym-booking-v10/controllers/process/admin_action.php" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                          <input type="hidden" name="action" value="cancel_booking">
                          <input type="hidden" name="id" value="<?= $booking['id'] ?>">
                          <button type="submit" class="btn btn-sm btn-danger">Cancel</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <div class="alert alert-info mb-0">
              You haven't booked any classes yet. <a href="/gym-booking-v10/views/pages/classes.php" class="alert-link">Browse classes</a>
            </div>
          <?php endif; ?>
        </div>
        
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../footer.php'; ?>