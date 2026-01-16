<?php
require_once 'config/db.php';
session_start();

if (!isset($_SESSION['reset_user_id'])) {
    header("Location: forgot_password.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_pass = $_POST['password'];
    $confirm_pass = $_POST['confirm_password'];

    if ($new_pass !== $confirm_pass) {
        $message = "Passwords do not match.";
    } else {
        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
        $uid = $_SESSION['reset_user_id'];

        try {
            // Update password and clear token
            $upd = $conn->prepare("UPDATE users SET password = :pass, reset_token = NULL, reset_expires = NULL WHERE id = :id");
            $upd->execute([':pass' => $hashed, ':id' => $uid]);

            // Clear session and redirect
            unset($_SESSION['reset_user_id']);
            header("Location: login.php?reset_success=1");
            exit();
        } catch (PDOException $e) {
            $message = "Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Set New Password - Travel Agency</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="hero-section" style="height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0;">
    
    <div class="card" style="width: 100%; max-width: 450px; background: rgba(255,255,255,0.98); padding: 40px; border-radius: 15px; box-shadow: 0 15px 35px rgba(0,0,0,0.2);">
        <div style="text-align: center; margin-bottom: 30px;">
            <i class="fas fa-key" style="font-size: 3rem; color: var(--secondary-color);"></i>
            <h2 style="margin-top: 15px; font-weight: 800; color: #333;">Set New Password</h2>
            <p style="color: #666; margin-top: 5px;">Secure your account with a new password.</p>
        </div>
        
        <?php if ($message): ?>
            <div style="background: #ffebee; color: #c62828; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; text-align: center; border: 1px solid #ffcdd2;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label style="font-weight: 600; color: #555; margin-bottom: 8px; display: block;">New Password</label>
                <div class="input-icon-wrapper">
                    <input type="password" name="password" class="form-control" required placeholder="Minimum 6 characters" style="padding: 12px 12px 12px 45px; border-radius: 8px; border: 1px solid #ddd; width: 100%; transition: all 0.3s;">
                    <i class="fas fa-lock" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #999;"></i>
                </div>
            </div>
            <div class="form-group">
                <label style="font-weight: 600; color: #555; margin-bottom: 8px; display: block;">Confirm New Password</label>
                <div class="input-icon-wrapper">
                    <input type="password" name="confirm_password" class="form-control" required placeholder="Re-enter password" style="padding: 12px 12px 12px 45px; border-radius: 8px; border: 1px solid #ddd; width: 100%; transition: all 0.3s;">
                    <i class="fas fa-check-circle" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #999;"></i>
                </div>
            </div>
            <button type="submit" class="btn" style="width: 100%; padding: 12px; font-size: 1.1rem; border-radius: 8px; font-weight: 600; margin-top: 10px; background: var(--grad-primary);">
                Reset Password
            </button>
        </form>
    </div>

</body>

</html>