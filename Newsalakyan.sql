-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 24, 2024 at 01:22 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `salakyan`
--

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `ID` int(11) NOT NULL,
  `Manufacturer` varchar(255) NOT NULL,
  `Model` varchar(255) NOT NULL,
  `Features` text NOT NULL,
  `Description` text NOT NULL,
  `Year` year(4) NOT NULL,
  `Category` varchar(255) NOT NULL,
  `Price` decimal(10,2) NOT NULL,
  `Images` text NOT NULL,
  `Status` enum('Available','Rented') DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`ID`, `Manufacturer`, `Model`, `Features`, `Description`, `Year`, `Category`, `Price`, `Images`, `Status`) VALUES
(3, 'Ford', 'F-150', 'ahhksahjsaashi', 'A robust pickup truck with versatile capabilities.', '2012', 'ewqrqwer', 40.00, 'https://s1.cdn.autoevolution.com/images/news/gallery/the-new-ford-f-150-raptor-hennessey-velociraptor-6x6-costs-399950_4.jpg', 'Available'),
(4, 'Chevrolet ', 'Tahoe', 'Spacious Interior, Family-Friendly', 'A large SUV designed for families and long trips.', '2023', 'SUV', 50000.00, 'https://www.carscoops.com/wp-content/uploads/2018/04/2018-chevrolet-tahoe-custom-midnight-edition-0.jpg', 'Available'),
(5, 'Tesla', 'Model 3', 'Electric, Autopilot, High-Tech', 'A fully electric sedan with impressive performance.', '2023', 'Electric', 40000.00, 'https://cdn.motor1.com/images/mgl/qpGBL/s1/tesla-model-3-gray-2.jpg', 'Available'),
(6, 'BMW', 'X5', 'Luxury Features, Off-Road Capability', 'A luxury SUV offering premium comfort and performance.', '2022', 'SUV', 60000.00, 'https://www.autocar.co.uk/sites/autocar.co.uk/files/1-bmw-x5-m-competition-2020-fd-hero-front.jpg', 'Rented'),
(7, 'Mercedes-Benz', 'E-Class', 'Elegant Design, Advanced Tech', 'A luxury sedan with cutting-edge features and style.', '2023', 'Sedan', 70000.00, 'https://car-images.bauersecure.com/pagefiles/22412/mercedes-eclass2016-01.jpg', 'Rented'),
(8, 'Audi', 'A4', 'Quattro AWD, Premium Interior', 'A high-performance luxury sedan with all-wheel drive.', '2022', 'Sedan', 45000.00, 'https://wallpaperaccess.com/full/1672428.jpg', 'Rented'),
(9, 'Hyundai', 'Santa Fe', 'Affordable, Family-Oriented', 'A reliable and affordable SUV for families.', '2023', 'SUV', 30000.00, 'https://s3.caradvice.com.au/wp-content/uploads/2015/11/Santa-Fe-Series-II-0101.jpg', 'Available'),
(10, 'Kia', 'Sorento', 'Versatile, Modern Features', 'A versatile mid-size SUV with modern technology.', '2022', 'SUV', 35000.00, '1733270832_Retro illustration chateau vampire.jfif', 'Rented'),
(11, 'Mercedes-Benz', 'SLS AMG', 'my karito', 'nd pwede ma byahe sa uma', '0000', 'awto', 10.00, '1733724573_420px-Mercedes-Benz_SLS_AMG_(C_197)_–_Frontansicht_geöffnet,_10._August_2011,_Düsseldorf.jpg', 'Rented'),
(12, 'Chevrolet ', 'Camaro', 'The Chevrolet Camaro boasts a range of features including powerful engine options, advanced performance capabilities, sleek exterior design, modern interior with high-quality materials, user-friendly infotainment, and advanced safety technologies.', 'Aerodynamic sculpting and carefully considered details like heritage-inspired taillamps come together to give Camaro an unmistakable presence deliberately designed to perform. The RS package includes 5-spoke 20-inch machined wheels, decklid spoiler, polished honeycomb grille, illuminated Camaro sill plates, RS badge, and black front and rear Chevrolet bowtie emblem.', '1966', 'Awto', 1000.00, '12_Chevrolet _Camaro.jpg', 'Available'),
(15, 'BMW', 'M3', 'Powertrain: Turbocharged 3.0-liter inline-six engine delivering exceptional power and acceleration.\r\n\r\nTransmission: Available with a six-speed manual transmission or an eight-speed automatic transmission.\r\n\r\nPerformance: Adaptive M suspension, M-specific steering, and advanced braking systems for precise handling.\r\n\r\nDesign: Aggressive exterior styling with aerodynamic enhancements and signature kidney grille.\r\n\r\nInterior: Luxurious cabin with premium materials, sport seats, and customizable ambient lighting.\r\n\r\nTechnology: Cutting-edge infotainment system with a high-resolution display, Apple CarPlay, Android Auto, and a premium audio system.\r\n\r\nSafety: Advanced driver assistance systems including lane departure warning, blind-spot monitoring, and adaptive cruise control.', 'The BMW M3 is a high-performance sports sedan renowned for its powerful engine, precise handling, aggressive design, luxurious interior, and advanced technology and safety features.\r\n\r\n', '2021', 'Awto', 555.00, '15_BMW_M3.jpg', 'Available'),
(16, 'Chevrolet ', 'Corvette', 'kung anu a', 'The Chevrolet Corvette is an iconic American sports car known for its powerful V8 engine, precise handling, aerodynamic design, luxurious and tech-savvy interior, and advanced safety features.', '2021', 'Awto', 1200.00, '16_Chevrolet _Corvette.jpg', 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `rental_queue`
--

CREATE TABLE `rental_queue` (
  `QueueID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `CarID` int(11) NOT NULL,
  `RequestDate` date DEFAULT curdate(),
  `RentStartDate` date DEFAULT NULL,
  `RentEndDate` date DEFAULT NULL,
  `TotalDays` int(11) DEFAULT NULL,
  `TotalPrice` decimal(10,2) DEFAULT NULL,
  `Status` enum('Pending','Confirmed','Declined') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rental_queue`
--

INSERT INTO `rental_queue` (`QueueID`, `UserID`, `CarID`, `RequestDate`, `RentStartDate`, `RentEndDate`, `TotalDays`, `TotalPrice`, `Status`) VALUES
(1, 1, 3, '2024-12-11', '2024-12-12', '2025-01-07', 26, 104.00, 'Pending'),
(2, 1, 4, '2024-12-11', '2024-12-12', '2024-12-12', 0, 0.00, 'Pending'),
(3, 1, 11, '2024-12-11', '2024-12-15', '2025-01-01', 17, 170.00, 'Pending'),
(4, 2, 9, '2024-12-11', '2024-12-12', '2025-02-02', 52, 1560000.00, 'Declined'),
(5, 2, 5, '2024-12-16', '2024-12-12', '2025-01-16', 35, 1400000.00, 'Declined'),
(6, 2, 10, '2024-12-17', '2024-12-11', '2024-12-26', 15, 525000.00, 'Pending'),
(7, 2, 8, '2024-12-18', '2024-12-11', '2025-02-01', 52, 2340000.00, 'Pending'),
(8, 2, 6, '2024-12-18', '2024-12-11', '2025-02-11', 62, 3720000.00, 'Pending'),
(9, 1, 12, '2024-12-24', '2024-12-25', '2025-01-04', 10, 10000.00, 'Pending');

--
-- Triggers `rental_queue`
--
DELIMITER $$
CREATE TRIGGER `update_car_status` AFTER UPDATE ON `rental_queue` FOR EACH ROW BEGIN
  -- If rental is ended, update car status to 'Available'
  IF NEW.RentEndDate <= CURRENT_DATE AND NEW.Status = 'Confirmed' THEN
    UPDATE `cars`
    SET `Status` = 'Available'
    WHERE `ID` = NEW.CarID;
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `UserID` int(11) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Phone` varchar(20) DEFAULT NULL,
  `Address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`UserID`, `Name`, `Email`, `Password`, `Phone`, `Address`) VALUES
(1, 'someone', 'someone@something.com', '222', '76121278', 'somewhere outthere'),
(2, 'suka blyat', 'bruh@hitman.com', 'da', '121221', 'somewhere outthere'),
(3, 'Joshua Porras', 'jova.porras.ui@casaitaliana.com', 'S@int24bad', '09193993852', 'somewhere outthere');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `rental_queue`
--
ALTER TABLE `rental_queue`
  ADD PRIMARY KEY (`QueueID`),
  ADD KEY `UserID` (`UserID`),
  ADD KEY `CarID` (`CarID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`UserID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `rental_queue`
--
ALTER TABLE `rental_queue`
  MODIFY `QueueID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `UserID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `rental_queue`
--
ALTER TABLE `rental_queue`
  ADD CONSTRAINT `rental_queue_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `users` (`UserID`) ON DELETE CASCADE,
  ADD CONSTRAINT `rental_queue_ibfk_2` FOREIGN KEY (`CarID`) REFERENCES `cars` (`ID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
