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

    $name     = trim($_POST['regName'] ?? '');
    $email    = trim($_POST['regEmail'] ?? '');
    $password = $_POST['regPassword'] ?? '';
    $confirm  = $_POST['regConfirm'] ?? '';

    if (strlen($name) < 3) {
        $error = "Please enter your full name.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            $error = "Email address is already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, 'customer')");
            $stmt->execute([$name, $email, $hashed_password]);

            // Redirect to login
            header('Location: /gym-booking-v10/views/pages/login.php?status=registered');
            exit;
        }
    }
}

$page_title      = "D Gym — Register";
$base            = "../../";
$active          = "register";
$load_validation = false;

// Include the header from the views folder (go up 1 level)
include __DIR__ . '/../header.php';
?>

<div class="form-container">
    <div class="form-card">
        <h2>Create Account</h2>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- ACTION points to the new controllers folder -->
        <form action="/gym-booking-v10/controllers/process/register.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            
            <div class="mb-3">
                <label for="regName" class="form-label">Full Name</label>
                <input type="text" class="form-control" id="regName" name="regName" placeholder="Your full name" required>
            </div>
            <div class="mb-3">
                <label for="regEmail" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="regEmail" name="regEmail" placeholder="you@example.com" required>
            </div>
            <div class="mb-3">
                <label for="regPassword" class="form-label">Password</label>
                <input type="password" class="form-control" id="regPassword" name="regPassword" placeholder="At least 6 characters" required>
            </div>
            <div class="mb-3">
                <label for="regConfirm" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="regConfirm" name="regConfirm" placeholder="Repeat your password" required>
            </div>
            <button type="submit" class="btn btn-brand w-100 mb-3">Register</button>
        </form>
        
        <p class="text-center mb-0">
            Already have an account? <a href="/gym-booking-v10/views/pages/login.php">Login here</a>
        </p>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>