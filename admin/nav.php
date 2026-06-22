<?php
include("../includes/db.php");

// Admin login check
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT name FROM users WHERE id=$user_id")->fetch_assoc();
?>

<!-- ADMIN NAVIGATION -->
<nav style="
    background: maroon;
    color: white;
    padding: 12px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-family: 'Segoe UI', sans-serif;
">
    <div style="font-weight:bold; font-size:18px;">Kenya Judicial Filing System</div>

    <div>
        <a href="dashboard.php" style="color:white; margin-right:15px; text-decoration:none; font-weight:bold;">Dashboard</a>
        <a href="users.php" style="color:white; margin-right:15px; text-decoration:none; font-weight:bold;">Manage Users</a>
        <a href="cases.php" style="color:white; margin-right:15px; text-decoration:none; font-weight:bold;">Cases</a>
        <a href="documents.php" style="color:white; margin-right:15px; text-decoration:none; font-weight:bold;">Documents</a>
        <a href="reports.php" style="color:white; margin-right:15px; text-decoration:none; font-weight:bold;">Reports</a>
        <a href="notifications.php" style="color:white; margin-right:15px; text-decoration:none; font-weight:bold;">Notifications</a>
        <span style="margin-right:10px;">Welcome, <?php echo htmlspecialchars($user['name']); ?></span>
        <a href="../logout.php" style="color:white; font-weight:bold;">Logout</a>
    </div>
</nav>
