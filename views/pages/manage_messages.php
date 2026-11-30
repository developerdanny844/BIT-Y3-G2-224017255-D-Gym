<?php
$page_title = "D Gym — Customer Messages";
$base       = "../";
$active     = "dashboard";

require_once __DIR__ . '/../../models/db.php';
include __DIR__ . '/../header.php'; 

if (!$is_logged_in || $user_role !== 'admin') { 
    header("Location: login.php"); 
    exit; 
}

$messages = $pdo->query("SELECT * FROM messages ORDER BY sent_at DESC")->fetchAll();
?>

<section class="section">
  <div class="container">
    <h2 class="mb-4">Customer Messages</h2>
    
    <?php if(isset($_GET['msg'])): ?>
      <div class="alert alert-success">Action completed successfully.</div>
    <?php endif; ?>

    <div class="card p-4">
      <?php if (count($messages) > 0): ?>
        <div class="table-responsive">
          <table class="table">
            <thead><tr><th>Date</th><th>Name</th><th>Email</th><th>Message</th><th>Action</th></tr></thead>
            <tbody>
              <?php foreach($messages as $m): ?>
                <tr>
                  <td><?= date('M d, Y h:i A', strtotime($m['sent_at'])) ?></td>
                  <td><strong><?= htmlspecialchars($m['name']) ?></strong></td>
                  <td><?= htmlspecialchars($m['email']) ?></td>
                  <td><?= nl2br(htmlspecialchars($m['message'])) ?></td>
                  <td>
                    <form action="../process/admin_action.php" method="POST" onsubmit="return confirm('Delete this message?');">
                      <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                      <input type="hidden" name="action" value="delete_message">
                      <input type="hidden" name="id" value="<?= $m['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="alert alert-info mb-0">No messages yet.</div>
      <?php endif; ?>
      
      <a href="admin.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../footer.php'; ?>