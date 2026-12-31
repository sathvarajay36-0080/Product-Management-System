<?php
require_once 'auth.php';
include 'db.php';

// 🔒 Prevent caching so browser back button does not show a stale protected page
send_no_cache_headers();

// 🔐 If already logged in → go to dashboard
if (user_is_logged_in()) {
    header("Location: " . home_page());
    exit();
}

if (!empty($_SESSION['user']) && session_is_expired()) {
    clear_login_session();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 🛡️ SECURITY FIX: Sanitize input to prevent SQL Injection
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {

            // ✅ Create Session securely
            session_regenerate_id(true);
            $_SESSION['user'] = $row['username'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['last_activity'] = time();

            header("Location: " . home_page());
            exit();
        } else {
            echo "<script>alert('Wrong Password');</script>";
        }
    } else {
        echo "<script>alert('User not found');</script>";
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>User Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #4facfe, #00f2fe);
        }

        .container {
            width: 350px;
            margin: 80px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        input {
            width: calc(100% - 22px);
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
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
            margin-top: 10px;
        }

        button:hover {
            background: #007bff;
        }

        .register-link {
            text-align: center;
            margin-top: 15px;
        }

        .register-link a {
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }
    </style>
    <script>
        function validateLogin() {
            let username = document.getElementById("username").value.trim();
            let password = document.getElementById("password").value.trim();
            if (username === "") {
                alert("Username is required");
                return false;
            }
            if (password === "") {
                alert("Password is required");
                return false;
            }
            return true;
        }
    </script>
</head>

<body>
    <div class="container">
        <h2>User Login</h2>
        <form action="login.php" method="post" onsubmit="return validateLogin()">
            <input type="text" id="username" name="username" placeholder="Username" required>
            <input type="password" id="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
            <div class="register-link">
                Not a user? <a href="register.php">Register here</a>
            </div>
        </form>
    </div>
</body>

</html>