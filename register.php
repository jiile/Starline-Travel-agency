<?php
// Description: This file allows new users to register.
require_once 'config/db.php';
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $passport = $_POST['passport'];

    if (!empty($username) && !empty($email) && !empty($password) && !empty($phone)) {
        try {
            // First check if email exists
            $check = $conn->prepare("SELECT id FROM users WHERE email = :email");
            $check->execute([':email' => $email]);

            if ($check->rowCount() > 0) {
                $message = "This email is already in use.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $sql = "INSERT INTO users (username, email, password, phone, passport_number, role) VALUES (:username, :email, :password, :phone, :passport, 'user')";
                $stmt = $conn->prepare($sql);

                if ($stmt->execute([':username' => $username, ':email' => $email, ':password' => $hashed_password, ':phone' => $phone, ':passport' => $passport])) {
                    header("Location: login.php");
                    exit();
                } else {
                    $message = "An error occurred while saving user data.";
                }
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
    <title>Register - Travel Agency</title>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <nav>
        <a href="index.php" class="logo"><i class="fas fa-plane-departure"></i> Travel Agency</a>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="login.php" class="nav-btn"><i class="fas fa-sign-in-alt"></i> Login</a></li>
        </ul>
    </nav>

    <div class="container" style="display: flex; align-items: center; justify-content: center;">
        <div class="card" style="max-width: 450px; width: 100%; padding: 40px; text-align: center;">
            <div style="font-size: 3rem; color: var(--secondary-color); margin-bottom: 20px;">
                <i class="fas fa-user-plus"></i>
            </div>
            <h2 style="margin-bottom: 20px;">Register</h2>

            <?php if ($message): ?>
                <p
                    style="background: #ffebee; color: #c62828; padding: 10px; border-radius: 5px; margin-bottom: 20px; font-size: 0.9rem;">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $message; ?>
                </p>
            <?php endif; ?>

            <form action="register.php" method="POST">
                <div class="form-group" style="text-align: left;">
                    <label>Name</label>
                    <div style="position: relative;">
                        <input type="text" name="username" required style="padding-left: 40px;">
                        <i class="fas fa-user" style="position: absolute; left: 15px; top: 15px; color: #999;"></i>
                    </div>
                </div>
                <div class="form-group" style="text-align: left;">
                    <label>Email</label>
                    <div style="position: relative;">
                        <input type="email" name="email" required style="padding-left: 40px;">
                        <i class="fas fa-envelope" style="position: absolute; left: 15px; top: 15px; color: #999;"></i>
                    </div>
                </div>
                <div class="form-group" style="text-align: left;">
                    <label>Phone</label>
                    <div style="position: relative;">
                        <input type="text" name="phone" required style="padding-left: 40px;">
                        <i class="fas fa-phone" style="position: absolute; left: 15px; top: 15px; color: #999;"></i>
                    </div>
                </div>
                <div class="form-group" style="text-align: left;">
                    <label>Passport Number (Optional)</label>
                    <div style="position: relative;">
                        <input type="text" name="passport" style="padding-left: 40px;">
                        <i class="fas fa-id-card" style="position: absolute; left: 15px; top: 15px; color: #999;"></i>
                    </div>
                </div>
                <div class="form-group" style="text-align: left;">
                    <label>Password</label>
                    <div style="position: relative;">
                        <input type="password" name="password" required style="padding-left: 40px;">
                        <i class="fas fa-lock" style="position: absolute; left: 15px; top: 15px; color: #999;"></i>
                    </div>
                </div>
                <button type="submit" class="btn" style="width: 100%; margin-top: 10px;">
                    <i class="fas fa-user-check"></i> Register
                </button>
            </form>
            <p style="margin-top: 20px; font-size: 0.9rem;">
                Already have an account? <a href="login.php"
                    style="color: var(--secondary-color); font-weight: bold;">Login</a>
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