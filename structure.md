para set-up sng DB , ubra ka anay sng database name mo nga  "salakyan" , tas e import ang Newsalakyan.sql para sa set-up
test lng , ang tnan dayun kung ga gana, damu ko changes sa back-end daan

mga hawid ko lng na d sa dalum






├── controller
│   └── controller.php          # Handles routing logic
│
├── css
│   └── About Us.css            # Styles for the About Us page
│   └── addCars.css             # Styles for adding cars
│   └── contentBg.css           # Background styles for content
│   └── editCars.css            # Styles for editing car details
│   └── Footer.css              # Styles for footer
│   └── Header.css              # Styles for header
│   └── HomePage.css            # Styles for homepage
│   └── viewCarDetails.css      # Styles for viewing car details
│   └── viewCars.css            # Styles for viewing all cars
│
├── html
│   └── Aboutus.html            # About Us page
│   └── Footer.html             # Footer HTML layout
│   └── Header.html             # Header HTML layout (with navigation bar)
│   └── HomePage.html           # Homepage HTML layout
│
├── js
│   └── Print.js
│   
├── images                      # Folder for images
│
├── model
│   └── Model.php               # Handles DB interactions, car data management, etc.
│
├── uploads                     # Folder for uploaded images
│
├── view
│   └── Admin
│       └── mainPage.php        # Admin login page
│       └── account.json        # Admin account credentials (JSON file)
│   └── login.php               # User login page
│   └── register.php            # Client registration page
│   └── renterCars.php          # Client's rented cars info page
│   └── addcars.php             # Add new car page
│   └── EditCars.php            # Edit car details page
│   └── viewCars.php            # View available cars page
│
├── index.php                   # Entry point for the app, may contain routing logic
└── conn.php                    # Database connection file
-- Create the database
CREATE DATABASE IF NOT EXISTS `salakyan`;
USE `salakyan`;

-- Set character encoding
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- Create cars table
CREATE TABLE `cars` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Manufacturer` varchar(255) NOT NULL,
  `Model` varchar(255) NOT NULL,
  `Features` text NOT NULL,
  `Description` text NOT NULL,
  `Year` year(4) NOT NULL,
  `Category` varchar(255) NOT NULL,
  `Price` decimal(10,2) NOT NULL,
  `Images` text NOT NULL,
  `Status` enum('Available','Rented') DEFAULT 'Available',
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Create users table
CREATE TABLE `users` (
  `UserID` int(11) NOT NULL AUTO_INCREMENT,
  `Name` varchar(255) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Phone` varchar(20) DEFAULT NULL,
  `Address` varchar(255) NOT NULL,
  PRIMARY KEY (`UserID`),
  UNIQUE KEY `Email` (`Email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Create rental_queue table
CREATE TABLE `rental_queue` (
  `QueueID` int(11) NOT NULL AUTO_INCREMENT,
  `UserID` int(11) NOT NULL,
  `CarID` int(11) NOT NULL,
  `RequestDate` date DEFAULT (CURRENT_DATE),
  `RentStartDate` date DEFAULT NULL,
  `RentEndDate` date DEFAULT NULL,
  `TotalDays` int(11) DEFAULT NULL,
  `TotalPrice` decimal(10,2) DEFAULT NULL,
  `Status` enum('Pending','Confirmed','Declined') DEFAULT 'Pending',
  PRIMARY KEY (`QueueID`),
  KEY `UserID` (`UserID`),
  KEY `CarID` (`CarID`),
  CONSTRAINT `rental_queue_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `users` (`UserID`) ON DELETE CASCADE,
  CONSTRAINT `rental_queue_ibfk_2` FOREIGN KEY (`CarID`) REFERENCES `cars` (`ID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Create trigger for updating car status
DELIMITER $$
CREATE TRIGGER `update_car_status` 
AFTER UPDATE ON `rental_queue`
FOR EACH ROW
BEGIN
  -- If rental is ended, update car status to 'Available'
  IF NEW.RentEndDate <= CURRENT_DATE AND NEW.Status = 'Confirmed' THEN
    UPDATE `cars`
    SET `Status` = 'Available'
    WHERE `ID` = NEW.CarID;
  END IF;
END $$
DELIMITER ;

-- Commit the transaction
COMMIT;