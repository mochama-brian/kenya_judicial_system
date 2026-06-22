<?php
// Include header
require_once __DIR__ . "/includes/header.php";
?>

<style>
/* MAIN PAGE BACKGROUND */
body {
    background: url('assets/images/1.jpg') no-repeat center center fixed;
    background-size: cover;
}

/* WHITE OVERLAY CONTAINER */
.overlay-box {
    background: rgba(255, 255, 255, 0.95); /* white with slight transparency */
    padding: 50px 30px;
    border-radius: 12px;
    max-width: 900px;
    margin: 40px auto; /* center on page */
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
}

/* TEXT STYLING */
.overlay-box h1 {
    font-size: 48px;
    color: #6b0f1a;
    margin-bottom: 20px;
    text-align: center;
}

.overlay-box p {
    font-size: 18px;
    color: #333;
    line-height: 1.8;
    text-align: center;
    margin-bottom: 25px;
}

.overlay-box a.cta-btn {
    display: inline-block;
    background: #6b0f1a;
    color: white;
    padding: 15px 40px;
    border-radius: 8px;
    font-weight: bold;
    font-size: 18px;
    text-decoration: none;
    transition: 0.3s;
}

.overlay-box a.cta-btn:hover {
    background: #8b1c2d;
}
</style>

<!-- WHITE OVERLAY CONTAINER -->
<div class="overlay-box">
    <!-- HERO TEXT -->
    <h1>Kenya Judicial Filing System</h1>
    <p>Efficient, secure, and user-friendly system for filing and tracking judicial cases across Kenya.</p>
    <!-- ABOUT SECTION -->
    <h2 style="margin-top:50px; color:#6b0f1a; text-align:center;">About the System</h2>
    <p>
        The Kenya Judicial Filing System is designed to streamline judicial case management.
        Users can file, track, and manage cases electronically. Admins can oversee all cases,
        generate reports, and ensure transparency and efficiency in court operations.
    </p>
</div>

<!-- FEATURES / OBJECTIVES remain as before -->
<section style="padding:80px 20px;">
    <div style="max-width:1000px; margin:auto;">
        <h2 style="color:#6b0f1a; font-size:32px; text-align:center; margin-bottom:40px;">System Objectives</h2>
        <div style="display:flex; flex-wrap:wrap; justify-content:center; gap:30px;">
            
            <div style="flex:1 1 300px; background:rgba(246,243,243,0.9); border-radius:10px; padding:25px; box-shadow:0 3px 10px rgba(0,0,0,0.1);">
                <h3 style="color:#8b1c2d; margin-bottom:10px;">Electronic Filing</h3>
                <p>Enable fast filing and retrieval of judicial documents, reducing paper and manual errors.</p>
            </div>

            <div style="flex:1 1 300px; background:rgba(246,243,243,0.9); border-radius:10px; padding:25px; box-shadow:0 3px 10px rgba(0,0,0,0.1);">
                <h3 style="color:#8b1c2d; margin-bottom:10px;">Case Tracking</h3>
                <p>Track the progress of cases from initiation to closure, ensuring transparency.</p>
            </div>

            <div style="flex:1 1 300px; background:rgba(246,243,243,0.9); border-radius:10px; padding:25px; box-shadow:0 3px 10px rgba(0,0,0,0.1);">
                <h3 style="color:#8b1c2d; margin-bottom:10px;">Centralized Records</h3>
                <p>Maintain a centralized database for all judicial records accessible to authorized personnel.</p>
            </div>

            <div style="flex:1 1 300px; background:rgba(246,243,243,0.9); border-radius:10px; padding:25px; box-shadow:0 3px 10px rgba(0,0,0,0.1);">
                <h3 style="color:#8b1c2d; margin-bottom:10px;">Reports & Analytics</h3>
                <p>Generate automated reports and insights for informed decision-making and court efficiency.</p>
            </div>

        </div>
    </div>
</section>

<!-- CALL TO ACTION -->
<section style="padding:60px 20px; text-align:center; background:#8b1c2d; color:white;">
    <h2 style="font-size:28px; margin-bottom:20px;">Get Started Today</h2>
    <p style="font-size:18px; margin-bottom:30px;">Securely login to manage and track judicial cases across Kenya.</p>
    <a href="login.php" style="
        background:white; 
        color:#8b1c2d; 
        padding:15px 40px; 
        border-radius:8px; 
        font-weight:bold; 
        font-size:18px; 
        text-decoration:none; 
        transition:0.3s;
    ">Login</a>
</section>

<?php
// Include footer
require_once __DIR__ . "/includes/footer.php";
?>
