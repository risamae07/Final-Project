<?php
session_start();
include "connection.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

/* DELETE SINGLE HISTORY ITEM */
if (isset($_GET["delete"])) {
    $delete_id = intval($_GET["delete"]);

    $delete_stmt = $conn->prepare("DELETE FROM predictions WHERE id = ? AND user_id = ?");
    $delete_stmt->bind_param("ii", $delete_id, $user_id);
    $delete_stmt->execute();

    header("Location: history.php");
    exit();
}

/* GET HISTORY */
$stmt = $conn->prepare("SELECT id, bmi, category, created_at FROM predictions WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$history = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Prediction History</title>
    <link rel="stylesheet" href="profile.css">
    <link rel="stylesheet" href="history.css">
    <link rel="shortcut icon" href="logo.png" type="image/x-icon">
</head>
<body>

<div class="page-bg">
    <div class="dashboard-card">

        <aside class="sidebar">
            <div class="brand-box">
                <img src="logo.png" class="logo">
                <h2>ORP System</h2>
                <p>Obesity Risk Prediction</p>
            </div>

            <nav class="sidebar-menu">
                <a href="profile.php">Profile</a>
                <a href="dashboard.php">Dashboard</a>
                <a href="assessment.php">Risk Assessment</a>
                <a href="history.php" class="active">Prediction History</a>
                <a href="logout.php">Logout</a>
            </nav>
        </aside>

        <main class="main-panel">
            <div class="topbar">
                <div>
                    <h1>Prediction History</h1>
                    <p>Your saved obesity risk assessment results</p>
                </div>
                <div class="back-btn">
    <a href="javascript:history.back()">
        ← Back
    </a>
</div>
            </div>

            <div class="history-card">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>BMI</th>
                            <th>Category</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if ($history->num_rows > 0): ?>
                        <?php while ($row = $history->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo date("M d, Y h:i A", strtotime($row["created_at"])); ?></td>
                                <td><?php echo round($row["bmi"], 2); ?></td>
                                <td>
                                    <span class="category-badge">
                                        <?php echo str_replace("_", " ", htmlspecialchars($row["category"])); ?>
                                    </span>
                                </td>
                                <td>
                                    <a 
                                        class="delete-btn" 
                                        href="history.php?delete=<?php echo $row['id']; ?>"
                                        onclick="return confirm('Delete this prediction history?');"
                                    >
                                        Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="empty">No prediction history yet.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </main>
    </div>
</div>

</body>
</html>