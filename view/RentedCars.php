<?php 
// Ensure the user is logged in
if (!isset($_SESSION['userId'])) {
    header('Location: ?command=login');
    exit;
}

$userId = $_SESSION['userId']; // Get the user ID from session

// Fetch rented cars for this user
$rentedCars = $this->model->getRentedCarsByUserId($userId);
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rented Cars</title>
    <link rel="stylesheet" href="css/rentedCars.css">

    <!-- Load jsPDF from CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script> 
    <!-- Include external Print.js script -->
    <script src="js/Print.js"></script> 
</head>
<body>
    <div class="container">
        <h2>Your Rented Cars</h2>

        <!-- Display rented cars in a table -->
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Car Model</th>
                    <th>Manufacturer</th>
                    <th>Rental Price</th>
                    <th>Rent Start Date</th>
                    <th>Rent End Date</th>
                    <th>Total Days</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rentedCars)) : ?>
                    <tr>
                        <td colspan="9">No rented cars found.</td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($rentedCars as $car) : ?>
                        <tr>
                            <td>
                                <?php 
                                // Default image
                                $imageSrc = "uploads/1default.jpg"; 
                                
                                // Check if the image is available in the database
                                if (!empty($car['CarImages'])) {  
                                    // If it's a URL, use it
                                    if (filter_var($car['CarImages'], FILTER_VALIDATE_URL)) {
                                        $imageSrc = $car['CarImages'];
                                    } 
                                    // If it's a local file, check if it exists
                                    elseif (file_exists("uploads/" . $car['CarImages'])) {
                                        $imageSrc = "uploads/" . $car['CarImages'];
                                    }
                                }
                                ?>
                                <img src="<?= $imageSrc; ?>" alt="<?= htmlspecialchars($car['CarModel']); ?>" class="car-image">
                            </td>
                            
                            <td><?php echo htmlspecialchars($car['CarModel']); ?></td>
                            <td><?php echo htmlspecialchars($car['CarManufacturer']); ?></td>
                            <td><?php echo htmlspecialchars($car['pricePerDay']); ?></td>
                            <td><?php echo htmlspecialchars($car['RentStartDate']); ?></td>
                            <td><?php echo htmlspecialchars($car['RentEndDate']); ?></td>
                            <td><?php echo htmlspecialchars($car['TotalDays']); ?></td>
                            <td><?php echo htmlspecialchars($car['TotalPrice']); ?></td>
                            <td><?php echo htmlspecialchars($car['Status']); ?></td>
                            <td>
                                <form action="?command=cancelRental" method="POST" style="display:inline;">
                                    <input type="hidden" name="QueueID" value="<?= htmlspecialchars($car['QueueID']); ?>" />
                                    <button type="submit" class="btn cancel-btn" onclick="return confirm('Are you sure you want to cancel this rental?');">
                                        Cancel
                                    </button>
                                </form>
                                <a href="javascript:void(0);" 
                                class="btn print-btn" 
                                data-id="<?= $car['QueueID']; ?>"
                                data-image="<?= $imageSrc; ?>"
                                data-model="<?= htmlspecialchars($car['CarModel']); ?>"
                                data-start="<?= htmlspecialchars($car['RentStartDate']); ?>"
                                data-end="<?= htmlspecialchars($car['RentEndDate']); ?>"
                                data-days="<?= htmlspecialchars($car['TotalDays']); ?>"
                                data-price="<?= htmlspecialchars($car['TotalPrice']); ?>"
                                data-status="<?= htmlspecialchars($car['Status']); ?>"
                                >
                                    Print
                                </a>


                                <button class="btn extend-btn" onclick="openExtendModal(<?php echo $car['QueueID']; ?>, '<?php echo $car['CarModel']; ?>', '<?php echo $car['RentStartDate']; ?>', '<?php echo $car['pricePerDay']; ?>')">Extend</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Modal for extending rental -->
    <div class="modal-overlay" id="modal-overlay"></div>
    <div class="modal" id="extend-modal">
        <h3>Extend Rental</h3>
        <form action="?command=extendRental" method="POST" id="extend-form">
            <input type="hidden" name="queue_id" id="queue_id" />
            
            <!-- Price and Days Info -->
            <div>
                <label for="carModel">Car Model:</label>
                <span id="carModel"></span>
            </div>
            <div>
                <label for="rentStartDate">Rent Start Date:</label>
                <span id="rentStartDate"></span>
            </div>
            <div>
                <label for="pricePerDay">Price per Day:</label>
                <span id="pricePerDay"></span>
            </div>
            
            <!-- Date Inputs -->
            <label for="new_end_date">New End Date:</label>
            <input type="date" name="new_end_date" id="new_end_date" required />
            
            <!-- Calculated Values -->
            <div>
                <label for="totalDays">Total Days:</label>
                <span id="totalDays">0</span>
            </div>
            <div>
                <label for="totalPrice">Total Price:</label>
                <span id="totalPrice">0.00</span>
            </div>
            
            <!-- Hidden input for the total days -->
            <input type="hidden" name="updated_total_days" id="updated_total_days" />
            
            <button type="submit">Extend</button>
            <button type="button" onclick="closeExtendModal()">Cancel</button>
        </form>
    </div>

    <script>
        // Open modal to extend rental
        function openExtendModal(queueId, carModel, rentStartDate, rentalPrice) {
            document.getElementById('queue_id').value = queueId;
            document.getElementById('carModel').textContent = carModel;
            document.getElementById('rentStartDate').textContent = rentStartDate;
            document.getElementById('pricePerDay').textContent = rentalPrice + " USD";

            const startDate = new Date(rentStartDate);
            const pricePerDay = parseFloat(rentalPrice);

            document.getElementById('new_end_date').value = rentStartDate;

            document.getElementById('totalPrice').textContent = '0.00';
            document.getElementById('totalDays').textContent = '0';

            document.getElementById('new_end_date').addEventListener('change', function() {
                calculatePrice(startDate, pricePerDay);
            });

            document.getElementById('modal-overlay').style.display = 'block';
            document.getElementById('extend-modal').style.display = 'block';
        }

        // Close modal
        function closeExtendModal() {
            document.getElementById('modal-overlay').style.display = 'none';
            document.getElementById('extend-modal').style.display = 'none';
        }

        function calculatePrice(startDate, pricePerDay) {
            const endDateInput = document.getElementById('new_end_date');
            const totalPriceSpan = document.getElementById('totalPrice');
            const totalDaysSpan = document.getElementById('totalDays');
            const totalDaysInput = document.getElementById('updated_total_days');

            const endDate = new Date(endDateInput.value);

            if (endDate && endDate > startDate) {
                const diffTime = endDate - startDate;
                const diffDays = diffTime / (1000 * 3600 * 24);

                if (diffDays > 0) {
                    const totalPrice = diffDays * pricePerDay;

                    totalPriceSpan.textContent = totalPrice.toFixed(2);
                    totalDaysSpan.textContent = diffDays;
                    totalDaysInput.value = diffDays;
                }
            } else {
                totalPriceSpan.textContent = '0.00';
                totalDaysSpan.textContent = '0';
                totalDaysInput.value = 0;
            }
        }

        // Trigger the Print.js function for PDF download
        function triggerPrint(queueId, carModel, rentStartDate, rentEndDate, totalDays, totalPrice, carImage, status) {
            // Create an object with the data to be passed to the PDF function
            const data = {
                carId: queueId,
                carModel: carModel,
                rentStartDate: rentStartDate,
                rentEndDate: rentEndDate,
                totalDays: totalDays,
                totalPrice: totalPrice,
                carImage: carImage,
                status: status
            };

            // Pass the data to Print.js to generate PDF
            printPDF(data);
        }

    </script>
</body>
