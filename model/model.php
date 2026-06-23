<?php
class Model
{
    public $db;

    function __construct() {
        // Create a new database connection
        $this->db = new mysqli("localhost", "root", "", "salakyan");  // Replace with your actual database credentials

        // Check for a connection error
        if ($this->db->connect_error) {
            die("Connection failed: " . $this->db->connect_error);
        }
    }

    // Get a list of all cars
    public function getCarList() {
        $stmt = $this->db->prepare("SELECT * FROM cars");
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);  // Fetch all cars as associative array
    }

    public function getAvailableCarList() {
        $stmt = $this->db->prepare("SELECT * FROM `cars` WHERE Status='Available'");
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);  // Fetch all cars as associative array
    }

   

    // Fetch data for Users (for the Admin page)
    public function getUserList() {
        $stmt = $this->db->prepare("SELECT * FROM users");
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC); // Return all users
    }

    // Search cars by model or manufacturer
    public function searchCar($keyword) {
        $stmt = $this->db->prepare("SELECT * FROM cars WHERE Model LIKE ? OR Manufacturer LIKE ?");
        $searchTerm = "%" . $keyword . "%";
        $stmt->bind_param("ss", $searchTerm, $searchTerm);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);  // Fetch search results as associative array
    }

    // Get detailed information for a single car by its ID
    public function getCarDetails($id) {
        $stmt = $this->db->prepare("SELECT * FROM cars WHERE ID = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_object();  // Fetch car details as an object
    }

    // Delete car from the database
    public function deleteCar($CarID) {
        // First, delete any image associated with the car (if needed)
        $stmt = $this->db->prepare("SELECT Images FROM cars WHERE ID = ?");
        $stmt->bind_param("i", $CarID);
        $stmt->execute();
        $result = $stmt->get_result();
        $car = $result->fetch_assoc();

        // If the car has an image, delete the image from the server
        if ($car && file_exists("uploads/" . $car['Images'])) {
            unlink("uploads/" . $car['Images']);
        }

        // Now, delete the car from the database
        $stmt = $this->db->prepare("DELETE FROM cars WHERE ID = ?");
        $stmt->bind_param("i", $CarID);
        return $stmt->execute();
    }


    // Insert car without image first
    public function insertCarInitial($Manufacturer, $Model, $Features, $Description, $Year, $Category, $Price) {
        $stmt = $this->db->prepare("INSERT INTO cars (Manufacturer, Model, Features, Description, Year, Category, Price) 
                                    VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssd", $Manufacturer, $Model, $Features, $Description, $Year, $Category, $Price);
        
        if ($stmt->execute()) {
            return $this->db->insert_id; // Return the new car's ID
        }
        return false;
    }

    // Update car details
    public function updateCarInitial($carId, $Manufacturer, $Model, $Features, $Description, $Year, $Category, $Price) {
        $stmt = $this->db->prepare("UPDATE cars SET Manufacturer = ?, Model = ?, Features = ?, Description = ?, Year = ?, Category = ?, Price = ? WHERE ID = ?");
        $stmt->bind_param("ssssssdi", $Manufacturer, $Model, $Features, $Description, $Year, $Category, $Price, $carId);
        
        return $stmt->execute();
    }

    // Update car's image path
    public function updateCarImage($carId, $imagePath) {
        $stmt = $this->db->prepare("UPDATE cars SET Images = ? WHERE ID = ?");
        $stmt->bind_param("si", $imagePath, $carId);
        return $stmt->execute();
    }

    

    // Register a new user
    public function registerUser($name, $email, $password, $phone, $address) {
        $stmt = $this->db->prepare("INSERT INTO users (Name, Email, password, Phone, Address) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $password, $phone, $address);  // Include Address here
        if ($stmt->execute()) {
            return "User registered successfully!";
        } else {
            return "Failed to register user: " . $stmt->error;
        }
    }
    

    // Get user by email and password
    public function getUserByEmailAndPassword($email, $password) {
        // Prepare the SQL query
        $stmt = $this->db->prepare("SELECT * FROM users WHERE Email = ?");
        $stmt->bind_param('s', $email); // 's' for string
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
    
        // Check if the user exists and if the password matches
        if ($user && $user['Password'] === $password) {
            return $user; // Return user data if password matches
        } else {
            return false; // Return false if no user found or password doesn't match
        }
    }
    
    public function addToRentalQueue($userId, $carId, $startDate, $endDate, $totalDays, $totalPrice) {
        $stmt = $this->db->prepare("INSERT INTO rental_queue (UserID, CarID, RentStartDate, RentEndDate, TotalDays, TotalPrice, Status) 
                                    VALUES (?, ?, ?, ?, ?, ?, 'Pending')");
        $stmt->bind_param("iissdd", $userId, $carId, $startDate, $endDate, $totalDays, $totalPrice);
        if ($stmt->execute()) {
            return "Rental successfully registered.";
        } else {
            return "Failed to register rental: " . $stmt->error;
        }
    }

    public function getCarPriceById($carId) {
        $stmt = $this->db->prepare("SELECT Price FROM cars WHERE ID = ?");
        $stmt->bind_param("i", $carId);
        $stmt->execute();
        $stmt->bind_result($price);
        if ($stmt->fetch()) {
            return $price;
        } else {
            return null; // Return null if the car is not found
        }
    }
    
    

    
    
   // Get all rentals for a specific user, including car images and manufacturer
    public function getRentedCarsByUserId($userId) {
        $stmt = $this->db->prepare("SELECT rental_queue.*, cars.Model AS CarModel, cars.Manufacturer AS CarManufacturer, cars.Images AS CarImages , cars.Price AS pricePerDay
                                    FROM rental_queue 
                                    JOIN cars ON rental_queue.CarID = cars.ID 
                                    WHERE rental_queue.UserID = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC); // Return rented cars including images and manufacturer
    }

    

    // Get car image path by its ID
    public function getImagePathById($id) {
        $stmt = $this->db->prepare("SELECT Images FROM cars WHERE ID = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $car = $result->fetch_assoc();
        return $car['Images'];  // Return the image path
    }

    // Get a list of all rental requests in the queue
    public function getRentalQueue() {
        $stmt = $this->db->prepare("SELECT rental_queue.*, users.Name AS userName, cars.Model AS carModel, cars.Manufacturer AS carManufacturer , cars.Price AS PricePerDay
                                    FROM rental_queue 
                                    JOIN users ON rental_queue.UserID = users.UserID 
                                    JOIN cars ON rental_queue.CarID = cars.ID");
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);  // Fetch all rental requests
    }

    // Get user ID by email (for login or rental)
    public function getUserIdByEmail($email) {
        $stmt = $this->db->prepare("SELECT UserID FROM users WHERE Email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        return $user ? $user['UserID'] : null;  // Return the user ID if found
    }

    // Check if the rental ID exists in the queue (for admin or user confirmation)
    public function checkQueueIDExists($queueId) {
        $stmt = $this->db->prepare(
            "SELECT rental_queue.*, cars.Model AS CarModel, cars.Manufacturer AS CarManufacturer, cars.Images AS CarImages, cars.Price AS pricePerDay
             FROM rental_queue 
             JOIN cars ON rental_queue.CarID = cars.ID 
             WHERE rental_queue.QueueID = ?"
        );
        $stmt->bind_param("i", $queueId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc(); // Return rental data with car details
    }
    

    // Approve rental (e.g., for admin approval)
    public function approveRental($QueueID) {
        $stmt = $this->db->prepare("UPDATE rental_queue SET Status = 'Approved' WHERE QueueID = ?");
        $stmt->bind_param("i", $QueueID);
        if ($stmt->execute()) {
            return "Rental approved.";
        } else {
            return "Failed to approve rental: " . $stmt->error;
        }
    }

    public function cancelRental($queueId) {
        // Ensure that the queueId is a valid integer
        $queueId = intval($queueId);
        if ($queueId <= 0) {
            return false; // Invalid QueueID
        }
    
        // Start a transaction to ensure both updates happen together
        $this->db->begin_transaction();
    
        try {
            // Update rental_queue status to 'Declined'
            $stmt = $this->db->prepare("UPDATE rental_queue SET Status = 'Declined' WHERE QueueID = ?");
            $stmt->bind_param("i", $queueId);
    
            if (!$stmt->execute()) {
                throw new Exception("Error updating rental queue status.");
            }
    
            // Now update the car status to 'Available' only if the rental is declined
            $stmt = $this->db->prepare("UPDATE cars c
                JOIN rental_queue rq ON rq.CarID = c.ID
                SET c.Status = 'Available'
                WHERE rq.QueueID = ?");
            $stmt->bind_param("i", $queueId);
    
            if (!$stmt->execute()) {
                throw new Exception("Error updating car status.");
            }
    
            // Commit the transaction
            $this->db->commit();
            return true; // Indicate success
        } catch (Exception $e) {
            // Rollback the transaction on error
            $this->db->rollback();
            echo "Error: " . $e->getMessage(); // For debugging purposes
            return false; // Indicate failure
        }
    }
    public function updateRentalEndDateAndPricing($queueId, $startDate, $endDate, $status, $totalDays, $totalPrice) {
        try {
            $stmt = $this->db->prepare("UPDATE rental_queue 
                                       SET RentStartDate = ?,
                                           RentEndDate = ?, 
                                           Status = ?,
                                           TotalDays = ?, 
                                           TotalPrice = ?
                                       WHERE QueueID = ?");
    
            $stmt->bind_param("sssidi", 
                $startDate,
                $endDate, 
                $status,
                $totalDays, 
                $totalPrice, 
                $queueId
            );
    
            if ($stmt->execute()) {
                $stmt->close();
                return true;
            }
            
            $stmt->close();
            throw new Exception("Failed to update rental");
        } catch (Exception $e) {
            error_log("Error updating rental: " . $e->getMessage());
            throw $e;
        }
    }

       
        
    public function updateUser($userId, $name, $email, $phone, $Useraddress, $password = null) {
        try {
            // First, check if email already exists for different user
            $stmt = $this->db->prepare("SELECT UserID FROM users WHERE Email = ? AND UserID != ?");
            $stmt->bind_param("si", $email, $userId);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                throw new Exception("Email already exists for another user.");
            }

            // Prepare the base query
            if ($password) {
                // Update including password
                $query = "UPDATE users SET Name = ?, Email = ?, Phone = ?, Address = ?, password = ? WHERE UserID = ?";
                $stmt = $this->db->prepare($query);
                $stmt->bind_param("sssssi", $name, $email, $phone, $Useraddress, $password, $userId);
            } else {
                // Update without password
                $query = "UPDATE users SET Name = ?, Email = ?, Phone = ?, Address = ? WHERE UserID = ?";
                $stmt = $this->db->prepare($query);
                $stmt->bind_param("ssssi", $name, $email, $phone, $Useraddress, $userId);
            }

            return $stmt->execute();
        } catch (Exception $e) {
            error_log("Error updating user: " . $e->getMessage());
            throw $e;
        }
    }
    
    public function getUserActiveRentals($userId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count 
            FROM rental_queue 
            WHERE UserID = ? 
            AND Status IN ('Pending', 'Confirmed')
        ");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['count'];
    }
    
   
    public function deleteUser($userId) {
        try {
            // Start transaction
            $this->db->begin_transaction();
    
            // Delete related records from rental_queue
            $stmt = $this->db->prepare("DELETE FROM rental_queue WHERE UserID = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
    
            // Delete the user
            $stmt = $this->db->prepare("DELETE FROM users WHERE UserID = ?");
            $stmt->bind_param("i", $userId);
            $result = $stmt->execute();
    
            // Commit transaction
            $this->db->commit();
            
            return $result;
        } catch (Exception $e) {
            // Rollback on error
            $this->db->rollback();
            error_log("Error deleting user: " . $e->getMessage());
            throw $e;
        }
    }
   

    // In the Model class

    function confirmRental($rentalID) {
        // Prepare the SQL statement
        $stmt = $this->db->prepare("UPDATE rental_queue SET Status = 'Confirmed' WHERE QueueID = ?");
        // Bind the parameter (QueueID)
        $stmt->bind_param("i", $rentalID);

        // Execute the query and return the result
        return $stmt->execute();
    }

    function deleteRental($rentalID) {
        // Prepare the SQL statement
        $stmt = $this->db->prepare("DELETE FROM rental_queue WHERE QueueID = ?");
        // Bind the parameter (QueueID)
        $stmt->bind_param("i", $rentalID);

        // Execute the query and return the result
        return $stmt->execute();
    }


    public function updateRental($queueID, $startDate, $endDate, $status, $totalDays, $totalPrice) {
        // Prepare the SQL statement to update rental details
        $stmt = $this->db->prepare("UPDATE rental_queue SET RentStartDate = ?, RentEndDate = ?, Status = ?, TotalDays = ?, TotalPrice = ? WHERE QueueID = ?");
        $stmt->bind_param("sssddi", $startDate, $endDate, $status, $totalDays, $totalPrice, $queueID); // Bind the parameters

        // Execute the query
        if ($stmt->execute()) {
            return true;
        } else {
            return false;
        }
    }


        

    
    
    
    
    
    
    
    

}
?>
