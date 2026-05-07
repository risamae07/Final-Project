<?php
session_start();
include "connection.php";

$error = "";

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $last_name = trim($_POST["last_name"]);
    $full_name = trim($_POST["full_name"]);
    $middle_name = trim($_POST["middle_name"]);
    $date_of_birth = $_POST["date_of_birth"];
    $gender = $_POST["gender"];
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password_raw = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    if (
        empty($last_name) ||
        empty($full_name) ||
        empty($middle_name) ||
        empty($date_of_birth) ||
        empty($gender) ||
        empty($username) ||
        empty($email) ||
        empty($password_raw) ||
        empty($confirm_password)
    ) {
        $error = "Please fill in all fields.";
    } elseif ($password_raw !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {

        $check = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $check->bind_param("ss", $username, $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Username or email already exists.";
        } else {

            $password = password_hash($password_raw, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
                INSERT INTO users 
                (last_name, full_name, middle_name, date_of_birth, gender, username, email, password)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->bind_param(
                "ssssssss",
                $last_name,
                $full_name,
                $middle_name,
                $date_of_birth,
                $gender,
                $username,
                $email,
                $password
            );

            if ($stmt->execute()) {

                // AUTO LOGIN AFTER REGISTER
                $_SESSION["user_id"] = $stmt->insert_id;
                $_SESSION["username"] = $username;
                $_SESSION["full_name"] = $full_name;
                $_SESSION["email"] = $email;

                header("Location: dashboard.php");
                exit();

            } else {
                $error = "Registration failed.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register | ORP</title>
<link rel="stylesheet" href="register.css">
<link rel="shortcut icon" href="logo.png" type="image/x-icon">
</head>
<body>

<div class="auth-container">

    <!-- LEFT SIDE -->
    <div class="auth-left">
        <img src="logo.png" alt="Logo">
        <h1>Create Account</h1>
        <p>Join the Obesity Risk Prediction System and start monitoring your health today.</p>
    </div>

    <!-- RIGHT SIDE -->
    <div class="auth-right">
        <h2>Register</h2>
        <p>Create your account below</p>

        <?php if ($error): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-grid">

                <div>
                    <label>Last Name</label>
                    <input type="text" name="last_name" required>
                </div>

                <div>
                    <label>Middle Name</label>
                    <input type="text" name="middle_name" required>
                </div>

                <div class="full-width">
                    <label>Full Name</label>
                    <input type="text" name="full_name" required>
                </div>

                <div>
                    <label>Date of Birth</label>
                    <input type="date" name="date_of_birth" required>
                </div>

                <div>
                    <label>Gender</label>
                    <select name="gender" required>
                        <option value="">Select</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>

                <div class="full-width">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>

                <div>
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>

                <div>
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <div>
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" required>
                </div>

            </div>

            <button type="submit">Register</button>

        </form>

        <!-- LINKS -->
        <div class="auth-link">
            Already have an account? <a href="login.php">Login</a>
        </div>

        

    </div>

</div>

</body>
</html>