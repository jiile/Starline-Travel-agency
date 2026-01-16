<?php
require_once 'config/db.php';
session_start();

$message = "";
$simulated_email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    try {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Generate 6-digit code
            $code = rand(100000, 999999);

            // Use DB Time for Expiry to avoid Timezone issues
            $upd = $conn->prepare("UPDATE users SET reset_token = :code, reset_expires = NOW() + INTERVAL '15 minutes' WHERE id = :id");
            $upd->execute([':code' => $code, ':id' => $user['id']]);

            // Simulate Email Sending
            $simulated_email = "
                <div style='background: #d4edda; color: #155724; padding: 20px; border-radius: 10px; margin-bottom: 20px; border: 1px solid #c3e6cb;'>
                    <h3><i class='fas fa-envelope-open-text'></i> Simulated Email</h3>
                    <p>To: <strong>" . htmlspecialchars($email) . "</strong></p>
                    <p>Subject: Password Reset Code</p>
                    <hr>
                    <p>Your verification code is: <strong style='font-size: 1.5rem; letter-spacing: 2px; background: #e2e6ea; padding: 5px 10px; border-radius: 5px; user-select: all;'>" . $code . "</strong></p>
                    <p><small>(This code expires in 15 minutes)</small></p>
                    <a href='verify_reset.php?email=" . urlencode($email) . "' class='btn' style='font-size: 0.9rem;'>Go to Verification Page</a>
                </div>
            ";
        } else {
            $message = "Email not found.";
        }
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Forgot Password - Travel Agency</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="hero-section"
    style="height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0;">

    <div class="card"
        style="width: 100%; max-width: 450px; background: rgba(255,255,255,0.98); padding: 40px; border-radius: 15px; box-shadow: 0 15px 35px rgba(0,0,0,0.2);">
        <div style="text-align: center; margin-bottom: 30px;">
            <i class="fas fa-lock" style="font-size: 3rem; color: var(--primary-color);"></i>
            <h2 style="margin-top: 15px; font-weight: 800; color: #333;">Forgot Password?</h2>
            <p style="color: #666; margin-top: 10px;">Enter your email to receive a secure reset code.</p>
        </div>

        <?php if ($simulated_email): ?>
            <?php echo $simulated_email; ?>
        <?php else: ?>

            <?php if ($message): ?>
                <div
                    style="background: #ffebee; color: #c62828; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; text-align: center; border: 1px solid #ffcdd2;">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label style="font-weight: 600; color: #555; margin-bottom: 8px; display: block;">Email Address</label>
                    <div class="input-icon-wrapper">
                        <input type="email" name="email" class="form-control" required placeholder="name@example.com"
                            style="padding: 12px 12px 12px 45px; border-radius: 8px; border: 1px solid #ddd; width: 100%; transition: all 0.3s;">
                        <i class="fas fa-envelope"
                            style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #999;"></i>
                    </div>
                </div>
                <button type="submit" class="btn"
                    style="width: 100%; padding: 12px; font-size: 1.1rem; border-radius: 8px; font-weight: 600; margin-top: 10px;">
                    <i class="fas fa-paper-plane"></i> Send Code
                </button>
            </form>
        <?php endif; ?>

        <div style="text-align: center; margin-top: 25px; pt-3; border-top: 1px solid #eee;">
            <a href="login.php" style="color: var(--secondary-color); font-weight: 600; text-decoration: none;">
                <i class="fas fa-arrow-left"></i> Back to Login
            </a>
        </div>
    </div>

</body>

</html>