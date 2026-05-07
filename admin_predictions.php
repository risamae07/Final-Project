<?php
session_start();
include "connection.php";

if (!isset($_SESSION["admin"])) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_GET["delete"])) {
    $id = intval($_GET["delete"]);

    $stmt = $conn->prepare("DELETE FROM predictions WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: admin_predictions.php");
    exit();
}

$type = $_GET["type"] ?? "";

$query = "
    SELECT predictions.*, users.username
    FROM predictions
    LEFT JOIN users ON predictions.user_id = users.id
";

if ($type == "highrisk") {
    $query .= " WHERE predictions.category LIKE '%Obesity%'";
} elseif ($type == "today") {
    $query .= " WHERE DATE(predictions.created_at) = CURDATE()";
}

$query .= " ORDER BY predictions.created_at DESC";

$predictions = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Predictions | ORP Admin</title>
    <link rel="stylesheet" href="admin_predictions.css">
    <link rel="shortcut icon" href="logo.png" type="image/x-icon">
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
            <a href="admin_dashboard.php">Dashboard Overview</a>
            <a href="admin_users.php">View Users</a>
            <a href="admin_predictions.php" class="active">View Predictions</a>
            <a href="admin_logout.php">Logout</a>
        </nav>
    </aside>

    <main class="main">
        <div class="header">
            <div>
                <h1>Prediction Records</h1>

                <?php if ($type == "highrisk"): ?>
                    <p>Showing high-risk prediction records</p>
                <?php elseif ($type == "today"): ?>
                    <p>Showing today’s prediction records</p>
                <?php else: ?>
                    <p>Showing all saved prediction records</p>
                <?php endif; ?>
            </div>

            <a href="javascript:history.back()" class="back-btn">← Back</a>
        </div>

        <section class="content-card">
            <div class="section-header">
                <div>
                    <h2>Prediction History</h2>
                    <p>View and delete obesity risk prediction results</p>
                </div>

                <div class="filter-links">
                    <a href="admin_predictions.php">All</a>
                    <a href="admin_predictions.php?type=highrisk">High Risk</a>
                    <a href="admin_predictions.php?type=today">Today</a>
                </div>
            </div>

            <div class="table-card">
                <table>
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>BMI</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if ($predictions && $predictions->num_rows > 0): ?>
                            <?php while ($row = $predictions->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row["username"] ?? "Unknown"); ?></td>
                                    <td><?php echo round($row["bmi"], 2); ?></td>
                                    <td>
                                        <span class="badge">
                                            <?php echo str_replace("_", " ", htmlspecialchars($row["category"])); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date("M d, Y h:i A", strtotime($row["created_at"])); ?></td>
                                    <td>
                                        <a class="delete-btn" href="admin_predictions.php?delete=<?php echo $row["id"]; ?>" onclick="return confirm('Delete this prediction record?');">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="empty">No prediction records found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

</div>

</body>
</html>