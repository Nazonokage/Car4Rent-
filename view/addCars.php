<html>
<head>
    <title>Add Car</title>
    <link rel="stylesheet" href="css/contentBg.css">
    <link rel="stylesheet" href="css/addCars.css">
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
<body class="body">
    <form action="index.php?command=insertCar" method="post" enctype="multipart/form-data">
        <table align="center" border="1">
            <tr>
                <td>ID:</td>
                <td><input type="text" name="ID" required></td>
            </tr>
            <tr>
                <td>Model:</td>
                <td><input type="text" name="Model" required></td>
            </tr>
            <tr>
                <td>Manufacturer:</td>
                <td><input type="text" name="Manufacturer" required></td>
            </tr>
            <tr>
                <td colspan="2" align="center">Please upload car image</td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <img src="images/prev.png" id="previewImage" alt="preview" width="300" height="300" style="display:none;">
                </td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <label for="fileToUpload" class="custom-file-button">Upload Car Image</label>
                    <input type="file" name="fileToUpload" id="fileToUpload" onchange="imagePreview(event)" accept="image/*" required>
                </td>
            </tr>
            <tr>
                <td>Features:</td>
                <td><textarea name="Features" cols="100" rows="10" required></textarea></td>
            </tr>
            <tr>
                <td>Description:</td>
                <td><input type="text" name="Description" required></td>
            </tr>
            <tr>
                <td>Year:</td>
                <td><input type="text" name="Year" required></td>
            </tr>
            <tr>
                <td>Category:</td>
                <td><input type="text" name="Category" required></td>
            </tr>
            <tr>
                <td>Price:</td>
                <td><input type="text" name="Price" required></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" value="Save Records" name="saveRecords">
                    <input type="reset" value="Reset">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
