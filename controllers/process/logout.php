<?php
session_start();
session_unset();
session_destroy();

// Redirect back to the root index.php (Go up 2 levels)
header('Location: /gym-booking-v10/index.php');
exit;