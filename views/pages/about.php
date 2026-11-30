<?php
$page_title = "D Gym — About";
$base       = "../";
$active     = "about";

include "../includes/header.php";
?>

<section class="section">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title">About <?= SITE_NAME ?></h2>
      <p class="section-subtitle">Your fitness journey starts here.</p>
    </div>
    <div class="row align-items-center g-5">
      <div class="col-md-6">
        <img src="https://images.unsplash.com/photo-1571902943202-507ec2618e8f?auto=format&fit=crop&w=1000&q=80" class="img-fluid rounded" alt="Gym interior">
      </div>
      <div class="col-md-6">
        <h3 class="mb-3">Who We Are</h3>
        <p><?= SITE_NAME ?> has been serving the community for over a decade. We believe fitness should be accessible, friendly and fun — regardless of your starting point.</p>
        <h3 class="mb-3 mt-4">Our Mission</h3>
        <p>To help every member reach their personal fitness goals through expert coaching, structured classes and a supportive environment.</p>
        <h3 class="mb-3 mt-4">Our Values</h3>
        <ul>
          <li><strong>Community</strong> — we train together and grow together.</li>
          <li><strong>Consistency</strong> — small, steady progress beats quick fixes.</li>
          <li><strong>Respect</strong> — every body is welcome here.</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../footer.php'; ?>