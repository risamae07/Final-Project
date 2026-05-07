<?php
session_start();
include "connection.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

$full_name = $_SESSION["full_name"] ?? $_SESSION["username"];
$username = $_SESSION["username"] ?? "User";
$email = $_SESSION["email"] ?? "Not available";

/* Get latest user info from database if available */
$stmt = $conn->prepare("SELECT full_name, username, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $user = $result->fetch_assoc();

    $full_name = $user["full_name"] ?? $full_name;
    $username = $user["username"] ?? $username;
    $email = $user["email"] ?? $email;
}

/* Count assessments */
$totalAssessments = 0;
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM predictions WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result) {
    $totalAssessments = $result->fetch_assoc()["total"];
}

/* Latest prediction */
$latestBMI = "--";
$latestRisk = "Not Available";

$stmt = $conn->prepare("
    SELECT bmi, category 
    FROM predictions 
    WHERE user_id = ? 
    ORDER BY created_at DESC 
    LIMIT 1
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $latest = $result->fetch_assoc();
    $latestBMI = round($latest["bmi"], 2);
    $latestRisk = str_replace("_", " ", $latest["category"]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | Obesity Risk Prediction</title>
    <link rel="stylesheet" href="profile.css">
    <link rel="shortcut icon" href="logo.png" type="image/x-icon">
</head>
<body>

<div class="page-bg">
    <div class="dashboard-card">

        <aside class="sidebar">
            <div class="brand-box">
                <img src="logo.png" alt="Logo" class="logo">
                <h2>ORP System</h2>
                <p>Obesity Risk Prediction</p>
            </div>

            <nav class="sidebar-menu">
                <a href="profile.php" class="active">Profile</a>
                <a href="dashboard.php">Dashboard</a>
                <a href="assessment.php">Risk Assessment</a>
                <a href="history.php">Prediction History</a>
                <a href="logout.php">Logout</a>
            </nav>
        </aside>

        <main class="main-panel">

            <div class="topbar">
                <div>
                    <h1>Profile</h1>
                    <p>Manage your account information</p>
                </div>

                <div class="back-btn">
    <a href="javascript:history.back()">
        ← Back
    </a>
</div>
            </div>

            <section class="profile-header-card">
                <div class="avatar">
                    <?php echo strtoupper(substr($username, 0, 1)); ?>
                </div>

                <div>
                    <h2><?php echo htmlspecialchars($full_name); ?></h2>
                    <p>@<?php echo htmlspecialchars($username); ?></p>
                </div>
            </section>

            <section class="stats-grid">
                <a href="history.php" class="stat-card teal">
                    <span>Total Assessments</span>
                    <h3><?php echo $totalAssessments; ?></h3>
                    <p>View prediction history</p>
                </a>

                <a href="history.php" class="stat-card blue">
                    <span>Latest BMI</span>
                    <h3><?php echo $latestBMI; ?></h3>
                    <p>Most recent result</p>
                </a>

                <a href="history.php" class="stat-card orange">
                    <span>Risk Level</span>
                    <h3><?php echo htmlspecialchars($latestRisk); ?></h3>
                    <p>Based on latest assessment</p>
                </a>
            </section>

            <section class="profile-grid">

                <div class="info-card">
                    <h3>Personal Information</h3>

                    <div class="info-row">
                        <span>Full Name</span>
                        <strong><?php echo htmlspecialchars($full_name); ?></strong>
                    </div>

                    <div class="info-row">
                        <span>Username</span>
                        <strong><?php echo htmlspecialchars($username); ?></strong>
                    </div>

                    <div class="info-row">
                        <span>Email</span>
                        <strong><?php echo htmlspecialchars($email); ?></strong>
                    </div>

                    <div class="info-row">
                        <span>Status</span>
                        <strong class="active-status">Active</strong>
                    </div>
                </div>

                <div class="info-card"><br>
                    <h3>Account Overview</h3><br>
                    <p>
                        This page shows your account details, latest BMI result,
                        and obesity risk prediction summary.
                    </p>

                    
                </div>

            </section>

        </main>
    </div>
</div>

</body>
</html>