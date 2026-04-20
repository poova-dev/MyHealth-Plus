-- Database: u726595168_medimind_pro

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--
-- Password is 'password123' (hashed)
-- Password for admin is 'admin123'

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2023-01-01 10:00:00'),
(2, 'Jane Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2023-01-02 11:30:00'),
(3, 'Admin User', 'admin@medmind.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2023-01-01 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `medicines`
--

CREATE TABLE `medicines` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `description` text,
  `price` decimal(10,2) DEFAULT '0.00',
  `stock` int(11) DEFAULT '0',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `medicines`
--

INSERT INTO `medicines` (`id`, `name`, `brand`, `description`, `price`, `stock`, `created_at`) VALUES
(1, 'Paracetamol 500mg', 'Panadol', 'Effective pain reliever and fever reducer.', 5.00, 100, '2023-01-10 10:00:00'),
(2, 'Ibuprofen 200mg', 'Advil', 'Non-steroidal anti-inflammatory drug (NSAID).', 8.50, 50, '2023-01-10 10:05:00'),
(3, 'Amoxicillin 500mg', 'Amoxil', 'Antibiotic used to treat bacterial infections.', 12.00, 30, '2023-01-11 09:00:00'),
(4, 'Cetirizine 10mg', 'Zyrtec', 'Antihistamine for allergy relief.', 6.75, 80, '2023-01-12 14:20:00'),
(5, 'Aspirin 81mg', 'Bayer', 'Low dose aspirin regimen.', 4.50, 120, '2023-01-13 16:45:00'),
(6, 'Metformin 500mg', 'Glucophage', 'Medication for type 2 diabetes.', 15.00, 60, '2023-01-14 11:10:00'),
(7, 'Atorvastatin 20mg', 'Lipitor', 'Statin medication to lower cholesterol.', 20.00, 40, '2023-01-15 13:30:00'),
(8, 'Omeprazole 20mg', 'Prilosec', 'Proton pump inhibitor for acid reflux.', 18.00, 55, '2023-01-16 08:15:00');

-- --------------------------------------------------------

--
-- Table structure for table `ai_chat`
--

CREATE TABLE `ai_chat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `role` enum('user','assistant') NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `fk_chat_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `ai_chat`
--

INSERT INTO `ai_chat` (`id`, `user_id`, `role`, `content`, `created_at`) VALUES
(1, 1, 'user', 'I have a headache and mild fever.', '2023-01-20 09:00:00'),
(2, 1, 'assistant', 'I am not a doctor, but common causes include tension headaches, flu, or dehydration. Please consult a professional if symptoms persist.', '2023-01-20 09:00:05'),
(3, 1, 'user', 'What medicine should I take?', '2023-01-20 09:01:00'),
(4, 1, 'assistant', 'For mild pain and fever, over-the-counter options like Paracetamol are often used. Always check labels and consult a pharmacist.', '2023-01-20 09:01:05'),
(5, 2, 'user', 'My stomach hurts after eating.', '2023-01-21 12:30:00'),
(6, 2, 'assistant', 'It could be indigestion or acid reflux. Avoid spicy foods and lying down immediately after meals.', '2023-01-21 12:30:05');

COMMIT;
