<?php
session_start();
include "connection.php";

$error = "";

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if (empty($username) || empty($password)) {
        $error = "Please enter username and password.";
    } else {
        $stmt = $conn->prepare("SELECT id, full_name, username, email, password FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user["password"])) {
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["username"] = $user["username"];
                $_SESSION["full_name"] = $user["full_name"];
                $_SESSION["email"] = $user["email"];

                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid username/email or password.";
            }
        } else {
            $error = "Invalid username/email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | ORP System</title>
    <link rel="stylesheet" href="login.css">
    <link rel="shortcut icon" href="logo.png" type="image/x-icon">
</head>
<body>

<div class="auth-container">

    <!-- LEFT SIDE -->
    <div class="auth-left">

        <!-- ✅ FIXED LOGO -->
        <div class="logo-circle">
            <img src="logo.png" alt="Logo">
        </div>

        <h1>Welcome Back</h1>
        <p>Log in to access your obesity prediction dashboard and manage your account securely.</p>
    </div>

    <!-- RIGHT SIDE -->
    <div class="auth-right">
        <h2>Login</h2>
        <p>Please enter your account details</p>

        <?php if (!empty($error)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Username or Email</label>
            <input type="text" name="username" placeholder="Enter username or email" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>

            <button type="submit">Login</button>
        </form>

        <div class="auth-link">

       <div class="auth-link">
    <a href="forgot_password.php">
        Forgot Password?
    </a>
</div>
            Don’t have an account? <a href="register.php">Register</a>
        </div>

        <div class="auth-link">
            <a href="admin_login.php">Admin Login</a>
        </div>

        
    </div>

</div>

</body>
</html>