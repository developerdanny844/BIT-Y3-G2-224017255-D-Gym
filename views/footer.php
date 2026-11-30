  </main>

  <footer class="footer">
    <div class="container">
      <p>&copy; <?= date('Y') ?> <?= SITE_NAME ?> —  All rights reserved.</p>
    </div>
  </footer>

  <!-- Use absolute paths so it works from any folder depth -->
  <script src="/gym-booking-v10/js/app.js"></script>
  
  <?php if (!empty($load_validation)): ?>
    <script src="/gym-booking-v10/js/validation.js"></script>
  <?php endif; ?>
  
</body>
</html>