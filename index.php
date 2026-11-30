<?php
$page_title = "D Gym — Home";
$base       = "";
$active     = "home";

// Connect to DB using the new models path
require_once __DIR__ . '/models/db.php';

// Fetch 3 popular classes
$stmt = $pdo->query("SELECT classes.*, trainers.name AS trainer_name FROM classes JOIN trainers ON classes.trainer_id = trainers.id ORDER BY RAND() LIMIT 3");
$popular_classes = $stmt->fetchAll();

// Include the header from the new views path
include __DIR__ . '/views/header.php';
?>

<!-- HERO SECTION -->
<section class="hero">
  <div class="container">
    <h1>Book Your Gym Class Online</h1>
    <p>Reserve your spot in yoga, spinning, strength training and more — anytime, anywhere.</p>
    <!-- Updated Links to views/pages/ -->
    <a href="/gym-booking-v10/views/pages/classes.php" class="btn btn-accent btn-lg mb-2">Browse Classes</a>
    <a href="/gym-booking-v10/views/pages/register.php" class="btn btn-outline-light btn-lg mb-2">Create Account</a>
  </div>
</section>

<!-- FEATURES SECTION -->
<section class="section">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title">Why Choose <?= SITE_NAME ?>?</h2>
      <p class="section-subtitle">Simple booking. Real results.</p>
    </div>
    <div class="row">
      <div class="col-md-4">
        <div class="card text-center" style="padding: 30px;">
          <h3 class="card-title">Easy Booking</h3>
          <p class="card-text">Reserve classes in seconds with our simple online system.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card text-center" style="padding: 30px;">
          <h3 class="card-title">Expert Trainers</h3>
          <p class="card-text">Learn from certified, experienced fitness professionals.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card text-center" style="padding: 30px;">
          <h3 class="card-title">Flexible Schedule</h3>
          <p class="card-text">Morning, afternoon and evening classes — six days a week.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- POPULAR CLASSES SECTION -->
<section class="section bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title">Popular Classes</h2>
      <p class="section-subtitle">A few favourites from our weekly schedule.</p>
    </div>
    <div class="row">
      <?php foreach ($popular_classes as $class): ?>
        <div class="col-md-4">
          <div class="card">
            <?php 
              // Fix image path (since we are in the root, we don't need ../ for uploads)
              $img_src = $class['image_url'];
              if (strpos($img_src, 'http') !== 0) {
                  $img_src = '' . ltrim($img_src, './');
              }
            ?>
            <img src="<?= htmlspecialchars($img_src) ?>" class="card-img-top" alt="<?= htmlspecialchars($class['title']) ?>">
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($class['title']) ?></h5>
              <p class="text-muted mb-2">Trainer: <?= htmlspecialchars($class['trainer_name']) ?></p>
              <p><?= htmlspecialchars($class['schedule']) ?></p>
              <!-- Updated Link to views/pages/classes.php -->
              <a href="/gym-booking-v10/views/pages/classes.php" class="btn btn-brand mt-auto">View Details</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Include the footer from the new views path -->
<?php include __DIR__ . '/views/footer.php'; ?>