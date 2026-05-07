<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";

    if ($username == "admin" && $password == "admin123") {
        $_SESSION["admin"] = true;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $error = "Invalid admin username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login | ORP System</title>
    <link rel="stylesheet" href="admin_login.css">
    <link rel="shortcut icon" href="logo.png" type="image/x-icon">
</head>
<body>

<div class="admin-login-page">
    <div class="admin-login-card">

        <div class="admin-left">
            <img src="logo.png" class="admin-logo">
            <h1>ORP Admin</h1>
            <p>Manage users, predictions, and system records securely.</p>
        </div>

        <div class="admin-right">
            <h2>Admin Login</h2>
            <p class="subtitle">Enter your admin credentials</p>

            <?php if ($error): ?>
                <div class="error-box"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <label>Username</label>
                <input type="text" name="username" placeholder="Enter admin username" required>

                <label>Password</label>
                <input type="password" name="password" placeholder="Enter admin password" required>

                <button type="submit">Login</button>
            </form>

           
        </div>

    </div>
</div>

</body>
</html>