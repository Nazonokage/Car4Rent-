<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/viewCarDetails.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Car Details</title>
</head>
<body class="body">
    <div class="card">
        <div class="flex-container">
            <div class="label"><strong>Image</strong></div>
            <div class="data image-container">
                <?php 
                    $imageSrc = "uploads/1default.jpg"; // Default image
                    if (!empty($carDetails->Images)) {
                        if (filter_var($carDetails->Images, FILTER_VALIDATE_URL)) {
                            $imageSrc = $carDetails->Images;
                        } elseif (file_exists("uploads/" . $carDetails->Images)) {
                            $imageSrc = "uploads/" . $carDetails->Images;
                        }
                    }
                ?>
                <img id="carImage" src="<?= $imageSrc ?>" alt="Car Image">
            </div>

            <div class="label"><strong>Model</strong></div>
            <div class="data"><?= isset($carDetails->Model) ? htmlspecialchars($carDetails->Model) : 'No Model'; ?></div>

            <div class="label"><strong>Manufacturer</strong></div>
            <div class="data"><?= isset($carDetails->Manufacturer) ? htmlspecialchars($carDetails->Manufacturer) : 'No Manufacturer'; ?></div>

            <div class="label"><strong>Year</strong></div>
            <div class="data"><?= isset($carDetails->Year) ? htmlspecialchars($carDetails->Year) : 'No Year'; ?></div>

            <div class="label"><strong>Price</strong></div>
            <div class="data"><?= isset($carDetails->Price) ? htmlspecialchars($carDetails->Price) . ' USD/day' : 'No Price'; ?></div>
        </div>
        <button id="openModal" class="rent-button">Rent This Car</button>
    </div>

    <!-- Rent Modal -->
    <div id="rentModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Start Rental</h2>
            <form id="rentalForm" action="?command=startRent" method="POST">
                <input type="hidden" name="carId" value="<?= htmlspecialchars($carDetails->ID); ?>">

                <!-- Car Model and Price side by side -->
                <div class="modal-details">
                    <p><strong>Car Model:</strong> <span id="carModel"><?= htmlspecialchars($carDetails->Model); ?></span></p>
                    <p><strong>Price per Day:</strong> <span id="pricePerDay"><?= htmlspecialchars($carDetails->Price); ?> USD</span></p>
                </div>

                <!-- Date Inputs -->
                <label for="startDate">Start Date:</label>
                <input type="date" id="startDate" name="startDate" required>

                <label for="endDate">End Date:</label>
                <input type="date" id="endDate" name="endDate" required>

                <!-- User Details -->
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required placeholder="Enter your email">

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required placeholder="Enter your password">

                <!-- Total Price and Total Days Display -->
                <div class="total-info">
                    <p>Total Price: <span id="totalPrice">0</span> USD</p>
                    <p>Total Days: <span id="totalDays">0</span> Days</p>
                </div>
                
                <!-- Submit Button -->
                <button type="submit">Confirm Rental</button>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('rentModal');
        const openModalBtn = document.getElementById('openModal');
        const closeModalBtn = document.querySelector('.close');

        // Open modal when "Rent This Car" is clicked
        openModalBtn.addEventListener('click', () => {
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden'; // Disable scrolling
        });

        // Close modal when the close button is clicked
        closeModalBtn.addEventListener('click', () => {
            modal.style.display = 'none';
            document.body.style.overflow = ''; // Enable scrolling
        });

        // Close modal when clicking outside of the modal
        window.onclick = (event) => {
            if (event.target === modal) {
                modal.style.display = 'none';
                document.body.style.overflow = ''; // Enable scrolling
            }
        };

        // Price calculation logic
        const startDateInput = document.getElementById('startDate');
        const endDateInput = document.getElementById('endDate');
        const totalPriceSpan = document.getElementById('totalPrice');
        const totalDaysSpan = document.getElementById('totalDays');
        const pricePerDaySpan = document.getElementById('pricePerDay'); // Get the price per day element

        // Calculate the price based on the start and end dates
        function calculatePrice() {
            const startDate = new Date(startDateInput.value);
            const endDate = new Date(endDateInput.value);

            if (startDate && endDate && endDate > startDate) {
                const diffTime = endDate - startDate;
                const diffDays = diffTime / (1000 * 3600 * 24); // Calculate the number of days
                const pricePerDay = parseFloat(pricePerDaySpan.textContent.replace(' USD', '')); // Extract price per day

                if (diffDays > 0) { // Only show days and price if it's a valid range
                    const totalPrice = diffDays * pricePerDay;

                    totalPriceSpan.textContent = totalPrice.toFixed(2); // Update total price
                    totalDaysSpan.textContent = diffDays; // Update total days
                }
            } else {
                // If the dates are invalid, reset the values
                totalPriceSpan.textContent = '0.00';
                totalDaysSpan.textContent = '0';
            }
        }

        startDateInput.addEventListener('change', calculatePrice);
        endDateInput.addEventListener('change', calculatePrice);
    </script>
</body>
</html>
