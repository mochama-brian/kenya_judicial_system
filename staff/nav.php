<?php
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff'){
    header("Location: ../login.php");
    exit;
}
?>

<style>
/* ===== STAFF TOP NAVBAR ===== */
.staff-navbar {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    background: maroon; /* solid maroon theme */
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 20px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.3);
    font-family: Arial, sans-serif;
    color: white;
    z-index: 1000;
    border-bottom: 3px solid #8b1c2d; /* subtle accent line */
    border-radius: 0 0 8px 8px;
    transition: all 0.3s ease;
}

.staff-navbar h2 {
    font-size: 22px;
    margin: 0;
    color: #fffdd0;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
}

.staff-navbar .nav-links {
    display: flex;
    align-items: center;
    gap: 18px;
}

.staff-navbar .nav-links a {
    color: white;
    text-decoration: none;
    padding: 8px 14px;
    border-radius: 6px;
    font-weight: bold;
    transition: all 0.3s ease;
    border: 1px solid transparent;
}

.staff-navbar .nav-links a:hover {
    background: #8b1c2d;
    color: #ffd700;
    border: 1px solid #ffd700;
    transform: translateY(-2px);
}

.staff-navbar .welcome-logout {
    display: flex;
    align-items: center;
    gap: 12px;
}

.staff-navbar .welcome {
    font-weight: bold;
    font-size: 15px;
    color: #fffdd0;
}

.staff-navbar .logout-btn {
    background: white;
    color: maroon;
    border: none;
    padding: 8px 14px;
    border-radius: 6px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}

.staff-navbar .logout-btn:hover {
    background: #8b1c2d;
    color: white;
    box-shadow: 0 4px 12px rgba(0,0,0,0.4);
    transform: translateY(-2px);
}

/* Push content below navbar */
.staff-content {
    margin-top: 70px; /* height of navbar */
    padding: 20px;
}

/* ===== Responsive ===== */
@media (max-width: 768px) {
    .staff-navbar {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
        padding: 10px 15px;
        border-radius: 0 0 12px 12px;
    }
    .staff-navbar .nav-links {
        flex-wrap: wrap;
        gap: 10px;
    }
    .staff-content {
        margin-top: 140px; /* adjusted for stacked navbar */
    }
}
</style>

<div class="staff-navbar">
    <h2>⚖️ KJS Staff</h2>
    <div class="nav-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="cases.php">Cases</a>
        <a href="documents.php">Documents</a>
        <a href="notifications.php">Notifications</a>
    </div>
    <div class="welcome-logout">
        <div class="welcome">👤 <?php echo $_SESSION['username']; ?></div>
        <form method="POST" action="../logout.php">
            <button type="submit" class="logout-btn">Logout 🔒</button>
        </form>
    </div>
</div>

<div class="staff-content">
    <!-- Staff page main content goes here -->
</div>
