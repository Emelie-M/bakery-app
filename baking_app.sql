-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Dec 15, 2026 at 03:10 AM
-- Server version: 11.8.5-MariaDB-log
-- PHP Version: 8.5.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `baking_app`
--
CREATE DATABASE IF NOT EXISTS `baking_app` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `baking_app`;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `description` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `cat_name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Breads', 'Freshly baked artisan breads, rolls and savoury loaves.', '2026-12-14 21:44:08'),
(2, 'Pastries', 'Flaky, buttery pastries baked fresh each morning.', '2026-12-14 21:44:08'),
(3, 'Cakes', 'Whole cakes and celebration cakes made in-house.', '2026-12-14 21:44:08'),
(4, 'Cookies', 'Classic and specialty cookies baked in small batches.', '2026-12-14 21:44:08'),
(5, 'Muffins & Scones', 'Breakfast muffins and tender, freshly baked scones.', '2026-12-14 21:44:08'),
(6, 'Tarts & Pies', 'Fruit tarts, cream tarts and homemade pies.', '2026-12-14 21:44:08'),
(7, 'Breakfast', 'Breakfast treats, croissants and morning favourites.', '2026-12-14 21:44:08'),
(8, 'Seasonal Treats', 'Limited-time bakery treats made with seasonal ingredients.', '2026-12-14 21:44:08');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
CREATE TABLE IF NOT EXISTS `customers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `join_date` date DEFAULT curdate(),
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_customer_user` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=64 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `user_id`, `first_name`, `last_name`, `email`, `address`, `phone`, `date_of_birth`, `join_date`, `created_at`) VALUES
(1, NULL, 'Émilie', 'Dubois', 'emilie.dubois@email.com', NULL, '514-555-0101', '1992-03-15', '2023-06-15', '2026-09-08 14:26:09'),
(2, NULL, 'Marc', 'Tremblay', 'marc.tremblay@email.com', NULL, '514-555-0102', '1988-07-22', '2023-04-20', '2026-09-08 14:26:09'),
(3, NULL, 'Sophie', 'Gagnon', 'sophie.gagnon@email.com', NULL, '514-555-0103', '1995-11-08', '2023-08-10', '2026-09-08 14:26:09'),
(4, NULL, 'Jean', 'Leblanc', 'jean.leblanc@email.com', NULL, '450-555-0104', '1990-01-30', '2023-09-05', '2026-09-08 14:26:09'),
(5, NULL, 'Amélie', 'Bouchard', 'amelie.bouchard@email.com', NULL, '514-555-0105', '1993-05-17', '2023-07-12', '2026-09-08 14:26:09'),
(6, NULL, 'Alexandre', 'Roy', 'alexandre.roy@email.com', NULL, '450-555-0106', '1987-12-03', '2023-03-08', '2026-09-08 14:26:09'),
(7, NULL, 'Isabelle', 'Martin', 'isabelle.martin@email.com', NULL, '514-555-0107', '1996-09-25', '2023-10-01', '2026-09-08 14:26:09'),
(8, NULL, 'David', 'Lavoie', 'david.lavoie@email.com', NULL, '450-555-0108', '1985-04-12', '2023-05-18', '2026-09-08 14:26:09'),
(9, NULL, 'Catherine', 'Beaulieu', 'catherine.beaulieu@email.com', NULL, '418-555-0109', '1991-02-28', '2023-06-22', '2026-09-08 14:26:09'),
(10, NULL, 'Philippe', 'Côté', 'philippe.cote@email.com', NULL, '819-555-0110', '1989-08-14', '2023-05-30', '2026-09-08 14:26:09'),
(11, NULL, 'Marie-Claude', 'Pelletier', 'mc.pelletier@email.com', NULL, '514-555-0111', '1994-12-11', '2023-09-18', '2026-09-08 14:26:09'),
(12, NULL, 'Vincent', 'Morin', 'vincent.morin@email.com', NULL, '450-555-0112', '1986-06-07', '2023-03-25', '2026-09-08 14:26:09'),
(13, NULL, 'Julie', 'Fortin', 'julie.fortin@email.com', NULL, '418-555-0113', '1993-04-19', '2023-08-08', '2026-09-08 14:26:09'),
(14, NULL, 'Patrick', 'Bélanger', 'patrick.belanger@email.com', NULL, '819-555-0114', '1987-10-02', '2023-04-15', '2026-09-08 14:26:09'),
(15, NULL, 'Nathalie', 'Girard', 'nathalie.girard@email.com', NULL, '514-555-0115', '1992-07-24', '2023-07-03', '2026-09-08 14:26:09'),
(16, NULL, 'François', 'Bergeron', 'francois.bergeron@email.com', NULL, '418-555-0116', '1990-11-16', '2023-06-10', '2026-09-08 14:26:09'),
(17, NULL, 'Stéphanie', 'Lévesque', 'stephanie.levesque@email.com', NULL, '450-555-0117', '1995-01-08', '2023-09-12', '2026-09-08 14:26:09'),
(18, NULL, 'Benoit', 'Simard', 'benoit.simard@email.com', NULL, '819-555-0118', '1984-03-21', '2023-05-07', '2026-09-08 14:26:09'),
(19, NULL, 'Manon', 'Rousseau', 'manon.rousseau@email.com', NULL, '514-555-0119', '1991-09-13', '2023-08-20', '2026-09-08 14:26:09'),
(20, NULL, 'Christian', 'Gauthier', 'christian.gauthier@email.com', NULL, '418-555-0120', '1988-05-29', '2023-04-02', '2026-09-08 14:26:09'),
(21, NULL, 'Maxime', 'Ouellet', 'maxime.ouellet@email.com', NULL, '514-555-0121', '1994-06-18', '2023-07-22', '2026-09-08 14:26:09'),
(22, NULL, 'Véronique', 'Lapointe', 'veronique.lapointe@email.com', NULL, '450-555-0122', '1991-10-05', '2023-05-14', '2026-09-08 14:26:09'),
(23, NULL, 'Gabriel', 'Nadeau', 'gabriel.nadeau@email.com', NULL, '418-555-0123', '1989-02-14', '2023-02-28', '2026-09-08 14:26:09'),
(24, NULL, 'Audrey', 'Cloutier', 'audrey.cloutier@email.com', NULL, '819-555-0124', '1996-08-30', '2023-10-08', '2026-09-08 14:26:09'),
(25, NULL, 'Simon', 'Caron', 'simon.caron@email.com', NULL, '514-555-0125', '1987-04-25', '2023-03-15', '2026-09-08 14:26:09'),
(26, NULL, 'Mélanie', 'Demers', 'melanie.demers@email.com', NULL, '450-555-0126', '1993-12-09', '2023-08-01', '2026-09-08 14:26:09'),
(27, NULL, 'Olivier', 'Dufresne', 'olivier.dufresne@email.com', NULL, NULL, '1990-07-11', '2023-06-05', '2026-09-08 14:26:09'),
(28, NULL, 'Karine', 'Poirier', 'karine.poirier@email.com', NULL, '418-555-0128', '1995-03-22', '2023-09-20', '2026-09-08 14:26:09'),
(29, NULL, 'Mathieu', 'Landry', 'mathieu.landry@email.com', NULL, '819-555-0129', '1986-11-17', '2023-01-10', '2026-09-08 14:26:09'),
(30, NULL, 'Chantal', 'Savard', 'chantal.savard@email.com', NULL, '514-555-0130', '1992-09-08', '2023-11-02', '2026-09-08 14:26:09'),
(31, NULL, 'Éric', 'Thériault', 'eric.theriault@email.com', NULL, '450-555-0131', '1988-01-28', '2023-04-18', '2026-09-08 14:26:09'),
(32, NULL, 'Josée', 'Plante', 'josee.plante@email.com', NULL, NULL, '1994-05-13', '2023-07-09', '2026-09-08 14:26:09'),
(33, NULL, 'Sébastien', 'Michaud', 'sebastien.michaud@email.com', NULL, '418-555-0133', '1991-08-06', '2023-06-27', '2026-09-08 14:26:09'),
(34, NULL, 'Annie', 'Laroche', 'annie.laroche@email.com', NULL, '819-555-0134', '1997-02-19', '2023-10-15', '2026-09-08 14:26:09'),
(35, NULL, 'Frédéric', 'Tessier', 'frederic.tessier@email.com', NULL, '514-555-0135', '1985-10-31', '2023-02-14', '2026-09-08 14:26:09'),
(36, NULL, 'Caroline', 'Boisvert', 'caroline.boisvert@email.com', NULL, '450-555-0136', '1993-07-04', '2023-08-23', '2026-09-08 14:26:09'),
(37, NULL, 'Nicolas', 'Hamel', 'nicolas.hamel@email.com', NULL, NULL, '1990-04-16', '2023-05-30', '2026-09-08 14:26:09'),
(38, NULL, 'Sylvie', 'Fournier', 'sylvie.fournier@email.com', NULL, '418-555-0138', '1989-12-25', '2023-03-07', '2026-09-08 14:26:09'),
(39, NULL, 'Martin', 'Mercier', 'martin.mercier@email.com', NULL, '819-555-0139', '1996-06-02', '2023-09-01', '2026-09-08 14:26:09'),
(40, NULL, 'Diane', 'Carrier', 'diane.carrier@email.com', NULL, '514-555-0140', '1984-09-14', '2023-04-25', '2026-09-08 14:26:09'),
(41, NULL, 'Alain', 'Villeneuve', 'alain.villeneuve@email.com', NULL, '450-555-0141', '1992-03-08', '2023-07-16', '2026-09-08 14:26:09'),
(42, NULL, 'Lucie', 'Desrosiers', 'lucie.desrosiers@email.com', NULL, '418-555-0142', '1995-11-21', '2023-10-30', '2026-09-08 14:26:09'),
(43, NULL, 'Yannick', 'Paquette', 'yannick.paquette@email.com', NULL, NULL, '1988-08-09', '2023-11-15', '2026-09-08 14:26:09'),
(44, NULL, 'Josiane', 'Lemieux', 'josiane.lemieux@email.com', NULL, '819-555-0144', '1991-01-03', '2023-06-12', '2026-09-08 14:26:09'),
(45, NULL, 'Hugo', 'Champagne', 'hugo.champagne@email.com', NULL, '514-555-0145', '1994-04-27', '2023-02-20', '2026-09-08 14:26:09'),
(46, NULL, 'Mireille', 'Parenteau', 'mireille.parenteau@email.com', NULL, '450-555-0146', '1987-07-15', '2023-08-08', '2026-09-08 14:26:09'),
(47, NULL, 'Luc', 'Arsenault', 'luc.arsenault@email.com', NULL, '418-555-0147', '1993-10-19', '2023-05-03', '2026-09-08 14:26:09'),
(48, NULL, 'Geneviève', 'Blais', 'genevieve.blais@email.com', NULL, '819-555-0148', '1990-02-06', '2023-09-25', '2026-09-08 14:26:09'),
(49, NULL, 'Pascal', 'Charron', 'pascal.charron@email.com', NULL, '514-555-0149', '1986-05-23', '2023-03-31', '2026-09-08 14:26:09'),
(58, 1, 'Jordan', 'Andradi', 'jordan@andradi.ca', 'Home', '1234567890', '2004-01-03', '2026-12-14', '2026-12-14 05:01:34'),
(59, 2, 'Test', 'Test', 'Test@test.ca', 'asdasd', NULL, NULL, '2026-12-14', '2026-12-14 05:43:44'),
(60, NULL, 'dasads', 'adsads', 'asdads@asdadsdas.ca', NULL, NULL, NULL, '2026-12-14', '2026-12-14 05:44:05'),
(61, NULL, 'Testtt', 'Testtttttt', 'Test@gmail.com', 'Testy road', NULL, NULL, '2026-12-14', '2026-12-15 00:40:42'),
(62, 4, 'Test', 'Test', 'test@test.ca', 'Testy road', NULL, NULL, '2026-12-14', '2026-12-15 00:45:33'),
(63, NULL, 'noAcc', 'noAcc', 'noAcc@gmail.com', 'noAccSt', NULL, NULL, '2026-12-14', '2026-12-15 00:48:48');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp(),
  `featured` enum('no','yes') NOT NULL DEFAULT 'no',
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `stock_quantity`, `created_at`, `updated_at`, `featured`) VALUES
(1, 1, 'Country Sourdough Loaf', 'Naturally leavened sourdough with a crisp crust and an airy, chewy crumb.', 8.50, 24, '2026-12-14 21:44:08', '2026-12-14 21:44:08', 'yes'),
(2, 1, 'Multigrain Bread', 'Hearty loaf made with whole grains, seeds and a touch of honey.', 7.25, 18, '2026-12-14 21:44:08', '2026-12-14 21:44:08', 'no'),
(3, 1, 'French Baguette', 'Traditional French-style baguette with a golden crust and soft centre.', 4.25, 30, '2026-12-14 21:44:08', '2026-12-14 21:44:08', 'yes'),
(4, 1, 'Cinnamon Raisin Bread', 'Soft, lightly sweet bread filled with cinnamon and raisins.', 7.75, 14, '2026-12-14 21:44:08', '2026-12-14 21:44:08', 'no'),
(5, 2, 'Butter Croissant', 'Classic laminated croissant with a crisp exterior and buttery layers.', 4.50, 28, '2026-12-14 21:44:08', '2026-12-14 21:44:08', 'yes'),
(6, 2, 'Chocolate Croissant', 'Flaky butter croissant filled with rich dark chocolate.', 5.25, 20, '2026-12-14 21:44:08', '2026-12-14 21:44:08', 'yes'),
(7, 2, 'Almond Croissant', 'Buttery croissant filled with almond cream and topped with sliced almonds.', 5.75, 16, '2026-12-14 21:44:08', '2026-12-14 21:44:08', 'no'),
(8, 2, 'Pain au Raisin', 'Laminated pastry spiralled with vanilla custard and raisins.', 4.95, 18, '2026-12-14 21:44:08', '2026-12-14 21:44:08', 'no'),
(9, 3, 'Vanilla Celebration Cake', 'Two-layer vanilla cake with vanilla buttercream, suitable for celebrations.', 42.00, 6, '2026-12-14 21:44:08', '2026-12-14 21:44:08', 'yes'),
(10, 3, 'Chocolate Fudge Cake', 'Rich chocolate cake layered with smooth chocolate fudge frosting.', 46.00, 5, '2026-12-14 21:44:08', '2026-12-14 21:44:08', 'yes'),
(11, 3, 'Carrot Cake', 'Moist spiced carrot cake with cream cheese frosting and walnuts.', 39.00, 5, '2026-12-14 21:44:08', '2026-12-14 21:44:08', 'no'),
(12, 4, 'Chocolate Chip Cookie', 'Soft-centred cookie packed with semi-sweet chocolate chips.', 3.25, 40, '2026-12-14 21:44:08', '2026-12-14 21:44:08', 'yes'),
(13, 4, 'Double Chocolate Cookie', 'Rich cocoa cookie with dark and milk chocolate chunks.', 3.50, 32, '2026-12-14 21:44:08', '2026-12-14 21:44:08', 'no'),
(14, 4, 'Oatmeal Raisin Cookie', 'Chewy oatmeal cookie with raisins and a hint of cinnamon.', 3.00, 28, '2026-12-14 21:44:08', '2026-12-14 21:44:08', 'no'),
(15, 5, 'Blueberry Muffin', 'Tender muffin filled with blueberries and topped with a light sugar crust.', 4.25, 20, '2026-12-14 21:44:08', '2026-12-14 21:44:08', 'yes'),
(16, 5, 'Banana Walnut Muffin', 'Moist banana muffin with toasted walnuts.', 4.25, 16, '2026-12-14 21:44:08', '2026-12-14 21:44:08', 'no'),
(17, 5, 'Maple Pecan Scone', 'Buttery scone with toasted pecans and a maple glaze.', 4.75, 18, '2026-12-14 21:44:08', '2026-12-14 21:44:08', 'no'),
(18, 6, 'Lemon Tart', 'Buttery tart shell filled with bright, tangy lemon custard.', 6.50, 12, '2026-12-14 21:44:08', '2026-12-14 21:44:08', 'yes'),
(19, 6, 'Strawberry Fruit Tart', 'Vanilla pastry cream topped with fresh strawberries in a crisp tart shell.', 7.25, 10, '2026-12-14 21:44:08', '2026-12-14 21:44:08', 'no'),
(20, 6, 'Apple Crumble Pie', 'Classic apple pie with a spiced apple filling and buttery crumble topping.', 28.00, 7, '2026-12-14 21:44:08', '2026-12-14 21:44:08', 'yes'),
(21, 7, 'Ham & Cheese Croissant', 'Flaky croissant filled with savoury ham and melted cheese.', 6.75, 14, '2026-12-14 21:44:08', '2026-12-14 21:44:08', 'no'),
(22, 7, 'Spinach & Feta Danish', 'Golden savoury pastry filled with spinach and feta cheese.', 6.25, 12, '2026-12-14 21:44:08', '2026-12-14 21:44:08', 'no'),
(23, 8, 'Gingerbread Cookie', 'Seasonal spiced gingerbread cookie with a delicate crisp edge.', 3.75, 30, '2026-12-14 21:44:08', '2026-12-14 21:44:08', 'no'),
(24, 8, 'Cranberry Orange Loaf', 'Seasonal loaf cake with dried cranberries and fresh orange zest.', 12.50, 8, '2026-12-14 21:44:08', '2026-12-14 21:44:08', 'yes');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

DROP TABLE IF EXISTS `product_images`;
CREATE TABLE IF NOT EXISTS `product_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `file_path`, `is_primary`, `created_at`) VALUES
(5, 1, 'uploads/products/product_2ed22de42130df2943a2b880ad895788.jpg', 1, '2026-12-14 21:58:06'),
(6, 2, 'uploads/products/product_8b6ae433b9ce312030ae040b76b60c95.jpg', 1, '2026-12-14 21:59:12'),
(7, 3, 'uploads/products/product_e7898deb02fa0e25c1eed9a2a9e96301.jpg', 1, '2026-12-14 21:59:26'),
(8, 4, 'uploads/products/product_e329fb2dbda90cc74852c3095a78d935.jpg', 1, '2026-12-14 21:59:39'),
(9, 5, 'uploads/products/product_506165285e46f32809894c7d5b24981c.jpg', 1, '2026-12-14 21:59:55'),
(10, 6, 'uploads/products/product_5d9a03abfdd37b007bf4f48fee519018.jpg', 1, '2026-12-14 22:00:13'),
(11, 7, 'uploads/products/product_2069c6bf6560e3885c324b0935457a77.jpg', 1, '2026-12-14 22:00:23'),
(12, 8, 'uploads/products/product_dc7cc3de6d512f7ac8e6d2ad64e33405.jpg', 1, '2026-12-14 22:00:33'),
(13, 9, 'uploads/products/product_20f4224a8932f2c8706a7419727f06c1.jpg', 1, '2026-12-14 22:00:43'),
(14, 10, 'uploads/products/product_9c0993374073de34d141c2618d5744b1.jpg', 1, '2026-12-14 22:00:54'),
(15, 11, 'uploads/products/product_923ed793bf03ce94b02f12ea2d361c1f.jpg', 1, '2026-12-14 22:01:13'),
(16, 12, 'uploads/products/product_43d0cb23215e5df918cb253cf66ccb5b.jpg', 1, '2026-12-14 22:01:24'),
(17, 13, 'uploads/products/product_9dc31c0b431725160d570d8a28b95be0.jpg', 1, '2026-12-14 22:01:34'),
(18, 14, 'uploads/products/product_11d5c61c4a1444ce8fc7eb8304c320ab.jpg', 1, '2026-12-14 22:01:42'),
(19, 15, 'uploads/products/product_c8775dd16e3128b8b6801342483051b8.jpg', 1, '2026-12-14 22:01:54'),
(20, 16, 'uploads/products/product_a7db713803cef886e147c2fac33d905e.jpg', 1, '2026-12-14 22:02:04'),
(21, 17, 'uploads/products/product_697b5a7d0e52257d350841e8648e3104.jpg', 1, '2026-12-14 22:02:15'),
(22, 18, 'uploads/products/product_cd81a2493aee9fab67f893e37b7b3862.jpg', 1, '2026-12-14 22:02:24'),
(23, 19, 'uploads/products/product_a452502e24fe74a340eac33dfefd4bb3.jpg', 1, '2026-12-14 22:02:34'),
(24, 20, 'uploads/products/product_907e2803c2f5250243ef73e96f7cb5fb.jpg', 1, '2026-12-14 22:02:45'),
(25, 21, 'uploads/products/product_af0ee2e328b5add293aa4378d5be79bd.jpg', 1, '2026-12-14 22:02:57'),
(26, 22, 'uploads/products/product_88fb920a067404bc81b58b8e38c57b83.jpg', 1, '2026-12-14 22:03:07'),
(27, 23, 'uploads/products/product_3c7392cf11a002ef014523679f0a9342.jpg', 1, '2026-12-14 22:03:16'),
(28, 24, 'uploads/products/product_ff5849497a90ff9c101ccc6e0f73c20e.jpg', 1, '2026-12-14 22:03:27');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

DROP TABLE IF EXISTS `transactions`;
CREATE TABLE IF NOT EXISTS `transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('New','Preparing','Out for delivery','Completed','Cancelled') NOT NULL DEFAULT 'New',
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `idx_transactions_customer` (`customer_id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `customer_id`, `date`, `price`, `status`) VALUES
(1, NULL, NULL, '2026-11-03 08:42:00', 240.00, 'Completed'),
(2, NULL, NULL, '2026-11-05 10:15:00', 140.00, 'Completed'),
(3, NULL, NULL, '2026-11-09 13:20:00', 246.00, 'Completed'),
(4, NULL, NULL, '2026-11-14 09:05:00', 184.00, 'Preparing'),
(5, NULL, NULL, '2026-11-18 11:32:00', 157.00, 'Completed'),
(6, NULL, NULL, '2026-11-22 08:18:00', 250.00, 'Out for delivery'),
(7, NULL, NULL, '2026-11-27 15:47:00', 327.00, 'Completed'),
(8, NULL, NULL, '2026-12-02 09:26:00', 254.00, 'Preparing'),
(9, NULL, NULL, '2026-12-05 12:10:00', 61.00, 'New'),
(10, NULL, NULL, '2026-12-08 08:55:00', 136.00, 'Completed'),
(11, NULL, NULL, '2026-12-11 14:40:00', 69.00, 'Cancelled'),
(12, NULL, NULL, '2026-12-14 10:05:00', 230.00, 'New');

-- --------------------------------------------------------

--
-- Table structure for table `transaction_products`
--

DROP TABLE IF EXISTS `transaction_products`;
CREATE TABLE IF NOT EXISTS `transaction_products` (
  `transaction_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`transaction_id`,`product_id`),
  KEY `product_id` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaction_products`
--

INSERT INTO `transaction_products` (`transaction_id`, `product_id`, `quantity`, `unit_price`) VALUES
(1, 1, 1, 24.00),
(1, 5, 2, 28.00),
(1, 12, 4, 40.00),
(2, 3, 2, 30.00),
(2, 6, 2, 20.00),
(2, 15, 2, 20.00),
(3, 9, 1, 6.00),
(3, 12, 6, 40.00),
(4, 2, 1, 18.00),
(4, 5, 4, 28.00),
(4, 17, 3, 18.00),
(5, 10, 1, 5.00),
(5, 13, 4, 32.00),
(5, 18, 2, 12.00),
(6, 1, 2, 24.00),
(6, 3, 3, 30.00),
(6, 7, 2, 16.00),
(6, 15, 4, 20.00),
(7, 12, 8, 40.00),
(7, 20, 1, 7.00),
(8, 5, 6, 28.00),
(8, 6, 4, 20.00),
(8, 9, 1, 6.00),
(9, 11, 1, 5.00),
(9, 18, 3, 12.00),
(9, 19, 2, 10.00),
(10, 4, 1, 14.00),
(10, 8, 3, 18.00),
(10, 16, 2, 16.00),
(10, 17, 2, 18.00),
(11, 10, 1, 5.00),
(11, 13, 2, 32.00),
(12, 1, 1, 24.00),
(12, 2, 1, 18.00),
(12, 23, 6, 30.00),
(12, 24, 1, 8.00);

-- --------------------------------------------------------

--
-- Table structure for table `two_factor_auth`
--

DROP TABLE IF EXISTS `two_factor_auth`;
CREATE TABLE IF NOT EXISTS `two_factor_auth` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `secret` varchar(255) NOT NULL,
  `enabled_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','customer') NOT NULL DEFAULT 'customer',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `username`, `email`, `password_hash`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Jordan', 'Andradi', 'Jordan', 'jordan@andradi.ca', '$2y$12$eo88.3b/4dfLUqEDl65UWurdDerNrKio2mdLhqFUptCjlqcEQimLa', 'admin', '2026-11-09 20:11:49', '2026-11-26 15:41:02'),
(2, 'Jordan', 'Andradi', 'Jordan6131', 'jordanandradi@gmail.com', '$2y$12$2dGsVGiHelr3A4NjV0/tj.KiZytpwm30xdOxadc6.92p6K0MLTASe', 'customer', '2026-11-09 20:14:34', '2026-12-08 21:55:44'),
(4, 'Test', 'Test', 'Test', 'test@test.ca', '$2y$12$H/rFmOygwQZPvmcqJf2j4eiSiNMs/02RIZaD.HfuI0J1Cio/RD5t2', 'customer', '2026-11-26 16:19:54', '2026-12-14 19:43:47'),
(5, 'Emelie', 'Mejia-Cornejo', 'Emelie', 'emelie@coeursucre.com', '$2y$12$p7cmyTRfqlwF2tU.myMcKO6t0SVdqY2B66HOvOIyoFJ/EEjk17JIC', 'admin', '2026-11-26 16:39:30', '2026-11-26 16:39:42');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `fk_customers_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `fk_transactions_customers` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`);

--
-- Constraints for table `transaction_products`
--
ALTER TABLE `transaction_products`
  ADD CONSTRAINT `fk_transaction_products_transactions` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `two_factor_auth`
--
ALTER TABLE `two_factor_auth`
  ADD CONSTRAINT `two_factor_auth_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
