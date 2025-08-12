<?php 
require 'db.php'; 
$error = ""; $success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reset'])) {
    $email = trim($_POST['email']);

    // Check if email exists
    $stmt = $conn->prepare("SELECT email FROM user_login WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        // Redirect to reset password page
        header("Location: reset_password.php?email=" . urlencode($email));
        exit();
    } else {
        $error = "Email not found.";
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
    <title>Forgot Password - Inventory Management</title>
    <link rel="stylesheet" href="logincss.css">
</head>
<body>
<div class="bg">
    <div class="content">
        <div class="white-box">
            <img src="images/cart.png" alt="Cart Icon">
            <p>Enter your registered email to reset your password</p>
            <form id="forgot_password" method="post" action="forgot_password.php">
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
                <div>
                    <button type="submit" name="reset">Submit</button>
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
    document.getElementById('forgot_password').addEventListener('submit', function (e) {
        if (!document.getElementById('email').value.trim()) {
            e.preventDefault();
            alert('Please enter your registered email.');
        }
    });
</script>
</body>
</html>
