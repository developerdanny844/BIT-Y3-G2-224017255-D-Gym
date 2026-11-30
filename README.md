# D Gym — Online Gym Class Booking System

A complete, full-stack web application built for a university project. It allows customers to register, browse gym classes, and book them online, while administrators can manage classes, trainers, bookings, and read customer messages.

## 🚀 Technologies Used
- **Frontend:** HTML5, CSS3 (Vanilla, no frameworks), JavaScript (ES6, Fetch API)
- **Backend:** PHP 8 (Sessions, PDO, MVC structure)
- **Database:** MySQL (3NF Schema)
- **Security:** CSRF Tokens, Password Hashing, Prepared Statements, XSS Prevention.

## 🛠️ Setup & Installation Guide

1. Move this project folder into your WAMP `www` directory (`C:\wamp64\www\gym-booking-v10\`).
2. Open `http://localhost/phpmyadmin/` and create a database named `gym_booking_db`.
3. Import `schema.sql` into the database to create the tables.
4. Import `seed.sql` into the database to insert the admin user and starter data.
5. Create a folder named `uploads` in the root of the project.
6. Go to `http://localhost/gym-booking-v10/index.php`.

## 🔐 DB Credentials & Admin Login
- **DB Host:** localhost
- **DB User:** root
- **DB Pass:** (empty)
- **Admin Email:** danielnsengiyumva35@gmail.com
- **Admin Password:** Daniel@123

## 🗺️ Application Routes
- `/index.php` — Homepage
- `/views/pages/classes.php` — View gym classes
- `/views/pages/trainers.php` — View trainers
- `/views/pages/login.php` — Login page
- `/views/pages/register.php` — Registration page
- `/views/pages/dashboard.php` — Customer dashboard
- `/views/pages/admin.php` — Admin dashboard
- `/api/search_classes.php` — JSON API for live search

## 🎥 Demo Video
- **Video Link:** (Paste your YouTube link or video file path here)