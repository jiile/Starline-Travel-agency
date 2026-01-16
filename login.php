<?php
// Description: This file allows registered users to login (Premium Design).
require_once 'config/db.php';
session_start();

$message = "";
if (isset($_GET['reset_success'])) {
    $message = "Password reset successful! Please login.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        try {
            $sql = "SELECT * FROM users WHERE email = :email";
            $stmt = $conn->prepare($sql);
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] === 'admin') {
                    header("Location: admin_dashboard.php");
                } else {
                    header("Location: index.php");
                }
                exit();
            } else {
                $message = "Incorrect Email or Password.";
            }

        } catch (PDOException $e) {
            $message = "Error: " . $e->getMessage();
        }
    } else {
        $message = "Please fill in all empty fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Travel Agency</title>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <nav>
        <a href="index.php" class="logo"><i class="fas fa-plane-departure"></i> Travel Agency</a>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="register.php" class="nav-btn"><i class="fas fa-user-plus"></i> Register</a></li>
        </ul>
    </nav>

    <div class="container" style="display: flex; align-items: center; justify-content: center;">
        <div class="card" style="max-width: 450px; width: 100%; padding: 40px; text-align: center;">
            <div style="font-size: 3rem; color: var(--primary-color); margin-bottom: 20px;">
                <i class="fas fa-user-circle"></i>
            </div>
            <h2 style="margin-bottom: 20px;">Login</h2>

            <?php if ($message): ?>
                <p
                    style="background: #ffebee; color: #c62828; padding: 10px; border-radius: 5px; margin-bottom: 20px; font-size: 0.9rem;">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $message; ?>
                </p>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="form-group" style="text-align: left;">
                    <label>Email</label>
                    <div style="position: relative;">
                        <input type="email" name="email" required style="padding-left: 40px;">
                        <i class="fas fa-envelope" style="position: absolute; left: 15px; top: 15px; color: #999;"></i>
                    </div>
                </div>
                <div class="form-group" style="text-align: left;">
                    <label>Password</label>
                    <div style="position: relative;">
                        <input type="password" name="password" required style="padding-left: 40px;">
                        <i class="fas fa-lock" style="position: absolute; left: 15px; top: 15px; color: #999;"></i>
                    </div>
                </div>
                <div style="text-align: right; margin-bottom: 20px;">
                    <a href="forgot_password.php" style="font-size: 0.9rem; color: #777;">Forgot Password?</a>
                </div>
                <button type="submit" class="btn" style="width: 100%; margin-top: 10px;">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>
            <p style="margin-top: 20px; font-size: 0.9rem;">
                Don't have an account? <a href="register.php"
                    style="color: var(--secondary-color); font-weight: bold;">Register</a>
            </p>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Travel Agency. All rights reserved.</p>
        <div class="social-icons">
            <i class="fab fa-facebook"></i>
            <i class="fab fa-twitter"></i>
            <i class="fab fa-instagram"></i>
        </div>
    </footer>
</body>

</html>