<?php
session_start();
include "connection.php";

if (!isset($_SESSION["admin"])) {
    header("Location: admin_login.php");
    exit();
}

/* COUNTS */
$totalUsers = 0;
$totalPredictions = 0;
$highRisk = 0;
$today = 0;

$res = $conn->query("SELECT COUNT(*) AS total FROM users");
if ($res) $totalUsers = $res->fetch_assoc()["total"];

$res = $conn->query("SELECT COUNT(*) AS total FROM predictions");
if ($res) $totalPredictions = $res->fetch_assoc()["total"];

$res = $conn->query("SELECT COUNT(*) AS total FROM predictions WHERE category LIKE '%Obesity%'");
if ($res) $highRisk = $res->fetch_assoc()["total"];

$res = $conn->query("SELECT COUNT(*) AS total FROM predictions WHERE DATE(created_at) = CURDATE()");
if ($res) $today = $res->fetch_assoc()["total"];

/* RISK DISTRIBUTION */
$riskLabels = [];
$riskCounts = [];

$res = $conn->query("
    SELECT category, COUNT(*) AS total
    FROM predictions
    GROUP BY category
");

if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $riskLabels[] = str_replace("_", " ", $row["category"]);
        $riskCounts[] = (int)$row["total"];
    }
} else {
    $riskLabels = ["No Data"];
    $riskCounts = [1];
}

/* SYSTEM TREND LAST 7 DAYS */
$trendLabels = [];
$trendCounts = [];
$trendData = [];

$res = $conn->query("
    SELECT DATE(created_at) AS prediction_date, COUNT(*) AS total
    FROM predictions
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
    GROUP BY DATE(created_at)
    ORDER BY prediction_date ASC
");

if ($res) {
    while ($row = $res->fetch_assoc()) {
        $trendData[$row["prediction_date"]] = (int)$row["total"];
    }
}

for ($i = 6; $i >= 0; $i--) {
    $date = date("Y-m-d", strtotime("-$i days"));
    $trendLabels[] = date("M d", strtotime($date));
    $trendCounts[] = $trendData[$date] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | ORP</title>
    <link rel="stylesheet" href="admin_dashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="admin-layout">

    <aside class="sidebar">
        <div class="brand">
            <img src="logo.png" alt="Logo">
            <h2>ORP ADMIN</h2>
            <p>Obesity Risk Prediction</p>
        </div>

        <nav>
            <a href="admin_dashboard.php" class="active">Dashboard Overview</a>
            <a href="admin_users.php">View Users</a>
            <a href="admin_predictions.php">View Predictions</a>
            <a href="admin_logout.php">Logout</a>
        </nav>
    </aside>

    <main class="main">

        <div class="header">
            <div>
                <h1>Dashboard Overview</h1>
                <p>System monitoring and analytics</p>
            </div>

            
        </div>

        <section class="dashboard-cards">

            <a href="admin_users.php" class="card users">
                <h4>TOTAL USERS</h4>
                <h1><?php echo $totalUsers; ?></h1>
            </a>

            <a href="admin_predictions.php?type=highrisk" class="card risk">
                <h4>HIGH RISK</h4>
                <h1><?php echo $highRisk; ?></h1>
            </a>

            <a href="admin_predictions.php" class="card predictions">
                <h4>TOTAL PREDICTIONS</h4>
                <h1><?php echo $totalPredictions; ?></h1>
            </a>

            <a href="admin_predictions.php?type=today" class="card today">
                <h4>TODAY</h4>
                <h1><?php echo $today; ?></h1>
            </a>

        </section>

        <section class="dashboard-charts">

            <div class="chart-card">
                <h2>Risk Distribution</h2>
                <div class="chart-box">
                    <canvas id="riskChart"></canvas>
                </div>
            </div>

            <div class="chart-card">
                <h2>System Trend</h2>
                <div class="chart-box">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>

        </section>

    </main>

</div>

<script>
const riskLabels = <?php echo json_encode($riskLabels); ?>;
const riskCounts = <?php echo json_encode($riskCounts); ?>;

const trendLabels = <?php echo json_encode($trendLabels); ?>;
const trendCounts = <?php echo json_encode($trendCounts); ?>;

new Chart(document.getElementById("riskChart"), {
    type: "doughnut",
    data: {
        labels: riskLabels,
        datasets: [{
            data: riskCounts,
            backgroundColor: [
                "#22c55e",
                "#f59e0b",
                "#ef4444",
                "#2563eb",
                "#8b5cf6",
                "#06b6d4",
                "#f97316"
            ],
            borderColor: "#ffffff",
            borderWidth: 3
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: "55%",
        plugins: {
            legend: {
                position: "top",
                labels: {
                    color: "#1e293b",
                    boxWidth: 22,
                    padding: 18,
                    font: {
                        size: 13,
                        weight: "bold"
                    }
                }
            }
        }
    }
});

new Chart(document.getElementById("trendChart"), {
    type: "bar",
    data: {
        labels: trendLabels,
        datasets: [{
            label: "Predictions",
            data: trendCounts,
            backgroundColor: "#06b6d4",
            borderRadius: 10,
            barThickness: 42
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            x: {
                ticks: {
                    color: "#1e293b",
                    font: {
                        size: 12,
                        weight: "bold"
                    }
                },
                grid: {
                    display: false
                }
            },
            y: {
                beginAtZero: true,
                ticks: {
                    color: "#1e293b",
                    precision: 0,
                    font: {
                        size: 12,
                        weight: "bold"
                    }
                },
                grid: {
                    color: "#e2e8f0"
                }
            }
        },
        plugins: {
            legend: {
                labels: {
                    color: "#1e293b",
                    boxWidth: 22,
                    font: {
                        size: 13,
                        weight: "bold"
                    }
                }
            }
        }
    }
});
</script>

</body>
</html>