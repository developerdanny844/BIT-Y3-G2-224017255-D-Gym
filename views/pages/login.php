<?php
session_start();
// Go up TWO levels to find models/db.php
require_once __DIR__ . '/../../models/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Security Error: CSRF token validation failed.");
    }

    $email    = trim($_POST['loginEmail'] ?? '');
    $password = $_POST['loginPassword']   ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        $error = "No account found with that email address.";
    } elseif (!password_verify($password, $user['password'])) {
        $error = "Incorrect password. Please try again.";
    } else {
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header('Location: admin.php');
        } else {
            header('Location: dashboard.php');
        }
        exit;
    }
}

$page_title      = "D Gym — Login";
$base            = "../../"; // Need to go up 2 levels for CSS/JS to work
$active          = "login";
$load_validation = false; 

// Include the header from the views folder (go up 1 level)
include __DIR__ . '/../header.php';
?>

<div class="form-container">
    <div class="form-card">
        <h2>Login</h2>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- FORM ACTION points to the new controllers folder -->
        <form action="/gym-booking-v10/controllers/process/login.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            
            <div class="mb-3">
                <label for="loginEmail" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="loginEmail" name="loginEmail" placeholder="you@example.com" required>
            </div>
            <div class="mb-3">
                <label for="loginPassword" class="form-label">Password</label>
                <input type="password" class="form-control" id="loginPassword" name="loginPassword" placeholder="Your password" required>
            </div>
            <button type="submit" class="btn btn-brand w-100 mb-3">Login</button>
        </form>
        
        <p class="text-center mb-0">
            Don't have an account? <a href="register.php">Register here</a>
        </p>
    </div>
</div>

<!-- Include the footer from the views folder (go up 1 level) -->
<?php include __DIR__ . '/../footer.php'; ?>