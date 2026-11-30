<?php
$page_title = "D Gym — Contact";
$base       = "../../";
$active     = "contact";

// 1. Go up TWO levels to find models/db.php
require_once __DIR__ . '/../../models/db.php';
// 2. Include the header from the views folder (go up 1 level)
include __DIR__ . '/../header.php';

// Read status messages from URL
$status = $_GET['status'] ?? '';
$error  = $_GET['error'] ?? '';
?>

<section class="section">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title">Contact Us</h2>
      <p class="section-subtitle">Have a question? We'd love to hear from you.</p>
    </div>

    <div class="row g-5">
      <!-- LEFT SIDE: YOUR DETAILS -->
      <div class="col-md-5">
        <h4 class="mb-3">Get in Touch</h4>
        <p><strong>Email:</strong> danielnsengiyumva35@gmail.com</p>
        <p><strong>Phone:</strong> 0781915844</p>
        <p><strong>Location:</strong> Huye City</p>
        <p><strong>Hours:</strong> Mon–Sat, 6:00 AM – 10:00 PM</p>
      </div>

      <!-- RIGHT SIDE: FORM -->
      <div class="col-md-7">
        
        <!-- Show Success or Error Alerts -->
        <?php if ($status === 'success'): ?>
          <div class="alert alert-success">
            Your message has been sent successfully! We will get back to you soon.
          </div>
        <?php elseif (!empty($error)): ?>
          <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
          </div>
        <?php endif; ?>

        <!-- FORM ACTION points to the NEW controllers folder -->
        <form action="/gym-booking-v10/controllers/process/contact.php" method="POST">
          
          <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
          
          <div class="mb-3">
            <label for="contactName" class="form-label">Full Name</label>
            <input type="text" class="form-control" id="contactName" name="contactName" 
                   value="<?= $is_logged_in ? htmlspecialchars($user_name) : '' ?>" 
                   placeholder="Your name" required>
          </div>

          <div class="mb-3">
            <label for="contactEmail" class="form-label">Email Address</label>
            <input type="email" class="form-control" id="contactEmail" name="contactEmail" 
                   placeholder="you@example.com" required>
          </div>

          <div class="mb-3">
            <label for="contactMessage" class="form-label">Message</label>
            <textarea class="form-control" id="contactMessage" name="contactMessage" rows="5" placeholder="How can we help?" required></textarea>
          </div>

          <button type="submit" class="btn btn-brand">Send Message</button>
        </form>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../footer.php'; ?>