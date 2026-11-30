<?php
$page_title = "D Gym — Classes";
$base       = "../../";
$active     = "classes";

require_once __DIR__ . '/../../models/db.php';

$sql = "SELECT classes.id, classes.title, classes.category, classes.schedule, classes.seats, classes.image_url, trainers.name AS trainer_name 
        FROM classes 
        JOIN trainers ON classes.trainer_id = trainers.id 
        ORDER BY classes.id ASC";
$stmt = $pdo->query($sql);
$classes = $stmt->fetchAll();

$status = $_GET['status'] ?? '';
$error  = $_GET['error'] ?? '';

include __DIR__ . '/../header.php';
?>

<section class="section">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title">Our Classes</h2>
      <p class="section-subtitle">Browse the full weekly schedule and pick what fits you.</p>
    </div>

    <?php if ($status === 'booked'): ?>
      <div class="alert alert-success alert-dismissible fade show">
        Class booked successfully! Check your dashboard to view it.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php elseif (!empty($error)): ?>
      <div class="alert alert-danger alert-dismissible fade show">
        <?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <!-- FIXED: Filter bar layout -->
    <div class="row mb-4 g-2">
      <div class="col-md-6">
        <input type="text" id="classSearch" class="form-control" placeholder="Search by class or trainer...">
      </div>
      <div class="col-md-4">
        <select id="classCategory" class="form-select form-control">
          <option value="all">All Categories</option>
          <option value="yoga">Yoga</option>
          <option value="cardio">Cardio</option>
          <option value="strength">Strength</option>
        </select>
      </div>
      <div class="col-md-2">
        <button id="filterBtn" class="btn btn-brand w-100">Filter</button>
      </div>
    </div>

    <div class="row g-4">
      <?php foreach ($classes as $class): ?>
        <div class="col-md-4">
          <div class="card h-100 class-card" 
               data-title="<?= htmlspecialchars($class['title']) ?>" 
               data-category="<?= htmlspecialchars($class['category']) ?>" 
               data-trainer="<?= htmlspecialchars($class['trainer_name']) ?>">
            
            <?php 
              $img_src = $class['image_url'];
              if (strpos($img_src, 'http') !== 0) {
                  $img_src = '../../' . ltrim($img_src, './');
              }
            ?>
            
            <!-- FIXED: Image fits properly -->
            <img src="<?= htmlspecialchars($img_src) ?>" 
                 class="card-img-top" 
                 alt="<?= htmlspecialchars($class['title']) ?>" 
                 style="height: 250px; object-fit: cover; object-position: center;"
                 onerror="this.src='https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=800&q=80';">
            
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?= htmlspecialchars($class['title']) ?></h5>
              <p class="card-text mb-1"><strong>Trainer:</strong> <?= htmlspecialchars($class['trainer_name']) ?></p>
              <p class="card-text mb-1"><strong>Schedule:</strong> <?= htmlspecialchars($class['schedule']) ?></p>
              <p class="card-text"><strong>Seats:</strong> <?= htmlspecialchars($class['seats']) ?></p>
              
              <form action="/gym-booking-v10/controllers/process/book.php" method="POST" class="mt-auto">
                <input type="hidden" name="class_id" value="<?= $class['id'] ?>">
                <?php if ($is_logged_in): ?>
                  <button type="submit" class="btn btn-accent w-100">Book Now</button>
                <?php else: ?>
                  <a href="/gym-booking-v10/views/pages/login.php?error=Please login to book a class." class="btn btn-accent w-100">Login to Book</a>
                <?php endif; ?>
              </form>

            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div id="noResults" class="text-center text-muted my-4" style="display:none;">
      <p class="mb-0">No classes match your search. Try a different keyword or category.</p>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../footer.php'; ?>