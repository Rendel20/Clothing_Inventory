-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 05, 2026 at 03:42 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `inv_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `brand` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `brand`) VALUES
(2, 'Adidas'),
(8, 'Burberry'),
(9, 'Chanel'),
(6, 'Gucci'),
(4, 'H&M'),
(7, 'Louis Vuitton'),
(1, 'Nike'),
(10, 'Prada'),
(29, 'rages'),
(5, 'Uniqlo'),
(3, 'Zara');

-- --------------------------------------------------------

--
-- Table structure for table `deletedrecordstemp`
--

CREATE TABLE `deletedrecordstemp` (
  `indx` int(11) DEFAULT NULL,
  `brandID` int(11) DEFAULT NULL,
  `Prod_name` varchar(255) DEFAULT NULL,
  `Types` varchar(255) DEFAULT NULL,
  `Prod_quantity` int(11) DEFAULT NULL,
  `Prod_QTR` int(11) DEFAULT NULL,
  `Prod_Reorder` int(11) DEFAULT NULL,
  `Prod_price` decimal(10,2) DEFAULT NULL,
  `Prod_prevPrice` decimal(10,2) DEFAULT NULL,
  `Prod_DO` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `deletedrecordstemp`
--

INSERT INTO `deletedrecordstemp` (`indx`, `brandID`, `Prod_name`, `Types`, `Prod_quantity`, `Prod_QTR`, `Prod_Reorder`, `Prod_price`, `Prod_prevPrice`, `Prod_DO`) VALUES
(2, 2, 'DEF-456', 'Shorts', 50, 30, 0, 24.99, NULL, '2024-05-31'),
(1, 1, 'ABC-123', 'T-shirts', 70, 50, 0, 29.99, NULL, '2024-05-31'),
(3, 3, 'GHI-789', 'Socks', 120, 100, 0, 9.99, NULL, '2024-05-31'),
(4, 4, 'JKL-012', 'Bags', 40, 20, 0, 49.99, NULL, '2024-05-31'),
(5, 5, 'MNO-345', 'Shoes', 25, 15, 0, 79.99, NULL, '2024-05-31'),
(6, 6, 'PQR-678', 'Pants', 35, 25, 0, 39.99, NULL, '2024-05-31'),
(7, 7, 'STU-901', 'T-shirts', 65, 45, 0, 27.99, NULL, '2024-05-31'),
(8, 8, 'VWX-234', 'Shorts', 55, 35, 0, 22.99, NULL, '2024-05-31'),
(9, 9, 'YZA-567', 'Socks', 110, 90, 0, 8.99, NULL, '2024-05-31'),
(10, 10, 'BCD-890', 'Bags', 38, 18, 0, 46.99, 45.99, '2024-05-31'),
(11, 1, 'EFG-123', 'Shoes', 30, 20, 0, 69.99, NULL, '2024-05-31'),
(12, 2, 'HIJ-456', 'Pants', 60, 40, 0, 34.99, NULL, '2024-05-31'),
(13, 3, 'KLM-789', 'T-shirts', 80, 60, 0, 25.99, NULL, '2024-05-31'),
(14, 4, 'NOP-012', 'Shorts', 70, 50, 0, 20.99, NULL, '2024-05-31'),
(15, 5, 'QRS-345', 'Socks', 100, 80, 0, 7.99, NULL, '2024-05-31'),
(16, 6, 'TUV-678', 'Bags', 45, 25, 0, 54.99, NULL, '2024-05-31'),
(17, 7, 'WXY-901', 'Shoes', 20, 10, 0, 89.99, NULL, '2024-05-31'),
(18, 8, 'ZAB-234', 'Pants', 50, 30, 0, 29.99, NULL, '2024-05-31'),
(19, 9, 'CDE-567', 'T-shirts', 75, 55, 0, 32.99, NULL, '2024-05-31'),
(20, 10, 'FGH-890', 'Shorts', 65, 45, 0, 19.99, NULL, '2024-05-31'),
(29, 1, 'XYZ-123', 'Shoes', 20, 10, 0, 59.99, NULL, '2024-05-31'),
(30, 11, 'AAA-122', 'Sleepers', 10, 5, 0, 50.00, NULL, '2024-03-26'),
(51, 1, 'XYZ-001', 'T-shirts', 10, 15, 1, 20.00, NULL, '2024-06-02'),
(50, 10, 'FGH-890', 'Shorts', 65, 45, 0, 19.99, NULL, '2024-05-31'),
(52, 12, 'AAAA-111', 'qqq', 20, 15, 0, 549.00, 249.00, '2024-06-03'),
(53, 9, 'paw2', 'tshirt', 10, 5, 0, 249.00, NULL, '2024-06-03'),
(54, 29, 'AAAA-111', 'keyboard', 12, 15, 1, 249.00, NULL, '2024-06-05'),
(50, 10, 'AVD-223', 'Jeans', 10, 5, 0, 599.99, NULL, '2024-06-05'),
(55, 8, 'AAAA-111', 'bfsfsdf', 20, 15, 0, 1111.00, NULL, '2024-06-05');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `indx` int(11) NOT NULL,
  `Prod_name` varchar(10) DEFAULT NULL,
  `Types` varchar(255) DEFAULT NULL,
  `Prod_quantity` int(11) DEFAULT NULL,
  `Prod_QTR` int(11) DEFAULT NULL,
  `Prod_Reorder` int(11) DEFAULT NULL,
  `Prod_price` decimal(10,2) DEFAULT NULL,
  `Prod_prevPrice` decimal(10,2) DEFAULT NULL,
  `Prod_DO` datetime DEFAULT NULL,
  `brandID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`indx`, `Prod_name`, `Types`, `Prod_quantity`, `Prod_QTR`, `Prod_Reorder`, `Prod_price`, `Prod_prevPrice`, `Prod_DO`, `brandID`) VALUES
(31, 'ABC-123', 'T-shirts', 60, 50, 0, 40.00, 29.00, '2024-05-31 00:00:00', 1),
(32, 'DEF-456', 'Shorts', 40, 30, 0, 249.00, 24.00, '2024-05-31 00:00:00', 2),
(33, 'GHI-789', 'Socks', 150, 100, 0, 9.00, 9.99, '2024-05-31 00:00:00', 3),
(34, 'JKL-012', 'Bags', 50, 20, 0, 49.00, 49.99, '2024-05-31 00:00:00', 4),
(35, 'MNO-345', 'Shoes', 20, 15, 0, 79.00, 79.99, '2024-05-31 00:00:00', 5),
(36, 'PQR-678', 'Pants', 30, 25, 0, 39.00, 39.99, '2024-05-31 00:00:00', 6),
(37, 'STU-901', 'T-shirts', 59, 45, 0, 39.00, 29.00, '2024-05-31 00:00:00', 7),
(38, 'VWX-234', 'Shorts', 55, 35, 0, 22.99, NULL, '2024-05-31 00:00:00', 8),
(39, 'YZA-567', 'Socks', 110, 90, 0, 8.99, NULL, '2024-05-31 00:00:00', 9),
(40, 'BCD-890', 'Bags', 90, 18, 0, 45.00, 45.99, '2024-05-31 00:00:00', 10),
(41, 'EFG-123', 'Shoes', 30, 20, 0, 69.00, 69.99, '2024-05-31 00:00:00', 1),
(42, 'HIJ-456', 'Pants', 60, 40, 0, 34.99, NULL, '2024-05-31 00:00:00', 2),
(43, 'KLM-789', 'T-shirts', 80, 60, 0, 25.99, NULL, '2024-05-31 00:00:00', 3),
(44, 'NOP-012', 'Shorts', 70, 50, 0, 20.99, NULL, '2024-05-31 00:00:00', 4),
(45, 'QRS-345', 'Socks', 100, 80, 0, 7.99, NULL, '2024-05-31 00:00:00', 5),
(46, 'TUV-678', 'Bags', 25, 25, 1, 54.99, NULL, '2024-05-31 00:00:00', 6),
(47, 'WXY-901', 'Shoes', 20, 10, 0, 89.99, NULL, '2024-05-31 00:00:00', 7),
(48, 'ZAB-234', 'Pants', 50, 30, 0, 29.99, NULL, '2024-05-31 00:00:00', 8),
(49, 'CDE-567', 'T-shirts', 70, 55, 0, 32.00, 32.99, '2024-05-31 00:00:00', 9);

--
-- Triggers `inventory`
--
DELIMITER $$
CREATE TRIGGER `delete_inventory_trigger2` BEFORE DELETE ON `inventory` FOR EACH ROW BEGIN
    -- Insert deleted records into the temporary table
    INSERT INTO DeletedRecordsTemp (indx, Prod_name, Types, Prod_quantity, Prod_QTR, Prod_Reorder, Prod_price, Prod_prevPrice, Prod_DO, brandID)
    VALUES (OLD.indx, OLD.Prod_name, OLD.Types, OLD.Prod_quantity, OLD.Prod_QTR, OLD.Prod_Reorder, OLD.Prod_price, OLD.Prod_prevPrice, OLD.Prod_DO, OLD.brandID);
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `reorder_one_trigger` BEFORE UPDATE ON `inventory` FOR EACH ROW BEGIN
    IF NEW.Prod_quantity <= NEW.Prod_QTR THEN
        SET NEW.Prod_Reorder = 1;
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `reorder_zero_trigger` BEFORE UPDATE ON `inventory` FOR EACH ROW BEGIN
    IF NEW.Prod_quantity > NEW.Prod_QTR THEN
        SET NEW.Prod_Reorder = 0;
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `set_Prod_reorder_trigger` BEFORE INSERT ON `inventory` FOR EACH ROW BEGIN
    IF NEW.Prod_quantity <= NEW.Prod_QTR THEN
        SET NEW.Prod_reorder = 1;
    ELSE
        SET NEW.Prod_reorder = 0;
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `update_prev_price_trigger` BEFORE UPDATE ON `inventory` FOR EACH ROW BEGIN
    IF NEW.Prod_price <> OLD.Prod_price THEN
        SET NEW.Prod_prevPrice = OLD.Prod_price;
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Stand-in structure for view `inventory_with_brands`
-- (See below for the actual view)
--
CREATE TABLE `inventory_with_brands` (
`indx` int(11)
,`Prod_name` varchar(10)
,`Types` varchar(255)
,`Prod_quantity` int(11)
,`Prod_QTR` int(11)
,`Prod_Reorder` int(11)
,`Prod_price` decimal(10,2)
,`Prod_prevPrice` decimal(10,2)
,`Prod_DO` datetime
,`Brand` varchar(255)
);

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `sales_date` date NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `product_name`, `price`, `total_amount`, `sales_date`, `quantity`) VALUES
(2, 'DEF-456', 249.00, 1245.00, '2024-06-05', 5),
(3, 'DEF-456', 249.00, 7470.00, '2024-06-05', 30),
(4, 'TUV-678', 54.99, 1099.80, '2024-07-11', 20);

-- --------------------------------------------------------

--
-- Stand-in structure for view `salesview`
-- (See below for the actual view)
--
CREATE TABLE `salesview` (
`id` int(11)
,`Types` varchar(255)
,`brand` varchar(255)
,`price` decimal(10,2)
,`total_amount` decimal(10,2)
,`sales_date` date
,`quantity` int(11)
);

-- --------------------------------------------------------

--
-- Structure for view `inventory_with_brands`
--
DROP TABLE IF EXISTS `inventory_with_brands`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `inventory_with_brands`  AS SELECT `i`.`indx` AS `indx`, `i`.`Prod_name` AS `Prod_name`, `i`.`Types` AS `Types`, `i`.`Prod_quantity` AS `Prod_quantity`, `i`.`Prod_QTR` AS `Prod_QTR`, `i`.`Prod_Reorder` AS `Prod_Reorder`, `i`.`Prod_price` AS `Prod_price`, `i`.`Prod_prevPrice` AS `Prod_prevPrice`, `i`.`Prod_DO` AS `Prod_DO`, `b`.`brand` AS `Brand` FROM (`inventory` `i` join `brands` `b` on(`i`.`brandID` = `b`.`id`)) ;

-- --------------------------------------------------------

--
-- Structure for view `salesview`
--
DROP TABLE IF EXISTS `salesview`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `salesview`  AS SELECT `s`.`id` AS `id`, `i`.`Types` AS `Types`, `b`.`brand` AS `brand`, `s`.`price` AS `price`, `s`.`total_amount` AS `total_amount`, `s`.`sales_date` AS `sales_date`, `s`.`quantity` AS `quantity` FROM ((`sales` `s` join `inventory` `i` on(`s`.`product_name` = `i`.`Prod_name`)) join `brands` `b` on(`i`.`brandID` = `b`.`id`)) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_brand` (`brand`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`indx`),
  ADD KEY `inventory_index` (`indx`,`Prod_name`,`Types`,`Prod_price`),
  ADD KEY `fk_brand` (`brandID`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `indx` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `inventory`
--
ALTER TABLE `inventory`
  ADD CONSTRAINT `fk_brand` FOREIGN KEY (`brandID`) REFERENCES `brands` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
