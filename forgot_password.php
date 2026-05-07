<?php
session_start();
include 'db.php';

$message = "";

if (isset($_POST['check_email'])) {
    $email = trim($_POST['email']);

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['reset_email'] = $email;
        header("Location: security_question.php");
        exit();
    } else {
        $message = "Email not found.";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Forgot Password</title>

    <link rel="stylesheet" href="forgot_password.css">

</head>

<body>

<div class="auth-container">

    <div class="auth-left">

        <div class="logo-circle">
            <img src="logo.png" alt="Logo">
        </div>

        <h1>Forgot Password</h1>

        <p>
            Enter your registered email address
            to recover your account.
        </p>

    </div>

    <div class="auth-right">

        <h2>Reset Password</h2>

        <p>Please enter your registered email.</p>

        <?php if(!empty($message)) { ?>

            <div class="message">
                <?php echo $message; ?>
            </div>

        <?php } ?>

        <form method="POST">

            <label>Email Address</label>

            <input
                type="email"
                name="email"
                placeholder="Enter your email"
                required
            >

            <button type="submit" name="check_email">

                Continue

            </button>

        </form>

        <div class="auth-link">

            <a href="login.php">
                Back to Login
            </a>

        </div>

    </div>

</div>

</body>
</html>