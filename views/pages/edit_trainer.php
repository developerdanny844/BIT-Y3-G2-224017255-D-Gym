<?php
$page_title = "D Gym — Edit Trainer";
$base       = "../../";
$active     = "dashboard";

require_once __DIR__ . '/../../models/db.php';
include __DIR__ . '/../header.php';

if (!$is_logged_in || $user_role !== 'admin') { 
    header("Location: /gym-booking-v10/views/pages/login.php"); 
    exit; 
}

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM trainers WHERE id = ?");
$stmt->execute([$id]);
$trainer = $stmt->fetch();

if (!$trainer) { die("Trainer not found."); }
?>

<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-sm p-4">
          <h3 class="mb-4">Edit Trainer</h3>
          
          <!-- FIXED: Action points to controllers/process -->
          <form action="/gym-booking-v10/controllers/process/admin_action.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="edit_trainer">
            <input type="hidden" name="id" value="<?= $trainer['id'] ?>">
            
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($trainer['name']) ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Specialty</label>
              <input type="text" name="specialty" class="form-control" value="<?= htmlspecialchars($trainer['specialty']) ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Bio</label>
              <textarea name="bio" class="form-control" rows="3" required><?= htmlspecialchars($trainer['bio']) ?></textarea>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Current Photo</label><br>
              <?php 
                  $img_src = $trainer['image_url'];
                  if (strpos($img_src, 'http') !== 0 && strpos($img_src, 'uploads/') === 0) {
                      $img_src = '../../' . $img_src;
                  }
              ?>
              <img src="<?= htmlspecialchars($img_src) ?>" style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;" class="mb-2">
              <input type="file" name="image_file" class="form-control" accept="image/*">
              <small class="text-muted">Leave empty to keep current photo.</small>
            </div>

            <button type="submit" class="btn btn-brand w-100">Update Trainer</button>
            <a href="/gym-booking-v10/views/pages/manage_trainers.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../footer.php'; ?>