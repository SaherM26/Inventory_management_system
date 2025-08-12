<?php 
require 'db.php'; 

$error = ""; $success = "";
$email = isset($_GET['email']) ? trim($_GET['email']) : "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $email = trim($_POST['email']);
    $new_password = trim($_POST['password']);

    // Update password in database
    $stmt = $conn->prepare("UPDATE user_login SET password = ? WHERE email = ?");
    $stmt->bind_param("ss", $new_password, $email);
    
    if ($stmt->execute()) {
        $success = "Password updated successfully. <a href='login.php'>Login</a>";
    } else {
        $error = "Failed to update password.";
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
    <title>Reset Password - Inventory Management</title>
    <link rel="stylesheet" href="logincss.css">
</head>
<body>
<div class="bg">
    <div class="content">
        <div class="white-box">
            <img src="images/cart.png" alt="Cart Icon">
            <p>Enter your new password</p>
            <form id="reset_password" method="post" action="reset_password.php">
                <input type="hidden" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="password" id="password" name="password" placeholder="Enter new password" required>
                <div>
                    <button type="submit" name="update">Update Password</button>
                </div>
                <?php if (!empty($error)) { ?>
                    <div class="error-message">
                        <p style="color: red;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                <?php } ?>
                <?php if (!empty($success)) { ?>
                    <div class="success-message">
                        <p style="color: green;"><?php echo $success; ?></p>
                    </div>
                <?php } ?>
            </form>
        </div>
    </div>
</div>
<script>
    document.getElementById('reset_password').addEventListener('submit', function (e) {
        if (!document.getElementById('password').value.trim()) {
            e.preventDefault();
            alert('Please enter a new password.');
        }
    });
</script>
</body>
</html>
