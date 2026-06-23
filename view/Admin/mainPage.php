<?php
// Ensure only an admin can access this page
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header('Location: ?command=login');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/Adminpge.css">
   
</head>
<body>
    <div class="dashboard-container">
        <h1>Admin Dashboard</h1>
        
        <div class="tabs">
            <div class="tab" onclick="showTab('rentalQueue')">Rental Queue</div>
            <div class="tab" onclick="showTab('users')">Users</div>
            <div class="tab" onclick="showTab('cars')">Cars</div>
        </div>

       <!-- Rental Queue Tab -->
        <div class="tab-content" id="rentalQueue" style="display:none;">
            <h2>Rental Queue</h2>
            <div class="table-responsive">
                <table>
                    <tr>
                        <th>Rental ID</th>
                        <th>User ID</th>
                        <th>Car ID</th>
                        <th>Price per Day</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Total Days</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                    <?php foreach ($rentalQueue as $rental): ?>
                        <tr>
                            <td><?= $rental['QueueID'] ?></td>
                            <td title="<?=$rental['userName'] ?>"><?= $rental['UserID'] ?></td>
                            <td title=" <?=$rental['carManufacturer'] ?> <?= $rental['carModel']?>"><?= $rental['CarID'] ?></td>
                            <td><?= $rental['PricePerDay'] ?></td>
                            <td><?= $rental['RentStartDate'] ?></td>
                            <td><?= $rental['RentEndDate'] ?></td>
                            <td><?= $rental['TotalDays'] ?></td>
                            <td><?= $rental['TotalPrice'] ?></td>
                            <td><?= $rental['Status'] ?></td>
                            <td>
                                <!-- Edit Button -->
                                <button onclick="editRental('<?= $rental['QueueID'] ?>', 
                                    '<?= $rental['PricePerDay'] ?>', 
                                    '<?= $rental['RentStartDate'] ?>', 
                                    '<?= $rental['RentEndDate'] ?>', 
                                    '<?= $rental['Status'] ?>')">Edit</button>                                
                                <!-- Confirm Button -->
                                <button onclick="confirmRental(<?= $rental['QueueID'] ?>)">Confirm</button>
                                
                                <!-- Delete Button -->
                                <button onclick="confirmDeleteRental(<?= $rental['QueueID'] ?>)">Delete</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>

        <div id="editRentalModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeEditRentalModal()">&times;</span>
        <h3>Edit Rental</h3>
        <form id="editRentalForm" method="POST" action="?command=updateRental">
            <div class="form-grid">
                <input type="hidden" id="editQueueID" name="QueueID">
                <input type="hidden" id="editPricePerDay" name="PricePerDay">
                <input type="hidden" id="editTotalDays" name="TotalDays">
                <input type="hidden" id="editTotalPrice" name="TotalPrice">

                <!-- Start Date -->
                <div class="form-group">
                    <label for="editStartDate">Start Date:</label>
                    <input type="date" id="editStartDate" name="StartDate" required>
                </div>

                <!-- End Date -->
                <div class="form-group">
                    <label for="editEndDate">End Date:</label>
                    <input type="date" id="editEndDate" name="EndDate" required>
                </div>

                <!-- Rental Status -->
                <div class="form-group">
                    <label for="editStatus">Status:</label>
                    <select id="editStatus" name="Status">
                        <option value="Pending">Pending</option>
                        <option value="Confirmed">Confirmed</option>
                        <option value="Declined">Declined</option>
                    </select>
                </div>

                <!-- Price Per Day (Display) -->
                <div class="form-group">
                    <label>Price per Day:</label>
                    <span id="pricePerDayDisplay">0.00 USD</span>
                </div>

                <!-- Total Days (Display) -->
                <div class="form-group">
                    <label>Total Days:</label>
                    <span id="totalDaysDisplay">0</span>
                </div>

                <!-- Total Price (Display) -->
                <div class="form-group">
                    <label>Total Price:</label>
                    <span id="totalPriceDisplay">0.00 USD</span>
                </div>

                <button type="submit" class="submit-btn">Save Changes</button>
            </div>
        </form>
    </div>
</div>

        <!-- Users Tab -->
        <div class="tab-content" id="users" style="display:none;">
            <h2>Users</h2>
            <div class="action-bar">
                <a class="btn-register" href="?command=register">Add User</a>
            </div>
            <div class="table-responsive">
                <table>
                    <tr>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Actions</th>
                    </tr>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= $user['UserID'] ?></td>
                            <td><?= $user['Name'] ?></td>
                            <td><?= $user['Email'] ?></td>
                            <td><?= $user['Phone'] ?></td>
                            <td><?= $user['Address'] ?></td>
                            <td>
                                <button onclick='editUser(<?= json_encode($user, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Edit</button>
                                <button onclick="confirmDeleteUser(<?= $user['UserID'] ?>)">Delete</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>

<!-- Updated modal HTML with Address field -->
<div id="userModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeUserModal()">&times;</span>
        <h2 id="userModalTitle">Edit User</h2>
        <form id="userForm" action="?command=updateUser" method="POST">
            <div class="form-grid">
                <input type="hidden" id="editUserID" name="UserID">
                
                <div class="form-group">
                    <label for="editUserName">Name</label>
                    <input type="text" id="editUserName" name="Name" required>
                </div>
                
                <div class="form-group">
                    <label for="editUserEmail">Email</label>
                    <input type="email" id="editUserEmail" name="Email" required>
                </div>
                
                <div class="form-group">
                    <label for="editUserPhone">Phone</label>
                    <input type="tel" id="editUserPhone" name="Phone" required>
                </div>

                <div class="form-group">
                    <label for="editUserAddress">Address</label>
                    <input id="editUserAddress" name="Address" required ></input>
                </div>
                
                
                <div class="form-group">
                    <label for="editUserPassword">New Password</label>
                    <input type="password" id="editUserPassword" name="Password" 
                           minlength="8" 
                           placeholder="Leave blank to keep current password">
                </div>
                
                <div class="form-group">
                    <label for="editUserConfirmPassword">Confirm New Password</label>
                    <input type="password" id="editUserConfirmPassword" name="ConfirmPassword" 
                           minlength="8" 
                           placeholder="Leave blank to keep current password">
                </div>

                <button type="submit" class="submit-btn">Save Changes</button>
            </div>
        </form>
    </div>
</div>

        <!-- Cars Tab -->
        <div class="tab-content" id="cars" style="display:none;">
            <h2>Cars</h2>
            <div class="action-bar">
                <button class="btn-register" onclick="openCarModal()">Register New Car</button>
            </div>
            <div class="table-responsive">
                <table>
                    <tr>
                        <th>Car ID</th>
                        <th>Manufacturer</th>
                        <th>Model</th>
                        <th>Price</th>
                        <th>Year</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                    <?php foreach ($cars as $car): ?>
                        <tr>
                            <td><?= $car['ID'] ?></td>
                            <td><?= $car['Manufacturer'] ?></td>
                            <td><?= $car['Model'] ?></td>
                            <td><?= $car['Price'] ?></td>
                            <td><?= $car['Year'] ?></td>
                            <td><?= $car['Status']?></td>
                            <td>
                            <button onclick='editCar(<?= json_encode($car, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Edit</button>
                            <button onclick="confirmDeleteCar(<?= $car['ID'] ?>)">Delete</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div> 
        <!-- Car Modal -->
        <div id="carModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeCarModal()">&times;</span>
                <h2 id="modalTitle">Register New Car</h2>
                <form id="carForm" action="?command=insertCar" method="POST" enctype="multipart/form-data">
                    <input type="hidden" id="CarID" name="CarID">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="Manufacturer">Manufacturer</label>
                            <input type="text" id="Manufacturer" name="Manufacturer" required>
                        </div>
                        <div class="form-group">
                            <label for="Model">Model</label>
                            <input type="text" id="Model" name="Model" required>
                        </div>
                        <div class="form-group">
                            <label for="Year">Year</label>
                            <input type="number" id="Year" name="Year" required>
                        </div>
                        <div class="form-group">
                            <label for="Price">Price</label>
                            <input type="number" step="0.01" id="Price" name="Price" required>
                        </div>
                        <div class="form-group">
                            <label for="Category">Category</label>
                            <input type="text" id="Category" name="Category" required>
                        </div>
                        <div class="form-group">
                            <label for="fileToUpload" id="imageLabel">Image</label>
                            <input type="file" id="fileToUpload" name="fileToUpload" required onchange="updateImageLabel()">
                            <input type="hidden" id="currentImage" name="currentImage">
                        </div>
                        <div class="form-group full-width">
                            <label for="Features">Features</label>
                            <input id="Features" name="Features"></textarea>
                        </div>
                        <div class="form-group full-width">
                            <label for="Description">Description</label>
                            <textarea id="Description" name="Description"></textarea>
                        </div>
                        <button type="submit" name="saveRecords" class="submit-btn">Save</button>
                    </div>
                </form>
            </div>
        </div>

   

        <script>
        // Show the specified tab and hide others
        function showTab(tabName) {
            const tabs = document.querySelectorAll('.tab-content');
            tabs.forEach(tab => tab.style.display = 'none');
            document.getElementById(tabName).style.display = 'block';
        }

        // Open the car modal for adding a new car
        function openCarModal() {
            resetForm();
            document.getElementById('carForm').action = '?command=insertCar';
            document.getElementById('carModal').style.display = 'block';
        }

        // Close the car modal
        function closeCarModal() {
            document.getElementById('carModal').style.display = 'none';
        }

        // Edit a car and populate the modal form with car data
        function editCar(car) {
            // Update form action for editing a car
            document.getElementById('carForm').action = '?command=updateCar';
            
            // Populate the form fields with car data
            document.getElementById('CarID').value = car.ID;
            document.getElementById('Manufacturer').value = car.Manufacturer;
            document.getElementById('Model').value = car.Model;
            document.getElementById('Year').value = car.Year;
            document.getElementById('Price').value = car.Price;
            document.getElementById('Category').value = car.Category || '';
            document.getElementById('Features').value = car.Features || '';
            document.getElementById('Description').value = car.Description || '';
            
            // Set the current image path
            document.getElementById('currentImage').value = car.Images;
            
            // Update image label with shortened filename
            document.getElementById('imageLabel').innerText = 'Current Image: ' + shortenFilename(car.Images);

            // Update modal title
            document.getElementById('modalTitle').innerText = 'Edit Car';
            
            // Show the modal
            document.getElementById('carModal').style.display = 'block';
        }

        // Reset the car form fields and modal settings
        function resetForm() {
            document.getElementById('carForm').reset();
            document.getElementById('CarID').value = '';
            document.getElementById('currentImage').value = '';
            document.getElementById('imageLabel').innerText = 'Image';
            document.getElementById('modalTitle').innerText = 'Register New Car';
            document.getElementById('carForm').action = '?command=insertCar';
        }

        // Update the image label when a new file is selected
        function updateImageLabel() {
            const fileInput = document.getElementById('fileToUpload');
            const fileName = fileInput.files.length > 0 ? fileInput.files[0].name : '';
            document.getElementById('imageLabel').innerText = 'Selected Image: ' + fileName;
        }

        // Shorten the filename if it is too long
        function shortenFilename(filename) {
            if (filename.length > 20) { // Adjust the length threshold as needed
                return filename.substring(0, 10) + '...' + filename.substring(filename.length - 10);
            }
            return filename;
        }

        // Show the first tab by default
        showTab('rentalQueue');

        // Confirm deletion of a car
        function confirmDeleteCar(carId) {
            if (confirm('Are you sure you want to delete this car?')) {
                window.location.href = '?command=deleteCar&CarID=' + carId;
            }
        }


        function editRental(queueId, pricePerDay, startDate, endDate, status) {
                const modal = document.getElementById('editRentalModal');
                
                // Set values
                document.getElementById('editQueueID').value = queueId;
                document.getElementById('editPricePerDay').value = pricePerDay;
                document.getElementById('editStartDate').value = formatDateForInput(startDate);
                document.getElementById('editEndDate').value = formatDateForInput(endDate);
                document.getElementById('editStatus').value = status;
                
                // Show price per day
                document.getElementById('pricePerDayDisplay').textContent = `${parseFloat(pricePerDay).toFixed(2)} USD`;
                
                // Calculate initial values
                updateCalculations();
                
                // Show modal
                modal.style.display = 'block';
            }

            function formatDateForInput(dateStr) {
                const date = new Date(dateStr);
                return date.toISOString().split('T')[0];
            }

            function updateCalculations() {
                const startDate = new Date(document.getElementById('editStartDate').value);
                const endDate = new Date(document.getElementById('editEndDate').value);
                const pricePerDay = parseFloat(document.getElementById('editPricePerDay').value);
                
                if (startDate && endDate && !isNaN(pricePerDay)) {
                    const timeDiff = endDate.getTime() - startDate.getTime();
                    const totalDays = Math.ceil(timeDiff / (1000 * 60 * 60 * 24)) + 1;
                    const totalPrice = totalDays * pricePerDay;
                    
                    document.getElementById('totalDaysDisplay').textContent = totalDays;
                    document.getElementById('totalPriceDisplay').textContent = `${totalPrice.toFixed(2)} USD`;
                    
                    document.getElementById('editTotalDays').value = totalDays;
                    document.getElementById('editTotalPrice').value = totalPrice;
                }
            }

            // Event Listeners
            document.addEventListener('DOMContentLoaded', () => {
                document.getElementById('editStartDate').addEventListener('change', updateCalculations);
                document.getElementById('editEndDate').addEventListener('change', updateCalculations);
            });

            function closeEditRentalModal() {
                document.getElementById('editRentalModal').style.display = 'none';
            }
            



        // Confirm and update rental status to "Confirmed"
        function confirmRental(queueID) {
            if (confirm('Are you sure you want to confirm this rental?')) {
                window.location.href = '?command=confirmRental&QueueID=' + queueID;
            }
        }

        // Confirm deletion of rental
        function confirmDeleteRental(queueID) {
            if (confirm('Are you sure you want to delete this rental?')) {
                window.location.href = '?command=deleteRental&QueueID=' + queueID;
            }
        }

        


        function editUser(user) {
            console.log('Editing user:', user); // For debugging
            
            // Update form action
            document.getElementById('userForm').action = '?command=updateUser';
            
            // Populate the form fields
            document.getElementById('editUserID').value = user.UserID;
            document.getElementById('editUserName').value = user.Name;
            document.getElementById('editUserEmail').value = user.Email;
            document.getElementById('editUserPhone').value = user.Phone;
            document.getElementById('editUserAddress').value = user.Address;
            
            // Clear password fields for security
            document.getElementById('editUserPassword').value = '';
            document.getElementById('editUserConfirmPassword').value = '';
            
            // Update modal title
            document.getElementById('userModalTitle').innerText = 'Edit User';
            
            // Show the modal
            document.getElementById('userModal').style.display = 'block';
        }

        function closeUserModal() {
            document.getElementById('userModal').style.display = 'none';
        }

        // Function to confirm user deletion
        function confirmDeleteUser(userId) {
            if (confirm('Are you sure you want to delete this user?')) {
                window.location.href = '?command=deleteUser&UserID=' + userId;
            }
        }


        // Add form validation for password matching
        document.getElementById('userForm').addEventListener('submit', function(e) {
            const password = document.getElementById('editUserPassword').value;
            const confirmPassword = document.getElementById('editUserConfirmPassword').value;
            
            if (password || confirmPassword) {  // Only validate if either password field is filled
                if (password !== confirmPassword) {
                    e.preventDefault();
                    alert('Passwords do not match!');
                    return false;
                }
                
                // if (password.length < 8) {
                //     e.preventDefault();
                //     alert('Password must be at least 8 characters long!');
                //     return false;
                // }
            }
            return true;
        });


        window.onclick = function(event) {
            const rentalModal = document.getElementById("editRentalModal");
            const carModal = document.getElementById("carModal");
            const userModal = document.getElementById("userModal");
            
            if (event.target === rentalModal) {
                closeEditRentalModal();
            } else if (event.target === carModal) {
                closeCarModal();
            } else if (event.target === userModal) {
                closeUserModal();
            }
        }

        // Update the escape key handler to include the user modal
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeEditRentalModal();
                closeCarModal();
                closeUserModal();
            }
        });
</script>


</body>
</html>