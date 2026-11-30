<?php
$page_title = "D Gym — Edit Class";
$base       = "../../";
$active     = "dashboard";

require_once __DIR__ . '/../../models/db.php';
include __DIR__ . '/../header.php';

if (!$is_logged_in || $user_role !== 'admin') { 
    header("Location: /gym-booking-v10/views/pages/login.php"); 
    exit; 
}

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM classes WHERE id = ?");
$stmt->execute([$id]);
$class = $stmt->fetch();

if (!$class) { die("Class not found."); }

$trainers = $pdo->query("SELECT id, name FROM trainers")->fetchAll();
?>

<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-sm p-4">
          <h3 class="mb-4">Edit Class</h3>
          
          <!-- Action points directly to the new controller path -->
          <form action="/gym-booking-v10/controllers/process/admin_action.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="edit_class">
            <input type="hidden" name="id" value="<?= $class['id'] ?>">
            
            <div class="mb-3">
              <label class="form-label">Class Title</label>
              <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($class['title']) ?>" required>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Category</label>
              <select name="category" class="form-select form-control" required>
                <option value="yoga" <?= $class['category'] == 'yoga' ? 'selected' : '' ?>>Yoga</option>
                <option value="cardio" <?= $class['category'] == 'cardio' ? 'selected' : '' ?>>Cardio</option>
                <option value="strength" <?= $class['category'] == 'strength' ? 'selected' : '' ?>>Strength</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Trainer</label>
              <select name="trainer_id" class="form-select form-control" required>
                <?php foreach($trainers as $t): ?>
                  <option value="<?= $t['id'] ?>" <?= $class['trainer_id'] == $t['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($t['name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Schedule</label>
              <input type="text" name="schedule" class="form-control" value="<?= htmlspecialchars($class['schedule']) ?>" required>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Total Seats</label>
              <input type="number" name="seats" class="form-control" value="<?= htmlspecialchars($class['seats']) ?>" required>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Current Photo</label><br>
              <?php 
                  $img_src = $class['image_url'];
                  // FIXED: Logic to find the image in the root uploads folder
                  if (strpos($img_src, 'http') !== 0) {
                      if (strpos($img_src, 'uploads/') === 0) {
                          $img_src = '../../' . $img_src;
                      }
                  }
              ?>
              <img src="<?= htmlspecialchars($img_src) ?>" style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px; background: #eee;" class="mb-2">
              <input type="file" name="image_file" class="form-control" accept="image/*">
              <small class="text-muted">Leave empty to keep current photo.</small>
            </div>

            <button type="submit" class="btn btn-brand w-100">Update Class</button>
            <a href="/gym-booking-v10/views/pages/manage_classes.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../footer.php'; ?>