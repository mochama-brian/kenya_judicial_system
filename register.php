<?php
session_start();
require_once __DIR__ . "/includes/db.php";

// Handle registration
$error = "";
$success = "";

if(isset($_POST['register'])){
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']); // admin or staff

    if($name && $phone && $username && $password && $role){
        // Check if username exists
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if($result->num_rows > 0){
            $error = "❌ Username already exists! Try another 😅";
        } else {
            // Insert new user
            $stmt = $conn->prepare("INSERT INTO users (name, phone, username, password, role) VALUES (?,?,?,?,?)");
            $stmt->bind_param("sssss", $name, $phone, $username, $password, $role);
            if($stmt->execute()){
                $success = "✅ Registration successful! You can now login 😎";
            } else {
                $error = "⚠️ Registration failed. Try again!";
            }
        }
    } else {
        $error = "⚠️ Please fill all fields!";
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

/* Form side */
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
.login-form input[type="password"],
.login-form select {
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

/* Image side */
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

/* Responsive: stack on small screens */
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
        <h1>📝 Register</h1>
        <p class="motivational">"Justice starts with people" ⚖️<br>Join the Kenya Judicial System ✨</p>

        <?php if($error): ?>
            <p style="color:red; text-align:center; font-weight:bold;"><?php echo $error; ?></p>
        <?php endif; ?>
        <?php if($success): ?>
            <p style="color:green; text-align:center; font-weight:bold;"><?php echo $success; ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="name" placeholder="Full Name 👤" required>
            <input type="text" name="phone" placeholder="Phone Number 📱" required>
            <input type="text" name="username" placeholder="Username 🆔" required>
            <input type="password" name="password" placeholder="Password 🔑" required>
            <select name="role" required>
                <option value="">Select Role 🏛️</option>
                <option value="admin">Admin</option>
                <option value="staff">Staff</option>
            </select>
            <button type="submit" name="register" class="login-btn">Register 🚀</button>
        </form>

        <a href="login.php" class="secondary-btn" style="display:block; text-align:center; margin-top:15px;">🔑 Already have account? Login</a>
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
