<?php
session_start();
include 'db.php';

if (!isset($_SESSION['reset_email']) || !isset($_SESSION['answer_verified'])) {
    header("Location: forgot_password.php");
    exit();
}

$email = $_SESSION['reset_email'];
$message = "";

if (isset($_POST['reset_password'])) {
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $message = "Passwords do not match.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->bind_param("ss", $hashed_password, $email);

        if ($stmt->execute()) {
            session_destroy();
            header("Location: login.php?reset=success");
            exit();
        } else {
            $message = "Failed to update password.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link rel="stylesheet" href="forgot_password.css">
</head>
<body>

<div class="auth-container">

    <div class="auth-left">
        <div class="logo-circle">
            <img src="logo.png" alt="Logo">
        </div>

        <h1>New Password</h1>
        <p>Create a new password for your account.</p>
    </div>

    <div class="auth-right">
        <h2>Reset Password</h2>
        <p>Enter your new password below.</p>

        <?php if (!empty($message)) { ?>
            <div class="message"><?php echo $message; ?></div>
        <?php } ?>

        <form method="POST">
            <label>New Password</label>
            <input type="password" name="password" placeholder="Enter new password" required>

            <label>Confirm Password</label>
            <input type="password" name="confirm_password" placeholder="Confirm new password" required>

            <button type="submit" name="reset_password">Update Password</button>
        </form>
    </div>

</div>

</body>
</html>