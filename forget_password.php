<?php
session_start();
require_once __DIR__ . "/includes/db.php";

$message = "";
$error = "";

// Handle password retrieval
if(isset($_POST['reset'])){
    $username = trim($_POST['username']);
    $phone = trim($_POST['phone']);

    if($username && $phone){
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND phone = ?");
        $stmt->bind_param("ss", $username, $phone);
        $stmt->execute();
        $result = $stmt->get_result();

        if($user = $result->fetch_assoc()){
            // Display password from table
            $message = "✅ Hello <strong>".$user['name']."</strong>, your password is: <strong>".$user['password']."</strong> 😎";
        } else {
            $error = "❌ No user found with this username and phone number 😅";
        }
    } else {
        $error = "⚠️ Please enter both fields!";
    }
}
?>

<style>
body {
    margin: 0;
    font-family: 'Arial', sans-serif;
    background: url('assets/images/1.jpg') no-repeat center center fixed;
    background-size: cover;
}

.login-container {
    display: flex;
    min-height: 100vh;
}

.login-form {
    flex: 1;
    background: rgba(255,255,255,0.95);
    padding: 60px 40px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    box-shadow: 0 5px 20px rgba(0,0,0,0.3);
}

.login-form h1 {
    color: #6b0f1a;
    margin-bottom: 20px;
    text-align: center;
}

.login-form p.motivational {
    font-size: 16px;
    color: #333;
    text-align: center;
    margin-bottom: 30px;
}

.login-form input[type="text"] {
    width: 100%;
    padding: 14px 15px;
    margin: 10px 0;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 16px;
}

.login-form button {
    width: 100%;
    padding: 15px;
    margin-top: 15px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.login-btn {
    background: #6b0f1a;
    color: white;
}

.login-btn:hover {
    background: #8b1c2d;
}

.secondary-btn {
    background: white;
    color: #6b0f1a;
    border: 2px solid #6b0f1a;
}

.secondary-btn:hover {
    background: #6b0f1a;
    color: white;
}

.login-image {
    flex: 1;
    background: url('assets/images/1.jpg') no-repeat center center;
    background-size: cover;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-align: center;
    font-size: 28px;
    font-weight: bold;
    padding: 20px;
    line-height: 1.5;
}

.login-image span {
    display: block;
    margin-top: 15px;
    font-size: 20px;
    color: #fffdd0;
}

@media (max-width: 900px){
    .login-form, .login-image {
        flex: 1 1 100%;
        min-height: 300px;
    }
}
</style>

<div class="login-container">
    <!-- Form Side -->
    <div class="login-form">
        <h1>🔑 Forgot Password</h1>
        <p class="motivational">"Justice delayed is justice denied" ⚖️<br>Retrieve your credentials safely ✨</p>

        <?php if($error): ?>
            <p style="color:red; text-align:center; font-weight:bold;"><?php echo $error; ?></p>
        <?php endif; ?>
        <?php if($message): ?>
            <p style="color:green; text-align:center; font-weight:bold;"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username 👤" required>
            <input type="text" name="phone" placeholder="Phone Number 📱" required>
            <button type="submit" name="reset" class="login-btn">Retrieve Password 🚀</button>
        </form>

        <a href="login.php" class="secondary-btn" style="display:block; text-align:center; margin-top:15px;">🔑 Back to Login</a>
        <a href="index.php" class="secondary-btn" style="display:block; text-align:center; margin-top:10px;">🏠 Home</a>
    </div>

    <!-- Image Side -->
    <div class="login-image">
        "Empowering justice through technology" ⚖️<br>
        Recover your credentials quickly! 🔐<br>
        Transparency, efficiency, accountability! ✅<br>
        💼👩‍⚖️👨‍⚖️
    </div>
</div>
