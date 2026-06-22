<?php
session_start();
require_once __DIR__ . "/includes/db.php";

// Handle login
$error = "";
if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if($username && $password){
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if($user = $result->fetch_assoc()){
            // Check plain-text password
            if($user['password'] === $password){
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                // Redirect based on role
                if($user['role'] === 'admin'){
                    header("Location: admin/dashboard.php");
                    exit;
                }elseif($user['role'] === 'staff'){
                    header("Location: staff/dashboard.php");
                    exit;
                }
            }else{
                $error = "❌ Incorrect password! Try again 😅";
            }
        }else{
            $error = "❌ User not found! Check username or register 😎";
        }
    }else{
        $error = "⚠️ Please enter both username and password!";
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

.login-form input[type="text"],
.login-form input[type="password"] {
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
</style>

<div class="login-container">
    <!-- Form Side -->
    <div class="login-form">
        <h1>🔒 Login</h1>
        <p class="motivational">"Justice delayed is justice denied" ⚖️<br>Welcome back! Let's make courts efficient ✨</p>
        <?php if($error): ?>
            <p style="color:red; text-align:center; font-weight:bold;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username 👤" required>
            <input type="password" name="password" placeholder="Password 🔑" required>
            <button type="submit" name="login" class="login-btn">Login 🚀</button>
        </form>

        <a href="forget_password.php" class="secondary-btn" style="display:block; text-align:center; margin-top:15px;">Forget Password ❓</a>
        <a href="register.php" class="secondary-btn" style="display:block; text-align:center; margin-top:10px;">Register 📝</a>
        <a href="index.php" class="secondary-btn" style="display:block; text-align:center; margin-top:10px;">🏠 Home</a>
    </div>

    <!-- Image / Political Vibe Side -->
    <div class="login-image">
        "Empowering justice through technology" ⚖️<br>
        Make every case count! 📈<br>
        Transparency, efficiency, accountability! ✅<br>
        💼👩‍⚖️👨‍⚖️
    </div>
</div>
