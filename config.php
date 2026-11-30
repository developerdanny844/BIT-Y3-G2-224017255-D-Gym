<?php
/* ============================================================
   D Gym — Global configuration & Database Credentials
   ============================================================ */

// Site info
define('SITE_NAME', 'D Gym');
define('SITE_TAGLINE', 'Book Your Gym Class Online');
define('SITE_YEAR', date('Y'));

// URLs
define('BASE_URL', '/gym-booking-v4/');

// Database Credentials (WAMPServer defaults)
define('DB_HOST', 'localhost');
define('DB_NAME', 'gym_booking_db');
define('DB_USER', 'root');
define('DB_PASS', 'Daniel@123'); // WAMP default is empty

// Set timezone just in case
date_default_timezone_set('Africa/Kigali'); // Change if you are in a different timezone
?>