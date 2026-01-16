<?php
require_once 'config/db.php';
session_start();

$message = "";
$email = $_GET['email'] ?? "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $code = trim($_POST['code']); // Trim whitespace
    $email = trim($_POST['email']);

    try {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email AND reset_token = :code AND reset_expires > NOW()");
        $stmt->execute([':email' => $email, ':code' => $code]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Code Valid!
            $_SESSION['reset_user_id'] = $user['id'];
            header("Location: reset_password.php");
            exit();
        } else {
            $message = "Invalid or expired code.";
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
    <title>Verify Code - Travel Agency</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="hero-section"
    style="height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0;">

    <div class="card"
        style="width: 100%; max-width: 450px; background: rgba(255,255,255,0.98); padding: 40px; border-radius: 15px; box-shadow: 0 15px 35px rgba(0,0,0,0.2);">
        <div style="text-align: center; margin-bottom: 30px;">
            <i class="fas fa-shield-alt" style="font-size: 3rem; color: #28a745;"></i>
            <h2 style="margin-top: 15px; font-weight: 800; color: #333;">Verify Code</h2>
        </div>

        <p
            style="text-align: center; color: #555; margin-bottom: 25px; background: #f8f9fa; padding: 10px; border-radius: 8px;">
            <span style="font-size: 0.9rem;">We sent a 6-digit code to</span><br>
            <strong><?php echo htmlspecialchars($email); ?></strong>
        </p>

        <?php if ($message): ?>
            <div
                style="background: #ffebee; color: #c62828; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; text-align: center; border: 1px solid #ffcdd2;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
            <div class="form-group" style="margin-bottom: 25px;">
                <label
                    style="font-weight: 600; color: #555; margin-bottom: 8px; display: block; text-align: center;">Enter
                    6-Digit Code</label>
                <div class="input-icon-wrapper"
                    style="max-width: 300px; margin: 0 auto; display: flex; justify-content: center;">
                    <input type="text" name="code" required placeholder="000000" maxlength="6"
                        style="width: 100%; border: 2px solid var(--secondary-color); border-radius: 8px; padding: 15px; font-size: 1.5rem; font-weight: bold; text-align: center; letter-spacing: 5px; box-shadow: none;">
                </div>
            </div>
            <button type="submit" class="btn"
                style="width: 100%; padding: 12px; font-size: 1.1rem; border-radius: 8px; font-weight: 600;">
                Verify Code
            </button>
        </form>

        <div style="text-align: center; margin-top: 25px;">
            <a href="forgot_password.php" style="color: var(--primary-color); font-size: 0.9rem;">Didn't receive it?
                Resend</a>
        </div>
    </div>

</body>

</html>