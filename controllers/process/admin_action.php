<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/../../models/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $action = $_POST['action'] ?? '';

    // ==========================================
    // CANCEL BOOKING
    // ==========================================
    if ($action === 'cancel_booking') {
        $id = $_POST['id'] ?? 0;
        try {
            if ($_SESSION['user_role'] === 'admin') {
                $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ?");
                $stmt->execute([$id]);
                header('Location: /gym-booking-v10/views/pages/manage_bookings.php?msg=BookingCancelled');
            } else {
                $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ? AND user_id = ?");
                $stmt->execute([$id, $_SESSION['user_id']]);
                header('Location: /gym-booking-v10/views/pages/dashboard.php?msg=BookingCancelled');
            }
        } catch (Exception $e) {
            $redirect = ($_SESSION['user_role'] === 'admin') ? '/gym-booking-v10/views/pages/manage_bookings.php' : '/gym-booking-v10/views/pages/dashboard.php';
            header('Location: ' . $redirect . '?error=Cancel failed.');
        }
        exit;
    }

    // ==========================================
    // ADMIN-ONLY ACTIONS
    // ==========================================
    if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
        die("Unauthorized access.");
    }

    // ADD TRAINER
    if ($action === 'add_trainer') {
        $name = trim($_POST['name'] ?? '');
        $specialty = trim($_POST['specialty'] ?? '');
        $bio = trim($_POST['bio'] ?? '');
        // Default fallback image
        $image_url = 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=800&q=80';

        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK && !empty($_FILES['image_file']['name'])) {
            $fileTmpPath = $_FILES['image_file']['tmp_name'];
            $fileExtension = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
            if (in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $newFileName = uniqid('trainer_') . '.' . $fileExtension;
                // FIXED: Goes up two levels to find the root uploads folder
                if(move_uploaded_file($fileTmpPath, __DIR__ . '/../../uploads/' . $newFileName)) {
                    $image_url = 'uploads/' . $newFileName;
                }
            }
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO trainers (name, specialty, bio, image_url) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $specialty, $bio, $image_url]);
            header('Location: /gym-booking-v10/views/pages/manage_trainers.php?msg=TrainerAdded');
        } catch (Exception $e) {
            header('Location: /gym-booking-v10/views/pages/manage_trainers.php?error=' . urlencode('Failed to add trainer.'));
        }
        exit;
    }

    // EDIT TRAINER
    if ($action === 'edit_trainer') {
        $id = $_POST['id'] ?? 0;
        $name = trim($_POST['name'] ?? '');
        $specialty = trim($_POST['specialty'] ?? '');
        $bio = trim($_POST['bio'] ?? '');
        
        $stmt = $pdo->prepare("SELECT image_url FROM trainers WHERE id = ?");
        $stmt->execute([$id]);
        $current = $stmt->fetch();
        $image_url = $current ? $current['image_url'] : '';

        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK && !empty($_FILES['image_file']['name'])) {
            $fileTmpPath = $_FILES['image_file']['tmp_name'];
            $fileExtension = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
            if (in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $newFileName = uniqid('trainer_') . '.' . $fileExtension;
                if(move_uploaded_file($fileTmpPath, __DIR__ . '/../../uploads/' . $newFileName)) {
                    $image_url = 'uploads/' . $newFileName;
                }
            }
        }

        try {
            $stmt = $pdo->prepare("UPDATE trainers SET name = ?, specialty = ?, bio = ?, image_url = ? WHERE id = ?");
            $stmt->execute([$name, $specialty, $bio, $image_url, $id]);
            header('Location: /gym-booking-v10/views/pages/manage_trainers.php?msg=TrainerUpdated');
        } catch (Exception $e) {
            header('Location: /gym-booking-v10/views/pages/manage_trainers.php?error=' . urlencode('Failed to update trainer.'));
        }
        exit;
    }

    // DELETE TRAINER
    if ($action === 'delete_trainer') {
        $id = $_POST['id'] ?? 0;
        try {
            $stmt = $pdo->prepare("DELETE FROM trainers WHERE id = ?");
            $stmt->execute([$id]);
            header('Location: /gym-booking-v10/views/pages/manage_trainers.php?msg=TrainerDeleted');
        } catch (PDOException $e) {
            header('Location: /gym-booking-v10/views/pages/manage_trainers.php?error=' . urlencode('Cannot delete: Trainer is assigned to a class.'));
        }
        exit;
    }

    // ADD CLASS
    if ($action === 'add_class') {
        $title = trim($_POST['title'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $trainer_id = $_POST['trainer_id'] ?? 0;
        $schedule = trim($_POST['schedule'] ?? '');
        $seats = $_POST['seats'] ?? 0;
        
        $image_url = 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=800&q=80';

        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK && !empty($_FILES['image_file']['name'])) {
            $fileTmpPath = $_FILES['image_file']['tmp_name'];
            $fileExtension = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
            if (in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $newFileName = uniqid('class_') . '.' . $fileExtension;
                if(move_uploaded_file($fileTmpPath, __DIR__ . '/../../uploads/' . $newFileName)) {
                    $image_url = 'uploads/' . $newFileName;
                }
            }
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO classes (title, category, trainer_id, schedule, seats, image_url) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $category, $trainer_id, $schedule, $seats, $image_url]);
            header('Location: /gym-booking-v10/views/pages/manage_classes.php?msg=ClassAdded');
        } catch (Exception $e) {
            header('Location: /gym-booking-v10/views/pages/manage_classes.php?error=' . urlencode('Failed to add class.'));
        }
        exit;
    }

    // EDIT CLASS
    if ($action === 'edit_class') {
        $id = $_POST['id'] ?? 0;
        $title = trim($_POST['title'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $trainer_id = $_POST['trainer_id'] ?? 0;
        $schedule = trim($_POST['schedule'] ?? '');
        $seats = $_POST['seats'] ?? 0;
        
        $stmt = $pdo->prepare("SELECT image_url FROM classes WHERE id = ?");
        $stmt->execute([$id]);
        $current = $stmt->fetch();
        $image_url = $current ? $current['image_url'] : '';

        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK && !empty($_FILES['image_file']['name'])) {
            $fileTmpPath = $_FILES['image_file']['tmp_name'];
            $fileExtension = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
            if (in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $newFileName = uniqid('class_') . '.' . $fileExtension;
                if(move_uploaded_file($fileTmpPath, __DIR__ . '/../../uploads/' . $newFileName)) {
                    $image_url = 'uploads/' . $newFileName;
                }
            }
        }

        try {
            $stmt = $pdo->prepare("UPDATE classes SET title = ?, category = ?, trainer_id = ?, schedule = ?, seats = ?, image_url = ? WHERE id = ?");
            $stmt->execute([$title, $category, $trainer_id, $schedule, $seats, $image_url, $id]);
            header('Location: /gym-booking-v10/views/pages/manage_classes.php?msg=ClassUpdated');
        } catch (Exception $e) {
            header('Location: /gym-booking-v10/views/pages/manage_classes.php?error=' . urlencode('Failed to update class.'));
        }
        exit;
    }

    // DELETE CLASS
    if ($action === 'delete_class') {
        $id = $_POST['id'] ?? 0;
        try {
            $stmt = $pdo->prepare("DELETE FROM classes WHERE id = ?");
            $stmt->execute([$id]);
            header('Location: /gym-booking-v10/views/pages/manage_classes.php?msg=ClassDeleted');
        } catch (PDOException $e) {
            header('Location: /gym-booking-v10/views/pages/manage_classes.php?error=' . urlencode('Cannot delete: This class has active bookings.'));
        }
        exit;
    }

    // DELETE MESSAGE
    if ($action === 'delete_message') {
        $id = $_POST['id'] ?? 0;
        try {
            $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
            $stmt->execute([$id]);
            header('Location: /gym-booking-v10/views/pages/manage_messages.php?msg=MessageDeleted');
        } catch (Exception $e) {
            header('Location: /gym-booking-v10/views/pages/manage_messages.php?error=Failed to delete message.');
        }
        exit;
    }
}