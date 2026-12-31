<?php
require_once 'auth.php';
include 'db.php';

// 🔒 Prevent caching
send_no_cache_headers();

// Redirect logged-in users away from register page
if (user_is_logged_in()) {
    header("Location: dashboard.php");
    exit();
}

if (!empty($_SESSION['user']) && session_is_expired()) {
    clear_login_session();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 🛡️ SECURITY FIX: Sanitize all inputs to prevent SQL Injection
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];
    $phone    = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $gender   = isset($_POST['gender']) ? mysqli_real_escape_string($conn, trim($_POST['gender'])) : "";
    $role     = mysqli_real_escape_string($conn, trim($_POST['role']));

    // 🔍 CHECK IF USER ALREADY EXISTS
    $check = "SELECT * FROM users WHERE username='$username' OR email='$email'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('User already exists! Try different username or email');</script>";
    } else {

        // 🔒 Hash Password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert into DB
        $sql = "INSERT INTO users (username, email, password, phone, gender, role)
                VALUES ('$username', '$email', '$hashedPassword', '$phone', '$gender', '$role')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>
            alert('Registration Successful!');
            window.location.href='login.php';
          </script>";
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>User Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #4facfe, #00f2fe);
        }

        .container {
            width: 350px;
            margin: 60px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        input,
        select {
            width: calc(100% - 22px);
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .gender {
            margin: 10px 0;
        }

        .gender input {
            width: auto;
            margin-right: 5px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #4facfe;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #007bff;
        }

        .reset-btn {
            background: #ff4d4d;
            margin-top: 10px;
        }

        .reset-btn:hover {
            background: #cc0000;
        }

        .login-link {
            text-align: center;
            margin-top: 15px;
        }

        .login-link a {
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }

        #message {
            text-align: center;
            font-weight: bold;
            margin-top: 10px;
        }
    </style>
    <script>
        function validateForm() {
            let username = document.getElementById("username").value.trim();
            let email = document.getElementById("email").value;
            let password = document.getElementById("password").value;
            let confirm = document.getElementById("confirm_password").value;
            let phone = document.getElementById("phone").value;

            let userPattern = /^[A-Za-z][A-Za-z0-9_]{2,}$/;
            if (!userPattern.test(username)) {
                alert("Username must start with letter & be at least 2 characters");
                return false;
            }

            let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
            if (!emailPattern.test(email)) {
                alert("Enter valid email");
                return false;
            }

            let passPattern = /^(?=.*[A-Z])(?=.*[0-9]).{6,}$/;
            if (!passPattern.test(password)) {
                alert("Password must have 6+ chars, 1 uppercase & 1 number");
                return false;
            }

            if (password !== confirm) {
                alert("Passwords do not match");
                return false;
            }

            let phonePattern = /^[0-9]{10}$/;
            if (phone !== "" && !phonePattern.test(phone)) {
                alert("Enter valid 10-digit phone number");
                return false;
            }

            let male = document.getElementById("male");
            let female = document.getElementById("female");
            if (!male.checked && !female.checked) {
                alert("Select gender");
                return false;
            }

            return true;
        }
    </script>
</head>

<body>
    <div class="container">
        <h2>User Registration</h2>
        <form action="register.php" method="post" onsubmit="return validateForm()">
            <input type="text" id="username" name="username" placeholder="Username" required>
            <input type="email" id="email" name="email" placeholder="Email" required>
            <input type="password" id="password" name="password" placeholder="Password" required>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
            <input type="tel" id="phone" name="phone" placeholder="Phone Number (10 Digits)" maxlength="10">

            <div class="gender">
                <label>Gender:</label><br>
                <label><input type="radio" id="male" name="gender" value="male"> Male</label>
                <label><input type="radio" id="female" name="gender" value="female"> Female</label>
            </div>

            <select name="role" id="role" required>
                <option value="">Select Role</option>
                <option value="admin">Admin</option>
                <option value="user">User</option>
            </select>

            <button type="submit">Register</button>
            <button type="reset" class="reset-btn">Reset</button>

            <div class="login-link">
                Already have an account? <a href="login.php">Login here</a>
            </div>
        </form>
    </div>
</body>

</html>