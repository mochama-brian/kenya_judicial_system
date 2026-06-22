<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Kenya Judicial Filing System</title>

<style>
/* =====================================
   GLOBAL STYLING
===================================== */

body {
    margin: 0;
    font-family: "Segoe UI", Arial, sans-serif;
    background: #f6f3f3;
    min-height: 100vh;
}

.page-content {
    padding: 40px;
    padding-bottom: 140px;
}

/* =====================================
   COURT HEADER
===================================== */

.court-header {
    background: linear-gradient(135deg, #6b0f1a, #8b1c2d);
    color: white;
    padding: 18px 0;
    box-shadow: 0 3px 10px rgba(0,0,0,0.3);
}

.court-container {
    width: 95%;
    margin: auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.court-logo {
    font-size: 42px;
}

.court-title h1 {
    margin: 0;
    font-size: 24px;
    letter-spacing: 1px;
}

.court-title p {
    margin: 3px 0 0;
    font-size: 13px;
    opacity: 0.9;
}

/* =====================================
   NAVIGATION
===================================== */

.court-nav a {
    color: white;
    text-decoration: none;
    margin-left: 18px;
    font-weight: 600;
    padding: 8px 14px;
    border-radius: 6px;
    transition: 0.3s;
}

.court-nav a:hover {
    background: rgba(255,255,255,0.25);
}

.login-btn {
    background: white;
    color: #6b0f1a !important;
}

/* =====================================
   FOOTER
===================================== */

.court-footer {
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    background: #6b0f1a;
    color: white;
    text-align: center;
    padding: 14px 0;
    box-shadow: 0 -3px 8px rgba(0,0,0,0.3);
    z-index: 999;
}

.footer-inner {
    font-weight: 600;
    font-size: 14px;
}

/* =====================================
   ADMIN NAV BAR
===================================== */

.admin-nav {
    background: #8b1c2d;
    padding: 12px 25px;
}

.admin-nav a {
    color: white;
    text-decoration: none;
    margin-right: 15px;
    font-weight: 600;
}

.admin-nav a:hover {
    text-decoration: underline;
}

.logout-btn {
    background: white;
    color: #6b0f1a !important;
    padding: 6px 12px;
    border-radius: 5px;
}
</style>

</head>
<body>

<header class="court-header">
    <div class="court-container">

        <div class="court-logo">⚖️</div>

        <div class="court-title">
            <h1>Kenya Judicial Filing System</h1>
            <p>Justice • Integrity • Transparency</p>
        </div>

        <nav class="court-nav">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
            <a href="login.php" class="login-btn">Login</a>
        </nav>

    </div>
</header>

<main class="page-content">
