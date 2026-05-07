<?php
session_start();

$host = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "obesity prediction";

$conn = new mysqli($host, $dbuser, $dbpass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($username) || empty($password)) {
        $error = "Please enter your username and password.";
    } else {
        $stmt = $conn->prepare("SELECT id, username, fullname, password FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user["password"])) {
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["username"] = $user["username"];
                $_SESSION["fullname"] = $user["fullname"];

                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "Invalid username.";
        }

        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="logo.png" type="image/x-icon">
</head>
<body>

<div class="auth-container">
    <div class="logo-wrap">
        <img src="logo.png" alt="Logo">
    </div>

    <h1 class="form-title">Login</h1>

    <?php if (!empty($error)): ?>
        <div class="message error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="login-username">Username</label>
            <input
                type="text"
                id="login-username"
                name="username"
                placeholder="Enter your username"
                value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="login-password">Password</label>
            <input
                type="password"
                id="login-password"
                name="password"
                placeholder="Enter your password"
                required
            >
        </div>

        <button type="submit" class="main-btn">Login</button>
    </form>

    <div class="switch-link">
        Don't have an account? <a href="register.php">Register</a>
    </div>
</div>

</body>
</html>