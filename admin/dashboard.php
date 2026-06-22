<?php
session_start();
include("../includes/db.php");

// ===== Admin authentication =====
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../login.php");
    exit;
}

// ===== Get admin info =====
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT name, phone FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// ===== Safely handle undefined keys =====
$user_name = $user['name'] ?? 'Admin';
$user_phone = $user['phone'] ?? 'N/A';

// ===== Admin counts =====
$staff_count = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='staff'")->fetch_assoc()['total'];
$cases_count = $conn->query("SELECT COUNT(*) as total FROM cases")->fetch_assoc()['total'];
$docs_count = $conn->query("SELECT COUNT(*) as total FROM documents")->fetch_assoc()['total'];
$notif_count = $conn->query("SELECT COUNT(*) as total FROM notifications WHERE user_id=$user_id AND is_read=0")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kenya Judicial System - Admin Dashboard</title>

<style>
/* ===== GLOBAL ===== */
body, html {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: url('../assets/images/3.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #333;
}
a { text-decoration: none; }

/* ===== CONTENT ===== */
.content {
    margin-top: 80px; 
    padding: 20px;
    backdrop-filter: blur(3px);
}

/* ===== CARDS ===== */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(220px,1fr));
    gap: 20px;
    margin-bottom: 30px;
}
.card {
    background: rgba(255,255,255,0.9);
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.25);
    transition: 0.3s;
    display: flex; flex-direction: column; align-items: center;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.35);
}
.card h3 { margin: 0; font-size: 28px; color: maroon; }
.card p { margin: 5px 0 0 0; font-size: 16px; color: #333; }

/* ===== WELCOME CARD ===== */
.welcome-card {
    background: rgba(255,255,255,0.85);
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.25);
    margin-bottom: 20px;
}
.welcome-card h3 { color: maroon; }

/* ===== FOOTER ===== */
footer {
    position: fixed;
    bottom: 0; left: 0; width: 100%;
    background: maroon;
    color: white;
    text-align: center;
    padding: 12px;
    font-weight: bold;
    box-shadow: 0 -3px 8px rgba(0,0,0,0.2);
}

/* ===== RESPONSIVE ===== */
@media(max-width:768px){
    .content { margin-top: 140px; }
    .cards { grid-template-columns: 1fr; }
}
</style>

</head>
<body>

<!-- ===== NAV ===== -->
<?php include("nav.php"); ?>

<div class="content">

    <!-- WELCOME CARD -->
    <div class="welcome-card">
        <h3>Welcome, <?php echo htmlspecialchars($user_name); ?>!</h3>
        <p>Role: Admin | Phone: <?php echo htmlspecialchars($user_phone); ?></p>
        <p>Manage staff, cases, documents, and notifications efficiently.</p>
    </div>

    <!-- DASHBOARD CARDS -->
    <div class="cards">
        <div class="card">
            <h3><?php echo $staff_count; ?></h3>
            <p>Total Staff</p>
        </div>
        <div class="card">
            <h3><?php echo $cases_count; ?></h3>
            <p>All Cases</p>
        </div>
        <div class="card">
            <h3><?php echo $docs_count; ?></h3>
            <p>All Documents</p>
        </div>
        <div class="card">
            <h3><?php echo $notif_count; ?></h3>
            <p>Unread Notifications</p>
        </div>
    </div>

    <!-- SYSTEM OBJECTIVES -->
    <div class="welcome-card">
        <h3>Project: Kenya Judicial Filing System & Case Management</h3>
        <p>Presented by: <strong>Brian Mochama Mokenye6</strong></p>
        <h4>Objectives</h4>
        <p><strong>General Objective:</strong> To develop an efficient, secure, and user-friendly electronic filing and case management system for the Kenyan judiciary.</p>
        <p><strong>Specific Objectives:</strong></p>
        <ul>
            <li>Enable electronic filing and retrieval of judicial documents.</li>
            <li>Allow tracking of case progress from initiation to completion.</li>
            <li>Maintain a centralized database for all judicial records.</li>
            <li>Improve transparency and reduce case backlog.</li>
            <li>Generate automated reports and analytics for informed decision-making.</li>
        </ul>
    </div>

</div>

<!-- ===== FOOTER ===== -->
<footer>
    &copy; <?php echo date("Y"); ?> Kenya Judicial System | Admin Panel
</footer>

<!-- ===== OPTIONAL JS ===== -->
<script>
console.log("Welcome <?php echo htmlspecialchars($user_name); ?> to your Admin Dashboard!");
</script>

</body>
</html>
