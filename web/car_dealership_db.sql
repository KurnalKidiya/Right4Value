

CREATE TABLE `cars` (
  `id` int(11) NOT NULL,
  `year` int(11) NOT NULL,
  `model` varchar(255) NOT NULL,
  `type` enum('sedan','suv','hatchback','coupe','crossover') NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `status` enum('new','used') NOT NULL DEFAULT 'new',
  `mileage` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `cars` (`id`, `year`, `model`, `type`, `price`, `image`, `status`, `mileage`, `description`, `created_at`) VALUES
(1, 2025, 'Sedan X', 'sedan', 2500000.00, 'images/sedan.jpg', 'new', NULL, 'Experience luxury and performance.', '2025-10-07 13:37:06'),
(2, 2024, 'SUV Pro', 'suv', 3000000.00, 'images/suv.jpg', 'new', NULL, 'Adventure awaits with this powerful SUV.', '2025-10-07 13:37:06'),
(3, 2023, 'Hatchback Z', 'hatchback', 1800000.00, 'images/hatchback.jpg', 'used', 35000, 'Compact, efficient, and fun to drive.', '2025-10-07 13:37:06'),
(4, 2022, 'Coupe Sport', 'coupe', 2850000.00, 'images/coupe.jpg', 'used', 42000, 'Sporty design with high performance.', '2025-10-07 13:37:06'),
(5, 2023, 'Crossover Y', 'crossover', 2175000.00, 'images/crossover.jpg', 'new', NULL, 'Versatile family vehicle.', '2025-10-07 13:37:06'),
(6, 2022, 'Sedan W', 'sedan', 1500000.00, 'images/sedan-used.jpg', 'used', 28000, 'Reliable daily driver.', '2025-10-07 13:37:06'),
(7, 2021, 'SUV M', 'suv', 2000000.00, 'images/suv-used.jpg', 'used', 50000, 'Spacious and durable SUV.', '2025-10-07 13:37:06'),
(8, 2020, 'Hatchback V', 'hatchback', 1200000.00, 'images/hatchback-used.jpg', 'used', 65000, 'Affordable city car.', '2025-10-07 13:37:06'),
(9, 2024, 'Mini Cooper', 'hatchback', 3500000.00, 'images/minicooper.jpg', 'new', NULL, 'Fun and stylish compact car.', '2025-10-07 13:37:06'),
(10, 2025, 'Electric Hatch', 'hatchback', 2200000.00, 'images/hatchback.jpg', 'new', NULL, 'Eco-friendly electric vehicle.', '2025-10-07 13:37:06'),
(11, 2022, 'Crossover Q', 'crossover', 1700000.00, 'images/crossover.jpg', 'used', 30000, 'Practical crossover for all terrains.', '2025-10-07 13:37:06');


CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `purchases` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `car_id` int(11) NOT NULL,
  `payment_method` enum('full_payment','emi','cash','credit_card') NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `down_payment` decimal(10,2) DEFAULT 0.00,
  `emi_months` int(11) DEFAULT NULL,
  `monthly_emi` decimal(10,2) DEFAULT NULL,
  `status` enum('pending','approved','rejected','cancelled') DEFAULT 'pending',
  `purchase_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `purchases` (`id`, `user_id`, `car_id`, `payment_method`, `total_amount`, `down_payment`, `emi_months`, `monthly_emi`, `status`, `purchase_date`) VALUES
(1, 1, 1, 'emi', 2500000.00, 500000.00, 24, 112500.00, 'pending', '2025-10-07 13:43:09'),
(2, 2, 3, 'emi', 1800000.00, 500000.00, 12, 113385.72, 'pending', '2025-10-07 13:49:19');

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `text` text NOT NULL,
  `author` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `testimonials` (`id`, `text`, `author`, `created_at`) VALUES
(1, 'Great service and excellent cars! The staff was incredibly helpful and made the entire buying process a breeze. Highly recommend Right4Value!', 'Rohan Jani', '2025-10-07 13:37:06'),
(2, 'Highly recommended dealership. I found the perfect car for my family, and the financing options were very flexible. A truly transparent experience.', 'Nishant Khatri', '2025-10-07 13:37:06'),
(3, 'Very friendly staff and smooth process from start to finish. They answered all my questions patiently and I never felt pressured. Fantastic!', 'Ayesha Mehta', '2025-10-07 13:37:06'),
(4, 'Best car buying experience I\''ve had! The quality of used cars is top-notch, and their after-sales service is exceptional.', 'Rahul Desai', '2025-10-07 13:37:06'),
(5, 'Right4Value truly lives up to its name. Got a great deal on my new SUV and the team went above and beyond to ensure my satisfaction.', 'Priya Sharma', '2025-10-07 13:37:06');



CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `reg_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `users` (`id`, `fullname`, `email`, `password`, `reg_date`) VALUES
(1, 'Sample User', 'sample@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2025-10-07 13:37:06'),
(2, 'aa', 'a@gmail.com', '$2y$10$PftGggjPW8k2jt2NB7.kF.xjCkiFbONDZK3aD20DlS0YmImtP3yGW', '2025-10-07 13:40:24');


ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_cars_type_status` (`type`,`status`),
  ADD KEY `idx_cars_year` (`year`);


ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_contacts_email` (`email`);


ALTER TABLE `purchases`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_purchases_user` (`user_id`),
  ADD KEY `idx_purchases_car` (`car_id`),
  ADD KEY `idx_purchases_status` (`status`);


ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_email` (`email`);


ALTER TABLE `cars`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;


ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;


ALTER TABLE `purchases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;


ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;


ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;


ALTER TABLE `purchases`
  ADD CONSTRAINT `purchases_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `purchases_ibfk_2` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`);
COMMIT;

