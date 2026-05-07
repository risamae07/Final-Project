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

/* TOTAL ASSESSMENTS */
$totalAssessments = 0;
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM predictions WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result) {
    $totalAssessments = $result->fetch_assoc()["total"];
}

/* LATEST RESULT */
$lastResult = "--";
$riskLevel = "Not Available";
$latestDate = "No assessment yet";

$stmt = $conn->prepare("
    SELECT bmi, category, created_at 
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
    $lastResult = round($latest["bmi"], 2);
    $riskLevel = str_replace("_", " ", $latest["category"]);
    $latestDate = date("M d, Y h:i A", strtotime($latest["created_at"]));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Obesity Risk Prediction</title>
    <link rel="stylesheet" href="dashboard.css">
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
                <a href="profile.php">Profile</a>
                <a href="dashboard.php" class="active">Dashboard</a>
                <a href="assessment.php">Risk Assessment</a>
                <a href="history.php">Prediction History</a>
                <a href="logout.php">Logout</a>
            </nav>
        </aside>

        <main class="main-panel">

            <div class="topbar">
                <div>
                    <h1>Dashboard</h1>
                    <p>Welcome back, <strong><?php echo htmlspecialchars($full_name); ?></strong></p>
                </div>

               
            </div>

            <section class="hero-box">
                <div>
                    <h2>Hello, <?php echo htmlspecialchars($username); ?>!</h2>
                    <p>
                        Track your obesity risk assessments, review your latest BMI result,
                        and monitor your health progress.
                    </p>
                </div>

                
            </section>

            <section class="stats-grid">

                <a href="history.php" class="stat-card teal">
                    <span>Total Assessments</span>
                    <h3><?php echo $totalAssessments; ?></h3>
                    <p><?php echo $totalAssessments > 0 ? "View your records" : "No records yet"; ?></p>
                </a>

                <a href="history.php" class="stat-card blue">
                    <span>Latest BMI</span>
                    <h3><?php echo $lastResult; ?></h3>
                    <p><?php echo $latestDate; ?></p>
                </a>

                <a href="history.php" class="stat-card orange">
                    <span>Risk Level</span>
                    <h3><?php echo htmlspecialchars($riskLevel); ?></h3>
                    <p><?php echo $totalAssessments > 0 ? "Based on latest result" : "Assessment required"; ?></p>
                </a>

            </section>

            <section class="bottom-grid">

                <div class="info-card">
                    <h3>About the System</h3>
                    <p>
                        This system helps users assess obesity-related risks using BMI and prediction records.
                        You can take assessments, check your history, and monitor changes over time.
                    </p>
                </div>

                <div class="info-card action-card">
                    <h3>Quick Action</h3>
                    <p>Take a new assessment to update your latest result.</p>
                     <br>
                    <a href="assessment.php">Take Assessment</a>
                </div>

            </section>

        </main>
    </div>
</div>

</body>
</html>