<html>
<head>
    <title>Edit Car</title>
	<link rel="stylesheet" href="css/editCars.css">
    <script type="text/javascript">
        function imagePreview(event) {
            if (event.target.files.length > 0) {
                var src = URL.createObjectURL(event.target.files[0]);
                var preview = document.getElementById("previewImage");
                preview.src = src;
                preview.style.display = "block";
            }
        }
    </script>
    
</head>

<body>
    <form action="index.php?command=updateRec" method="post" enctype="multipart/form-data">
        <table>
            <tr>
                <td>ID:</td>
                <td><input type="text" name="ID" value="<?php echo isset($cars) ? htmlspecialchars($cars->ID) : ''; ?>" readonly></td>
            </tr>
            <tr>
                <td>Manufacturer:</td>
                <td><input type="text" name="Manufacturer" value="<?php echo isset($cars) ? htmlspecialchars($cars->Manufacturer) : ''; ?>"></td>
            </tr>
            <tr>
                <td>Model:</td>
                <td><input type="text" name="Model" value="<?php echo isset($cars) ? htmlspecialchars($cars->Model) : ''; ?>"></td>
            </tr>
            <tr>
                <td>Features:</td>
                <td><input type="text" name="Features" value="<?php echo isset($cars) ? htmlspecialchars($cars->Features) : ''; ?>"></td>
            </tr>
            <tr>
                <td>Description:</td>
                <td><textarea name="Description" cols="35" rows="5"><?php echo isset($cars) ? htmlspecialchars($cars->Description) : ''; ?></textarea></td>
            </tr>
            <tr>
                <td>Year:</td>
                <td><input type="text" name="Year" value="<?php echo isset($cars) ? htmlspecialchars($cars->Year) : ''; ?>"></td>
            </tr>
            <tr>
                <td>Category:</td>
                <td><input type="text" name="Category" value="<?php echo isset($cars) ? htmlspecialchars($cars->Category) : ''; ?>"></td>
            </tr>
            <tr>
                <td>Price:</td>
                <td><input type="text" name="Price" value="<?php echo isset($cars) ? htmlspecialchars($cars->Price) : ''; ?>"></td>
            </tr>
            <tr>
                <td colspan="2">Please upload car image</td>
            </tr>
            <tr>
                <td colspan="2">
                    <img src="<?php echo isset($cars) && !empty($cars->Images) ? htmlspecialchars($cars->Images) : 'images/default-image.png'; ?>"
                         id="previewImage"
                         alt="<?php echo isset($cars) && !empty($cars->Model) ? htmlspecialchars($cars->Model) : 'Default Preview'; ?>"
                         width="300" height="300">
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <label for="fileToUpload" class="custom-file-button">Upload Image</label>
                    <input type="file" name="fileToUpload" id="fileToUpload" onchange="imagePreview(event)" accept="image/*">
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <input type="submit" value="Update Records" name="saveRecords">
                    <input type="reset" value="Reset">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
