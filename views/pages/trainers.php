<?php
$page_title = "D Gym — Trainers";
$base       = "../../";
$active     = "trainers";

require_once __DIR__ . '/../../models/db.php';
include __DIR__ . '/../header.php';

$sql = "SELECT * FROM trainers ORDER BY id ASC";
$stmt = $pdo->query($sql);
$trainers = $stmt->fetchAll();
?>

<section class="section">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title">Meet Our Trainers</h2>
      <p class="section-subtitle">Certified professionals dedicated to your progress.</p>
    </div>
    
    <div class="row g-4">
      <?php foreach ($trainers as $trainer): ?>
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            
            <?php 
              // Fix image path for local uploads
              $img_src = $trainer['image_url'];
              if (strpos($img_src, 'http') !== 0) {
                  // Go up two levels from views/pages to find the root uploads folder
                  $img_src = '../../' . ltrim($img_src, './');
              }
            ?>
            
            <!-- FIXED: object-fit: cover fills the box, object-position: top keeps faces visible -->
            <img src="<?= htmlspecialchars($img_src) ?>" 
                 class="card-img-top" 
                 alt="<?= htmlspecialchars($trainer['name']) ?>"
                 style="height: 300px; object-fit: cover; object-position: top;"
                 onerror="this.src='https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=800&q=80';">
            
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($trainer['name']) ?></h5>
              <p class="text-muted mb-2"><?= htmlspecialchars($trainer['specialty']) ?></p>
              <p class="card-text"><?= htmlspecialchars($trainer['bio']) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<?php include __DIR__ . '/../footer.php'; ?>