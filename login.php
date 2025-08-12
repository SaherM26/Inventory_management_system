<?php 
// Include database connection
require 'db.php'; 
session_start(); 

$error = ""; // Initialize error message

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Secure query to check user
    $stmt = $conn->prepare("SELECT password FROM user_login WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // Compare plain-text password (Consider using password_hash for security)
        if ($password === $row['password']) {
            $_SESSION['user_email'] = $email; // Set session
            header("Location: homepage.php"); // Redirect to homepage
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "Invalid email.";
    }
    $stmt->close();
}
$conn->close();
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Inventory Management</title>
    <link rel="stylesheet" href="logincss.css">
</head>
<body>
<div class="bg">
    <div class="content">
        <div class="logo-container">
            <img src="images/cmnylogin.png" alt="Company Logo">
        </div>
        <div class="white-box">
            <img src="images/cart.png" alt="Cart Icon">
            <p>Enter your email and password to log in</p>
            <form id="login" method="post" action="login.php">
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
                <a href="forgot_password.php">Forgot Password?</a>
                <div>
                    <button type="submit" name="login">Login</button>
                    <button type="reset">Reset</button>
                </div>
                <?php if (!empty($error)) { ?>
                    <div class="error-message">
                        <p style="color: red;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                <?php } ?>
            </form>
        </div>
    </div>
</div>
<script>
    document.getElementById('login').addEventListener('submit', function (e) {
        if (!document.getElementById('email').value.trim() || !document.getElementById('password').value.trim()) {
            e.preventDefault();
            alert('Please fill in both email and password fields.');
        }
    });
</script>
</body>
</html>
