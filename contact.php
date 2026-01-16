<?php
// Description: This page is for contacting us.
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Contact - Travel Agency</title>
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <nav>
        <a href="index.php" class="logo">Travel Agency</a>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="flights.php">Flights</a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <li><a href="admin_dashboard.php">Admin Panel</a></li>
                <?php else: ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                <?php endif; ?>
                <li><a href="logout.php" class="nav-btn" style="background-color: #ff7e67;">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php" class="nav-btn">Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <div class="container" style="display: flex; justify-content: center; align-items: center; min-height: 80vh;">
        <div class="card"
            style="display: grid; grid-template-columns: 1fr 1.2fr; gap: 0; padding: 0; overflow: hidden; max-width: 900px; box-shadow: 0 15px 35px rgba(0,0,0,0.15); border-radius: 20px;">

            <!-- Left Side: Contact Info (Gradient Background) -->
            <div
                style="background: linear-gradient(135deg, #0f2027, #203a43, #2c5364); color: white; padding: 40px; display: flex; flex-direction: column; justify-content: center;">
                <h2 style="margin-bottom: 20px; font-size: 2rem;">Contact Us</h2>
                <p style="margin-bottom: 30px; opacity: 0.9; line-height: 1.6;">We are ready to help you with all your
                    travel needs. Contact us anytime!</p>

                <div style="margin-bottom: 20px; display: flex; align-items: center; gap: 15px;">
                    <div
                        style="background: rgba(255,255,255,0.1); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <span>+252 61 8949095</span>
                </div>

                <div style="margin-bottom: 20px; display: flex; align-items: center; gap: 15px;">
                    <div
                        style="background: rgba(255,255,255,0.1); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <span>info@travelagency.so</span>
                </div>

                <div style="display: flex; align-items: center; gap: 15px;">
                    <div
                        style="background: rgba(255,255,255,0.1); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <span>Maka Al-Mukarama, Mogadishu</span>
                </div>

                <div style="margin-top: 40px; display: flex; gap: 15px;">
                    <i class="fab fa-facebook" style="font-size: 1.2rem; cursor: pointer; transition: 0.3s;"></i>
                    <i class="fab fa-twitter" style="font-size: 1.2rem; cursor: pointer; transition: 0.3s;"></i>
                    <i class="fab fa-instagram" style="font-size: 1.2rem; cursor: pointer; transition: 0.3s;"></i>
                </div>
            </div>

            <!-- Right Side: Contact Form -->
            <div style="padding: 40px; background: white;">
                <?php
                $msg = "";
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    require_once 'config/db.php';
                    $name = htmlspecialchars($_POST['name']);
                    $email = htmlspecialchars($_POST['email']);
                    $message = htmlspecialchars($_POST['message']);

                    try {
                        $stmt = $conn->prepare("INSERT INTO messages (name, email, message) VALUES (:name, :email, :message)");
                        $stmt->execute([':name' => $name, ':email' => $email, ':message' => $message]);
                        $msg = "<div style='background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px; font-size: 0.9rem;'><i class='fas fa-check-circle'></i> Your message has been sent! Thank you.</div>";
                    } catch (PDOException $e) {
                        $msg = "<div style='background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px; font-size: 0.9rem;'><i class='fas fa-exclamation-circle'></i> Error: " . $e->getMessage() . "</div>";
                    }
                }
                echo $msg;
                ?>

                <h3 style="color: #333; margin-bottom: 25px; font-weight: 600;">Send Message</h3>
                <form method="POST" action="">
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label style="color: #555; margin-bottom: 8px; font-weight: 500; display: block;">Your
                            Name</label>
                        <div style="position: relative;">
                            <i class="fas fa-user" style="position: absolute; left: 15px; top: 12px; color: #aaa;"></i>
                            <input type="text" name="name" placeholder="Enter your name" required
                                style="width: 100%; padding: 12px 12px 12px 40px; border: 1px solid #ddd; border-radius: 8px; background: #f9f9f9; transition: 0.3s;">
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label style="color: #555; margin-bottom: 8px; font-weight: 500; display: block;">Your
                            Email</label>
                        <div style="position: relative;">
                            <i class="fas fa-envelope"
                                style="position: absolute; left: 15px; top: 12px; color: #aaa;"></i>
                            <input type="email" name="email" placeholder="Enter your email" required
                                style="width: 100%; padding: 12px 12px 12px 40px; border: 1px solid #ddd; border-radius: 8px; background: #f9f9f9; transition: 0.3s;">
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom: 25px;">
                        <label style="color: #555; margin-bottom: 8px; font-weight: 500; display: block;">Your
                            Message</label>
                        <textarea name="message" rows="4" placeholder="Write your message..." required
                            style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: #f9f9f9; transition: 0.3s; resize: none;"></textarea>
                    </div>
                    <button type="submit" class="btn"
                        style="width: 100%; padding: 12px; font-weight: bold; font-size: 1rem; border-radius: 8px; background: linear-gradient(135deg, #00b4db, #0083b0); transition: transform 0.2s;">Send
                        Message <i class="fas fa-paper-plane" style="margin-left: 8px;"></i></button>
                </form>
            </div>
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