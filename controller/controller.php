<?php
class Controller
{
    public $model = null;

    function __construct() {
        session_start();  // Start the session here to ensure it's available for all actions
        require_once('model/model.php');
        $this->model = new Model();
    }

    public function getWeb() {
        $command = 'home'; // Default command
        if (isset($_REQUEST['command'])) {
            $command = $_REQUEST['command'];
        }

        switch ($command) {
            case 'home':
                include('html/HomePage.html');
                break;

            case 'about':
                include('html/About Us.html');
                break;

            case 'viewCars':
                $cars = $this->model->getAvailableCarList();
                include('view/viewCars.php');
                break;

            case 'searchCars':
                $keyword = $_REQUEST['keyword'] ?? ''; // Default to empty string if not defined
                $cars = $this->model->searchCar($keyword);
                include('view/viewCars.php');
                break;

            case 'viewCarDetails':
                if (isset($_GET['ID'])) {
                    $id = $_GET['ID']; 
                    $carDetails = $this->model->getCarDetails($id); 
                    include('view/viewCarDetails.php'); 
                } else {
                    echo "No car ID provided.";
                }
                break;

                case 'deleteCar':
                    if (isset($_GET['CarID'])) {
                        $CarID = $_GET['CarID'];
                
                        // Call the model function to delete the car
                        $result = $this->model->deleteCar($CarID);
                        
                        if ($result) {
                            echo "<script>
                                alert('Car deleted successfully!');
                                window.location.href = '?command=adminPage';
                            </script>";
                        } else {
                            echo "<script>alert('Failed to delete car.')</script>";
                        }
                    }
                    break;
                

            

                case 'insertCar':
                    if (isset($_POST['saveRecords'])) {
                        $Manufacturer = $_REQUEST['Manufacturer'];
                        $Model = $_REQUEST['Model'];
                        $Features = $_REQUEST['Features'];
                        $Description = $_REQUEST['Description'];
                        $Year = $_REQUEST['Year'];
                        $Category = $_REQUEST['Category'];
                        $Price = $_REQUEST['Price'];
                
                        // Get file extension
                        $file_extension = strtolower(pathinfo($_FILES["fileToUpload"]["name"], PATHINFO_EXTENSION));
                
                        // First, insert the car without the image to get the ID
                        $newCarId = $this->model->insertCarInitial($Manufacturer, $Model, $Features, $Description, $Year, $Category, $Price);
                
                        if ($newCarId) {
                            // Create the new filename
                            $newFileName = $newCarId . "_" . $Manufacturer . "_" . $Model . "." . $file_extension;
                            $uploadPath = "uploads/" . $newFileName;
                
                            // Check if file is an actual image
                            $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
                            if ($check !== false) {
                                if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $uploadPath)) {
                                    // Update the car record with the image filename
                                    $result = $this->model->updateCarImage($newCarId, $newFileName); // Pass only the filename
                                    if ($result) {
                                        echo "<script>
                                            alert('Car registered successfully!');
                                            window.location.href='?command=adminPage';
                                        </script>";
                                    } else {
                                        echo "<script>alert('Failed to update image path in database.')</script>";
                                    }
                                } else {
                                    echo "<script>alert('Failed to upload image.')</script>";
                                }
                            } else {
                                echo "<script>alert('File is not an image.')</script>";
                            }
                        } else {
                            echo "<script>alert('Failed to register car.')</script>";
                        }
                    }
                    break;

                    case 'updateCar':
                        if (isset($_POST['saveRecords'])) {
                            $CarID = $_POST['CarID'];
                            $Manufacturer = $_REQUEST['Manufacturer'];
                            $Model = $_REQUEST['Model'];
                            $Features = $_REQUEST['Features'];
                            $Description = $_REQUEST['Description'];
                            $Year = $_REQUEST['Year'];
                            $Category = $_REQUEST['Category'];
                            $Price = $_REQUEST['Price'];
                            $currentImage = $_POST['currentImage']; // Existing image path
                    
                            // Check if a new image is uploaded
                            if ($_FILES['fileToUpload']['error'] == UPLOAD_ERR_OK) {
                                // Get file extension
                                $file_extension = strtolower(pathinfo($_FILES["fileToUpload"]["name"], PATHINFO_EXTENSION));
                    
                                // Create the new filename
                                $newFileName = $CarID . "_" . $Manufacturer . "_" . $Model . "." . $file_extension;
                                $uploadPath = "uploads/" . $newFileName;
                    
                                // Check if the file is an image
                                $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
                                if ($check !== false) {
                                    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $uploadPath)) {
                                        // Update the image
                                        $result = $this->model->updateCarImage($CarID, $newFileName); // Update with the new image path
                                        if (!$result) {
                                            echo "<script>alert('Failed to update image path in database.')</script>";
                                        }
                                    } else {
                                        echo "<script>alert('Failed to upload image.')</script>";
                                    }
                                } else {
                                    echo "<script>alert('File is not an image.')</script>";
                                }
                            }
                    
                            // Update car details (excluding the image)
                            $result = $this->model->updateCarInitial($CarID, $Manufacturer, $Model, $Features, $Description, $Year, $Category, $Price);
                            if ($result) {
                                echo "<script>
                                    alert('Car details updated successfully!');
                                    window.location.href='?command=adminPage';
                                </script>";
                            } else {
                                echo "<script>alert('Failed to update car details.')</script>";
                            }
                        }
                        break;
                    
                

            // Registration logic
            case 'register':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $name = $_POST['Name'];
                    $email = $_POST['Email'];
                    $password = $_POST['password'];
                    $phone = $_POST['Phone'];
                    $address = $_POST['Address'];  // Add Address here
            
                    $result = $this->model->registerUser($name, $email, $password, $phone , $address);
            
                    if ($result === "User registered successfully!") {
                        echo "<script>alert('Registration successful!'); window.location.href='?command=viewCars';</script>";
                    } else {
                        echo "<script>alert('$result');</script>";
                    }
                }
                include('view/register.php');
                break;
            

                case 'login':
                    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                        $email = $_POST['email'];
                        $password = $_POST['password'];
                
                        // Admin login check
                        if ($this->checkAdminLogin($email, $password)) {
                            $_SESSION['admin'] = true;
                            header('Location: ?command=adminPage'); // Redirect to the admin page
                            exit;
                        } 
                        
                        // Client login check
                        $user = $this->model->getUserByEmailAndPassword($email, $password);
                        if ($user) {
                            $_SESSION['userId'] = $user['UserID']; // Set user session
                            header('Location: ?command=RentedCars'); // Redirect to RentedCars
                            exit;
                        } else {
                            echo "<script>alert('Invalid email or password. Please try again.'); window.location.href='?command=login';</script>";
                            exit;
                        }
                    } else {
                        include('view/login.php');
                    }
                    break;

                    case 'updateUser':
                        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                            $userId = $_POST['UserID'];
                            $name = $_POST['Name'];
                            $email = $_POST['Email'];
                            $phone = $_POST['Phone'];
                            $address = $_POST['Address'];
                            $password = !empty($_POST['Password']) ? $_POST['Password'] : null;
                    
                            try {
                                $result = $this->model->updateUser($userId, $name, $email, $phone, $address, $password);
                                if ($result) {
                                    echo "<script>
                                        alert('User updated successfully!');
                                        window.location.href = '?command=adminPage';
                                    </script>";
                                } else {
                                    echo "<script>
                                        alert('Failed to update user.');
                                        window.location.href = '?command=adminPage';
                                    </script>";
                                }
                            } catch (Exception $e) {
                                echo "<script>
                                    alert('Error: " . $e->getMessage() . "');
                                    window.location.href = '?command=adminPage';
                                </script>";
                            }
                        }
                        break;
                    
                    case 'deleteUser':
                        if (isset($_GET['UserID'])) {
                            $userId = $_GET['UserID'];
                            try {
                                // Check if user has any active rentals
                                $activeRentals = $this->model->getUserActiveRentals($userId);
                                if ($activeRentals > 0) {
                                    echo "<script>
                                        alert('Cannot delete user with active rentals.');
                                        window.location.href = '?command=adminPage';
                                    </script>";
                                    break;
                                }
                    
                                $result = $this->model->deleteUser($userId);
                                if ($result) {
                                    echo "<script>
                                        alert('User deleted successfully!');
                                        window.location.href = '?command=adminPage';
                                    </script>";
                                } else {
                                    echo "<script>
                                        alert('Failed to delete user.');
                                        window.location.href = '?command=adminPage';
                                    </script>";
                                }
                            } catch (Exception $e) {
                                echo "<script>
                                    alert('Error: " . $e->getMessage() . "');
                                    window.location.href = '?command=adminPage';
                                </script>";
                            }
                        }
                        break;

            case 'adminPage':
                // Check if the user is an admin
                if (isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
                    $rentalQueue = $this->model->getRentalQueue();
                    $users = $this->model->getUserList();
                    $cars = $this->model->getCarList();
                    
                    include('view/Admin/mainPage.php'); // Pass the data to the admin page
                } else {
                    header('Location: ?command=login');
                    exit;
                }
                break;

            case 'startRent':
                // Validate form input
                if (isset($_POST['carId'], $_POST['startDate'], $_POST['endDate'], $_POST['email'], $_POST['password'])) {
                    $carId = $_POST['carId'];
                    $startDate = $_POST['startDate'];
                    $endDate = $_POST['endDate'];
                    $email = $_POST['email'];
                    $password = $_POST['password'];
            
                    // Get user by email and password
                    $user = $this->model->getUserByEmailAndPassword($email, $password);
            
                    if ($user) {
                        $userId = $user['UserID'];
            
                        // Calculate total days and total price
                        $startDateTime = new DateTime($startDate);
                        $endDateTime = new DateTime($endDate);
                        $interval = $startDateTime->diff($endDateTime);
                        $totalDays = $interval->days;
                        $pricePerDay = $this->model->getCarPriceById($carId);
                        $totalPrice = $totalDays * $pricePerDay;
            
                        // Add the rental request to the rental queue with total days and price
                        $rentalStatus = $this->model->addToRentalQueue($userId, $carId, $startDate, $endDate, $totalDays, $totalPrice);
            
                        if ($rentalStatus === "Rental successfully registered.") {
                            $_SESSION['userId'] = $userId; // Store user ID in session
                            header('Location: ?command=RentedCars'); // Redirect to rented cars page
                            exit;
                        } else {
                            echo "Error: " . $rentalStatus; // Display error if rental wasn't registered
                        }
                    } else {
                        header('Location: ?command=register'); // Redirect to registration page if user does not exist
                        exit;
                    }
                } else {
                    echo "All fields are required.";
                }
                break;

            case 'RentedCars':
                // Check if user is logged in via session
                if (isset($_SESSION['userId'])) {
                    $userId = $_SESSION['userId'];  // Retrieve the user ID from session
                    $rentedCars = $this->model->getRentedCarsByUserId($userId);
                    include 'view/RentedCars.php';
                } else {
                    echo "<script>alert('You need to login first.');</script>";
                    echo "<script>window.location.href = '?command=login';</script>";
                }
                break;

                case 'cancelRental':
                    // Debugging to ensure POST is received
                    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['QueueID'])) {
                        $queueId = intval($_POST['QueueID']); // Sanitize the QueueID
                        echo "<script>alert('QueueID received: $queueId');</script>"; // Debugging alert
                
                        // Now, call the cancelRental method from the model
                        try {
                            $result = $this->model->cancelRental($queueId); // This calls the function in the model
                            
                            if ($result) {
                                echo "<script>alert('Cancellation successful'); window.location.href='?command=RentedCars';</script>";
                            } else {
                                echo "<script>alert('Failed to cancel rental $queueId'); window.location.href='?command=RentedCars';</script>";
                            }
                            exit;
                        } catch (Exception $e) {
                            echo "<script>alert('Error: " . $e->getMessage() . "');</script>";
                            header('Location: ?command=RentedCars');
                            exit;
                        }
                    } else {
                        echo "<script>alert('QueueID not received');</script>"; // Debugging when QueueID is missing
                        header('Location: ?command=RentedCars');
                        exit;
                    }
                    break;

                    case 'extendRental':
                        $queueId = $_POST['queue_id'] ?? null;
                        $newEndDate = $_POST['new_end_date'] ?? null;
                    
                        if ($queueId && $newEndDate) {
                            try {
                                // Fetch current rental details, including car's price per day
                                $rentalData = $this->model->checkQueueIDExists($queueId);
                    
                                if ($rentalData) {
                                    // Calculate new TotalDays
                                    $rentStartDate = new DateTime($rentalData['RentStartDate']);
                                    $newEndDateObj = new DateTime($newEndDate);
                                    $interval = $rentStartDate->diff($newEndDateObj);
                                    $newTotalDays = $interval->days;
                    
                                    // Get pricePerDay directly from rentalData
                                    $pricePerDay = $rentalData['pricePerDay']; 
                                    $newTotalPrice = $newTotalDays * $pricePerDay;
                    
                                    // Update the rental queue with the new values
                                    $result = $this->model->updateRentalEndDateAndPricing($queueId, $newEndDate, $newTotalDays, $newTotalPrice);
                    
                                    // Redirect or show message based on success
                                    if ($result) {
                                        echo "<script>alert('Rental extended successfully!'); window.location.href='?command=RentedCars';</script>";
                                    } else {
                                        echo "<script>alert('Failed to extend rental.');</script>";
                                    }
                                } else {
                                    throw new Exception("Rental data not found.");
                                }
                            } catch (Exception $e) {
                                echo "<script>alert('Error: " . $e->getMessage() . "');</script>";
                            }
                        }
                        break;

                        // Handle confirming rental
        case 'confirmRental':
            if (isset($_GET['QueueID'])) {
                $queueID = $_GET['QueueID'];
                // Call the confirmRental function
                $result = $this->model->confirmRental($queueID);
                if ($result) {
                    echo "<script>
                        alert('Rental confirmed successfully!');
                        window.location.href = '?command=adminPage'; // Redirect to admin page
                    </script>";
                } else {
                    echo "<script>alert('Failed to confirm rental.'); window.location.href = '?command=adminPage';</script>";
                }
            } else {
                echo "<script>alert('Invalid rental ID.'); window.location.href = '?command=adminPage';</script>";
            }
            break;

        // Handle deleting rental
        case 'deleteRental':
            if (isset($_GET['QueueID'])) {
                $queueID = $_GET['QueueID'];
                // Call the deleteRental function
                $result = $this->model->deleteRental($queueID);
                if ($result) {
                    echo "<script>
                        alert('Rental deleted successfully!');
                        window.location.href = '?command=adminPage'; // Redirect to admin page
                    </script>";
                } else {
                    echo "<script>alert('Failed to delete rental.'); window.location.href = '?command=adminPage';</script>";
                }
            } else {
                echo "<script>alert('Invalid rental ID.'); window.location.href = '?command=adminPage';</script>";
            }
            break;

            case 'updateRental':
                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    $queueID = $_POST['QueueID'];
                    $startDate = $_POST['StartDate'];
                    $endDate = $_POST['EndDate'];
                    $status = $_POST['Status'];
                    $totalDays = $_POST['TotalDays'];
                    $totalPrice = $_POST['TotalPrice'];
            
                    try {
                        $result = $this->model->updateRentalEndDateAndPricing(
                            $queueID, 
                            $startDate,
                            $endDate, 
                            $status,
                            $totalDays, 
                            $totalPrice
                        );
            
                        if ($result) {
                            echo "<script>
                                alert('Rental updated successfully!');
                                window.location.href = '?command=adminPage';
                            </script>";
                        }
                    } catch (Exception $e) {
                        echo "<script>
                            alert('Failed to update rental: " . htmlspecialchars($e->getMessage()) . "');
                            window.location.href = '?command=adminPage';
                        </script>";
                    }
                }
                break;
            
                    
                    
    

            default:
                include('html/HomePage.html');
                break;
        }
    }

    // Check if admin login is valid (from account.json)
    private function checkAdminLogin($email, $password) {
        $adminData = file_get_contents('view/Admin/account.json');
        $admin = json_decode($adminData, true);
        return ($admin['email'] == $email && $admin['password'] == $password);
    }

    // Check if client login is valid (from users table)
    private function checkClientLogin($email, $password) {
        $stmt = $this->model->db->prepare("SELECT * FROM users WHERE Email = ? AND password = ?");
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->num_rows > 0;
    }
}
?>
