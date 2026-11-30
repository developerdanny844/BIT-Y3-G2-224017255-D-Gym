<?php
$page_title = "D Gym — Manage Trainers";
$base       = "../../";
$active     = "dashboard";

require_once __DIR__ . '/../../models/db.php';
include __DIR__ . '/../header.php';

if (!$is_logged_in || $user_role !== 'admin') { 
    header("Location: /gym-booking-v10/views/pages/login.php"); 
    exit; 
}

$trainers = $pdo->query("SELECT * FROM trainers ORDER BY id DESC")->fetchAll();
?>

<section class="section">
  <div class="container">
    <h2 class="mb-4">Manage Trainers</h2>
    
    <?php if(isset($_GET['msg'])): ?>
      <div class="alert alert-success">Action completed successfully.</div>
    <?php endif; ?>
    <?php if(isset($_GET['error'])): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <div class="row">
      <!-- ADD TRAINER -->
      <div class="col-md-4">
        <div class="card p-4">
          <h5>Add New Trainer</h5>
          <!-- FIXED: Action points to controllers/process -->
          <form action="/gym-booking-v10/controllers/process/admin_action.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="add_trainer">
            <div class="mb-3"><label>Name</label><input type="text" name="name" class="form-control" required></div>
            <div class="mb-3"><label>Specialty</label><input type="text" name="specialty" class="form-control" required></div>
            <div class="mb-3"><label>Bio</label><textarea name="bio" class="form-control" rows="3" required></textarea></div>
            <div class="mb-3"><label>Photo</label><input type="file" name="image_file" class="form-control" accept="image/*"></div>
            <button type="submit" class="btn btn-brand w-100">Add Trainer</button>
          </form>
        </div>
      </div>

      <!-- TABLE -->
      <div class="col-md-8">
        <div class="card p-4">
          <table class="table">
            <thead><tr><th>Trainer</th><th>Specialty</th><th>Action</th></tr></thead>
            <tbody>
              <?php foreach($trainers as $t): ?>
                <tr>
                  <td>
                    <div class="d-flex align-items-center">
                      <?php 
                        $img_src = $t['image_url'];
                        if (strpos($img_src, 'http') !== 0 && strpos($img_src, 'uploads/') === 0) {
                            $img_src = '../../' . $img_src;
                        }
                      ?>
                      <img src="<?= htmlspecialchars($img_src) ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%; margin-right: 10px;">
                      <strong><?= htmlspecialchars($t['name']) ?></strong>
                    </div>
                  </td>
                  <td><?= htmlspecialchars($t['specialty']) ?></td>
                  <td>
                    <!-- FIXED: Links point to views/pages/ -->
                    <a href="/gym-booking-v10/views/pages/edit_trainer.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-brand me-1">Edit</a>
                    <form action="/gym-booking-v10/controllers/process/admin_action.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this trainer?');">
                      <input type="hidden" name="action" value="delete_trainer">
                      <input type="hidden" name="id" value="<?= $t['id'] ?>">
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