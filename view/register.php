<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Gearhead Diaries</title>
    <style>
        /* Internal CSS for the registration page */
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .register-container {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 300px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        .input-field {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .input-field:focus {
            border-color: #4CAF50;
            outline: none;
        }

        .btn {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn:hover {
            background-color: #45a049;
        }

        .error-message {
            color: red;
            text-align: center;
            margin: 10px 0;
        }

        .back-link {
            text-align: center;
            margin-top: 10px;
        }

        .back-link a , p{
            color: #4CAF50;
            text-decoration: none;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>

    <script>
        // JavaScript to check if the passwords match
        function validatePasswords() {
            const password = document.getElementById("password").value;
            const confirmPassword = document.getElementById("confirmPassword").value;
            const errorMessage = document.getElementById("error-message");

            if (password !== confirmPassword) {
                errorMessage.innerText = "Passwords do not match!";
                return false;
            }
            errorMessage.innerText = "";
            return true;
        }
    </script>
</head>
<body>
    <div class="register-container">
        <h2>Create Account</h2>
        <form method="POST" action="?command=register" onsubmit="return validatePasswords()">
            <input type="text" name="Name" class="input-field" placeholder="Enter your full name" required>
            <input type="email" name="Email" class="input-field" placeholder="Enter your email" required>
            <input type="password" name="password" id="password" class="input-field" placeholder="Enter your password" required>
            <input type="password" name="confirmPassword" id="confirmPassword" class="input-field" placeholder="Confirm your password" required>
            <div id="error-message" class="error-message"></div>
            <input type="text" name="Phone" class="input-field" placeholder="Enter your phone number (optional)">
            <input type="text" name="Address" class="input-field" placeholder="Enter your Address (optional)">

            <button type="submit" class="btn">Register</button>
        </form>
        <div class="back-link">
            <p>Already have an account? <a href="?command=login">Login Here</a></p>
        </div>
    </div>
</body>
</html>
