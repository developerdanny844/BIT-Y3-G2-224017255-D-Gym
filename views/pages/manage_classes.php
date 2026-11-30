<?php
$page_title = "D Gym — Manage Classes";
$base       = "../../";
$active     = "dashboard";

require_once __DIR__ . '/../../models/db.php';
include __DIR__ . '/../header.php';

if (!$is_logged_in || $user_role !== 'admin') { 
    header("Location: /gym-booking-v10/views/pages/login.php"); 
    exit; 
}

$classes = $pdo->query("SELECT c.*, t.name as trainer_name FROM classes c JOIN trainers t ON c.trainer_id = t.id ORDER BY c.id DESC")->fetchAll();
$trainers = $pdo->query("SELECT id, name FROM trainers")->fetchAll();
?>

<section class="section">
  <div class="container">
    <h2 class="mb-4">Manage Classes</h2>
    
    <?php if(isset($_GET['msg'])): ?>
      <div class="alert alert-success">Action completed successfully.</div>
    <?php endif; ?>
    <?php if(isset($_GET['error'])): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <div class="row">
      <!-- ADD CLASS -->
      <div class="col-md-4">
        <div class="card p-4">
          <h5>Add New Class</h5>
          <!-- FIXED: Action points to controllers/process -->
          <form action="/gym-booking-v10/controllers/process/admin_action.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="add_class">
            <div class="mb-3"><label>Title</label><input type="text" name="title" class="form-control" required></div>
            <div class="mb-3">
              <label>Category</label>
              <select name="category" class="form-control" required>
                <option value="yoga">Yoga</option><option value="cardio">Cardio</option><option value="strength">Strength</option>
              </select>
            </div>
            <div class="mb-3">
              <label>Trainer</label>
              <select name="trainer_id" class="form-control" required>
                <option value="">Select Trainer...</option>
                <?php foreach($trainers as $t): ?>
                  <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="mb-3"><label>Schedule</label><input type="text" name="schedule" class="form-control" placeholder="e.g. Mon 6PM" required></div>
            <div class="mb-3"><label>Seats</label><input type="number" name="seats" class="form-control" required></div>
            <div class="mb-3"><label>Image</label><input type="file" name="image_file" class="form-control" accept="image/*"></div>
            <button type="submit" class="btn btn-brand w-100">Add Class</button>
          </form>
        </div>
      </div>

      <!-- TABLE -->
      <div class="col-md-8">
        <div class="card p-4">
          <table class="table">
            <thead><tr><th>Class</th><th>Trainer</th><th>Schedule</th><th>Action</th></tr></thead>
            <tbody>
              <?php foreach($classes as $c): ?>
                <tr>
                  <td>
                    <div class="d-flex align-items-center">
                      <?php 
                        $img_src = $c['image_url'];
                        if (strpos($img_src, 'http') !== 0 && strpos($img_src, 'uploads/') === 0) {
                            $img_src = '../../' . $img_src;
                        }
                      ?>
                      <img src="<?= htmlspecialchars($img_src) ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px; margin-right: 10px;">
                      <strong><?= htmlspecialchars($c['title']) ?></strong>
                    </div>
                  </td>
                  <td><?= htmlspecialchars($c['trainer_name']) ?></td>
                  <td><?= htmlspecialchars($c['schedule']) ?></td>
                  <td>
                    <!-- FIXED: Links point to views/pages/ -->
                    <a href="/gym-booking-v10/views/pages/edit_class.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-brand me-1">Edit</a>
                    <form action="/gym-booking-v10/controllers/process/admin_action.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this class?');">
                      <input type="hidden" name="action" value="delete_class">
                      <input type="hidden" name="id" value="<?= $c['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          <a href="/gym-booking-v10/views/pages/admin.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../footer.php'; ?>