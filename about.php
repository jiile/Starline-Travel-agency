<?php
// Description: This page is about the company.
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>About Us - Travel Agency</title>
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

    <!-- Hero Section -->
    <div
        style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('assets/images/hero_bg.jpg') no-repeat center center/cover; padding: 100px 20px; text-align: center; color: white; margin-bottom: 50px; border-radius: 0 0 50% 50%/20px; background-color: #2c3e50;">
        <h1 style="font-size: 3.5rem; margin-bottom: 20px; font-weight: 800;">About Us</h1>
        <p style="font-size: 1.2rem; max-width: 700px; margin: 0 auto; opacity: 0.9;">Travel Agency is your travel
            companion.
            We make it easy for you to explore the world with efficient and reliable service.
        </p>
    </div>

    <div class="container">
        <!-- Mission Section -->
        <div style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 2.5rem; color: #333; margin-bottom: 15px;">Our Mission</h2>
            <div
                style="width: 80px; height: 4px; background: linear-gradient(to right, #00b4db, #0083b0); margin: 0 auto 30px;">
            </div>
            <p style="font-size: 1.1rem; color: #666; max-width: 800px; margin: 0 auto; line-height: 1.8;">
                Travel Agency is a modern travel service provider. We strive to find our customers the cheapest and most
                comfortable flights.
                Our goal is to make your trip easy, comfortable, and memorable.
            </p>
        </div>

        <!-- Features Grid -->
        <div
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; margin-bottom: 80px;">

            <!-- Feature 1 -->
            <div style="background: white; padding: 40px 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center; transition: transform 0.3s; cursor: default;"
                onmouseover="this.style.transform='translateY(-10px)'"
                onmouseout="this.style.transform='translateY(0)'">
                <div
                    style="width: 80px; height: 80px; background: rgba(0,180,219,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px;">
                    <i class="fas fa-globe-africa" style="font-size: 2.5rem; color: #00b4db;"></i>
                </div>
                <h3 style="margin-bottom: 15px; color: #2c3e50;">Worldwide</h3>
                <p style="color: #777; line-height: 1.6;">We take you anywhere you want to travel.
                    International and domestic flights.</p>
            </div>

            <!-- Feature 2 -->
            <div style="background: white; padding: 40px 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center; transition: transform 0.3s; cursor: default;"
                onmouseover="this.style.transform='translateY(-10px)'"
                onmouseout="this.style.transform='translateY(0)'">
                <div
                    style="width: 80px; height: 80px; background: rgba(40,167,69,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px;">
                    <i class="fas fa-tags" style="font-size: 2.5rem; color: #28a745;"></i>
                </div>
                <h3 style="margin-bottom: 15px; color: #2c3e50;">Best Prices</h3>
                <p style="color: #777; line-height: 1.6;">We guarantee the most reasonable prices in the market,
                    without compromising service quality.</p>
            </div>

            <!-- Feature 3 -->
            <div style="background: white; padding: 40px 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center; transition: transform 0.3s; cursor: default;"
                onmouseover="this.style.transform='translateY(-10px)'"
                onmouseout="this.style.transform='translateY(0)'">
                <div
                    style="width: 80px; height: 80px; background: rgba(255,193,7,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px;">
                    <i class="fas fa-headset" style="font-size: 2.5rem; color: #ffc107;"></i>
                </div>
                <h3 style="margin-bottom: 15px; color: #2c3e50;">24/7 Support</h3>
                <p style="color: #777; line-height: 1.6;">Our customer service team is available 24 hours a day
                    to assist you with any questions.</p>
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