<?php
session_start();
include "connection.php";

if (!isset($_SESSION["admin"])) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_GET["delete"])) {
    $id = intval($_GET["delete"]);

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: admin_users.php");
    exit();
}

$search = $_GET["search"] ?? "";

if ($search !== "") {
    $stmt = $conn->prepare("SELECT * FROM users WHERE username LIKE ? ORDER BY id DESC");
    $like = "%$search%";
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $users = $stmt->get_result();
} else {
    $users = $conn->query("SELECT * FROM users ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Users | ORP Admin</title>
    <link rel="stylesheet" href="admin_users.css">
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
            <a href="admin_users.php" class="active">View Users</a>
            <a href="admin_predictions.php">View Predictions</a>
            <a href="admin_logout.php">Logout</a>
        </nav>
    </aside>

    <main class="main">
        <div class="header">
           <br>
           <div class="back-btn">
    <a href="javascript:history.back()">
        ← Back
    </a>
</div>

            
        </div>

        <section class="content-card">
            <div class="section-header">
                <div>
                    <h2>Registered Users</h2>
                    <p>Manage user accounts</p>
                </div>
                

                <form class="search-box" method="GET">
                    <input type="text" name="search" placeholder="Search username..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit">Search</button>
                </form>
            </div>

            <div class="table-card">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if ($users && $users->num_rows > 0): ?>
                            <?php while ($row = $users->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row["id"]; ?></td>
                                    <td><?php echo htmlspecialchars($row["username"]); ?></td>
                                    <td>
                                        
                                        <a class="delete-btn" href="admin_users.php?delete=<?php echo $row["id"]; ?>" onclick="return confirm('Delete this user?');">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="empty">No users found.</td>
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