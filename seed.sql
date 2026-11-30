USE `gym_booking_db`;

-- Admin User (Password: Daniel@123)
INSERT INTO `users` (`full_name`, `email`, `password`, `role`) 
VALUES ('Daniel', 'danielnsengiyumva35@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'admin');

-- Trainers
INSERT INTO `trainers` (`name`, `specialty`, `bio`, `image_url`) VALUES
('Sarah Khan', 'Yoga & Mindfulness', '10 years of experience teaching Hatha and Vinyasa yoga.', 'https://images.unsplash.com/photo-1594381898411-846e7d193883?auto=format&fit=crop&w=800&q=80'),
('Omar Ali', 'Cycling & Cardio', 'Former competitive cyclist. Brings energy to every spin session.', 'https://images.unsplash.com/photo-1567013127542-490d757e51fc?auto=format&fit=crop&w=800&q=80');

-- Classes
INSERT INTO `classes` (`title`, `category`, `trainer_id`, `schedule`, `seats`, `image_url`) VALUES
('Morning Yoga', 'yoga', 1, 'Mon/Wed/Fri — 7:00 AM', 20, 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=800&q=80'),
('Spin Power', 'cardio', 2, 'Tue/Thu — 6:00 PM', 15, 'https://images.unsplash.com/photo-1595078475328-1ab05d0a6a0e?auto=format&fit=crop&w=800&q=80');