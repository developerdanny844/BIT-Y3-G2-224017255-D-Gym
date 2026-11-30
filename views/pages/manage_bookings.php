<?php
$page_title = "D Gym — Manage Bookings";
$base       = "../../";
$active     = "dashboard";

require_once __DIR__ . '/../../models/db.php';
include __DIR__ . '/../header.php';

if (!$is_logged_in || $user_role !== 'admin') { 
    header("Location: /gym-booking-v10/views/pages/login.php"); 
    exit; 
}

$bookings = $pdo->query("
    SELECT b.id, u.full_name, c.title, b.booking_date 
    FROM bookings b 
    JOIN users u ON b.user_id = u.id 
    JOIN classes c ON b.class_id = c.id 
    ORDER BY b.booking_date DESC
")->fetchAll();
?>

<section class="section">
  <div class="container">
    <h2 class="mb-4">All Bookings</h2>
    
    <?php if(isset($_GET['msg'])): ?>
      <div class="alert alert-success">
        Action completed successfully.
      </div>
    <?php endif; ?>

    <div class="card p-4">
      <?php if (count($bookings) > 0): ?>
        <table class="table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Customer</th>
              <th>Class</th>
              <th>Date</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($bookings as $b): ?>
              <tr>
                <td>#<?= $b['id'] ?></td>
                <td><?= htmlspecialchars($b['full_name']) ?></td>
                <td><?= htmlspecialchars($b['title']) ?></td>
                <td><?= date('M d, Y h:i A', strtotime($b['booking_date'])) ?></td>
                <td>
                  <!-- FIXED: Action now points to the controllers folder -->
                  <form action="/gym-booking-v10/controllers/process/admin_action.php" method="POST" onsubmit="return confirm('Cancel this booking?');">
                    <input type="hidden" name="action" value="cancel_booking">
                    <input type="hidden" name="id" value="<?= $b['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-danger">Cancel</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else: ?>
        <p class="text-muted mb-0">No bookings found.</p>
      <?php endif; ?>
      
      <a href="/gym-booking-v10/views/pages/admin.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../footer.php'; ?>