<?php
session_start();
include("../includes/db.php");

// Check if staff is logged in
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff'){
    header("Location: ../login.php");
    exit;
}

// Get logged-in staff info
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT name, phone FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Staff-specific counts
$cases_count = $conn->query("SELECT COUNT(*) as total FROM cases WHERE filed_by=$user_id")->fetch_assoc()['total'];
$docs_count = $conn->query("SELECT COUNT(*) as total FROM documents WHERE uploaded_by=$user_id")->fetch_assoc()['total'];
$notif_count = $conn->query("SELECT COUNT(*) as total FROM notifications WHERE user_id=$user_id AND is_read=0")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Staff Dashboard - Kenya Judicial System</title>
<style>
/* ===== Global ===== */
body, html {
    margin: 0; padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: url('../assets/images/2.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #333;
}
a { text-decoration: none; }

/* ===== Main Content ===== */
.content {
    margin-top: 100px; /* space for nav */
    padding: 20px;
    backdrop-filter: blur(3px);
}

/* ===== Dashboard Cards ===== */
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

/* ===== Welcome Card ===== */
.welcome-card {
    background: rgba(255,255,255,0.85);
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.25);
    margin-bottom: 20px;
}
.welcome-card h3 { color: maroon; }

/* ===== Responsive ===== */
@media(max-width:768px){
    .content { margin-top: 140px; }
    .cards { grid-template-columns: 1fr; }
}
</style>
</head>
<body>

<!-- Include your nav -->
<?php include('nav.php'); ?>

<div class="content">

    <!-- Welcome Card -->
    <div class="welcome-card">
        <h3>Welcome, <?php echo $user['name']; ?>!</h3>
        <p>Role: Staff | Phone: <?php echo $user['phone']; ?></p>
        <p>Manage your assigned cases, upload documents, and stay updated with notifications.</p>
    </div>

    <!-- Dashboard Stats Cards -->
    <div class="cards">
        <div class="card">
            <h3><?php echo $cases_count; ?></h3>
            <p>My Cases</p>
        </div>
        <div class="card">
            <h3><?php echo $docs_count; ?></h3>
            <p>My Documents</p>
        </div>
        <div class="card">
            <h3><?php echo $notif_count; ?></h3>
            <p>Unread Notifications</p>
        </div>
    </div>

    <!-- Staff Objectives Card -->
    <div class="welcome-card">
        <h3>System Objectives for Staff:</h3>
        <ul>
            <li>Enable filing and retrieval of assigned judicial documents.</li>
            <li>Track progress of cases you handle.</li>
            <li>Ensure all documents are uploaded and updated promptly.</li>
            <li>Stay aware of notifications and alerts.</li>
            <li>Support transparency and reduce backlog.</li>
        </ul>
    </div>

</div>

<!-- Include your staff footer -->
<?php include('footer.php'); ?> <!-- Updated to staff/footer.php if in same folder -->

<script>
// Optional JS for dashboard
console.log("Welcome <?php echo $user['name']; ?> to your Staff Dashboard!");
</script>
</body>
</html>
