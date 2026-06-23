<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cars Catalog</title>
    <link rel="stylesheet" href="css/viewCars.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<!-- Manufacturer Dropdown -->
<div class="manufacturer-dropdown">
    <form id="filter-form" method="GET">
        <input type="hidden" name="command" value="viewCars">
        <label for="manufacturer-select">Filter by Manufacturer:</label>
        <select name="manufacturer" id="manufacturer-select" onchange="this.form.submit()">
            <?php 
            // Get unique manufacturers and sort them alphabetically
            $manufacturers = array_unique(array_map(function($car) {
                return $car['Manufacturer'];  // Change from $car->Manufacturer to $car['Manufacturer']
            }, $cars));
            sort($manufacturers); // Sort alphabetically
            $defaultManufacturer = $_GET['manufacturer'] ?? $manufacturers[array_rand($manufacturers)] ?? ''; // Use selected or random manufacturer
            foreach ($manufacturers as $manufacturer): ?>
                <option value="<?= htmlspecialchars($manufacturer); ?>" <?= $manufacturer === $defaultManufacturer ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($manufacturer); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<!-- Cars Grid -->
<div class="grid-container">
    <?php if (!empty($cars)): ?>
        <?php 
        // Filter cars based on the selected manufacturer
        $filteredCars = array_filter($cars, function($car) use ($defaultManufacturer) {
            return $car['Manufacturer'] === $defaultManufacturer;  // Change from $car->Manufacturer to $car['Manufacturer']
        });
        ?>
        <div class="manufacturer-section">
            <h2><?= htmlspecialchars($defaultManufacturer); ?></h2>
            <div class="car-container">
                <?php foreach ($filteredCars as $MyCars): ?>
                    <div class="grid-item">
                        <h3>
                            <a href="index.php?command=viewCarDetails&id=<?= $MyCars['ID']; ?>">  <!-- Change from $MyCars->ID to $MyCars['ID'] -->
                                <?= htmlspecialchars($MyCars['Model']); ?>  <!-- Change from $MyCars->Model to $MyCars['Model'] -->
                            </a>
                        </h3>
                        <?php 
                        $imageSrc = "uploads/1default.jpg"; // Default image
                        if (!empty($MyCars['Images'])) {  // Change from $MyCars->Images to $MyCars['Images']
                            if (filter_var($MyCars['Images'], FILTER_VALIDATE_URL)) {
                                $imageSrc = $MyCars['Images'];
                            } elseif (file_exists("uploads/" . $MyCars['Images'])) {
                                $imageSrc = "uploads/" . $MyCars['Images'];
                            }
                        }
                        ?>
                        <a href="index.php?command=viewCarDetails&ID=<?= $MyCars['ID']; ?>">  <!-- Change from $MyCars->ID to $MyCars['ID'] -->
                            <img src="<?= $imageSrc; ?>" alt="<?= htmlspecialchars($MyCars['Model']); ?>" class="car-image">  <!-- Change from $MyCars->Model to $MyCars['Model'] -->
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php else: ?>
        <p>No cars found for the selected manufacturer.</p>
    <?php endif; ?>
</div>

</body>
</html>
